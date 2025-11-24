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

        DB::table('roles')->insert([
            'roleID' => 1,
            'role' => 'Super Admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        DB::table('roles')->insert([
            'roleID' => 2,
            'role' => 'Admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('roles')->insert([
            'roleID' => 3,
            'role' => 'Staff',
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        DB::table('roles')->insert([
            'roleID' => 4,
            'role' => 'Technician',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
