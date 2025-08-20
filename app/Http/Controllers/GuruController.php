<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $guru = Guru::latest()->paginate(10);
        return view('admin.guru.index', compact('guru'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.guru.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|unique:guru',
            'nama' => 'required',
            'email' => 'nullable|email|unique:users,email',
        ]);

        // Buat user otomatis
        $user = \App\Models\User::create([
            'name' => $validated['nama'],
            'email' => $validated['email'] ?? $validated['nip'] . '@guru.local',
            'password' => \Illuminate\Support\Facades\Hash::make('Password123!'),
            'role' => 'guru',
        ]);

        // Simpan guru dengan user_id
        \App\Models\Guru::create([
            'nip' => $validated['nip'],
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'user_id' => $user->id,
        ]);

        return redirect()->route('guru.index')->with('success', 'Guru berhasil ditambahkan');
    }




    /**
     * Display the specified resource.
     */
    public function show(Guru $guru)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Guru $guru)
    {
        return view('admin.guru.edit', compact('guru'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guru $guru)
    {
        $data = $request->validate([
            'nip'  => "required|string|max:50|unique:guru,nip,{$guru->id}",
            'nama' => 'required|string|max:150',
            'email' => 'nullable|email|max:150'
        ]);
        $guru->update($data);
        return redirect()->route('guru.index')->with('success', 'Guru diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Guru $guru)
    {
        $guru->delete();
        return back()->with('success', 'Guru dihapus.');
    }
}
