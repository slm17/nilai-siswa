<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $items = Kelas::orderBy('nama')->get();
        return view('admin.kelas.index', compact('items'));
    }

    public function create()
    {
        return view('admin.kelas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100|unique:kelas,nama',
        ]);

        \App\Models\Kelas::create($data);

        return redirect()->route('kelas.index')->with('status', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kela)
    {
        $kelas = $kela;
        return view('admin.kelas.edit', compact('kelas'));
    }

    public function update(Request $request, \App\Models\Kelas $kela)
    {
        $kelas = $kela;

        $data = $request->validate([
            'nama' => 'required|string|max:100|unique:kelas,nama,' . $kelas->id,
        ]);

        $kelas->update($data);

        return redirect()->route('kelas.index')->with('status', 'Kelas berhasil diupdate.');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();
        return back()->with('status', 'Kelas berhasil dihapus.');
    }
}
