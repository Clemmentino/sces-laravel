<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassroomSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('rooms')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $rooms = [];
        $roomID = 1;

        for ($floor = 1; $floor <= 4; $floor++) {
            for ($roomNum = 1; $roomNum <= 7; $roomNum++) {
                $rooms[] = [
                    'room_ID' => $roomID,
                    'building_ID' => 1,
                    'room_Name' => 'AB ' . $floor . '-' . $roomNum,
                    'room_Num' => $roomNum,
                    'floor' => $floor,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $roomID++;
            }
        }

        DB::table('rooms')->insert($rooms);

        $this->command->info('Created ' . count($rooms) . ' rooms (4 floors × 7 rooms)');
    }
}
