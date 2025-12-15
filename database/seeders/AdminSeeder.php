<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Cek dulu apakah user sudah ada
        $users = [
            [
                'email' => 'admin@jobstreet.com',
                'name' => 'Admin JobStreet',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Jakarta',
            ],
            [
                'email' => 'hrd@example.com',
                'name' => 'HRD Example',
                'password' => Hash::make('password123'),
                'role' => 'hrd',
                'company_name' => 'PT Example Corporation',
                'phone' => '081234567891',
                'address' => 'Bandung',
            ],
            [
                'email' => 'john@example.com',
                'name' => 'John Doe',
                'password' => Hash::make('password123'),
                'role' => 'applicant',
                'phone' => '081234567892',
                'address' => 'Surabaya',
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}