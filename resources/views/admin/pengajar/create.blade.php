<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Tambah Pengajar</h2>
    </x-slot>

    <div class="max-w-xl space-y-4">
        @if ($errors->any())
            <div class="rounded-xl bg-red-50 text-red-700 px-4 py-3 text-sm">
                Terdapat error pada input. Periksa kembali.
            </div>
        @endif

        <form method="POST" action="{{ route('pengajar.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm mb-1">Guru</label>
                <select name="guru_id" class="w-full rounded-xl border px-3 py-2">
                    @foreach ($guru as $g)
                        <option value="{{ $g->id }}" @selected(old('guru_id') == $g->id)>{{ $g->nama }}</option>
                    @endforeach
                </select>
                @error('guru_id')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Mapel</label>
                <select name="mapel_id" class="w-full rounded-xl border px-3 py-2">
                    @foreach ($mapel as $m)
                        <option value="{{ $m->id }}" @selected(old('mapel_id') == $m->id)>{{ $m->nama }}</option>
                    @endforeach
                </select>
                @error('mapel_id')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Kelas</label>
                <select name="kelas_id" class="w-full rounded-xl border px-3 py-2">
                    @foreach ($kelas as $k)
                        <option value="{{ $k->id }}" @selected(old('kelas_id') == $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </select>
                @error('kelas_id')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Tahun Ajaran</label>
                <select name="tahun_ajaran_id" class="w-full rounded-xl border px-3 py-2">
                    @foreach ($tahun as $t)
                        <option value="{{ $t->id }}" @selected(old('tahun_ajaran_id') == $t->id)">
                            {{ $t->label }} @if ($t->aktif)
                                (Aktif)
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('tahun_ajaran_id')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            @if ($errors->first('guru_id') && str_contains($errors->first('guru_id'), 'Kombinasi'))
                <div class="rounded-xl bg-yellow-50 text-yellow-800 px-4 py-3 text-sm">
                    Kombinasi Guru–Mapel–Kelas–Tahun Ajaran sudah ada.
                </div>
            @endif

            <div class="flex gap-2">
                <a href="{{ route('pengajar.index') }}" class="rounded-xl border px-4 py-2">Batal</a>
                <button class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
