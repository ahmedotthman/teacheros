<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'expires_at' => 'datetime',
        'discount_percentage' => 'integer'
    ];

    public function isValid() {
        if ($this->status !== 'active') return false;
        if ($this->usage_count >= $this->usage_limit) return false;
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        
        return true;
    }
}