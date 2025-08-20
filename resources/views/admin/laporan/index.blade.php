<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Laporan</h2>
    </x-slot>

    <div class="grid gap-4 md:grid-cols-2">
        <a href="{{ route('laporan.kelas') }}" class="rounded-2xl border bg-white p-5 hover:bg-gray-50">
            <div class="text-sm text-gray-500">Rekap</div>
            <div class="mt-1 text-lg font-semibold">Per Kelas</div>
            <p class="mt-1 text-gray-500 text-sm">Rata-rata nilai per kelas untuk tahun ajaran tertentu.</p>
        </a>

        <a href="{{ route('laporan.mapel') }}" class="rounded-2xl border bg-white p-5 hover:bg-gray-50">
            <div class="text-sm text-gray-500">Rekap</div>
            <div class="mt-1 text-lg font-semibold">Per Mapel</div>
            <p class="mt-1 text-gray-500 text-sm">Rata-rata nilai per mata pelajaran untuk tahun ajaran tertentu.</p>
        </a>
    </div>
</x-app-layout>
