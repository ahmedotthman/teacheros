<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class, // Crucial: Creates your login user
            // You would add your other data seeders (Courses, Transactions, etc.) here
        ]);
    }
}