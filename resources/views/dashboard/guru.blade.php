<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Dashboard Guru</h2>
    </x-slot>

    <div class="mb-4 text-sm text-gray-600">
        Tahun Ajaran: <span class="font-semibold">{{ $tahun->label ?? '-' }}</span>
    </div>

    @unless ($guru)
        <div class="mb-4 rounded-xl bg-yellow-50 text-yellow-800 px-4 py-3">
            Akun Anda belum terhubung ke data <b>Guru</b> (pencocokan via email). Hubungi admin untuk menghubungkan.
        </div>
    @endunless

    <div class="grid md:grid-cols-4 gap-4">
        <div class="rounded-2xl border bg-white p-4">
            <div class="text-sm text-gray-500">Kelas Diajar</div>
            <div class="text-2xl font-semibold">{{ $kelasCount }}</div>
        </div>
        <div class="rounded-2xl border bg-white p-4">
            <div class="text-sm text-gray-500">Mapel Diajar</div>
            <div class="text-2xl font-semibold">{{ $mapelCount }}</div>
        </div>
        <div class="rounded-2xl border bg-white p-4">
            <div class="text-sm text-gray-500">Entri Nilai (TA)</div>
            <div class="text-2xl font-semibold">{{ $nilaiCount }}</div>
        </div>
        <div class="rounded-2xl border bg-white p-4">
            <div class="text-sm text-gray-500">Rata Akhir (TA)</div>
            <div class="text-2xl font-semibold">{{ $avgAkhir }}</div>
        </div>
    </div>

    <div class="rounded-2xl border bg-white p-4 mt-6">
        <div class="font-semibold mb-3">Kelas & Progress Penilaian</div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left">
                        <th class="px-3 py-2">Kelas</th>
                        <th class="px-3 py-2">Mapel</th>
                        <th class="px-3 py-2">#Nilai</th>
                        <th class="px-3 py-2">Rata</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($progress as $r)
                        <tr>
                            <td class="px-3 py-2">{{ $r->kelas }}</td>
                            <td class="px-3 py-2">{{ $r->mapel }}</td>
                            <td class="px-3 py-2">{{ $r->jml_nilai }}</td>
                            <td class="px-3 py-2 font-semibold">{{ $r->avg_akhir ?? 0 }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-3 py-4 text-center text-gray-500">Belum ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-2xl border bg-white p-4 mt-6">
        <div class="font-semibold mb-3">Nilai Terbaru</div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left">
                        <th class="px-3 py-2">Siswa</th>
                        <th class="px-3 py-2">Mapel</th>
                        <th class="px-3 py-2">Kelas</th>
                        <th class="px-3 py-2">Akhir</th>
                        <th class="px-3 py-2">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($recent as $n)
                        <tr>
                            <td class="px-3 py-2">{{ $n->siswa->nama }}</td>
                            <td class="px-3 py-2">{{ $n->pengajar->mapel->nama ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $n->pengajar->kelas->nama ?? '-' }}</td>
                            <td class="px-3 py-2 font-semibold">{{ $n->akhir }}</td>
                            <td class="px-3 py-2">{{ $n->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-4 text-center text-gray-500">Belum ada entri</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
