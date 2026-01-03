<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Battle extends Model
{
    use HasFactory;
    
    protected $guarded = ['id'];

    protected $casts = [
        'game_state' => 'array',
    ];

    public function player1() {
        return $this->belongsTo(User::class, 'player1_id');
    }

    public function player2() {
        return $this->belongsTo(User::class, 'player2_id');
    }
    
    public function winner() {
        return $this->belongsTo(User::class, 'winner_id');
    }
    
    public function questions() {
        return $this->belongsToMany(Question::class, 'battle_questions', 'battle_id', 'question_id')
                    ->withPivot('round_number')
                    ->orderByPivot('round_number');
    }
}