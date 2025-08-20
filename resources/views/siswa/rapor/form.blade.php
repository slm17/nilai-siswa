<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Rapor Saya</h2>
    </x-slot>

    <div class="max-w-xl space-y-4">
        <div class="rounded-xl border bg-white p-4">
            <div class="text-sm text-gray-600">Siswa</div>
            <div class="font-semibold">{{ $saya->nama }} ({{ $saya->kelas->nama }})</div>
        </div>

        <form method="GET" action="{{ route('rapor.self.show') }}" class="space-y-4">
            <div>
                <label class="block text-sm mb-1">Tahun Ajaran</label>
                <select name="tahun_ajaran_id" class="w-full rounded-xl border px-3 py-2">
                    @foreach ($tahun as $t)
                        <option value="{{ $t->id }}">{{ $t->label }} @if ($t->aktif)
                                (Aktif)
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2">Lihat Rapor</button>
                {{-- tombol PDF muncul nanti di halaman show --}}
            </div>
        </form>
    </div>
</x-app-layout>
