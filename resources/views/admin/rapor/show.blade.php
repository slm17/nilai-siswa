<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Rapor Siswa</h2>
    </x-slot>

    @php
        $isSelf = ($isSelf ?? false) || (($self ?? false) || (auth()->user()->role ?? null) === 'siswa');
    @endphp

    <div class="mb-4 flex gap-2 print:hidden">
        <a href="{{ $isSelf ? route('rapor.self.form') : route('rapor.form') }}"
            class="rounded-xl border px-4 py-2">Kembali</a>

        <button onclick="window.print()" class="rounded-xl bg-gray-900 text-white px-4 py-2">
            Print
        </button>

        @if ($isSelf)
            <a href="{{ route('rapor.self.pdf', ['tahun_ajaran_id' => $tahun->id]) }}"
                class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2">
                Export PDF
            </a>
        @else
            <a href="{{ route('rapor.pdf', ['siswa_id' => $siswa->id, 'tahun_ajaran_id' => $tahun->id]) }}"
                class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2">
                Export PDF
            </a>
        @endif
    </div>

    <div class="mx-auto max-w-3xl bg-white rounded-2xl border p-6 print:border-0">
        {{-- Kop Sekolah --}}
        <div class="text-center mb-6">
            <div class="mx-auto mb-2">
                <img src="{{ asset('images/joly-roger.png') }}" alt="Logo"
                    class="inline-block h-16 w-16 object-contain">
            </div>
            <div class="text-2xl font-bold">{{ config('app.school_name') }}</div>
            <div class="text-sm text-gray-600">{{ config('app.school_address') }}</div>
            <div class="mt-2 text-lg font-semibold">LAPORAN HASIL BELAJAR</div>
            <div class="text-sm">{{ $tahun->label }}</div>
        </div>

        {{-- Identitas Siswa --}}
        <div class="grid grid-cols-2 gap-2 mb-4">
            <div><span class="text-gray-500">Nama</span> : <span class="font-semibold">{{ $siswa->nama }}</span></div>
            <div><span class="text-gray-500">Kelas</span> : <span class="font-semibold">{{ $siswa->kelas->nama }}</span>
            </div>
            <div><span class="text-gray-500">NIS</span> : <span class="font-semibold">{{ $siswa->nis }}</span></div>
            <div><span class="text-gray-500">Tahun</span> : <span class="font-semibold">{{ $tahun->label }}</span>
            </div>
        </div>

        {{-- Tabel Nilai --}}
        <div class="overflow-x-auto rounded-xl border">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr class="text-left">
                        <th class="px-4 py-2">No</th>
                        <th class="px-4 py-2">Mata Pelajaran</th>
                        <th class="px-4 py-2">Guru</th>
                        <th class="px-4 py-2 text-center">Tugas</th>
                        <th class="px-4 py-2 text-center">UTS</th>
                        <th class="px-4 py-2 text-center">UAS</th>
                        <th class="px-4 py-2 text-center">Akhir</th>
                        <th class="px-4 py-2 text-center">Predikat</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @php
                        $pred = fn($n) => $n >= 90 ? 'A' : ($n >= 80 ? 'B' : ($n >= 70 ? 'C' : 'D'));
                    @endphp
                    @forelse($nilai as $i => $n)
                        <tr>
                            <td class="px-4 py-2">{{ $i + 1 }}</td>
                            <td class="px-4 py-2">{{ $n->pengajar->mapel->nama }}</td>
                            <td class="px-4 py-2">{{ $n->pengajar->guru->nama }}</td>
                            <td class="px-4 py-2 text-center">{{ $n->tugas }}</td>
                            <td class="px-4 py-2 text-center">{{ $n->uts }}</td>
                            <td class="px-4 py-2 text-center">{{ $n->uas }}</td>
                            <td class="px-4 py-2 text-center font-semibold">{{ $n->akhir }}</td>
                            <td class="px-4 py-2 text-center font-semibold">{{ $pred($n->akhir) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada nilai</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Rekap & Tanda Tangan --}}
        <div class="grid grid-cols-3 gap-4 mt-6">
            <div class="col-span-1 rounded-xl border p-4">
                <div class="text-sm text-gray-500">Rata-Rata</div>
                <div class="text-2xl font-semibold">{{ $avgAkhir }}</div>
            </div>
            <div class="col-span-1 rounded-xl border p-4">
                <div class="text-sm text-gray-500">Predikat</div>
                <div class="text-2xl font-semibold">
                    {{ $avgAkhir >= 90 ? 'A' : ($avgAkhir >= 80 ? 'B' : ($avgAkhir >= 70 ? 'C' : 'D')) }}
                </div>
            </div>
            <div class="col-span-1 rounded-xl border p-4">
                <div class="text-sm text-gray-500">Peringkat Kelas</div>
                <div class="text-2xl font-semibold">
                    {{ $rank ? $rank . ' / ' . $jumlahSiswaKelas : '-' }}
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6 mt-10">
            <div class="text-center">
                <div class="mb-16">Wali Kelas</div>
                <div class="font-semibold">____________________</div>
            </div>
            <div class="text-center">
                <div class="mb-16">Orang Tua/Wali</div>
                <div class="font-semibold">____________________</div>
            </div>
        </div>
    </div>

    {{-- Style khusus print --}}
    <style>
        @media print {
            .print\:hidden {
                display: none !important;
            }

            body {
                background: white !important;
            }

            header,
            nav {
                display: none !important;
            }

            main {
                padding: 0 !important;
            }
        }
    </style>
</x-app-layout>
