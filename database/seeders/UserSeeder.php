<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'owner@kedai.id'], [
            'name' => 'Rahmad Halu',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        User::updateOrCreate(['email' => 'cello@kedai.id'], [
            'name' => 'Marselox Hihu',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
        ]);

        User::updateOrCreate(['email' => 'okil@kedai.id'], [
            'name' => 'Monang Okil',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
        ]);
    }
}
