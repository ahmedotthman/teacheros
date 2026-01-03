<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Who performed the action?
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Optional: What was the action performed on? (Course, Exam, etc.)
    public function subject() {
        return $this->morphTo();
    }
}