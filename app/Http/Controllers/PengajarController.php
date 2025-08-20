<?php

namespace App\Http\Controllers;

use App\Models\Pengajar;
use Illuminate\Http\Request;

class PengajarController extends Controller
{
    public function index()
    {
        $list = Pengajar::with('guru', 'mapel', 'kelas', 'tahun')->latest()->paginate(10);
        return view('admin.pengajar.index', compact('list'));
    }

    public function create()
    {
        return view('admin.pengajar.create', [
            'guru'   => \App\Models\Guru::orderBy('nama')->get(),
            'mapel'  => \App\Models\Mapel::orderBy('nama')->get(),
            'kelas'  => \App\Models\Kelas::orderBy('tingkat')->orderBy('nama')->get(),
            'tahun'  => \App\Models\TahunAjaran::orderByDesc('aktif')->orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'guru_id' => 'required|exists:guru,id',
            'mapel_id' => 'required|exists:mapel,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);

        // hindari duplikat kombinasi
        if (Pengajar::where($data)->exists()) {
            return back()->withErrors(['guru_id' => 'Kombinasi sudah ada.'])->withInput();
        }

        Pengajar::create($data);
        return redirect()->route('pengajar.index')->with('success', 'Pengajar ditambahkan.');
    }

    public function edit(Pengajar $pengajar)
    {
        return view('admin.pengajar.edit', [
            'item'  => $pengajar->load('guru', 'mapel', 'kelas', 'tahun'),
            'guru'  => \App\Models\Guru::orderBy('nama')->get(),
            'mapel' => \App\Models\Mapel::orderBy('nama')->get(),
            'kelas' => \App\Models\Kelas::orderBy('tingkat')->orderBy('nama')->get(),
            'tahun' => \App\Models\TahunAjaran::orderByDesc('aktif')->orderByDesc('id')->get(),
        ]);
    }

    public function update(Request $request, Pengajar $pengajar)
    {
        $data = $request->validate([
            'guru_id' => 'required|exists:guru,id',
            'mapel_id' => 'required|exists:mapel,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);

        $exists = Pengajar::where($data)->where('id', '!=', $pengajar->id)->exists();
        if ($exists) {
            return back()->withErrors(['guru_id' => 'Kombinasi sudah ada.'])->withInput();
        }

        $pengajar->update($data);
        return redirect()->route('pengajar.index')->with('success', 'Pengajar diperbarui.');
    }

    public function destroy(Pengajar $pengajar)
    {
        $pengajar->delete();
        return back()->with('success', 'Pengajar dihapus.');
    }
}
