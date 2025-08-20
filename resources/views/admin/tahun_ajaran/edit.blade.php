<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Tahun Ajaran</h2>
    </x-slot>

    <div class="max-w-xl space-y-4">
        @if (session('success'))
            <div class="rounded-xl bg-green-50 text-green-800 px-4 py-3">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('tahun-ajaran.update', $item) }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm mb-1">Kode</label>
                <input name="kode" value="{{ old('kode', $item->kode) }}" class="w-full rounded-xl border px-3 py-2">
                @error('kode')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Label</label>
                <input name="label" value="{{ old('label', $item->label) }}"
                    class="w-full rounded-xl border px-3 py-2">
                @error('label')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input id="aktif" type="checkbox" name="aktif" value="1" @checked(old('aktif', $item->aktif))>
                <label for="aktif">Jadikan aktif</label>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('tahun-ajaran.index') }}" class="rounded-xl border px-4 py-2">Batal</a>
                <button class="rounded-xl bg-blue-600 text-white px-4 py-2">Update</button>
            </div>
        </form>
    </div>
</x-app-layout>
