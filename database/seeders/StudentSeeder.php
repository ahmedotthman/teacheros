<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create a Primary Student Account for Testing
        $student = User::firstOrCreate(
            ['email' => 'student2@newton.com'],
            [
                'name' => 'Mohamed Student',
                'password' => Hash::make('password'),
                'role' => 'student',
                'is_active' => true,
                'wallet_balance' => 1000.00, // Give him 1000 EGP to test buying courses
                'phone' => '01099887766',
                'email_verified_at' => now(),
            ]
        );

        // 2. Enroll him in the first available course (so the dashboard isn't empty)
        $firstCourse = Course::first();

        if ($firstCourse) {
            if (!$student->enrolledCourses()->where('course_id', $firstCourse->id)->exists()) {
                $student->enrolledCourses()->attach($firstCourse->id, [
                    'enrolled_at' => now(),
                    'progress' => 10, // Simulate 10% progress
                ]);
            }
        }
    }
}