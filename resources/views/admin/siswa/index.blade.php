<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Master Siswa</h2>
    </x-slot>

    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Master Siswa</h1>
        <a href="{{ route('siswa.create') }}"
            class="rounded-xl bg-blue-600 text-white px-4 py-2 hover:opacity-90">Tambah</a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl bg-green-50 text-green-800 px-4 py-3">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto rounded-2xl border bg-white">
        <table class="min-w-full divide-y">
            <thead class="bg-gray-50 text-left text-sm">
                <tr>
                    <th class="px-4 py-3">NIS</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Kelas</th>
                    <th class="px-4 py-3 w-40"></th>
                </tr>
            </thead>
            <tbody class="divide-y text-sm">
                @forelse($siswa as $s)
                    <tr>
                        <td class="px-4 py-3">{{ $s->nis }}</td>
                        <td class="px-4 py-3">{{ $s->nama }}</td>
                        <td class="px-4 py-3">{{ $s->kelas->nama }}</td>
                        <td class="px-4 py-3 text-right">
                            <a class="px-3 py-1.5 rounded-lg border hover:bg-gray-50"
                                href="{{ route('siswa.edit', $s) }}">Edit</a>
                            <form class="inline" method="POST" action="{{ route('siswa.destroy', $s) }}"
                                onsubmit="return confirm('Hapus?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1.5 rounded-lg border hover:bg-red-50">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $siswa->links() }}</div>
</x-app-layout>
