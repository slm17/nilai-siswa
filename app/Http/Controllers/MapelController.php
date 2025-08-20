<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mapel = Mapel::latest()->paginate(10);
        return view('admin.mapel.index', compact('mapel'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.mapel.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|string|max:50|unique:mapel,kode',
            'nama' => 'required|string|max:150',
        ]);
        Mapel::create($data);
        return redirect()->route('mapel.index')->with('success', 'Mapel ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mapel $mapel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mapel $mapel)
    {
        return view('admin.mapel.edit', compact('mapel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mapel $mapel)
    {
        $data = $request->validate([
            'kode' => "required|string|max:50|unique:mapel,kode,{$mapel->id}",
            'nama' => 'required|string|max:150',
        ]);
        $mapel->update($data);
        return redirect()->route('mapel.index')->with('success', 'Mapel diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mapel $mapel)
    {
        $mapel->delete();
        return back()->with('success', 'Mapel dihapus.');
    }
}
