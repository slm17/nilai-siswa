<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Edit Siswa</h2>
    </x-slot>

    <div class="max-w-xl space-y-4">
        @if (session('success'))
            <div class="rounded-xl bg-green-50 text-green-800 px-4 py-3">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('siswa.update', $siswa) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm mb-1">NIS</label>
                <input name="nis" value="{{ old('nis', $siswa->nis) }}" class="w-full rounded-xl border px-3 py-2">
                @error('nis')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Nama</label>
                <input name="nama" value="{{ old('nama', $siswa->nama) }}"
                    class="w-full rounded-xl border px-3 py-2">
                @error('nama')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Kelas</label>
                <select name="kelas_id" class="w-full rounded-xl border px-3 py-2">
                    @foreach ($kelas as $k)
                        <option value="{{ $k->id }}" @selected(old('kelas_id', $siswa->kelas_id) == $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </select>
                @error('kelas_id')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" value="{{ old('tgl_lahir', $siswa->tgl_lahir) }}"
                    class="w-full rounded-xl border px-3 py-2">
                @error('tgl_lahir')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Alamat</label>
                <input name="alamat" value="{{ old('alamat', $siswa->alamat) }}"
                    class="w-full rounded-xl border px-3 py-2">
                @error('alamat')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex gap-2">
                <a href="{{ route('siswa.index') }}" class="rounded-xl border px-4 py-2">Batal</a>
                <button class="rounded-xl bg-blue-600 text-white px-4 py-2">Update</button>
            </div>
        </form>
    </div>
</x-app-layout>
