<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Kelas::insert([
            ['nama' => 'X IPA 1', 'tingkat' => 'X',  'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'XI IPA 2', 'tingkat' => 'XI', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'XII IPS 1', 'tingkat' => 'XII', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
