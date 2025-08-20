<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';
    protected $fillable = ['siswa_id', 'pengajar_id', 'tahun_ajaran_id', 'tugas', 'uts', 'uas', 'akhir'];

    public function siswa()
    {
        return $this->belongsTo(\App\Models\Siswa::class);
    }
    public function pengajar()
    {
        return $this->belongsTo(\App\Models\Pengajar::class);
    }
    public function tahun()
    {
        return $this->belongsTo(\App\Models\TahunAjaran::class, 'tahun_ajaran_id');
    }

    // Helper: hitung nilai akhir default 30% tugas, 30% UTS, 40% UAS
    public static function hitungAkhir(int $tugas, int $uts, int $uas): int
    {
        return (int) round(($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40));
    }

    public static function hitungAkhirDenganBobot(int $mapelId, int $tahunId, int $tugas, int $uts, int $uas): int
    {
        $bobot = \App\Models\BobotNilai::where([
            'mapel_id' => $mapelId,
            'tahun_ajaran_id' => $tahunId,
        ])->first();

        if ($bobot && $bobot->total() === 100) {
            return (int) round(
                $tugas * ($bobot->tugas_pct / 100) +
                    $uts   * ($bobot->uts_pct   / 100) +
                    $uas   * ($bobot->uas_pct   / 100)
            );
        }

        // fallback default 30/30/40
        return self::hitungAkhir($tugas, $uts, $uas);
    }
}
