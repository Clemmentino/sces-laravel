<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('energy_consumption', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->integer('hour'); // 0-23 (24-hour format)
            $table->decimal('kwh', 8, 2); // Energy consumed in kWh
            $table->timestamps();

            $table->unique(['date', 'hour']); // One record per hour per day
        });
    }

    public function down()
    {
        Schema::dropIfExists('energy_consumption');
    }
};
