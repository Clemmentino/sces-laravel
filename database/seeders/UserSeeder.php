<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Super Admin user
        User::create([
            'username' => 'superadmin',
            'email' => 'superadmin@sces.edu',
            'password' => Hash::make('superadmin123'),
            'role' => 1,
            'first_name' => 'Monch Walter',
            'last_name' => 'Quines',
            'gender' => 'Male',
            //'status' => 'Active',

        ]);

        // Admin user
        User::create([
            'username' => 'admin',
            'email' => 'admin@sces.edu',
            'password' => Hash::make('admin123'),
            'role' => 2,
            'first_name' => 'Clemm',
            'last_name' => 'Amoguis',
            'gender' => 'Male',
            //'status' => 'Active',
        ]);

        // Staff user
        User::create([
            'username' => 'staff2',
            'email' => 'staff2@sces.edu',
            'password' => Hash::make('staff123'),
            'role' => 3,
            'first_name' => 'Zaira Nicole',
            'last_name' => 'Galve',
            'gender' => 'Female',
            //'status' => 'Active',
        ]);

        // Technician user
        User::create([
            'username' => 'technician',
            'email' => 'technician@sces.edu',
            'password' => Hash::make('technician123'),
            'role' => 4,
            'first_name' => 'Joy Anne',
            'last_name' => 'Osahita',
            'gender' => 'Female',
            //'status' => 'Active',
        ]);
    }
}
