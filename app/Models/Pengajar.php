<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajar extends Model
{
    protected $table = 'pengajar';
    protected $fillable = ['guru_id', 'mapel_id', 'kelas_id', 'tahun_ajaran_id'];

    public function guru()
    {
        return $this->belongsTo(\App\Models\Guru::class);
    }
    public function mapel()
    {
        return $this->belongsTo(\App\Models\Mapel::class);
    }
    public function kelas()
    {
        return $this->belongsTo(\App\Models\Kelas::class);
    }
    public function tahun()
    {
        return $this->belongsTo(\App\Models\TahunAjaran::class, 'tahun_ajaran_id');
    }
}
