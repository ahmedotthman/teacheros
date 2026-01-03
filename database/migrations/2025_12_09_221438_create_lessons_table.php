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
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chapter_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            // Types: video, pdf, quiz, assignment
            $table->enum('type', ['video', 'pdf', 'quiz', 'assignment']);
            
            // Video Specifics
            $table->string('provider')->nullable(); // youtube, bunny, vimeo
            $table->string('video_id')->nullable(); 
            $table->unsignedSmallInteger('duration_minutes')->nullable();
            
            // File Specifics
            $table->string('attachment_url')->nullable(); 
            
            $table->boolean('is_free')->default(false); // For course preview
            $table->unsignedSmallInteger('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};