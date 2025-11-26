<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // User Akbar
        User::create([
            'name' => 'akbar',
            'password' => Hash::make('235610019'),
            'role' => 'karyawan',
        ]);

        // User Admin (tetap ada)
        User::create([
            'name' => 'Admin Laundry',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }
}