<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\ExamAttempt;

class Lesson extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'is_free' => 'boolean',
        'required_to_pass' => 'boolean',
    ];

    public function chapter() {
        return $this->belongsTo(Chapter::class);
    }
    
    public function exam() {
        return $this->belongsTo(Exam::class);
    }

    public function getIconAttribute() {
        return match($this->type) {
            'video' => 'fa-play-circle',
            'pdf' => 'fa-file-pdf',
            'quiz' => 'fa-clipboard-question',
            'assignment' => 'fa-file-pen',
            'exam' => 'fa-trophy',
            default => 'fa-file'
        };
    }

    /**
     * Check if this lesson is completed/passed by the user.
     */
    public function isCompletedByUser($userId = null) {
        $userId = $userId ?? Auth::id();

        if (!$userId) {
            return false;
        }

        // 1. If it's an exam, check the exam attempts table
        if ($this->type === 'exam' && $this->exam_id) {
            return ExamAttempt::where('exam_id', $this->exam_id)
                ->where('user_id', $userId)
                ->where('status', 'passed')
                ->exists();
        }

        // 2. For videos/PDFs, check the pivot table existence
        // FIX: Removed ->where('completed', true) because that column doesn't exist.
        // The existence of the row implies completion.
        return DB::table('lesson_user')
            ->where('user_id', $userId)
            ->where('lesson_id', $this->id)
            ->exists();
    }
}