<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'owner@kosmanage.com'],
            [
                'name' => 'Pemilik Kos',
                'password' => 'Owner123!',
                'role' => 'owner',
                'phone' => '081234567890',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'tenant@kosmanage.com'],
            [
                'name' => 'Penyewa Demo',
                'password' => 'Tenant123!',
                'role' => 'tenant',
                'phone' => '089876543210',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
    }
}