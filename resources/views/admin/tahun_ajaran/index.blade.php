<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Master Tahun Ajaran</h2>
    </x-slot>

    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Tahun Ajaran</h1>
        <a href="{{ route('tahun-ajaran.create') }}"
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
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Label</th>
                    <th class="px-4 py-3">Aktif</th>
                    <th class="px-4 py-3 w-40"></th>
                </tr>
            </thead>
            <tbody class="divide-y text-sm">
                @foreach ($list as $row)
                    <tr>
                        <td class="px-4 py-3">{{ $row->kode }}</td>
                        <td class="px-4 py-3">{{ $row->label }}</td>
                        <td class="px-4 py-3">
                            @if ($row->aktif)
                                <span class="rounded-lg bg-green-100 text-green-700 px-2 py-1 text-xs">Aktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('tahun-ajaran.edit', $row) }}"
                                class="px-3 py-1.5 rounded-lg border hover:bg-gray-50">Edit</a>
                            <form class="inline" method="POST" action="{{ route('tahun-ajaran.destroy', $row) }}"
                                onsubmit="return confirm('Hapus?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1.5 rounded-lg border hover:bg-red-50">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $list->links() }}</div>
</x-app-layout>
