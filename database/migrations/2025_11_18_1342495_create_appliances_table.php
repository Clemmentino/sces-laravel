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
                  ->on('rooms')->constrained('rooms')->cascadeOnDelete();
            $table->string('model');
            $table->string('category');
            $table->decimal('rated_watt', 8, 2);
            $table->enum('status', ['OFF', 'ON','Maintenance','Offline']);
            $table->timestamp('last_turned_on_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appliances');
    }
};
