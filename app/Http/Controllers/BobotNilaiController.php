<?php

namespace App\Http\Controllers;

use App\Models\BobotNilai;
use Illuminate\Http\Request;

class BobotNilaiController extends Controller
{
    public function index()
    {
        $list = BobotNilai::with('mapel', 'tahun')->latest()->paginate(15);
        return view('admin.bobot.index', compact('list'));
    }

    public function create()
    {
        return view('admin.bobot.create', [
            'mapel' => \App\Models\Mapel::orderBy('nama')->get(),
            'tahun' => \App\Models\TahunAjaran::orderByDesc('aktif')->orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'mapel_id' => 'required|exists:mapel,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'tugas_pct' => 'required|integer|min:0|max:100',
            'uts_pct'   => 'required|integer|min:0|max:100',
            'uas_pct'   => 'required|integer|min:0|max:100',
        ]);

        $this->validateTotal($data);

        BobotNilai::updateOrCreate(
            ['mapel_id' => $data['mapel_id'], 'tahun_ajaran_id' => $data['tahun_ajaran_id']],
            ['tugas_pct' => $data['tugas_pct'], 'uts_pct' => $data['uts_pct'], 'uas_pct' => $data['uas_pct']]
        );

        return redirect()->route('bobot.index')->with('success', 'Bobot disimpan.');
    }

    public function edit(BobotNilai $bobot)
    {
        return view('admin.bobot.edit', [
            'item'  => $bobot,
            'mapel' => \App\Models\Mapel::orderBy('nama')->get(),
            'tahun' => \App\Models\TahunAjaran::orderByDesc('aktif')->orderByDesc('id')->get(),
        ]);
    }

    public function update(Request $request, BobotNilai $bobot)
    {
        $data = $request->validate([
            'mapel_id' => 'required|exists:mapel,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'tugas_pct' => 'required|integer|min:0|max:100',
            'uts_pct'   => 'required|integer|min:0|max:100',
            'uas_pct'   => 'required|integer|min:0|max:100',
        ]);

        $this->validateTotal($data, $bobot->id);

        $bobot->update($data);

        return redirect()->route('bobot.index')->with('success', 'Bobot diperbarui.');
    }

    public function destroy(BobotNilai $bobot)
    {
        $bobot->delete();
        return back()->with('success', 'Bobot dihapus.');
    }

    private function validateTotal(array $data, $ignoreId = null): void
    {
        $total = (int)$data['tugas_pct'] + (int)$data['uts_pct'] + (int)$data['uas_pct'];
        if ($total !== 100) {
            abort(422, 'Jumlah persentase harus 100%.');
        }
        // cegah duplikat mapel+tahun di store/update manual:
        $exists = BobotNilai::where('mapel_id', $data['mapel_id'])
            ->where('tahun_ajaran_id', $data['tahun_ajaran_id'])
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists();
        if ($exists) {
            abort(422, 'Bobot untuk Mapel & Tahun Ajaran ini sudah ada.');
        }
    }
}
