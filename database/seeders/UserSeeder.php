<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'email' => 'admin@kasirkita.com',
            'password' => Hash::make('admin123'),
            'role' => 'Admin'
        ]);

        User::create([
            'username' => 'kasir1',
            'email' => 'kasir1@kasirkita.com',
            'password' => Hash::make('kasir123'),
            'role' => 'Kasir'
        ]);

        User::create([
            'username' => 'kasir2',
            'email' => 'kasir2@kasirkita.com',
            'password' => Hash::make('kasir123'),
            'role' => 'Kasir'
        ]);
    }
}
