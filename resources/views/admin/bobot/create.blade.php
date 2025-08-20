<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Tambah Bobot Nilai</h2>
    </x-slot>

    <div class="max-w-xl space-y-4">
        <form method="POST" action="{{ route('bobot.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm mb-1">Mapel</label>
                <select name="mapel_id" class="w-full rounded-xl border px-3 py-2">
                    @foreach ($mapel as $m)
                        <option value="{{ $m->id }}">{{ $m->nama }}</option>
                    @endforeach
                </select>
                @error('mapel_id')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="block text-sm mb-1">Tahun Ajaran</label>
                <select name="tahun_ajaran_id" class="w-full rounded-xl border px-3 py-2">
                    @foreach ($tahun as $t)
                        <option value="{{ $t->id }}">{{ $t->label }}</option>
                    @endforeach
                </select>
                @error('tahun_ajaran_id')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-sm mb-1">Tugas %</label>
                    <input type="number" min="0" max="100" name="tugas_pct"
                        value="{{ old('tugas_pct', 30) }}" class="w-full rounded-xl border px-3 py-2">
                    @error('tugas_pct')
                        <div class="text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm mb-1">UTS %</label>
                    <input type="number" min="0" max="100" name="uts_pct" value="{{ old('uts_pct', 30) }}"
                        class="w-full rounded-xl border px-3 py-2">
                    @error('uts_pct')
                        <div class="text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm mb-1">UAS %</label>
                    <input type="number" min="0" max="100" name="uas_pct" value="{{ old('uas_pct', 40) }}"
                        class="w-full rounded-xl border px-3 py-2">
                    @error('uas_pct')
                        <div class="text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <p class="text-sm text-gray-500">Jumlah harus 100%.</p>

            <div class="flex gap-2">
                <a href="{{ route('bobot.index') }}" class="rounded-xl border px-4 py-2">Batal</a>
                <button class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
