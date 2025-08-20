<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Edit Mapel</h2>
    </x-slot>

    <div class="max-w-xl space-y-4">
        <form method="POST" action="{{ route('mapel.update', $mapel) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm mb-1">Kode</label>
                <input name="kode" value="{{ old('kode', $mapel->kode) }}" class="w-full rounded-xl border px-3 py-2">
                @error('kode')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="block text-sm mb-1">Nama</label>
                <input name="nama" value="{{ old('nama', $mapel->nama) }}"
                    class="w-full rounded-xl border px-3 py-2">
                @error('nama')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>
            <div class="flex gap-2">
                <a href="{{ route('mapel.index') }}" class="rounded-xl border px-4 py-2">Batal</a>
                <button class="rounded-xl bg-blue-600 text-white px-4 py-2">Update</button>
            </div>
        </form>
    </div>
</x-app-layout>
