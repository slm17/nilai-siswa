<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user  = $request->user();
        $tahun = \App\Models\TahunAjaran::orderByDesc('aktif')->orderByDesc('id')->first(); // aktif/terbaru
        $tahunId = $tahun?->id;

        if ($user->role === 'admin') {
            return $this->admin($tahunId, $tahun);
        } elseif ($user->role === 'guru') {
            return $this->guru($user, $tahunId, $tahun);
        } else { // siswa
            return $this->siswa($user, $tahunId, $tahun);
        }
    }

    private function admin(?int $tahunId, $tahun)
    {
        $stat = [
            'siswa'  => \App\Models\Siswa::count(),
            'guru'   => \App\Models\Guru::count(),
            'kelas'  => \App\Models\Kelas::count(),
            'mapel'  => \App\Models\Mapel::count(),
            'nilai'  => \App\Models\Nilai::when($tahunId, fn($q) => $q->where('tahun_ajaran_id', $tahunId))->count(),
        ];

        // Top 5 rata-rata tertinggi (tahun aktif)
        $topAvg = DB::table('nilai')
            ->join('siswa', 'siswa.id', '=', 'nilai.siswa_id')
            ->select('siswa.id', 'siswa.nama', DB::raw('ROUND(AVG(nilai.akhir),2) as avg_akhir'))
            ->when($tahunId, fn($q) => $q->where('nilai.tahun_ajaran_id', $tahunId))
            ->groupBy('siswa.id', 'siswa.nama')
            ->orderByDesc('avg_akhir')
            ->limit(5)->get();

        // Rata-rata per kelas (ringkas 10 baris)
        $avgKelas = DB::table('nilai')
            ->join('siswa', 'siswa.id', '=', 'nilai.siswa_id')
            ->join('kelas', 'kelas.id', '=', 'siswa.kelas_id')
            ->select('kelas.nama as kelas', DB::raw('ROUND(AVG(nilai.akhir),2) as avg_akhir'), DB::raw('COUNT(nilai.id) as jml'))
            ->when($tahunId, fn($q) => $q->where('nilai.tahun_ajaran_id', $tahunId))
            ->groupBy('kelas.nama')
            ->orderBy('kelas.nama')
            ->limit(10)->get();

        // Nilai terbaru (10 entri)
        $recent = \App\Models\Nilai::with(['siswa', 'pengajar.mapel'])
            ->when($tahunId, fn($q) => $q->where('tahun_ajaran_id', $tahunId))
            ->latest()->limit(10)->get();

        return view('dashboard.admin', compact('stat', 'topAvg', 'avgKelas', 'recent', 'tahun'));
    }

    private function guru($user, ?int $tahunId, $tahun)
    {
        // Coba mapping user → guru.
        // (Jika belum ada relasi, pakai kecocokan email; aman walau null.)
        $guru = \App\Models\Guru::where('email', $user->email)->first();

        $pengajar = \App\Models\Pengajar::with('mapel', 'kelas', 'tahun')
            ->when($guru, fn($q) => $q->where('guru_id', $guru->id))
            ->when($tahunId, fn($q) => $q->where('tahun_ajaran_id', $tahunId))
            ->get();

        $kelasCount  = $pengajar->pluck('kelas_id')->unique()->count();
        $mapelCount  = $pengajar->pluck('mapel_id')->unique()->count();
        $pengajarIds = $pengajar->pluck('id');

        $nilaiCount  = \App\Models\Nilai::when($tahunId, fn($q) => $q->where('tahun_ajaran_id', $tahunId))
            ->when($pengajarIds->isNotEmpty(), fn($q) => $q->whereIn('pengajar_id', $pengajarIds))
            ->count();

        $avgAkhir    = (int) round(\App\Models\Nilai::when($tahunId, fn($q) => $q->where('tahun_ajaran_id', $tahunId))
            ->when($pengajarIds->isNotEmpty(), fn($q) => $q->whereIn('pengajar_id', $pengajarIds))
            ->avg('akhir') ?? 0);

        // Daftar kelas yang diajar + progress (berapa nilai sudah masuk)
        $progress = DB::table('pengajar')
            ->leftJoin('kelas', 'kelas.id', '=', 'pengajar.kelas_id')
            ->leftJoin('mapel', 'mapel.id', '=', 'pengajar.mapel_id')
            ->leftJoin('nilai', 'nilai.pengajar_id', '=', 'pengajar.id')
            ->select(
                'pengajar.id',
                'kelas.nama as kelas',
                'mapel.nama as mapel',
                DB::raw('COUNT(nilai.id) as jml_nilai'),
                DB::raw('ROUND(AVG(nilai.akhir),2) as avg_akhir')
            )
            ->when($guru, fn($q) => $q->where('pengajar.guru_id', $guru->id))
            ->when($tahunId, fn($q) => $q->where('pengajar.tahun_ajaran_id', $tahunId))
            ->groupBy('pengajar.id', 'kelas.nama', 'mapel.nama')
            ->orderBy('kelas')
            ->get();

        // Nilai terbaru yang terkait pengajar beliau
        $recent = \App\Models\Nilai::with(['siswa', 'pengajar.mapel', 'pengajar.kelas'])
            ->when($pengajarIds->isNotEmpty(), fn($q) => $q->whereIn('pengajar_id', $pengajarIds))
            ->latest()->limit(10)->get();

        return view('dashboard.guru', compact('guru', 'pengajar', 'kelasCount', 'mapelCount', 'nilaiCount', 'avgAkhir', 'progress', 'recent', 'tahun'));
    }

    private function siswa($user, ?int $tahunId, $tahun)
    {
        $siswa = $user->loadMissing('siswa.kelas')->siswa;
        if (!$siswa) {
            // Belum terhubung ke data siswa
            return view('dashboard.siswa_unlinked', compact('tahun'));
        }

        $nilai = \App\Models\Nilai::with(['pengajar.mapel'])
            ->where('siswa_id', $siswa->id)
            ->when($tahunId, fn($q) => $q->where('tahun_ajaran_id', $tahunId))
            ->get()
            ->sortBy(fn($n) => optional($n->pengajar->mapel)->nama ?? '', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $avgAkhir = (int) round($nilai->avg('akhir') ?? 0);

        // Ranking kelas di tahun aktif (kalau ada tahun)
        $rank = null;
        $jumlahSiswaKelas = null;
        if ($tahunId) {
            $avgPerSiswa = DB::table('nilai')
                ->join('siswa', 'siswa.id', '=', 'nilai.siswa_id')
                ->where('siswa.kelas_id', $siswa->kelas_id)
                ->where('nilai.tahun_ajaran_id', $tahunId)
                ->groupBy('nilai.siswa_id')
                ->select('nilai.siswa_id', DB::raw('ROUND(AVG(nilai.akhir),2) as avg_akhir'))
                ->orderByDesc('avg_akhir')
                ->get();

            $currentRank = 0;
            $lastScore = null;
            foreach ($avgPerSiswa as $row) {
                if ($lastScore === null || (float)$row->avg_akhir !== (float)$lastScore) {
                    $currentRank++;
                    $lastScore = $row->avg_akhir;
                }
                if ((int)$row->siswa_id === (int)$siswa->id) {
                    $rank = $currentRank;
                    break;
                }
            }
            $jumlahSiswaKelas = $avgPerSiswa->count();
        }

        return view('dashboard.siswa', compact('siswa', 'nilai', 'avgAkhir', 'rank', 'jumlahSiswaKelas', 'tahun'));
    }
}
