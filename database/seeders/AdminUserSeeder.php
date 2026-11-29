<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@stockwise.com'],
            [
                'name' => 'StockWise Administrator',
                'password' => Hash::make('Admin12345'),
                'role' => 'admin',
            ]
        );
    }
}