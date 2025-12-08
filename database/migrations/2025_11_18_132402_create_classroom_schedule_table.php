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
        Schema::create('room_schedules', function (Blueprint $table) {
            $table->id('schedule_ID');
            $table->foreignId('room_ID')->references('room_ID')->on('rooms')->constrained('rooms')->cascadeOnDelete();
            $table->string('course_Code');
            $table->string('instructor_Name');
            $table->json('days_of_week');
            $table->time('start_time');
            $table->time('end_time');
            $table->date('semester_start')->nullable(); // e.g., 2025-08-01
            $table->date('semester_end')->nullable();   // e.g., 2025-12-21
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
