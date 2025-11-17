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

        // Simple pattern: 6 AM to 10 PM
        for ($hour = 6; $hour <= 22; $hour++) {
            // Morning (6-9 AM): Low usage
            if ($hour < 10) {
                $kwh = rand(15, 35);
            }
            // Peak (10 AM - 3 PM): High usage
            elseif ($hour <= 15) {
                $kwh = rand(65, 80);
            }
            // Evening (4-10 PM): Medium usage
            else {
                $kwh = rand(35, 55);
            }

            EnergyConsumption::create([
                'date' => $today,
                'hour' => $hour,
                'kwh' => $kwh
            ]);
        }
    }
}
