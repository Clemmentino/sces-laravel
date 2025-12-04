<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BuildingSeeder::class,        // NEW - Run first
            ClassroomSeeder::class,       // NEW - Run second
            RoleSeeder::class,
            UserSeeder::class,
            // RandomUser::class,
            // ApplianceSeeder::class,
            EnergyConsumptionSeeder::class,
        ]);
    }
}
