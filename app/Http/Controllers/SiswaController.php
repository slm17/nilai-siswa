<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with('kelas')->latest()->paginate(10);
        return view('admin.siswa.index', compact('siswa'));
    }

    public function create()
    {
        $kelas = Kelas::orderBy('tingkat')->orderBy('nama')->get();
        return view('admin.siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:siswa',
            'nama' => 'required',
            'kelas_id' => 'required|exists:kelas,id',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required',
            'email' => 'nullable|email|unique:users,email',
        ]);

        // Buat user otomatis
        $user = \App\Models\User::create([
            'name' => $validated['nama'],
            'email' => $validated['email'] ?? $validated['nis'] . '@siswa.local',
            'password' => \Illuminate\Support\Facades\Hash::make('Password123!'),
            'role' => 'siswa',
        ]);

        // Simpan siswa dengan user_id
        \App\Models\Siswa::create([
            'nis' => $validated['nis'],
            'nama' => $validated['nama'],
            'kelas_id' => $validated['kelas_id'],
            'tgl_lahir' => $validated['tgl_lahir'],
            'alamat' => $validated['alamat'],
            'email' => $validated['email'],
            'user_id' => $user->id,
        ]);

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan');
    }




    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::orderBy('tingkat')->orderBy('nama')->get();
        return view('admin.siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'nis' => ['required', 'string', 'max:30', "unique:siswa,nis,{$siswa->id}"],
            'nama' => ['required', 'string', 'max:150'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'tgl_lahir' => ['nullable', 'date'],
            'alamat' => ['nullable', 'string', 'max:255'],
        ]);
        $siswa->update($data);
        return redirect()->route('siswa.index')->with('success', 'Siswa diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return back()->with('success', 'Siswa dihapus.');
    }
}
