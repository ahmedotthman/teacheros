<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // CRITICAL: Cast the Moodle settings JSON to an array automatically
    protected $casts = [
        'settings' => 'array',
        'pass_percentage' => 'integer',
        'duration_minutes' => 'integer'
    ];

    public function course() {
        return $this->belongsTo(Course::class);
    }

    public function questions() {
        return $this->belongsToMany(Question::class, 'exam_question')
                    ->withPivot('order', 'mark')
                    ->orderByPivot('order');
    }

    public function attempts() {
        return $this->hasMany(ExamAttempt::class);
    }

    /**
     * Helper to safely retrieve nested settings (e.g. $exam->getSetting('security.password'))
     */
    public function getSetting($dotNotationKey, $default = null) {
        return data_get($this->settings, $dotNotationKey, $default);
    }
}