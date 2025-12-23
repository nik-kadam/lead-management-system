<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Nikhil Kadam',
            'email' => 'nikhil@yopmail.com',
            'password' => Hash::make('Test@123'),
            'email_verified_at' => now(),
        ]);
    }
}
