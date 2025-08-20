<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Nilai</h2>
    </x-slot>

    <div class="max-w-2xl space-y-4">
        @if (session('success'))
            <div class="rounded-xl bg-green-50 text-green-800 px-4 py-3">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('nilai.update', $item) }}" class="grid gap-4 md:grid-cols-2">
            @csrf @method('PUT')

            <div class="md:col-span-2">
                <label class="block text-sm mb-1">Siswa</label>
                <select name="siswa_id" class="w-full rounded-xl border px-3 py-2">
                    @foreach ($siswa as $s)
                        <option value="{{ $s->id }}" @selected(old('siswa_id', $item->siswa_id) == $s->id)>{{ $s->nama }}
                            ({{ $s->kelas->nama }})</option>
                    @endforeach
                </select>
                @error('siswa_id')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Pengajar</label>
                <select name="pengajar_id" class="w-full rounded-xl border px-3 py-2">
                    @foreach ($pengajar as $p)
                        <option value="{{ $p->id }}" @selected(old('pengajar_id', $item->pengajar_id) == $p->id)">
                            {{ $p->guru->nama }} - {{ $p->mapel->nama }} - {{ $p->kelas->nama }}
                        </option>
                    @endforeach
                </select>
                @error('pengajar_id')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Tahun Ajaran</label>
                <select name="tahun_ajaran_id" class="w-full rounded-xl border px-3 py-2">
                    @foreach ($tahun as $t)
                        <option value="{{ $t->id }}" @selected(old('tahun_ajaran_id', $item->tahun_ajaran_id) == $t->id)>{{ $t->label }}</option>
                    @endforeach
                </select>
                @error('tahun_ajaran_id')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Nilai Tugas (0-100)</label>
                <input type="number" min="0" max="100" name="tugas"
                    value="{{ old('tugas', $item->tugas) }}" class="w-full rounded-xl border px-3 py-2">
                @error('tugas')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="block text-sm mb-1">Nilai UTS (0-100)</label>
                <input type="number" min="0" max="100" name="uts" value="{{ old('uts', $item->uts) }}"
                    class="w-full rounded-xl border px-3 py-2">
                @error('uts')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="block text-sm mb-1">Nilai UAS (0-100)</label>
                <input type="number" min="0" max="100" name="uas" value="{{ old('uas', $item->uas) }}"
                    class="w-full rounded-xl border px-3 py-2">
                @error('uas')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div class="md:col-span-2 flex gap-2">
                <a href="{{ route('nilai.index') }}" class="rounded-xl border px-4 py-2">Batal</a>
                <button class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2">Update</button>
            </div>
        </form>
    </div>
</x-app-layout>
