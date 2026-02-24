<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Demo Admin',
            'email' => 'admin@laranext.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Demo User',
            'email' => 'user@laranext.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }
}