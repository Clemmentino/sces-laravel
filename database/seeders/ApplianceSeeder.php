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
                'room_ID' => 1,
                'model' => 'Air Conditioner',
                'category' => 'Cooling',
                'rated_watt' => 1.14,
                'status' => 'ON'
            ],


        ];

        DB::table('appliances')->insert($appliances);
    }
}
