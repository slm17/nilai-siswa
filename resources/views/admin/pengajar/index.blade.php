<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Master Pengajar</h2>
    </x-slot>

    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Pengajar</h1>
        <a href="{{ route('pengajar.create') }}"
            class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-4 py-2 shadow">
            + Tambah
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl bg-green-50 text-green-800 px-4 py-3">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto rounded-2xl border bg-white">
        <table class="min-w-full divide-y">
            <thead class="bg-gray-50 text-left text-sm">
                <tr>
                    <th class="px-4 py-3">Guru</th>
                    <th class="px-4 py-3">Mapel</th>
                    <th class="px-4 py-3">Kelas</th>
                    <th class="px-4 py-3">Tahun Ajaran</th>
                    <th class="px-4 py-3 w-40"></th>
                </tr>
            </thead>
            <tbody class="divide-y text-sm">
                @forelse($list as $row)
                    <tr>
                        <td class="px-4 py-3">{{ $row->guru->nama }}</td>
                        <td class="px-4 py-3">{{ $row->mapel->nama }}</td>
                        <td class="px-4 py-3">{{ $row->kelas->nama }}</td>
                        <td class="px-4 py-3">{{ $row->tahun->label }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('pengajar.edit', $row) }}"
                                class="px-3 py-1.5 rounded-lg border hover:bg-gray-50">Edit</a>
                            <form class="inline" method="POST" action="{{ route('pengajar.destroy', $row) }}"
                                onsubmit="return confirm('Hapus?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1.5 rounded-lg border hover:bg-red-50">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $list->links() }}</div>
</x-app-layout>
