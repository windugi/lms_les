<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::firstOrCreate(
            ['email' => 'admin@lms.com'],
            [
                'name' => 'Admin LMS',
                'password' => Hash::make('password'), // atau biarkan hash yang sudah kamu pakai
                'role' => 'admin',
                'nis_nip' => 'ADM001',
                'phone' => '081234567890',
                'is_active' => 1,
            ]
        );
    }
}
