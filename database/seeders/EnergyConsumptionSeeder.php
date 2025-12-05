<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EnergyConsumption;
use Carbon\Carbon;

class EnergyConsumptionSeeder extends Seeder
{
    public function run()
    {
        $today = Carbon::today();

        // Base profile for a typical school day (Davao Norte State College style)
        // 6–9: slowly rising
        // 10–15: high, hovering with small variations
        // 16+: starts decreasing
        // 20–22: lowest consumption
        $baseProfile = [
            6  => 20,  // early prep, few rooms
            7  => 30,
            8  => 45,
            9  => 60,
            10 => 80,  // big jump when classes + aircon fully on
            11 => 85,
            12 => 90,  // near peak
            13 => 88,
            14 => 86,
            15 => 80,
            16 => 70,  // 4 PM: aircons start mandatory shutdown
            17 => 55,
            18 => 45,
            19 => 35,
            20 => 25,  // night: only a few lights/loads
            21 => 22,
            22 => 20,
        ];

        for ($hour = 6; $hour <= 22; $hour++) {
            $base = $baseProfile[$hour] ?? 20;

            // Control how "wavy" each period is
            if ($hour >= 10 && $hour <= 15) {
                // Peak period: more small up/down movement
                $variance = 8;
            } elseif ($hour >= 6 && $hour <= 9) {
                // Morning ramp-up: moderate noise
                $variance = 5;
            } elseif ($hour >= 16 && $hour <= 19) {
                // Afternoon ramp-down: some variation
                $variance = 6;
            } else {
                // Early morning / late evening: more stable
                $variance = 3;
            }

            $min = max(5, $base - $variance);
            $max = $base + $variance;

            $kwh = rand($min, $max);

            EnergyConsumption::create([
                'date' => $today,
                'hour' => $hour,
                'kwh'  => $kwh,
            ]);
        }
    }
}
