<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Rekap Nilai • Per Mapel</h2>
    </x-slot>

    <form method="GET" class="mb-4 flex items-end gap-3">
        <div>
            <label class="block text-sm mb-1">Tahun Ajaran</label>
            <select name="tahun_ajaran_id" class="rounded-xl border px-3 py-2">
                <option value="">Semua</option>
                @foreach ($tahun as $t)
                    <option value="{{ $t->id }}" @selected($tahun_ajaran_id == $t->id)>{{ $t->label }}</option>
                @endforeach
            </select>
        </div>
        <button class="rounded-xl bg-gray-900 text-white px-4 py-2">Terapkan</button>
        <a href="{{ route('laporan.mapel.export', ['tahun_ajaran_id' => $tahun_ajaran_id]) }}"
            class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2">Export CSV</a>
        <button type="button" onclick="window.print()" class="rounded-xl border px-4 py-2">Print</button>
    </form>

    <div class="overflow-x-auto rounded-2xl border bg-white">
        <table class="min-w-full divide-y">
            <thead class="bg-gray-50 text-left text-sm">
                <tr>
                    <th class="px-4 py-3">Mapel</th>
                    <th class="px-4 py-3">Jumlah Nilai</th>
                    <th class="px-4 py-3">Rata Tugas</th>
                    <th class="px-4 py-3">Rata UTS</th>
                    <th class="px-4 py-3">Rata UAS</th>
                    <th class="px-4 py-3">Rata Akhir</th>
                </tr>
            </thead>
            <tbody class="divide-y text-sm">
                @forelse($rows as $r)
                    <tr>
                        <td class="px-4 py-3">{{ $r->mapel_nama }}</td>
                        <td class="px-4 py-3">{{ $r->jumlah_nilai }}</td>
                        <td class="px-4 py-3">{{ $r->avg_tugas }}</td>
                        <td class="px-4 py-3">{{ $r->avg_uts }}</td>
                        <td class="px-4 py-3">{{ $r->avg_uas }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $r->avg_akhir }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
