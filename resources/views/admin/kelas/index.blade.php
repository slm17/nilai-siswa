<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Kelas</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto space-y-4">
        @if(session('status'))
        <div class="rounded-lg bg-green-50 text-green-800 px-4 py-2">{{ session('status') }}</div>
        @endif

        <a href="{{ route('kelas.create') }}" class="inline-block px-4 py-2 rounded bg-blue-600 text-white">Tambah Kelas</a>

        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Nama</th>
                        <th class="px-4 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $row)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $row->nama }}</td>
                        <td class="px-4 py-2 text-right space-x-2">
                            <a href="{{ route('kelas.edit', $row) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('kelas.destroy', $row) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kelas ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="px-4 py-4" colspan="2">Belum ada data.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>