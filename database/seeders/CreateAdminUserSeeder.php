<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder untuk membuat akun admin default
 * 
 * PENJELASAN:
 * Seeder adalah cara untuk mengisi database dengan data dummy/default
 * 
 * CARA PAKAI:
 * php artisan db:seed --class=CreateAdminUserSeeder
 * 
 * Setelah dijalankan, akan membuat akun:
 * - Email: admin@sibersih.local
 * - Password: password
 */
class CreateAdminUserSeeder extends Seeder
{
    /**
     * Jalankan seeder
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sibersih.local',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),  // Password: password
            'role' => 'admin',  // Set role jadi admin
        ]);

        // Optional: Buat juga 1 akun user biasa untuk testing
        User::create([
            'name' => 'Test User',
            'email' => 'user@sibersih.local',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}
