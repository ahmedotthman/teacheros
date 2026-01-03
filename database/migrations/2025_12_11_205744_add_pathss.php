<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('path_nodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            
            // Polymorphic relation to link either a Lesson or an Exam
            $table->unsignedBigInteger('nodeable_id');
            $table->string('nodeable_type'); // App\Models\Lesson or App\Models\Exam

            $table->integer('order_sequence')->default(0);
            $table->json('coordinates')->nullable(); // For custom x/y if needed
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('path_nodes');
    }
};