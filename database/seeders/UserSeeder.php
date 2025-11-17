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
            'role' => 'Admin',
            'first_name' => 'Clemm',
            'last_name' => 'Amoguis',
        ]);

        // Staff user
        User::create([
            'username' => 'staff',
            'email' => 'staff@sces.edu',
            'password' => Hash::make('staff123'),
            'role' => 'Staff',
            'first_name' => 'Zaira Nicole',
            'last_name' => 'Galve',
        ]);

        // Technician user
        User::create([
            'username' => 'technician',
            'email' => 'technician@sces.edu',
            'password' => Hash::make('tech123'),
            'role' => 'Technician',
            'first_name' => 'Monch Walter',
            'last_name' => 'Quines',
        ]);
    }
}
