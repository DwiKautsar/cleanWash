<?php

namespace Database\Seeders;

use App\Models\LaundryService;
use App\Models\MitraLaundry;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Review;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MitraSeeder extends Seeder
{
    public function run(): void
    {
        $availableStorePhotos = [
            'mitra/store/toko1.jpg',
            'mitra/store/toko2.jpg',
            'mitra/store/toko3.jpg',
            'mitra/store/toko4.jpg',
            'mitra/store/toko5.jpg',
        ];

        $stores = [
            [
                'email' => 'mitra@gmail.com',
                'name' => 'Mitra CleanWash Pusat',
                'phone' => '081200000002',
                'store_name' => 'CleanWash Pusat Bandung',
                'address' => 'Jl. Dipatiukur No. 45',
                'logo' => 'mitra/logo/logo1.png',
                'photos' => ['mitra/store/toko1.jpg', 'mitra/store/toko2.jpg', 'mitra/store/toko3.jpg'],
            ],
            [
                'email' => 'mitra1@gmail.com',
                'name' => 'Budi Santoso',
                'phone' => '081234567801',
                'store_name' => 'CleanWash Dago',
                'address' => 'Jl. Ir. H. Juanda No. 11',
                'logo' => 'mitra/logo/logo1.png',
                'photos' => array_slice($availableStorePhotos, 0, 3),
            ],
            [
                'email' => 'mitra2@gmail.com',
                'name' => 'Siti Aminah',
                'phone' => '081234567802',
                'store_name' => 'Klin Laundry Bandung',
                'address' => 'Jl. Setiabudi No. 28',
                'logo' => 'mitra/logo/logo2.png',
                'photos' => array_slice($availableStorePhotos, 1, 3),
            ],
            [
                'email' => 'mitra3@gmail.com',
                'name' => 'Agus Pratama',
                'phone' => '081234567803',
                'store_name' => 'Berkah Cuci Express',
                'address' => 'Jl. Sukajadi No. 72',
                'logo' => 'mitra/logo/logo3.png',
                'photos' => array_slice($availableStorePhotos, 2, 3),
            ],
            [
                'email' => 'mitra4@gmail.com',
                'name' => 'Rina Marlina',
                'phone' => '081234567804',
                'store_name' => 'Wangi Terus Laundry',
                'address' => 'Jl. Cihampelas No. 54',
                'logo' => 'mitra/logo/logo4.png',
                'photos' => ['mitra/store/toko4.jpg', 'mitra/store/toko5.jpg', 'mitra/store/toko1.jpg'],
            ],
            [
                'email' => 'mitra5@gmail.com',
                'name' => 'Dodi Hermawan',
                'phone' => '081234567805',
                'store_name' => 'Kinclong Premium Wash',
                'address' => 'Jl. Buah Batu No. 89',
                'logo' => 'mitra/logo/logo5.png',
                'photos' => ['mitra/store/toko5.jpg', 'mitra/store/toko1.jpg', 'mitra/store/toko2.jpg'],
            ],
        ];

        $defaultServices = [
            ['service_name' => 'Cuci Kering', 'base_price' => 8000, 'estimated_days' => 2, 'minimum_order' => 2, 'is_setrika' => true],
            ['service_name' => 'Cuci Express', 'base_price' => 14000, 'estimated_days' => 1, 'minimum_order' => 2, 'is_setrika' => true],
            ['service_name' => 'Cuci Sepatu', 'base_price' => 25000, 'estimated_days' => 3, 'minimum_order' => 1, 'is_setrika' => false],
            ['service_name' => 'Cuci Karpet', 'base_price' => 35000, 'estimated_days' => 4, 'minimum_order' => 1, 'is_setrika' => false],
        ];

        $mitras = [];

        foreach ($stores as $store) {
            $user = User::updateOrCreate(
                ['email' => $store['email']],
                [
                    'name' => $store['name'],
                    'password' => Hash::make(env('SEED_MITRA_PASSWORD', '123456')),
                    'role' => 'mitra',
                    'phone' => $store['phone'],
                    'status' => 'active',
                ],
            );

            $mitra = MitraLaundry::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'owner_name' => $user->name,
                    'store_name' => $store['store_name'],
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'description' => "Layanan laundry profesional, higienis, dan tepat waktu oleh {$store['store_name']}.",
                    'province' => 'Jawa Barat',
                    'city' => 'Bandung',
                    'district' => 'Coblong',
                    'village' => 'Dago',
                    'postal_code' => '40135',
                    'address' => $store['address'],
                    'status' => 'approved',
                    'logo' => $store['logo'],
                    'store_photos' => $store['photos'],
                    'operational_days' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
                    'open_time' => '08:00',
                    'close_time' => '21:00',
                    'service_radius' => 10,
                    'pickup_fee' => 5000,
                ],
            );

            foreach ($defaultServices as $svc) {
                LaundryService::updateOrCreate(
                    [
                        'mitra_laundry_id' => $mitra->id,
                        'service_name' => $svc['service_name'],
                    ],
                    [
                        'base_price' => $svc['base_price'],
                        'estimated_days' => $svc['estimated_days'],
                        'minimum_order' => $svc['minimum_order'],
                        'maximum_order' => 50,
                        'is_active' => true,
                        'is_setrika' => $svc['is_setrika'],
                    ],
                );
            }

            $mitras[] = $mitra;
        }

        // Seed demo customer address, orders, and review
        $customer = User::where('email', 'user@gmail.com')->first();
        if (! $customer || empty($mitras)) {
            return;
        }

        UserAddress::updateOrCreate(
            ['user_id' => $customer->id, 'label' => 'Rumah Utama'],
            [
                'recipient_name' => $customer->name,
                'phone' => $customer->phone,
                'address' => 'Jl. Ganesha No. 10, Coblong, Kota Bandung (Alamat Simulasi)',
                'province' => 'Jawa Barat',
                'city' => 'Bandung',
                'postal_code' => '40132',
                'latitude' => -6.8914800,
                'longitude' => 107.6106590,
                'is_primary' => true,
            ],
        );

        $primaryMitra = $mitras[0];

        $completedNote = '[DEMO] Pesanan selesai - pakaian rapi & wangi.';
        $completedOrder = Order::where('user_id', $customer->id)
            ->where('mitra_laundry_id', $primaryMitra->id)
            ->where('catatan', $completedNote)
            ->first();

        if (! $completedOrder) {
            $completedOrder = Order::create([
                'user_id' => $customer->id,
                'mitra_laundry_id' => $primaryMitra->id,
                'status' => 'selesai',
                'tanggal_pickup' => now()->subDays(3)->toDateString(),
                'waktu_pickup' => '09:00',
                'alamat_pickup' => 'Jl. Ganesha No. 10, Coblong, Kota Bandung',
                'alamat_pengantaran' => 'Jl. Ganesha No. 10, Coblong, Kota Bandung',
                'catatan' => $completedNote,
                'subtotal' => 32000,
                'ongkir' => 5000,
                'diskon' => 0,
                'total_bayar' => 37000,
                'metode_bayar' => 'cod',
                'status_bayar' => 'lunas',
                'berat_aktual' => 4.0,
            ]);

            OrderItem::create([
                'order_id' => $completedOrder->id,
                'nama_layanan' => 'Cuci Kering + Setrika',
                'jenis_layanan' => 'kiloan',
                'harga_per_kg' => 8000,
                'harga_satuan' => 0,
                'estimasi_berat' => 4.0,
                'berat_aktual' => 4.0,
                'qty' => 1,
                'subtotal' => 32000,
            ]);

            OrderStatusHistory::create([
                'order_id' => $completedOrder->id,
                'changed_by' => $primaryMitra->user_id,
                'role_changer' => 'mitra',
                'status_lama' => 'pengantaran',
                'status_baru' => 'selesai',
                'catatan' => 'Pesanan telah diantar dan diterima pelanggan.',
                'created_at' => now()->subDay(),
            ]);
        }

        Review::updateOrCreate(
            ['order_id' => $completedOrder->id],
            [
                'user_id' => $customer->id,
                'mitra_id' => $primaryMitra->id,
                'rating' => 5,
                'comment' => 'Hasil cucian sangat bersih, wangi, dan pengantaran tepat waktu!',
                'reply' => 'Terima kasih banyak atas kepercayaannya pada CleanWash!',
                'status' => 'ok',
                'approved_at' => now()->subDay(),
            ],
        );

        $activeNote = '[DEMO] Pesanan aktif - mohon pisahkan pakaian putih.';
        $activeOrder = Order::where('user_id', $customer->id)
            ->where('mitra_laundry_id', $primaryMitra->id)
            ->where('catatan', $activeNote)
            ->first();

        if (! $activeOrder) {
            $activeOrder = Order::create([
                'user_id' => $customer->id,
                'mitra_laundry_id' => $primaryMitra->id,
                'status' => 'diproses',
                'tanggal_pickup' => now()->toDateString(),
                'waktu_pickup' => '13:00',
                'alamat_pickup' => 'Jl. Ganesha No. 10, Coblong, Kota Bandung',
                'alamat_pengantaran' => 'Jl. Ganesha No. 10, Coblong, Kota Bandung',
                'catatan' => $activeNote,
                'subtotal' => 28000,
                'ongkir' => 5000,
                'diskon' => 0,
                'total_bayar' => 33000,
                'metode_bayar' => 'cod',
                'status_bayar' => 'lunas',
                'berat_aktual' => 2.0,
            ]);

            OrderItem::create([
                'order_id' => $activeOrder->id,
                'nama_layanan' => 'Cuci Express',
                'jenis_layanan' => 'kiloan',
                'harga_per_kg' => 14000,
                'harga_satuan' => 0,
                'estimasi_berat' => 2.0,
                'berat_aktual' => 2.0,
                'qty' => 1,
                'subtotal' => 28000,
            ]);

            OrderStatusHistory::create([
                'order_id' => $activeOrder->id,
                'changed_by' => $primaryMitra->user_id,
                'role_changer' => 'mitra',
                'status_lama' => 'ditimbang',
                'status_baru' => 'diproses',
                'catatan' => 'Pakaian sedang dalam proses pencucian dan setrika.',
                'created_at' => now(),
            ]);
        }
    }
}
