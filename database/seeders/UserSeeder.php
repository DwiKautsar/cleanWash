<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'email' => 'admin@gmail.com',
                'name' => 'Admin CleanWash',
                'phone' => '081200000001',
                'role' => 'admin',
                'status' => 'active',
                'password' => env('SEED_ADMIN_PASSWORD', '123456'),
                'days_ago' => 30,
            ],
            [
                'email' => 'mitra@gmail.com',
                'name' => 'Mitra CleanWash Pusat',
                'phone' => '081200000002',
                'role' => 'mitra',
                'status' => 'active',
                'password' => env('SEED_MITRA_PASSWORD', '123456'),
                'days_ago' => 25,
            ],
            [
                'email' => 'user@gmail.com',
                'name' => 'Pelanggan Demo',
                'phone' => '081200000003',
                'role' => 'user',
                'status' => 'active',
                'password' => env('SEED_USER_PASSWORD', '123456'),
                'days_ago' => 14,
            ],
            // Pelanggan dummy tambahan untuk meramaikan Dashboard Admin, Pesanan, Ulasan, & Chat
            [
                'email' => 'andi.pratama@demo.id',
                'name' => 'Andi Pratama',
                'phone' => '081200000011',
                'role' => 'user',
                'status' => 'active',
                'password' => 'demo1234',
                'days_ago' => 12,
            ],
            [
                'email' => 'siti.aisyah@demo.id',
                'name' => 'Siti Aisyah',
                'phone' => '081200000012',
                'role' => 'user',
                'status' => 'active',
                'password' => 'demo1234',
                'days_ago' => 9,
            ],
            [
                'email' => 'budi.santoso@demo.id',
                'name' => 'Budi Santoso',
                'phone' => '081200000013',
                'role' => 'user',
                'status' => 'active',
                'password' => 'demo1234',
                'days_ago' => 7,
            ],
            [
                'email' => 'dewi.lestari@demo.id',
                'name' => 'Dewi Lestari',
                'phone' => '081200000014',
                'role' => 'user',
                'status' => 'active',
                'password' => 'demo1234',
                'days_ago' => 5,
            ],
            [
                'email' => 'fahmi.hidayat@demo.id',
                'name' => 'Fahmi Hidayat',
                'phone' => '081200000015',
                'role' => 'user',
                'status' => 'active',
                'password' => 'demo1234',
                'days_ago' => 2,
            ],
            [
                'email' => 'rini.wulandari@demo.id',
                'name' => 'Rini Wulandari',
                'phone' => '081200000016',
                'role' => 'user',
                'status' => 'active',
                'password' => 'demo1234',
                'days_ago' => 0,
            ],
            [
                'email' => 'ahmad.fauzi@demo.id',
                'name' => 'Ahmad Fauzi',
                'phone' => '081200000017',
                'role' => 'user',
                'status' => 'blocked',
                'password' => 'demo1234',
                'days_ago' => 0,
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'phone' => $account['phone'],
                    'role' => $account['role'],
                    'status' => $account['status'],
                    'password' => Hash::make($account['password']),
                ],
            );

            if ($user->wasRecentlyCreated && $account['days_ago'] > 0) {
                $ts = now()->subDays($account['days_ago']);
                $user->forceFill(['created_at' => $ts, 'updated_at' => $ts])->saveQuietly();
            }
        }
    }
}
