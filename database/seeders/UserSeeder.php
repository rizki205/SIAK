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
        User::create([
            'name' => 'Admin BUMDes',
            'email' => 'admin@bumdes.com',
            'password' => Hash::make('password123'), // Ganti dengan password yang aman
            'role' => 'admin',
        ]);

        // Perangkat BUMDes
        User::create([
            'name' => 'Perangkat BUMDes',
            'email' => 'perangkat@bumdes.com',
            'password' => Hash::make('password123'),
            'role' => 'perangkat',
        ]);
    }
}
