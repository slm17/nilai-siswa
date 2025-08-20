<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nilai', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('pengajar_id')->constrained('pengajar')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();

            $table->unsignedTinyInteger('tugas')->default(0); // 0-100
            $table->unsignedTinyInteger('uts')->default(0);   // 0-100
            $table->unsignedTinyInteger('uas')->default(0);   // 0-100
            $table->unsignedTinyInteger('akhir')->default(0); // 0-100 (diset otomatis)

            $table->timestamps();

            // 1 siswa hanya boleh 1 baris per pengajar + tahun ajaran
            $table->unique(['siswa_id', 'pengajar_id', 'tahun_ajaran_id'], 'u_nilai_unique');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};
