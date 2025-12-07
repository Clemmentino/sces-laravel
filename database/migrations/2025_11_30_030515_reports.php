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
            $table->foreignId('room_ID')->nullable()->constrained('rooms')->onDelete('set null')->references('room_ID')->on('rooms');
            $table->foreignId('appliance_ID')->nullable()->constrained('appliances')->onDelete('set null')->references('appliance_ID')->on('appliances');
            $table->text('issue_Description');
            $table->foreignId('user_ID')->nullable()->constrained('users')->onDelete('set null')->references('id')->on('users');
            $table->string('status');

            //snapshots
            $table->string('building_Name');
            $table->integer('floor');
            $table->string('room_Name');
            $table->string('appliance_Model');
            $table->string('appliance_Category');
            $table->string('user_Name');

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
