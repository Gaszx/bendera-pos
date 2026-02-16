<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Admin
        User::create([
            'name' => 'Juragan Bendera',
            'email' => 'admin@toko.com',
            'password' => Hash::make('password123'), // Password admin
            'role' => 'admin',
        ]);
    }
}