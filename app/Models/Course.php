<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Auto-generate slug on save if empty
    protected static function boot() {
        parent::boot();
        static::creating(function ($course) {
            if (empty($course->slug)) {
                $course->slug = Str::slug($course->title) . '-' . uniqid();
            }
        });
    }

    // --- Relationships ---

    public function teacher() {
        return $this->belongsTo(User::class, 'teacher_id');
    }
    
    // NEW: Course belongs to a stage
    public function stage() {
        return $this->belongsTo(Stage::class);
    }

    public function chapters() {
        return $this->hasMany(Chapter::class)->orderBy('order');
    }

    // Direct access to lessons through chapters (Advanced Relationship)
    public function lessons() {
        return $this->hasManyThrough(Lesson::class, Chapter::class);
    }

    public function exams() {
        return $this->hasMany(Exam::class);
    }

    public function students() {
        return $this->belongsToMany(User::class, 'enrollments');
    }

    /**
     * The missing relationship for the Path Builder.
     */
    public function pathNodes()
    {
        return $this->hasMany(PathNode::class)->orderBy('order_sequence');
    }

    // --- Logic Helpers ---

    public function isPublished() {
        return $this->status === 'published';
    }

    public function getTotalDurationAttribute() {
        // Sum duration of all lessons
        return $this->lessons->sum('duration_minutes');
    }
}