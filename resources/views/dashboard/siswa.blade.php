<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Dashboard Siswa</h2>
    </x-slot>

    <div class="mb-4 rounded-2xl border bg-white p-4">
        <div class="text-sm text-gray-600">Tahun Ajaran</div>
        <div class="font-semibold">{{ $tahun->label ?? '-' }}</div>
    </div>

    <div class="grid md:grid-cols-3 gap-4">
        <div class="rounded-2xl border bg-white p-4">
            <div class="text-sm text-gray-500">Nama</div>
            <div class="text-lg font-semibold">{{ $siswa->nama }}</div>
            <div class="text-sm text-gray-500 mt-2">Kelas</div>
            <div class="font-semibold">{{ $siswa->kelas->nama ?? '-' }}</div>
        </div>
        <div class="rounded-2xl border bg-white p-4">
            <div class="text-sm text-gray-500">Rata-Rata (TA)</div>
            <div class="text-3xl font-semibold">{{ $avgAkhir }}</div>
        </div>
        <div class="rounded-2xl border bg-white p-4">
            <div class="text-sm text-gray-500">Peringkat Kelas (TA)</div>
            <div class="text-3xl font-semibold">
                {{ $rank ? $rank . ' / ' . $jumlahSiswaKelas : '-' }}
            </div>
        </div>
    </div>

    <div class="flex gap-2 mt-4">
        <a href="{{ route('rapor.self.form') }}"
            class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2">Lihat Rapor Saya</a>
    </div>

    <div class="rounded-2xl border bg-white p-4 mt-6">
        <div class="font-semibold mb-3">Nilai per Mapel ({{ $tahun->label ?? '—' }})</div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left">
                        <th class="px-3 py-2">Mapel</th>
                        <th class="px-3 py-2">Tugas</th>
                        <th class="px-3 py-2">UTS</th>
                        <th class="px-3 py-2">UAS</th>
                        <th class="px-3 py-2">Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($nilai as $n)
                        <tr>
                            <td class="px-3 py-2">{{ $n->pengajar->mapel->nama ?? '-' }}</td>
                            <td class="px-3 py-2 text-center">{{ $n->tugas }}</td>
                            <td class="px-3 py-2 text-center">{{ $n->uts }}</td>
                            <td class="px-3 py-2 text-center">{{ $n->uas }}</td>
                            <td class="px-3 py-2 text-center font-semibold">{{ $n->akhir }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-4 text-center text-gray-500">Belum ada nilai</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
