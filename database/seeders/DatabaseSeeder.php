<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\Expense;
use App\Models\Occupancy;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Owner
        $owner = User::firstOrCreate(
            ['email' => 'owner@kosmanage.com'],
            [
                'name' => 'Budi Pemilik',
                'phone' => '081234567890',
                'role' => 'owner',
                'status' => 'active',
                'email_verified_at' => now(),
                'password' => 'OwnerSecure123!',
            ]
        );

        // 2. Akun Tenant
        $tenant1 = User::firstOrCreate(
            ['email' => 'tenant@kosmanage.com'],
            [
                'name' => 'Andi Penyewa',
                'phone' => '089876543210',
                'role' => 'tenant',
                'status' => 'active',
                'email_verified_at' => now(),
                'password' => 'TenantSecure123!',
            ]
        );

        $tenant2 = User::firstOrCreate(
            ['email' => 'bambang@kosmanage.com'],
            [
                'name' => 'Bambang Penyewa',
                'phone' => '089876543211',
                'role' => 'tenant',
                'status' => 'active',
                'email_verified_at' => now(),
                'password' => 'TenantSecure123!',
            ]
        );

        // 3. Kamar Kos
        $room1 = Room::firstOrCreate(
            ['room_number' => 'A-01'],
            [
                'type' => 'Deluxe AC',
                'price' => 1500000,
                'status' => 'occupied',
                'description' => 'Kamar luas menghadap taman dengan fasilitas lengkap.',
                'facilities' => 'Kasur Springbed, AC, Lemari, Kamar Mandi Dalam',
            ]
        );

        $room2 = Room::firstOrCreate(
            ['room_number' => 'A-02'],
            [
                'type' => 'Standard Kipas',
                'price' => 1200000,
                'status' => 'occupied',
                'description' => 'Kamar nyaman dan ekonomis untuk harian atau bulanan.',
                'facilities' => 'Kasur Springbed, Kipas Angin, Kamar Mandi Luar',
            ]
        );

        Room::firstOrCreate(
            ['room_number' => 'A-03'],
            [
                'type' => 'Deluxe AC',
                'price' => 1500000,
                'status' => 'available',
                'description' => 'Kamar lantai 2 siap huni dengan sirkulasi udara baik.',
                'facilities' => 'Kasur Springbed, AC, Lemari, Kamar Mandi Dalam',
            ]
        );

        // 4. Penempatan Kamar (Occupancy)
        $occ1 = Occupancy::firstOrCreate(
            [
                'room_id' => $room1->id,
                'user_id' => $tenant1->id,
                'status' => 'active',
            ],
            [
                'agreed_price' => $room1->price,
                'start_date' => '2026-10-01',
            ]
        );

        $occ2 = Occupancy::firstOrCreate(
            [
                'room_id' => $room2->id,
                'user_id' => $tenant2->id,
                'status' => 'active',
            ],
            [
                'agreed_price' => $room2->price,
                'start_date' => '2026-11-01',
            ]
        );

        // 5. Tagihan (Bills)
        Bill::firstOrCreate(
            ['bill_number' => 'INV-202611-A01'],
            [
                'occupancy_id' => $occ1->id,
                'user_id' => $tenant1->id,
                'period_month' => 11,
                'period_year' => 2026,
                'amount' => 1500000,
                'due_date' => '2026-11-10',
                'status' => 'unpaid',
            ]
        );

        Bill::firstOrCreate(
            ['bill_number' => 'INV-202611-A02'],
            [
                'occupancy_id' => $occ2->id,
                'user_id' => $tenant2->id,
                'period_month' => 11,
                'period_year' => 2026,
                'amount' => 1200000,
                'due_date' => '2026-11-10',
                'status' => 'unpaid',
            ]
        );

        // 6. Pengeluaran Operasional
        Expense::firstOrCreate(
            [
                'category' => 'Utilitas',
                'expense_date' => '2026-11-02',
                'description' => 'Pembayaran Listrik & Air Area Publik',
            ],
            [
                'amount' => 350000,
                'created_by' => $owner->id,
            ]
        );
    }
}