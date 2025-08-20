<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.laporan.index');
    }

    public function rekapKelas(Request $request)
    {
        // filter opsional
        $tahunId = $request->get('tahun_ajaran_id');

        $query = DB::table('nilai')
            ->join('siswa', 'siswa.id', '=', 'nilai.siswa_id')
            ->join('kelas', 'kelas.id', '=', 'siswa.kelas_id')
            ->join('pengajar', 'pengajar.id', '=', 'nilai.pengajar_id')
            ->join('mapel', 'mapel.id', '=', 'pengajar.mapel_id')
            ->join('tahun_ajaran', 'tahun_ajaran.id', '=', 'nilai.tahun_ajaran_id')
            ->select(
                'kelas.id as kelas_id',
                'kelas.nama as kelas_nama',
                DB::raw('COUNT(nilai.id) as jumlah_nilai'),
                DB::raw('ROUND(AVG(nilai.tugas),2) as avg_tugas'),
                DB::raw('ROUND(AVG(nilai.uts),2)   as avg_uts'),
                DB::raw('ROUND(AVG(nilai.uas),2)   as avg_uas'),
                DB::raw('ROUND(AVG(nilai.akhir),2) as avg_akhir')
            )
            ->when($tahunId, fn($q) => $q->where('nilai.tahun_ajaran_id', $tahunId))
            ->groupBy('kelas.id', 'kelas.nama')
            ->orderBy('kelas.nama');

        $rows = $query->get();

        return view('admin.laporan.rekap_kelas', [
            'rows'  => $rows,
            'tahun' => \App\Models\TahunAjaran::orderByDesc('aktif')->orderByDesc('id')->get(),
            'tahun_ajaran_id' => $tahunId,
        ]);
    }

    public function rekapKelasExport(Request $request)
    {
        $tahunId = $request->get('tahun_ajaran_id');

        $rows = DB::table('nilai')
            ->join('siswa', 'siswa.id', '=', 'nilai.siswa_id')
            ->join('kelas', 'kelas.id', '=', 'siswa.kelas_id')
            ->select(
                'kelas.nama as kelas',
                DB::raw('COUNT(nilai.id) as jumlah'),
                DB::raw('ROUND(AVG(nilai.tugas),2) as avg_tugas'),
                DB::raw('ROUND(AVG(nilai.uts),2)   as avg_uts'),
                DB::raw('ROUND(AVG(nilai.uas),2)   as avg_uas'),
                DB::raw('ROUND(AVG(nilai.akhir),2) as avg_akhir')
            )
            ->when($tahunId, fn($q) => $q->where('nilai.tahun_ajaran_id', $tahunId))
            ->groupBy('kelas.nama')
            ->orderBy('kelas.nama')
            ->get();

        $filename = 'rekap_kelas' . ($tahunId ? ('_TA_' . $tahunId) : '') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kelas', 'Jumlah Nilai', 'Rata Tugas', 'Rata UTS', 'Rata UAS', 'Rata Akhir']);
            foreach ($rows as $r) {
                fputcsv($out, [(string)$r->kelas, (int)$r->jumlah, $r->avg_tugas, $r->avg_uts, $r->avg_uas, $r->avg_akhir]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function rekapMapel(Request $request)
    {
        $tahunId = $request->get('tahun_ajaran_id');

        $rows = DB::table('nilai')
            ->join('pengajar', 'pengajar.id', '=', 'nilai.pengajar_id')
            ->join('mapel', 'mapel.id', '=', 'pengajar.mapel_id')
            ->select(
                'mapel.id as mapel_id',
                'mapel.nama as mapel_nama',
                DB::raw('COUNT(nilai.id) as jumlah_nilai'),
                DB::raw('ROUND(AVG(nilai.tugas),2) as avg_tugas'),
                DB::raw('ROUND(AVG(nilai.uts),2)   as avg_uts'),
                DB::raw('ROUND(AVG(nilai.uas),2)   as avg_uas'),
                DB::raw('ROUND(AVG(nilai.akhir),2) as avg_akhir')
            )
            ->when($tahunId, fn($q) => $q->where('nilai.tahun_ajaran_id', $tahunId))
            ->groupBy('mapel.id', 'mapel.nama')
            ->orderBy('mapel.nama')
            ->get();

        return view('admin.laporan.rekap_mapel', [
            'rows'  => $rows,
            'tahun' => \App\Models\TahunAjaran::orderByDesc('aktif')->orderByDesc('id')->get(),
            'tahun_ajaran_id' => $tahunId,
        ]);
    }

    public function rekapMapelExport(Request $request)
    {
        $tahunId = $request->get('tahun_ajaran_id');

        $rows = DB::table('nilai')
            ->join('pengajar', 'pengajar.id', '=', 'nilai.pengajar_id')
            ->join('mapel', 'mapel.id', '=', 'pengajar.mapel_id')
            ->select(
                'mapel.nama as mapel',
                DB::raw('COUNT(nilai.id) as jumlah'),
                DB::raw('ROUND(AVG(nilai.tugas),2) as avg_tugas'),
                DB::raw('ROUND(AVG(nilai.uts),2)   as avg_uts'),
                DB::raw('ROUND(AVG(nilai.uas),2)   as avg_uas'),
                DB::raw('ROUND(AVG(nilai.akhir),2) as avg_akhir')
            )
            ->when($tahunId, fn($q) => $q->where('nilai.tahun_ajaran_id', $tahunId))
            ->groupBy('mapel.nama')
            ->orderBy('mapel.nama')
            ->get();

        $filename = 'rekap_mapel' . ($tahunId ? ('_TA_' . $tahunId) : '') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Mapel', 'Jumlah Nilai', 'Rata Tugas', 'Rata UTS', 'Rata UAS', 'Rata Akhir']);
            foreach ($rows as $r) {
                fputcsv($out, [(string)$r->mapel, (int)$r->jumlah, $r->avg_tugas, $r->avg_uts, $r->avg_uas, $r->avg_akhir]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
