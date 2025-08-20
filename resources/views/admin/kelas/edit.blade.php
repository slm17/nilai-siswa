<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Kelas</h2>
    </x-slot>

    <div class="max-w-xl mx-auto">
        <form method="POST" action="{{ route('kelas.update', $kelas) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm mb-1">Nama Kelas</label>
                <input name="nama" value="{{ old('nama', $kelas->nama) }}" class="w-full rounded border px-3 py-2">
                @error('nama')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex gap-2">
                <a href="{{ route('kelas.index') }}" class="rounded border px-4 py-2">Batal</a>
                <button class="rounded bg-blue-600 text-white px-4 py-2">Update</button>
            </div>
        </form>
    </div>
</x-app-layout>
