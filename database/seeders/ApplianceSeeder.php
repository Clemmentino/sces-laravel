<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ApplianceSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('appliances')->truncate();
        DB::table('appliance_usage_logs')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $today = Carbon::today();
        $appliances = [];
        $usageLogs = [];
        $applianceID = 1;

        $floors = 4;
        $roomsPerFloor = 7;
        $totalRooms = $floors * $roomsPerFloor;

        for ($roomNum = 1; $roomNum <= $totalRooms; $roomNum++) {

            $appliances[] = [
                'room_ID' => $roomNum,
                'model' => 'Fluorescent Lights (12 units)',
                'category' => 'Light',
                'rated_watt' => 480.00,
                'status' => 'OFF',
                'last_turned_on_at' => null,
                'created_at' => now(),
                'updated_at' => now()
            ];

            for ($hour = 7; $hour <= 17; $hour++) {
                $startTime = $today->copy()->setTime($hour, 0, 0);
                $endTime = $startTime->copy()->addHour();

                $usageLogs[] = [
                    'appliance_ID' => $applianceID,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'duration' => 3600,
                    'energy_consumed_wh' => 480,
                    'snapshot_appliance_Model' => 'Fluorescent Lights (12 units)',
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
            $applianceID++;

            $appliances[] = [
                'room_ID' => $roomNum,
                'model' => 'Smart TV 55"',
                'category' => 'TV',
                'rated_watt' => 100.00,
                'status' => 'OFF',
                'last_turned_on_at' => null,
                'created_at' => now(),
                'updated_at' => now()
            ];

            for ($hour = 8; $hour <= 15; $hour++) {
                $startTime = $today->copy()->setTime($hour, 0, 0);
                $endTime = $startTime->copy()->addHour();

                $usageLogs[] = [
                    'appliance_ID' => $applianceID,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'duration' => 3600,
                    'energy_consumed_wh' => 100,
                    'snapshot_appliance_Model' => 'Smart TV 55"',
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
            $applianceID++;

            $appliances[] = [
                'room_ID' => $roomNum,
                'model' => 'Koppel Aircons (2 units)',
                'category' => 'Aircon',
                'rated_watt' => 1820.00,
                'status' => 'OFF',
                'last_turned_on_at' => null,
                'created_at' => now(),
                'updated_at' => now()
            ];

            for ($hour = 9; $hour <= 15; $hour++) {
                $startTime = $today->copy()->setTime($hour, 0, 0);
                $endTime = $startTime->copy()->addHour();

                $usageLogs[] = [
                    'appliance_ID' => $applianceID,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'duration' => 3600,
                    'energy_consumed_wh' => rand(1700, 1900),
                    'snapshot_appliance_Model' => 'Koppel Aircons (2 units)',
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
            $applianceID++;

            $appliances[] = [
                'room_ID' => $roomNum,
                'model' => 'Wall Fans (4 units)',
                'category' => 'Fan',
                'rated_watt' => 180.00,
                'status' => 'OFF',
                'last_turned_on_at' => null,
                'created_at' => now(),
                'updated_at' => now()
            ];

            for ($hour = 7; $hour <= 17; $hour++) {
                $startTime = $today->copy()->setTime($hour, 0, 0);
                $endTime = $startTime->copy()->addHour();

                $usageLogs[] = [
                    'appliance_ID' => $applianceID,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'duration' => 3600,
                    'energy_consumed_wh' => rand(170, 190),
                    'snapshot_appliance_Model' => 'Wall Fans (4 units)',
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
            $applianceID++;
        }

        foreach (array_chunk($appliances, 100) as $chunk) {
            DB::table('appliances')->insert($chunk);
        }

        foreach (array_chunk($usageLogs, 500) as $chunk) {
            DB::table('appliance_usage_logs')->insert($chunk);
        }

        $this->command->info('Created ' . count($appliances) . ' appliances (grouped)');
        $this->command->info('Created ' . count($usageLogs) . ' usage logs');
    }
}
