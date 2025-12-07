<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RandomUser extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 20; $i++) {
            DB::table('users')->insert([
                'username' => Str::random(8),
                'email' => Str::random(10).'@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password'), // Securely hashed
                'role' => rand(1, 2), // Random role ID between 1 and 3
                'first_name' => Str::random(5),
                'last_name' => Str::random(5),
                'gender' => ['Male', 'Female'][rand(0, 1)],
            ]);
        }
    }
}
