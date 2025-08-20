<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();

        $plain = $validated['password'] ?? null;
        if (!$plain || trim($plain) === '') {
            $plain = method_exists(Str::class, 'password') ? Str::password(12) : Str::random(16) . 'aA1!';
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($plain),
            'must_change_password' => (bool)($validated['force_change'] ?? true),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('temp_password', $plain)
            ->with('status', 'User berhasil dibuat.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validated();

        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'role'  => $validated['role'],
        ]);

        return redirect()->route('admin.users.index')->with('status', 'User berhasil diupdate.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('status', 'User berhasil dihapus.');
    }

    public function resetPassword(User $user)
    {
        $new = method_exists(Str::class, 'password') ? Str::password(12) : Str::random(16) . 'aA1!';

        $user->update([
            'password' => Hash::make($new),
            'must_change_password' => true,
        ]);

        return back()
            ->with('temp_password', $new)
            ->with('status', 'Password berhasil direset & user wajib ganti saat login.');
    }
}
