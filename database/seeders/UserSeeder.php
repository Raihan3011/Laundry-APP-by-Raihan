<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Kasir
        User::create([
            'name' => 'Kasir',
            'email' => 'kasir@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        // User
        User::create([
            'name' => 'User',
            'email' => 'user@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}
