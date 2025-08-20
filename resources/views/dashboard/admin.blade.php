<x-app-layout>
    {{-- Header --}}
    <x-slot name="header">
        <h2 class="text-2xl font-bold tracking-tight text-gray-800">
            Dashboard Admin
        </h2>
    </x-slot>

    {{-- Tahun Ajaran --}}
    <div class="mb-6 text-sm bg-gray-50 px-4 py-2 rounded-lg border">
        <span class="text-gray-600">Tahun Ajaran:</span>
        <span class="font-semibold text-gray-900">{{ $tahun->label ?? '-' }}</span>
    </div>

    {{-- Stats Cards --}}
    <div class="grid md:grid-cols-5 gap-4">
        @foreach ([['label' => 'Siswa', 'val' => $stat['siswa']], ['label' => 'Guru', 'val' => $stat['guru']], ['label' => 'Kelas', 'val' => $stat['kelas']], ['label' => 'Mapel', 'val' => $stat['mapel']], ['label' => 'Entri Nilai', 'val' => $stat['nilai']]] as $s)
            <div class="rounded-xl border-2 hover:border-indigo-400 transition-colors bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-500">{{ $s['label'] }}</div>
                    <span
                        class="inline-flex items-center rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-medium text-indigo-600">
                        Aktif
                    </span>
                </div>
                <div class="text-3xl font-bold text-indigo-600 mt-2">{{ $s['val'] }}</div>
            </div>
        @endforeach
    </div>

    {{-- Top 5 siswa & Rata per kelas --}}
    <div class="grid md:grid-cols-2 gap-6 mt-6">
        {{-- Top 5 siswa --}}
        <div class="rounded-xl border-2 hover:border-indigo-400 transition-colors bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between border-b pb-3 mb-4">
                <h3 class="font-semibold text-lg">🎓 Top 5 Rata-Rata Siswa ({{ $tahun->label ?? '—' }})</h3>
                <a href="{{ route('laporan.kelas') }}" class="text-sm text-indigo-600 hover:underline">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-left text-gray-600">
                            <th class="px-3 py-2">#</th>
                            <th class="px-3 py-2">Nama</th>
                            <th class="px-3 py-2">Rata</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($topAvg as $i=>$r)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2">{{ $i + 1 }}</td>
                                <td class="px-3 py-2">{{ $r->nama }}</td>
                                <td class="px-3 py-2 font-semibold text-indigo-600">{{ $r->avg_akhir }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-3 py-4 text-center text-gray-500">Belum ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Rata per kelas --}}
        <div class="rounded-xl border-2 hover:border-indigo-400 transition-colors bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between border-b pb-3 mb-4">
                <h3 class="font-semibold text-lg">🏫 Rata-Rata per Kelas ({{ $tahun->label ?? '—' }})</h3>
                <a href="{{ route('laporan.kelas') }}" class="text-sm text-indigo-600 hover:underline">Detail</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-left text-gray-600">
                            <th class="px-3 py-2">Kelas</th>
                            <th class="px-3 py-2">Rata</th>
                            <th class="px-3 py-2">#Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($avgKelas as $r)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2">{{ $r->kelas }}</td>
                                <td class="px-3 py-2 font-semibold text-indigo-600">{{ $r->avg_akhir }}</td>
                                <td class="px-3 py-2">{{ $r->jml }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-3 py-4 text-center text-gray-500">Belum ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Nilai terbaru --}}
    <div class="rounded-xl border-2 hover:border-indigo-400 transition-colors bg-white p-5 shadow-sm mt-6">
        <div class="flex items-center justify-between border-b pb-3 mb-4">
            <h3 class="font-semibold text-lg">📝 Nilai Terbaru</h3>
            <a href="{{ route('nilai.index') }}" class="text-sm text-indigo-600 hover:underline">Kelola</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-gray-100 text-left text-gray-600">
                        <th class="px-3 py-2">Siswa</th>
                        <th class="px-3 py-2">Mapel</th>
                        <th class="px-3 py-2">Akhir</th>
                        <th class="px-3 py-2">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($recent as $n)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2">{{ $n->siswa->nama }}</td>
                            <td class="px-3 py-2">{{ $n->pengajar->mapel->nama ?? '-' }}</td>
                            <td class="px-3 py-2 font-semibold text-indigo-600">{{ $n->akhir }}</td>
                            <td class="px-3 py-2">{{ $n->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-3 py-4 text-center text-gray-500">Belum ada entri</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
