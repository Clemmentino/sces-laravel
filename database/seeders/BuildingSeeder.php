<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuildingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('buildings')->insert([
            'building_ID' => 1,
            'building_Name' => 'Academic Building',
            'total_Floors'=>'4',
            'total_Rooms'=>'25',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
