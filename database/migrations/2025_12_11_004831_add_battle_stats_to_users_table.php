<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->integer('battles_won')->default(0);
        $table->integer('battles_lost')->default(0);
        $table->integer('xp')->default(0); // Experience points
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['battles_won', 'battles_lost', 'xp']);
    });
}
};
