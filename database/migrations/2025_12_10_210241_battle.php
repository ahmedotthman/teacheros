<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tracks the match state and players
        Schema::create('battles', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique(); // Easier sharing/joining
            $table->foreignId('player1_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('player2_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('player1_char')->nullable(); // Physicist, Entropy, etc.
            $table->string('player2_char')->nullable();
            
            // Game State
            $table->enum('status', ['waiting', 'started', 'finished'])->default('waiting');
            $table->foreignId('winner_id')->nullable()->constrained('users');
            $table->unsignedSmallInteger('turn')->default(1);
            $table->json('game_state')->nullable(); // HP, Buffs, Inventory, Question Index
            
            $table->timestamps();
        });

        // 2. Questions used in this specific battle
        Schema::create('battle_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('battle_id')->constrained()->onDelete('cascade');
            $table->foreignId('question_id')->constrained()->onDelete('cascade');
            $table->unsignedSmallInteger('round_number');
            $table->unique(['battle_id', 'round_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('battle_questions');
        Schema::dropIfExists('battles');
    }
};