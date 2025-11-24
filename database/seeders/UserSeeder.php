<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin user
        User::create([
            'username' => 'admin',
            'email' => 'admin@sces.edu',
            'password' => Hash::make('admin123'),
            'role' => 1,
<<<<<<< Updated upstream
            'first_name' => 'Clemm',
            'last_name' => 'Amoguis',
            'gender' => 'Male',
            //'status' => 'Active',

        ]);

        // Staff user
        User::create([
            'username' => 'staff',
            'email' => 'staff@sces.edu',
            'password' => Hash::make('staff123'),
            'role' => 2,
            'first_name' => 'Zaira Nicole',
            'last_name' => 'Galve',
            'gender' => 'Female',
            //'status' => 'Active',
        ]);

        // Technician user
        User::create([
            'username' => 'technician',
            'email' => 'technician@sces.edu',
            'password' => Hash::make('tech123'),
            'role' => 3,
            'first_name' => 'Monch Walter',
            'last_name' => 'Quines',
            'gender' => 'Male',
            //'status' => 'Active',
        ]);
    }
}
