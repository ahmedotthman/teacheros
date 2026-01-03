<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if an admin user already exists to prevent duplication
        if (! User::where('email', 'admin@newton.com')->exists()) {
            User::create([
                'name' => 'Newton Admin',
                'email' => 'admin@newton.com',
                'password' => Hash::make('password'), // Use a strong password in production!
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
        }
        
        // Create a test Teacher
        if (! User::where('email', 'teacher@newton.com')->exists()) {
            User::create([
                'name' => 'Dr. Ahmed (Teacher)',
                'email' => 'teacher@newton.com',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
        }
    }
}