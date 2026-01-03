<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
        'last_activity_date' => 'date',
    ];

    // --- Roles & Permissions Helpers ---

    public function isAdmin() {
        return $this->role === 'admin';
    }

    public function isStudent() {
        return $this->role === 'student';
    }

    public function isTeacher() {
        return $this->role === 'teacher';
    }
    
    // --- Relationships ---

    // NEW: The stage this student belongs to
    public function stage() {
        return $this->belongsTo(Stage::class);
    }

    // NEW: The stages this teacher has created
    public function createdStages() {
        return $this->hasMany(Stage::class, 'teacher_id');
    }

    // --- Relationships ---

    // 1. Courses a Student is enrolled in
    public function enrolledCourses() {
        return $this->belongsToMany(Course::class, 'enrollments')
                    ->withPivot('progress', 'completed_at', 'id')
                    ->withTimestamps();
    }

    // 2. Courses a Teacher has created
    // (You already have the teacher_id in the courses table, so this works natively)
    public function taughtCourses() {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    // 3. Exams belonging to a Teacher
    // This connects Teacher -> Courses -> Exams automatically without needing 'teacher_id' on exams
    public function teacherExams() {
        return $this->hasManyThrough(Exam::class, Course::class, 'teacher_id', 'course_id');
    }

    // 4. Students following this Teacher
    public function followers() {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id')
                    ->withTimestamps();
    }

    // 5. Teachers this Student is following
    public function following() {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id')
                    ->withTimestamps();
    }

    public function transactions() {
        return $this->hasMany(Transaction::class);
    }

    public function examAttempts() {
        return $this->hasMany(ExamAttempt::class);
    }

    public function activityLogs() {
        return $this->hasMany(ActivityLog::class);
    }

    // --- Gamification Logic ---

    public function awardTrophies(int $amount) {
        $this->increment('trophies', $amount);
    }

    public function checkDailyStreak() {
        $today = Carbon::today();
        $lastActivity = $this->last_activity_date ? Carbon::parse($this->last_activity_date) : null;

        if (!$lastActivity) {
            // First time activity
            $this->update([
                'streak' => 1,
                'last_activity_date' => $today
            ]);
        } elseif ($lastActivity->diffInDays($today) == 1) {
            // Consecutive day
            $this->increment('streak');
            $this->update(['last_activity_date' => $today]);
        } elseif ($lastActivity->diffInDays($today) > 1) {
            // Missed a day, reset
            $this->update([
                'streak' => 1,
                'last_activity_date' => $today
            ]);
        }
        // If diff is 0 (same day), do nothing
    }
}