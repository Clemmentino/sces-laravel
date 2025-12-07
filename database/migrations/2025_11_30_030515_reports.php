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
        Schema::create('reports', function (Blueprint $table) {
            $table->id('reportID');
            $table->string('issue_Title');
            $table->text('issue_Description');
            $table->foreignId('appliance_ID')->references('appliance_ID')->on('appliances');
            $table->string('category');
            $table->foreignId('building_ID')->references('building_ID')->on('buildings');
            $table->foreignId('room_ID')->references('room_ID')->on('rooms');
            $table->foreignId('user_ID')->references('id')->on('users');
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
