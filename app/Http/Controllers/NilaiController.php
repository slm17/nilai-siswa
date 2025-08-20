<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Pengajar;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        // Filter opsional: kelas_id, mapel_id, tahun_ajaran_id
        $query = Nilai::with(['siswa.kelas', 'pengajar.mapel', 'tahun'])->latest();

        if ($request->filled('kelas_id')) {
            $kelasId = $request->kelas_id;
            $query->whereHas('siswa', fn($q) => $q->where('kelas_id', $kelasId));
        }
        if ($request->filled('mapel_id')) {
            $mapelId = $request->mapel_id;
            $query->whereHas('pengajar', fn($q) => $q->where('mapel_id', $mapelId));
        }
        if ($request->filled('tahun_ajaran_id')) {
            $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
        }

        $list = $query->paginate(15);

        return view('admin.nilai.index', [
            'list'  => $list,
            'kelas' => \App\Models\Kelas::orderBy('tingkat')->orderBy('nama')->get(),
            'mapel' => \App\Models\Mapel::orderBy('nama')->get(),
            'tahun' => TahunAjaran::orderByDesc('aktif')->orderByDesc('id')->get(),
            'filters' => $request->only(['kelas_id', 'mapel_id', 'tahun_ajaran_id']),
        ]);
    }

    public function create()
    {
        return view('admin.nilai.create', [
            'siswa' => Siswa::with('kelas')->orderBy('nama')->get(),
            'pengajar' => Pengajar::with('guru', 'mapel', 'kelas', 'tahun')->orderByDesc('id')->get(),
            'tahun' => TahunAjaran::orderByDesc('aktif')->orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'pengajar_id' => 'required|exists:pengajar,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'tugas' => 'required|integer|min:0|max:100',
            'uts'   => 'required|integer|min:0|max:100',
            'uas'   => 'required|integer|min:0|max:100',
        ]);

        // Cek duplikat
        $exists = Nilai::where([
            'siswa_id' => $data['siswa_id'],
            'pengajar_id' => $data['pengajar_id'],
            'tahun_ajaran_id' => $data['tahun_ajaran_id'],
        ])->exists();
        if ($exists) {
            return back()->withErrors(['siswa_id' => 'Nilai untuk kombinasi ini sudah ada.'])->withInput();
        }

        // --- PAKAI BOBOT ---
        $pengajar = Pengajar::findOrFail($data['pengajar_id']);
        $mapelId  = $pengajar->mapel_id;
        $tahunId  = $data['tahun_ajaran_id'];

        $data['akhir'] = \App\Models\Nilai::hitungAkhirDenganBobot(
            $mapelId,
            $tahunId,
            $data['tugas'],
            $data['uts'],
            $data['uas']
        );

        Nilai::create($data);

        return redirect()->route('nilai.index')->with('success', 'Nilai disimpan.');
    }


    public function edit(Nilai $nilai)
    {
        return view('admin.nilai.edit', [
            'item' => $nilai->load('siswa.kelas', 'pengajar.guru', 'pengajar.mapel', 'pengajar.kelas', 'tahun'),
            'siswa' => Siswa::orderBy('nama')->get(),
            'pengajar' => Pengajar::with('guru', 'mapel', 'kelas', 'tahun')->orderByDesc('id')->get(),
            'tahun' => TahunAjaran::orderByDesc('aktif')->orderByDesc('id')->get(),
        ]);
    }

    public function update(Request $request, Nilai $nilai)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'pengajar_id' => 'required|exists:pengajar,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'tugas' => 'required|integer|min:0|max:100',
            'uts'   => 'required|integer|min:0|max:100',
            'uas'   => 'required|integer|min:0|max:100',
        ]);

        $exists = Nilai::where([
            'siswa_id' => $data['siswa_id'],
            'pengajar_id' => $data['pengajar_id'],
            'tahun_ajaran_id' => $data['tahun_ajaran_id'],
        ])->where('id', '!=', $nilai->id)->exists();
        if ($exists) {
            return back()->withErrors(['siswa_id' => 'Nilai untuk kombinasi ini sudah ada.'])->withInput();
        }

        // --- PAKAI BOBOT ---
        $pengajar = Pengajar::findOrFail($data['pengajar_id']);
        $mapelId  = $pengajar->mapel_id;
        $tahunId  = $data['tahun_ajaran_id'];

        $data['akhir'] = \App\Models\Nilai::hitungAkhirDenganBobot(
            $mapelId,
            $tahunId,
            $data['tugas'],
            $data['uts'],
            $data['uas']
        );

        // Simpan yang sudah dihitung dengan bobot
        $nilai->update($data);

        return redirect()->route('nilai.index')->with('success', 'Nilai diperbarui.');
    }


    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return back()->with('success', 'Nilai dihapus.');
    }
}
