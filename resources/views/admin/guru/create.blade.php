<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Tambah Guru</h2>
    </x-slot>

    <div class="max-w-xl space-y-4">
        <form method="POST" action="{{ route('guru.store') }}" class="space-y-4">
            @csrf
            <!-- Data Guru -->
            <div>
                <label class="block text-sm mb-1">NIP</label>
                <input name="nip" value="{{ old('nip') }}" class="w-full rounded-xl border px-3 py-2">
                @error('nip')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="block text-sm mb-1">Nama</label>
                <input name="nama" value="{{ old('nama') }}" class="w-full rounded-xl border px-3 py-2">
                @error('nama')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="block text-sm mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full rounded-xl border px-3 py-2">
                @error('email')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <!-- Data User -->
            <div>
                <label class="block text-sm mb-1">Password</label>
                <input type="password" name="password" class="w-full rounded-xl border px-3 py-2">
                @error('password')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="block text-sm mb-1">Role</label>
                <select name="role" class="w-full rounded-xl border px-3 py-2">
                    <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex gap-2">
                <a href="{{ route('guru.index') }}" class="rounded-xl border px-4 py-2">Batal</a>
                <button class="rounded-xl bg-blue-600 text-white px-4 py-2">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
