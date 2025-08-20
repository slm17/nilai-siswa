<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Nilai</h2>
    </x-slot>

    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Data Nilai</h1>
        <a href="{{ route('nilai.create') }}"
            class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 shadow">
            + Input Nilai
        </a>
    </div>

    {{-- Filter --}}
    <form method="GET" class="mb-4 grid gap-3 md:grid-cols-4 items-end">
        <div>
            <label class="block text-sm mb-1">Kelas</label>
            <select name="kelas_id" class="w-full rounded-xl border px-3 py-2">
                <option value="">Semua</option>
                @foreach ($kelas as $k)
                    <option value="{{ $k->id }}" @selected(($filters['kelas_id'] ?? '') == $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm mb-1">Mapel</label>
            <select name="mapel_id" class="w-full rounded-xl border px-3 py-2">
                <option value="">Semua</option>
                @foreach ($mapel as $m)
                    <option value="{{ $m->id }}" @selected(($filters['mapel_id'] ?? '') == $m->id)>{{ $m->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm mb-1">Tahun Ajaran</label>
            <select name="tahun_ajaran_id" class="w-full rounded-xl border px-3 py-2">
                <option value="">Semua</option>
                @foreach ($tahun as $t)
                    <option value="{{ $t->id }}" @selected(($filters['tahun_ajaran_id'] ?? '') == $t->id)>{{ $t->label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button class="rounded-xl bg-gray-900 text-white px-4 py-2">Terapkan</button>
            <a href="{{ route('nilai.index') }}" class="rounded-xl border px-4 py-2">Reset</a>
        </div>
    </form>

    @if (session('success'))
        <div class="mb-4 rounded-xl bg-green-50 text-green-800 px-4 py-3">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto rounded-2xl border bg-white">
        <table class="min-w-full divide-y">
            <thead class="bg-gray-50 text-left text-sm">
                <tr>
                    <th class="px-4 py-3">Siswa</th>
                    <th class="px-4 py-3">Kelas</th>
                    <th class="px-4 py-3">Mapel</th>
                    <th class="px-4 py-3">Guru</th>
                    <th class="px-4 py-3">T/A</th>
                    <th class="px-4 py-3">Tugas</th>
                    <th class="px-4 py-3">UTS</th>
                    <th class="px-4 py-3">UAS</th>
                    <th class="px-4 py-3">Akhir</th>
                    <th class="px-4 py-3 w-40"></th>
                </tr>
            </thead>
            <tbody class="divide-y text-sm">
                @forelse($list as $n)
                    <tr>
                        <td class="px-4 py-3">{{ $n->siswa->nama }}</td>
                        <td class="px-4 py-3">{{ $n->siswa->kelas->nama }}</td>
                        <td class="px-4 py-3">{{ $n->pengajar->mapel->nama }}</td>
                        <td class="px-4 py-3">{{ $n->pengajar->guru->nama }}</td>
                        <td class="px-4 py-3">{{ $n->tahun->label }}</td>
                        <td class="px-4 py-3">{{ $n->tugas }}</td>
                        <td class="px-4 py-3">{{ $n->uts }}</td>
                        <td class="px-4 py-3">{{ $n->uas }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $n->akhir }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('nilai.edit', $n) }}"
                                class="px-3 py-1.5 rounded-lg border hover:bg-gray-50">Edit</a>
                            <form class="inline" method="POST" action="{{ route('nilai.destroy', $n) }}"
                                onsubmit="return confirm('Hapus?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1.5 rounded-lg border hover:bg-red-50">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="px-4 py-6 text-center text-gray-500">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $list->links() }}</div>
</x-app-layout>
