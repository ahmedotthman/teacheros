<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage; // Added missing import

class Question extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // CRITICAL: Cast the structured answers/options JSON to an array
    protected $casts = [
        'options' => 'array', 
    ];
    
    protected $fillable = [
        'question_text',
        'type',
        'default_mark',
        'question_image_path', // Added for file path storage
        'explanation',         // Added for detailed feedback
        'options',
        'course_id',
    ];

    // FIX: Added missing relationship
    public function course() {
        return $this->belongsTo(Course::class);
    }

    public function exams() {
        return $this->belongsToMany(Exam::class, 'exam_question');
    }

    /**
     * Check if the question type requires manual grading.
     */
    public function needsManualGrading()
    {
        return in_array($this->type, ['essay', 'short']);
    }
    
    // Helper to get the full URL of the question image
    public function getImageUrlAttribute()
    {
        return $this->question_image_path ? Storage::url($this->question_image_path) : null;
    }
}