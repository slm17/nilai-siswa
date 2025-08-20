<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Nilai;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Support\Facades\Auth;

class RaporController extends Controller
{
    public function form()
    {
        return view('admin.rapor.form', [
            'siswa' => Siswa::with('kelas')->orderBy('nama')->get(),
            'tahun' => TahunAjaran::orderByDesc('aktif')->orderByDesc('id')->get(),
        ]);
    }

    public function show(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);

        $siswa = Siswa::with('kelas')->findOrFail($data['siswa_id']);
        $tahun = TahunAjaran::findOrFail($data['tahun_ajaran_id']);

        // Ambil nilai & urutkan by mapel
        $nilai = \App\Models\Nilai::with(['pengajar.mapel', 'pengajar.guru', 'siswa.kelas'])
            ->where('siswa_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahun->id)
            ->get()
            ->sortBy(fn($n) => optional($n->pengajar->mapel)->nama ?? '', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $avgAkhir = (int) round($nilai->avg('akhir') ?? 0);
        $predikat = fn(int $n) => $n >= 90 ? 'A' : ($n >= 80 ? 'B' : ($n >= 70 ? 'C' : 'D'));

        // ==== RANKING KELAS ====
        // Opsi A (works di semua DB): hitung AVG lalu ranking di PHP
        $avgPerSiswa = DB::table('nilai')
            ->join('siswa', 'siswa.id', '=', 'nilai.siswa_id')
            ->where('siswa.kelas_id', $siswa->kelas_id)
            ->where('nilai.tahun_ajaran_id', $tahun->id)
            ->groupBy('nilai.siswa_id')
            ->select('nilai.siswa_id', DB::raw('ROUND(AVG(nilai.akhir),2) as avg_akhir'))
            ->orderByDesc('avg_akhir')
            ->get();

        // Dense rank manual (handle nilai yang sama dapat rank sama)
        $rank = null;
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

        return view('admin.rapor.show', compact('siswa', 'tahun', 'nilai', 'avgAkhir', 'predikat', 'rank', 'jumlahSiswaKelas'))
            ->with('self', true);
    }

    public function pdf(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);

        // Reuse logika dari show()
        $siswa = Siswa::with('kelas')->findOrFail($data['siswa_id']);
        $tahun = TahunAjaran::findOrFail($data['tahun_ajaran_id']);

        $nilai = \App\Models\Nilai::with(['pengajar.mapel', 'pengajar.guru', 'siswa.kelas'])
            ->where('siswa_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahun->id)
            ->get()
            ->sortBy(fn($n) => optional($n->pengajar->mapel)->nama ?? '', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $avgAkhir = (int) round($nilai->avg('akhir') ?? 0);
        $predikat = fn(int $n) => $n >= 90 ? 'A' : ($n >= 80 ? 'B' : ($n >= 70 ? 'C' : 'D'));

        // Ranking (pakai fungsi dari Step 9D)
        $avgPerSiswa = DB::table('nilai')
            ->join('siswa', 'siswa.id', '=', 'nilai.siswa_id')
            ->where('siswa.kelas_id', $siswa->kelas_id)
            ->where('nilai.tahun_ajaran_id', $tahun->id)
            ->groupBy('nilai.siswa_id')
            ->select('nilai.siswa_id', DB::raw('ROUND(AVG(nilai.akhir),2) as avg_akhir'))
            ->orderByDesc('avg_akhir')
            ->get();

        $rank = null;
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

        // Render view khusus PDF (tanpa navbar)
        $pdf = Pdf::loadView('admin.rapor.pdf', compact('siswa', 'tahun', 'nilai', 'avgAkhir', 'predikat', 'rank', 'jumlahSiswaKelas'))
            ->setPaper('A4', 'portrait'); // atau 'landscape'

        // Stream ke browser
        $filename = 'Rapor_' . $siswa->nama . '_' . str_replace(['/', ' '], '-', $tahun->label) . '.pdf';
        return $pdf->stream($filename);
    }

    public function myForm()
    {
        $me = Auth::user();
        abort_unless($me->siswa, 403, 'Akun ini belum terhubung ke data siswa.');

        return view('siswa.rapor.form', [
            'saya'  => $me->siswa->load('kelas'),
            'tahun' => \App\Models\TahunAjaran::orderByDesc('aktif')->orderByDesc('id')->get(),
        ]);
    }

    public function myShow(Request $request)
    {
        $me = Auth::user();
        abort_unless($me->siswa, 403);

        $data = $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);

        $siswa = $me->siswa->load('kelas');
        $tahun = \App\Models\TahunAjaran::findOrFail($data['tahun_ajaran_id']);

        // ambil nilai & urutkan by mapel
        $nilai = \App\Models\Nilai::with(['pengajar.mapel', 'pengajar.guru', 'siswa.kelas'])
            ->where('siswa_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahun->id)
            ->get()
            ->sortBy(fn($n) => optional($n->pengajar->mapel)->nama ?? '', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $avgAkhir = (int) round($nilai->avg('akhir') ?? 0);
        $predikat = fn(int $n) => $n >= 90 ? 'A' : ($n >= 80 ? 'B' : ($n >= 70 ? 'C' : 'D'));

        // ranking kelas (dense rank manual)
        $avgPerSiswa = DB::table('nilai')
            ->join('siswa', 'siswa.id', '=', 'nilai.siswa_id')
            ->where('siswa.kelas_id', $siswa->kelas_id)
            ->where('nilai.tahun_ajaran_id', $tahun->id)
            ->groupBy('nilai.siswa_id')
            ->select('nilai.siswa_id', DB::raw('ROUND(AVG(nilai.akhir),2) as avg_akhir'))
            ->orderByDesc('avg_akhir')
            ->get();

        $rank = null;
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

        // reuse view rapor yang sudah ada
        return view('admin.rapor.show', compact('siswa', 'tahun', 'nilai', 'avgAkhir', 'predikat', 'rank', 'jumlahSiswaKelas'))
            ->with('self', true);
    }

    public function myPdf(Request $request)
    {
        $me = Auth::user();
        abort_unless($me->siswa, 403);

        $data = $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);

        $siswa = $me->siswa->load('kelas');
        $tahun = \App\Models\TahunAjaran::findOrFail($data['tahun_ajaran_id']);

        $nilai = \App\Models\Nilai::with(['pengajar.mapel', 'pengajar.guru', 'siswa.kelas'])
            ->where('siswa_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahun->id)
            ->get()
            ->sortBy(fn($n) => optional($n->pengajar->mapel)->nama ?? '', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $avgAkhir = (int) round($nilai->avg('akhir') ?? 0);
        $predikat = fn(int $n) => $n >= 90 ? 'A' : ($n >= 80 ? 'B' : ($n >= 70 ? 'C' : 'D'));

        $avgPerSiswa = DB::table('nilai')
            ->join('siswa', 'siswa.id', '=', 'nilai.siswa_id')
            ->where('siswa.kelas_id', $siswa->kelas_id)
            ->where('nilai.tahun_ajaran_id', $tahun->id)
            ->groupBy('nilai.siswa_id')
            ->select('nilai.siswa_id', DB::raw('ROUND(AVG(nilai.akhir),2) as avg_akhir'))
            ->orderByDesc('avg_akhir')
            ->get();

        $rank = null;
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

        $pdf = Pdf::loadView('admin.rapor.pdf', compact(
            'siswa',
            'tahun',
            'nilai',
            'avgAkhir',
            'predikat',
            'rank',
            'jumlahSiswaKelas'
        ))->setPaper('A4', 'portrait');

        $filename = 'Rapor_' . $siswa->nama . '_' . str_replace(['/', ' '], '-', $tahun->label) . '.pdf';
        return $pdf->stream($filename);
    }
}
