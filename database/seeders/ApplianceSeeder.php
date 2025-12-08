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
            $floor = ceil($roomNum / $roomsPerFloor);
            $roomOnFloor = (($roomNum - 1) % $roomsPerFloor) + 1;

            for ($lightNum = 1; $lightNum <= 12; $lightNum++) {
                $appliances[] = [
                    'room_ID' => $roomNum,
                    'model' => 'Fluorescent Light ' . $lightNum,
                    'category' => 'Light',
                    'rated_watt' => 40.00,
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
                        'energy_consumed_wh' => 40,
                        'snapshot_appliance_Model' => 'Fluorescent Light ' . $lightNum,
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }
                $applianceID++;
            }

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

            for ($airconNum = 1; $airconNum <= 2; $airconNum++) {
                $appliances[] = [
                    'room_ID' => $roomNum,
                    'model' => 'Koppel 1.5HP Inverter ' . $airconNum,
                    'category' => 'Aircon',
                    'rated_watt' => 910.00,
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
                        'energy_consumed_wh' => rand(850, 950),
                        'snapshot_appliance_Model' => 'Koppel 1.5HP Inverter ' . $airconNum,
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }
                $applianceID++;
            }

            for ($fanNum = 1; $fanNum <= 4; $fanNum++) {
                $appliances[] = [
                    'room_ID' => $roomNum,
                    'model' => 'Wall Fan ' . $fanNum,
                    'category' => 'Fan',
                    'rated_watt' => 45.00,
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
                        'energy_consumed_wh' => rand(42, 48),
                        'snapshot_appliance_Model' => 'Wall Fan ' . $fanNum,
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }
                $applianceID++;
            }
        }

        foreach (array_chunk($appliances, 100) as $chunk) {
            DB::table('appliances')->insert($chunk);
        }

        foreach (array_chunk($usageLogs, 500) as $chunk) {
            DB::table('appliance_usage_logs')->insert($chunk);
        }

        $this->command->info('Created ' . count($appliances) . ' appliances');
        $this->command->info('Created ' . count($usageLogs) . ' usage logs');
    }
}
