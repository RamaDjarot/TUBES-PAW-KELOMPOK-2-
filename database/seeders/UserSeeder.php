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
            'name' => 'Sari Wulandari',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        User::updateOrCreate(['email' => 'dina@kedai.id'], [
            'name' => 'Dina Pratiwi',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
        ]);

        User::updateOrCreate(['email' => 'raka@kedai.id'], [
            'name' => 'Raka Pratama',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
        ]);
    }
}
