<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BobotNilai extends Model
{
    protected $table = 'bobot_nilai';
    protected $fillable = ['mapel_id', 'tahun_ajaran_id', 'tugas_pct', 'uts_pct', 'uas_pct'];

    public function mapel()
    {
        return $this->belongsTo(\App\Models\Mapel::class);
    }
    public function tahun()
    {
        return $this->belongsTo(\App\Models\TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function total(): int
    {
        return (int)$this->tugas_pct + (int)$this->uts_pct + (int)$this->uas_pct;
    }
}
