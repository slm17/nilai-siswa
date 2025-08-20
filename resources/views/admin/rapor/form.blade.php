<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Cetak Rapor</h2>
    </x-slot>

    <div class="max-w-2xl space-y-4">
        <form method="GET" action="{{ route('rapor.show') }}" class="grid gap-4 md:grid-cols-2">
            <div class="md:col-span-2">
                <label class="block text-sm mb-1">Siswa</label>
                <select name="siswa_id" class="w-full rounded-xl border px-3 py-2">
                    @foreach ($siswa as $s)
                        <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->kelas->nama }})</option>
                    @endforeach
                </select>
            </div>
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
            <div class="md:col-span-2 flex gap-2">
                <button class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2">Lihat Rapor</button>
            </div>
        </form>
    </div>
</x-app-layout>
