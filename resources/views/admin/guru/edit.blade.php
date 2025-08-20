<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Edit Guru</h2>
    </x-slot>

    <div class="max-w-xl space-y-4">
        <form method="POST" action="{{ route('guru.update', $guru) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm mb-1">NIP</label>
                <input name="nip" value="{{ old('nip', $guru->nip) }}" class="w-full rounded-xl border px-3 py-2">
                @error('nip')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="block text-sm mb-1">Nama</label>
                <input name="nama" value="{{ old('nama', $guru->nama) }}" class="w-full rounded-xl border px-3 py-2">
                @error('nama')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="block text-sm mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $guru->email) }}"
                    class="w-full rounded-xl border px-3 py-2">
                @error('email')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>
            <div class="flex gap-2">
                <a href="{{ route('guru.index') }}" class="rounded-xl border px-4 py-2">Batal</a>
                <button class="rounded-xl bg-blue-600 text-white px-4 py-2">Update</button>
            </div>
        </form>
    </div>
</x-app-layout>
