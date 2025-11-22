<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApplianceSeeder extends Seeder
{
    public function run(): void
    {
        $appliances = [
            // Air Conditioner - Cooling Category
            [
                'appliance' => 'Air Conditioner',
                'category' => 'Cooling',
                'classroom_ID' => 1,
                'kwh_per_unit' => 1.14,
                'quantity' => 58,
                'is_active' => true
            ],

            // Television - Entertainment Category
            [
                'appliance' => 'Television',
                'category' => 'Entertainment',
                'classroom_ID' => 1,
                'kwh_per_unit' => 0.12,
                'quantity' => 30,
                'is_active' => true
            ],

            // Wall Fans - Cooling Category
            [
                'appliance' => 'Wall Fan',
                'category' => 'Cooling',
                'classroom_ID' => 1,
                'kwh_per_unit' => 0.06,
                'quantity' => 112,
                'is_active' => true
            ],

            // Lights - Lighting Category
            [
                'appliance' => 'Lights',
                'category' => 'Lighting',
                'classroom_ID' => 1,
                'kwh_per_unit' => 0.02,
                'quantity' => 336,
                'is_active' => true
            ],

            // Desktop Computer - Computing Category
            [
                'appliance' => 'Desktop Computer',
                'category' => 'Computing',
                'classroom_ID' => 1,
                'kwh_per_unit' => 0.05,
                'quantity' => 70,
                'is_active' => true
            ],
        ];

        foreach ($appliances as $appliance) {
            DB::table('appliances')->insert(array_merge($appliance, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
