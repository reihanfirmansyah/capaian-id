<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin penerima notifikasi "pengguna baru" di production
        User::updateOrCreate(
            ['email' => 'reihanfirmansyah18@gmail.com'],
            [
                'name'              => 'Reihan Firmansyah',
                'password'          => 'password123',
                'level'             => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}