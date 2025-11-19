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
        Schema::create('classroom_schedule', function (Blueprint $table) {
            $table->id('schedule_ID');
            $table->foreignId('classroom_ID')->references('classroom_ID')->on('classrooms');
            $table->string('course_Code');
            $table->string('instructor_Name');
            $table->enum('day_of_week',['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']);
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classroom_schedule');
    }
};
