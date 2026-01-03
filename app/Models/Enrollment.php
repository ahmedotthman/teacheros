<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Enrollment extends Pivot
{
    // Define the table name explicitly if strictly following pivot naming conventions isn't desired
    protected $table = 'enrollments'; 

    protected $casts = [
        'progress' => 'float',
        'completed_at' => 'datetime',
        'enrolled_at' => 'datetime'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function course() {
        return $this->belongsTo(Course::class);
    }
}