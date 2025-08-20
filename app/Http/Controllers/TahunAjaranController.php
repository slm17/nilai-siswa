<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    public function index()
    {
        $list = TahunAjaran::latest()->paginate(10);
        return view('admin.tahun_ajaran.index', compact('list'));
    }

    public function create()
    {
        return view('admin.tahun_ajaran.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode'  => 'required|string|max:50|unique:tahun_ajaran,kode',
            'label' => 'required|string|max:100',
            'aktif' => 'nullable|boolean',
        ]);
        // jika set aktif=1, matikan yang lain
        if (!empty($data['aktif'])) {
            TahunAjaran::where('aktif', true)->update(['aktif' => false]);
        }
        TahunAjaran::create(['aktif' => !empty($data['aktif']), ...$data]);
        return redirect()->route('tahun-ajaran.index')->with('success', 'Tahun ajaran ditambahkan.');
    }

    public function edit(TahunAjaran $tahun_ajaran)
    {
        return view('admin.tahun_ajaran.edit', ['item' => $tahun_ajaran]);
    }

    public function update(Request $request, TahunAjaran $tahun_ajaran)
    {
        $data = $request->validate([
            'kode'  => "required|string|max:50|unique:tahun_ajaran,kode,{$tahun_ajaran->id}",
            'label' => 'required|string|max:100',
            'aktif' => 'nullable|boolean',
        ]);
        if (!empty($data['aktif'])) {
            TahunAjaran::where('id', '!=', $tahun_ajaran->id)->where('aktif', true)->update(['aktif' => false]);
        }
        $tahun_ajaran->update(['aktif' => !empty($data['aktif']), ...$data]);
        return redirect()->route('tahun-ajaran.index')->with('success', 'Tahun ajaran diperbarui.');
    }

    public function destroy(TahunAjaran $tahun_ajaran)
    {
        $tahun_ajaran->delete();
        return back()->with('success', 'Tahun ajaran dihapus.');
    }
}
