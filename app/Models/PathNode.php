<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PathNode extends Model
{
    protected $guarded = ['id'];

    // Get the parent course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Get the actual content (Lesson or Exam)
    public function nodeable()
    {
        return $this->morphTo();
    }
}