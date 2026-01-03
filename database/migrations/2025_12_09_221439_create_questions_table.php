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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->nullable()->constrained()->onDelete('set null'); // Null = global bank
            $table->text('question_text');
            // Types: mcq, truefalse, short, essay, match, dd_image, numerical, stack
            $table->enum('type', ['mcq', 'truefalse', 'short', 'essay', 'match', 'dd_image', 'numerical', 'stack']);
            $table->json('options')->nullable(); // JSON structure for choices, matching pairs, etc.
            $table->unsignedSmallInteger('default_mark')->default(1);
            $table->text('feedback')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};