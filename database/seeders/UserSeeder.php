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
                'password' => env('SEED_ADMIN_PASSWORD', '123456'),
            ],
            [
                'email' => 'mitra@gmail.com',
                'name' => 'Mitra CleanWash Pusat',
                'phone' => '081200000002',
                'role' => 'mitra',
                'password' => env('SEED_MITRA_PASSWORD', '123456'),
            ],
            [
                'email' => 'user@gmail.com',
                'name' => 'Pelanggan Demo',
                'phone' => '081200000003',
                'role' => 'user',
                'password' => env('SEED_USER_PASSWORD', '123456'),
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'phone' => $account['phone'],
                    'role' => $account['role'],
                    'status' => 'active',
                    'password' => Hash::make($account['password']),
                ],
            );
        }
    }
}
