<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('lessons', function (Blueprint $table) {
        $table->foreignId('exam_id')->nullable()->constrained('exams')->nullOnDelete();
        // If true, the student cannot access subsequent lessons until this exam is passed
        $table->boolean('required_to_pass')->default(false); 
    });
}

public function down()
{
    Schema::table('lessons', function (Blueprint $table) {
        $table->dropForeign(['exam_id']);
        $table->dropColumn(['exam_id', 'required_to_pass']);
    });
}
};
