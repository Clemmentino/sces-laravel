<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassroomSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('classrooms')->insert([
            'classroom_ID' => 1,
            'building_ID' => 1,
            'floor' => 1,
            'room_Num' => 101,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
