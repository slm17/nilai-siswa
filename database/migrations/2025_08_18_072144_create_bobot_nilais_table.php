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
        Schema::create('bobot_nilai', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->foreignId('mapel_id')->constrained('mapel')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->unsignedTinyInteger('tugas_pct'); // 0-100
            $table->unsignedTinyInteger('uts_pct');   // 0-100
            $table->unsignedTinyInteger('uas_pct');   // 0-100
            $table->timestamps();

            $table->unique(['mapel_id', 'tahun_ajaran_id'], 'u_bobot_mapel_tahun');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bobot_nilais');
    }
};
