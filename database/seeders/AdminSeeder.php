<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@tanganpeduli.com',
            ],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Admin12345'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}