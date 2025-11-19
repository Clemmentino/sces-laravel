<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('appliances', function (Blueprint $table) {
            $table->id('appliance_ID');
            $table->foreignId('classroom_ID')->references('classroom_ID')->on('classrooms');
            $table->string('appliance');
            $table->decimal('kwh_per_unit', 8, 2); // Power per appliance
            $table->integer('quantity'); // Total count
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('appliances');
    }
};
