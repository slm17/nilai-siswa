<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Bobot Nilai</h2>
    </x-slot>

    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Bobot per Mapel & Tahun Ajaran</h1>
        <a href="{{ route('bobot.create') }}" class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2">+
            Tambah</a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl bg-green-50 text-green-800 px-4 py-3">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto rounded-2xl border bg-white">
        <table class="min-w-full divide-y text-sm">
            <thead class="bg-gray-50 text-left">
                <tr>
                    <th class="px-4 py-3">Mapel</th>
                    <th class="px-4 py-3">Tahun Ajaran</th>
                    <th class="px-4 py-3">Tugas %</th>
                    <th class="px-4 py-3">UTS %</th>
                    <th class="px-4 py-3">UAS %</th>
                    <th class="px-4 py-3 w-40"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($list as $row)
                    <tr>
                        <td class="px-4 py-3">{{ $row->mapel->nama }}</td>
                        <td class="px-4 py-3">{{ $row->tahun->label }}</td>
                        <td class="px-4 py-3">{{ $row->tugas_pct }}</td>
                        <td class="px-4 py-3">{{ $row->uts_pct }}</td>
                        <td class="px-4 py-3">{{ $row->uas_pct }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('bobot.edit', $row) }}"
                                class="px-3 py-1.5 rounded-lg border hover:bg-gray-50">Edit</a>
                            <form class="inline" method="POST" action="{{ route('bobot.destroy', $row) }}"
                                onsubmit="return confirm('Hapus?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1.5 rounded-lg border hover:bg-red-50">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $list->links() }}</div>
</x-app-layout>
