<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin Role (ID 1)
        DB::table('roles')->insert([
            'roleID' => 1, 
            'role' => 'Admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create Staff Role (ID 2)
        DB::table('roles')->insert([
            'roleID' => 2,
            'role' => 'Staff',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // Create Technician Role (ID 3) - Optional
        DB::table('roles')->insert([
            'roleID' => 3,
            'role' => 'Technician',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
