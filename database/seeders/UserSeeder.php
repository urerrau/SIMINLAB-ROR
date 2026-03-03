<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // ✅ PERBAIKI DI SINI

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
        ['email' => 'admin@smkn2-mjk.sch.id'],
        [
            'name' => 'Admin SIMINLAB',
            'password' => Hash::make('admin'),
            'role' => 'Admin',
        ]
    );

    User::updateOrCreate(
        ['email' => 'siswa@smkn2-mjk.sch.id'],
        [
            'name' => 'Siswa Contoh',
            'password' => Hash::make('siswa'),
            'role' => 'Siswa',
        ]
    );
    }
}
