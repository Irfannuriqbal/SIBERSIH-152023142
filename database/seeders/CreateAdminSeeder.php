<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::updateOrCreate(
            ['email' => 'admin@sibersih.local'],
            [
                'name' => 'Admin SIBERSIH',
                'email' => 'admin@sibersih.local',
                'email_verified_at' => now(),
                'password' => Hash::make('admin123456'),
                'role' => 'admin',
            ]
        );

        // Create Test User 1
        User::updateOrCreate(
            ['email' => 'user1@sibersih.local'],
            [
                'name' => 'User Test 1',
                'email' => 'user1@sibersih.local',
                'email_verified_at' => now(),
                'password' => Hash::make('user123456'),
                'role' => 'user',
            ]
        );

        // Create Test User 2
        User::updateOrCreate(
            ['email' => 'user2@sibersih.local'],
            [
                'name' => 'User Test 2',
                'email' => 'user2@sibersih.local',
                'email_verified_at' => now(),
                'password' => Hash::make('user123456'),
                'role' => 'user',
            ]
        );

        $this->command->info('Admin & test users created successfully!');
    }
}
