<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EnergyConsumption;
use Carbon\Carbon;

class EnergyConsumptionSeeder extends Seeder
{
    public function run()
    {
        // Clear existing data to ensure a clean state
        EnergyConsumption::truncate();

        $today = Carbon::today();

        // Base profile for a typical school day
        $baseProfile = [
            0  => 10,
            1  => 10,
            2  => 10,
            3  => 10,
            4  => 12,
            5  => 15,
            6  => 20,
            7  => 35,
            8  => 55,
            9  => 80,
            10 => 110, // Peak usage
            11 => 125,
            12 => 140, // High peak
            13 => 135,
            14 => 120,
            15 => 100,
            16 => 80,
            17 => 60,
            18 => 45,
            19 => 35,
            20 => 25,
            21 => 20,
            22 => 15,
            23 => 12,
        ];

        // Seed for the last 7 days
        for ($daysAgo = 6; $daysAgo >= 0; $daysAgo--) {
            $date = $today->copy()->subDays($daysAgo);

            for ($hour = 0; $hour <= 23; $hour++) {
                $base = $baseProfile[$hour] ?? 10;

                // Control how "wavy" each period is
                if ($hour >= 10 && $hour <= 15) {
                    $variance = 15;
                } elseif ($hour >= 6 && $hour <= 9) {
                    $variance = 8;
                } elseif ($hour >= 16 && $hour <= 19) {
                    $variance = 10;
                } else {
                    $variance = 5;
                }

                $min = max(5, $base - $variance);
                $max = $base + $variance;

                // Generating a decimal kWh value for more realism
                $kwh = rand($min * 100, $max * 100) / 100;

                EnergyConsumption::updateOrCreate(
                    ['date' => $date->format('Y-m-d'), 'hour' => $hour],
                    ['kwh' => $kwh]
                );
            }
        }
    }
}
