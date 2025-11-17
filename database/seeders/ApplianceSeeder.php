<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appliance;

class ApplianceSeeder extends Seeder
{
    public function run()
    {
        $appliances = [
            // Air Conditioning
            [
                'name' => 'Air Conditioner',
                'category' => 'Air Conditioning Systems',
                'kwh_per_unit' => 1.14,
                'quantity' => 58,
                'is_active' => true
            ],

            // Television
            [
                'name' => 'Television',
                'category' => 'Entertainment',
                'kwh_per_unit' => 0.12,
                'quantity' => 30,
                'is_active' => true
            ],

            // Wall Fans
            [
                'name' => 'Wall Fan',
                'category' => 'Wall Fans',
                'kwh_per_unit' => 0.06,
                'quantity' => 112,
                'is_active' => true
            ],

            // Lights
            [
                'name' => 'Lights',
                'category' => 'Lighting',
                'kwh_per_unit' => 0.02,
                'quantity' => 336,
                'is_active' => true
            ],

            // Desktop Computer
            [
                'name' => 'Desktop Computer',
                'category' => 'Computers',
                'kwh_per_unit' => 0.05,
                'quantity' => 70,
                'is_active' => true
            ],
        ];

        foreach ($appliances as $appliance) {
            Appliance::create($appliance);
        }
    }
}
