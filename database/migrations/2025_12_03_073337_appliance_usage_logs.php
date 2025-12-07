<?php

use GuzzleHttp\Promise\Create;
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
        Schema::create('appliance_usage_logs', function (Blueprint $table) {
            $table->id('usage_ID');
            $table->foreignId('appliance_ID')->nullable()->constrained('appliances')->onDelete('set null')->references('appliance_ID')->on('appliances');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->integer('duration');
            $table->decimal('energy_consumed_wh', 8, 2);
            $table->string('snapshot_appliance_Model');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::drop('appliance_usage_logs');
    }
};
