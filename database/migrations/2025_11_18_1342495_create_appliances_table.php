<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appliances', function (Blueprint $table) {
            $table->id('appliance_ID');
            $table->foreignId('room_ID')
                  ->references('room_ID')
                  ->on('rooms');
            $table->string('appliance');
            $table->string('category');  // ADDED - No separate table needed
            $table->decimal('kwh_per_unit', 8, 2);
            $table->integer('quantity');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appliances');
    }
};
