<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::firstOrCreate([
            'name' => 'Admin LMS',
            'email' => 'admin@lms.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'nis_nip' => 'ADM001',
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        // Tutor
        User::firstOrCreate([
            'name' => 'Budi Tutor',
            'email' => 'tutor@lms.com',
            'password' => Hash::make('password'),
            'role' => 'tutor',
            'nis_nip' => 'TTR001',
            'phone' => '081234567891',
            'is_active' => true,
        ]);

        // Siswa
        User::firstOrCreate([
            'name' => 'Ani Siswa',
            'email' => 'siswa@lms.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'nis_nip' => 'NIS001',
            'phone' => '081234567892',
            'is_active' => true,
        ]);
    }
}