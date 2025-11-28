<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassroomSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('rooms')->insert([
            'room_ID' => 1,
            'building_ID' => 1,
            'room_Name' =>'AB 1-1',
            'room_Num' => 1,
            'floor' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
