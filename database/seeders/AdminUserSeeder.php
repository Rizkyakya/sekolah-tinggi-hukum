<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed akun admin default secara idempotent.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sth-nusantara.ac.id'],
            [
                'name' => 'Admin Portal STH',
                'password' => Hash::make('AdminSth2026!'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
