<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sekolah.com'],
            ['name' => 'Admin', 'password' => Hash::make('Password123!'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'siswa@sekolah.com'],
            ['name' => 'Siswa', 'password' => Hash::make('Password123!'), 'role' => 'siswa']
        );

        // (opsional) user guru juga
        User::updateOrCreate(
            ['email' => 'guru@sekolah.com'],
            ['name' => 'Guru', 'password' => Hash::make('Password123!'), 'role' => 'guru']
        );
    }
}
