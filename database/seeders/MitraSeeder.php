<?php

namespace Database\Seeders;

use App\Models\LaundryService;
use App\Models\Message;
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
        $approvedStores = [
            [
                'email' => 'mitra@gmail.com',
                'name' => 'Mitra CleanWash Pusat',
                'phone' => '081200000002',
                'store_name' => 'CleanWash Pusat Bandung',
                'description' => 'Outlet utama CleanWash dengan mesin front-load higienis, deterjen ramah lingkungan, serta layanan antar-jemput cepat se-Bandung Utara.',
                'district' => 'Coblong',
                'village' => 'Lebakgede',
                'postal_code' => '40132',
                'address' => 'Jl. Dipatiukur No. 45',
                'logo' => 'mitra/logo/logo1.png',
                'photos' => ['mitra/store/toko1.jpg', 'mitra/store/toko2.jpg', 'mitra/store/toko4.jpg'],
                'open_time' => '07:30',
                'close_time' => '21:00',
                'service_radius' => 12,
                'pickup_fee' => 5000,
                'services' => [
                    ['service_name' => 'Cuci Kering', 'base_price' => 8000, 'estimated_days' => 2, 'minimum_order' => 2, 'is_setrika' => true],
                    ['service_name' => 'Cuci Express', 'base_price' => 14000, 'estimated_days' => 1, 'minimum_order' => 2, 'is_setrika' => true],
                    ['service_name' => 'Cuci Sepatu', 'base_price' => 25000, 'estimated_days' => 3, 'minimum_order' => 1, 'is_setrika' => false],
                    ['service_name' => 'Cuci Karpet', 'base_price' => 35000, 'estimated_days' => 4, 'minimum_order' => 1, 'is_setrika' => false],
                    ['service_name' => 'Cuci Bedcover', 'base_price' => 30000, 'estimated_days' => 3, 'minimum_order' => 1, 'is_setrika' => false],
                ],
            ],
            [
                'email' => 'mitra1@gmail.com',
                'name' => 'Budi Santoso',
                'phone' => '081234567801',
                'store_name' => 'Klin Laundry Dago',
                'description' => 'Spesialis laundry kiloan & perawatan pakaian harian untuk mahasiswa dan keluarga area Dago dengan sistem satu mesin satu pelanggan.',
                'district' => 'Coblong',
                'village' => 'Dago',
                'postal_code' => '40135',
                'address' => 'Jl. Ir. H. Juanda No. 118',
                'logo' => 'mitra/logo/logo2.png',
                'photos' => ['mitra/store/toko2.jpg', 'mitra/store/toko1.jpg', 'mitra/store/toko3.jpg'],
                'open_time' => '08:00',
                'close_time' => '21:00',
                'service_radius' => 10,
                'pickup_fee' => 4000,
                'services' => [
                    ['service_name' => 'Cuci Kering', 'base_price' => 7000, 'estimated_days' => 2, 'minimum_order' => 2, 'is_setrika' => true],
                    ['service_name' => 'Cuci Express', 'base_price' => 12000, 'estimated_days' => 1, 'minimum_order' => 2, 'is_setrika' => true],
                    ['service_name' => 'Cuci Sepatu', 'base_price' => 28000, 'estimated_days' => 2, 'minimum_order' => 1, 'is_setrika' => false],
                    ['service_name' => 'Setrika Saja', 'base_price' => 5000, 'estimated_days' => 1, 'minimum_order' => 2, 'is_setrika' => true],
                ],
            ],
            [
                'email' => 'mitra2@gmail.com',
                'name' => 'Siti Aminah',
                'phone' => '081234567802',
                'store_name' => 'Berkah Cuci Express',
                'description' => 'Layanan cuci kilat selesai 6–24 jam dengan mesin pengering komersial berkapasitas besar, cocok untuk kebutuhan mendesak.',
                'district' => 'Sukajadi',
                'village' => 'Pasteur',
                'postal_code' => '40161',
                'address' => 'Jl. Sukajadi No. 72',
                'logo' => 'mitra/logo/logo3.png',
                'photos' => ['mitra/store/toko3.jpg', 'mitra/store/toko4.jpg', 'mitra/store/toko1.jpg'],
                'open_time' => '07:00',
                'close_time' => '22:00',
                'service_radius' => 8,
                'pickup_fee' => 6000,
                'services' => [
                    ['service_name' => 'Cuci Express', 'base_price' => 13000, 'estimated_days' => 1, 'minimum_order' => 2, 'is_setrika' => true],
                    ['service_name' => 'Cuci Kering', 'base_price' => 7500, 'estimated_days' => 2, 'minimum_order' => 3, 'is_setrika' => true],
                    ['service_name' => 'Cuci Bedcover', 'base_price' => 28000, 'estimated_days' => 2, 'minimum_order' => 1, 'is_setrika' => false],
                    ['service_name' => 'Cuci Karpet', 'base_price' => 32000, 'estimated_days' => 3, 'minimum_order' => 1, 'is_setrika' => false],
                ],
            ],
            [
                'email' => 'mitra3@gmail.com',
                'name' => 'Agus Pratama',
                'phone' => '081234567803',
                'store_name' => 'Wangi Terus Laundry',
                'description' => 'Laundry keluarga dengan pilihan parfum premium tahan lama dan setrika uap boiler yang menjaga serat kain tetap halus.',
                'district' => 'Cidadap',
                'village' => 'Ciumbuleuit',
                'postal_code' => '40142',
                'address' => 'Jl. Ciumbuleuit No. 54',
                'logo' => 'mitra/logo/logo4.png',
                'photos' => ['mitra/store/toko4.jpg', 'mitra/store/toko2.jpg', 'mitra/store/toko6.jpg'],
                'open_time' => '08:00',
                'close_time' => '20:30',
                'service_radius' => 9,
                'pickup_fee' => 5000,
                'services' => [
                    ['service_name' => 'Cuci Kering', 'base_price' => 8500, 'estimated_days' => 2, 'minimum_order' => 2, 'is_setrika' => true],
                    ['service_name' => 'Cuci Express', 'base_price' => 15000, 'estimated_days' => 1, 'minimum_order' => 2, 'is_setrika' => true],
                    ['service_name' => 'Dry Cleaning Jas', 'base_price' => 40000, 'estimated_days' => 3, 'minimum_order' => 1, 'is_setrika' => true],
                    ['service_name' => 'Cuci Bedcover', 'base_price' => 35000, 'estimated_days' => 3, 'minimum_order' => 1, 'is_setrika' => false],
                ],
            ],
            [
                'email' => 'mitra4@gmail.com',
                'name' => 'Rina Marlina',
                'phone' => '081234567804',
                'store_name' => 'Kinclong Shoe & Wash',
                'description' => 'Workshop perawatan sepatu sneakers, tas kulit, serta laundry satuan premium dengan bahan pembersih khusus aman warna.',
                'district' => 'Buahbatu',
                'village' => 'Cijagra',
                'postal_code' => '40265',
                'address' => 'Jl. Buah Batu No. 89',
                'logo' => 'mitra/logo/logo5.png',
                'photos' => ['mitra/store/toko5.jpg', 'mitra/store/toko6.jpg', 'mitra/store/toko2.jpg'],
                'open_time' => '09:00',
                'close_time' => '21:00',
                'service_radius' => 15,
                'pickup_fee' => 7000,
                'services' => [
                    ['service_name' => 'Cuci Sepatu', 'base_price' => 30000, 'estimated_days' => 2, 'minimum_order' => 1, 'is_setrika' => false],
                    ['service_name' => 'Cuci Tas Premium', 'base_price' => 45000, 'estimated_days' => 3, 'minimum_order' => 1, 'is_setrika' => false],
                    ['service_name' => 'Cuci Kering', 'base_price' => 9000, 'estimated_days' => 2, 'minimum_order' => 2, 'is_setrika' => true],
                    ['service_name' => 'Cuci Express', 'base_price' => 16000, 'estimated_days' => 1, 'minimum_order' => 2, 'is_setrika' => true],
                ],
            ],
            [
                'email' => 'mitra5@gmail.com',
                'name' => 'Dodi Hermawan',
                'phone' => '081234567805',
                'store_name' => 'Setrika Kilat Pasteur',
                'description' => 'Studio dry-clean & perawatan linen/karpet dengan standar hotel, cocok untuk kemeja kerja, gaun pesta, dan perlengkapan rumah.',
                'district' => 'Cicendo',
                'village' => 'Pajajaran',
                'postal_code' => '40173',
                'address' => 'Jl. Dr. Djunjunan No. 63',
                'logo' => 'mitra/logo/logo6.png',
                'photos' => ['mitra/store/toko6.jpg', 'mitra/store/toko4.jpg', 'mitra/store/toko1.jpg'],
                'open_time' => '08:00',
                'close_time' => '20:00',
                'service_radius' => 10,
                'pickup_fee' => 8000,
                'services' => [
                    ['service_name' => 'Dry Cleaning Jas', 'base_price' => 42000, 'estimated_days' => 2, 'minimum_order' => 1, 'is_setrika' => true],
                    ['service_name' => 'Cuci Kering', 'base_price' => 9500, 'estimated_days' => 2, 'minimum_order' => 2, 'is_setrika' => true],
                    ['service_name' => 'Cuci Karpet', 'base_price' => 38000, 'estimated_days' => 4, 'minimum_order' => 1, 'is_setrika' => false],
                    ['service_name' => 'Cuci Bedcover', 'base_price' => 32000, 'estimated_days' => 3, 'minimum_order' => 1, 'is_setrika' => false],
                ],
            ],
        ];

        $mitras = [];

        foreach ($approvedStores as $idx => $store) {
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
                    'description' => $store['description'],
                    'province' => 'Jawa Barat',
                    'city' => 'Bandung',
                    'district' => $store['district'],
                    'village' => $store['village'],
                    'postal_code' => $store['postal_code'],
                    'address' => $store['address'],
                    'status' => 'approved',
                    'logo' => $store['logo'],
                    'store_photos' => $store['photos'],
                    'ktp' => 'mitra/docs/doc-ktp-demo.png',
                    'nib' => 'mitra/docs/doc-nib-demo.png',
                    'npwp' => 'mitra/docs/doc-nib-demo.png',
                    'operational_days' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
                    'open_time' => $store['open_time'],
                    'close_time' => $store['close_time'],
                    'service_radius' => $store['service_radius'],
                    'pickup_fee' => $store['pickup_fee'],
                ],
            );

            if ($mitra->wasRecentlyCreated && $idx > 0) {
                $ts = now()->subDays(1);
                $mitra->forceFill(['created_at' => $ts, 'updated_at' => $ts])->saveQuietly();
            }

            foreach ($store['services'] as $svc) {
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

        // Mitra pending & rejected agar halaman Admin Verifikasi Mitra & Dashboard terisi realistis
        $extraApplications = [
            [
                'email' => 'calon.mitra1@demo.id',
                'name' => 'Hendra Wijaya',
                'phone' => '081234567891',
                'store_name' => 'Laundry Harum Setiabudi',
                'description' => 'Laundry kiloan & satuan baru di kawasan Setiabudi dengan mesin pengering gas hemat energi.',
                'district' => 'Sukasari',
                'village' => 'Gegerkalong',
                'postal_code' => '40153',
                'address' => 'Jl. Dr. Setiabudi No. 142',
                'logo' => 'mitra/logo/logo2.png',
                'photos' => ['mitra/store/toko1.jpg', 'mitra/store/toko3.jpg'],
                'status' => 'pending',
                'rejection_reason' => null,
            ],
            [
                'email' => 'calon.mitra2@demo.id',
                'name' => 'Nadia Kusuma',
                'phone' => '081234567892',
                'store_name' => 'Cuci Cepat Antapani',
                'description' => 'Layanan antar-jemput gratis radius 3 km untuk warga Antapani dan Arcamanik.',
                'district' => 'Antapani',
                'village' => 'Antapani Tengah',
                'postal_code' => '40291',
                'address' => 'Jl. Terusan Jakarta No. 88',
                'logo' => 'mitra/logo/logo4.png',
                'photos' => ['mitra/store/toko2.jpg', 'mitra/store/toko5.jpg'],
                'status' => 'pending',
                'rejection_reason' => null,
            ],
            [
                'email' => 'calon.mitra3@demo.id',
                'name' => 'Rizky Saputra',
                'phone' => '081234567893',
                'store_name' => 'Bersih Kilat Kiaracondong',
                'description' => 'Outlet laundry harian area Kiaracondong dengan paket langganan bulanan.',
                'district' => 'Kiaracondong',
                'village' => 'Babakan Surabaya',
                'postal_code' => '40281',
                'address' => 'Jl. Ibrahim Adjie No. 210',
                'logo' => 'mitra/logo/logo5.png',
                'photos' => ['mitra/store/toko3.jpg'],
                'status' => 'rejected',
                'rejection_reason' => 'Foto dokumen NIB kurang jelas; mohon unggah ulang dokumen yang terbaca.',
            ],
        ];

        foreach ($extraApplications as $app) {
            $applicant = User::updateOrCreate(
                ['email' => $app['email']],
                [
                    'name' => $app['name'],
                    'password' => Hash::make('demo1234'),
                    'role' => 'user',
                    'phone' => $app['phone'],
                    'status' => 'active',
                ],
            );

            MitraLaundry::updateOrCreate(
                ['user_id' => $applicant->id],
                [
                    'owner_name' => $app['name'],
                    'store_name' => $app['store_name'],
                    'email' => $app['email'],
                    'phone' => $app['phone'],
                    'description' => $app['description'],
                    'province' => 'Jawa Barat',
                    'city' => 'Bandung',
                    'district' => $app['district'],
                    'village' => $app['village'],
                    'postal_code' => $app['postal_code'],
                    'address' => $app['address'],
                    'status' => $app['status'],
                    'rejection_reason' => $app['rejection_reason'],
                    'logo' => $app['logo'],
                    'store_photos' => $app['photos'],
                    'ktp' => 'mitra/docs/doc-ktp-demo.png',
                    'nib' => 'mitra/docs/doc-nib-demo.png',
                    'npwp' => 'mitra/docs/doc-nib-demo.png',
                    'operational_days' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
                    'open_time' => '08:00',
                    'close_time' => '20:00',
                    'service_radius' => 6,
                    'pickup_fee' => 5000,
                ],
            );
        }

        // Ambil akun pelanggan untuk seeding alamat, pesanan, ulasan, dan chat
        $demoCustomer = User::where('email', 'user@gmail.com')->first();
        $andi = User::where('email', 'andi.pratama@demo.id')->first() ?? $demoCustomer;
        $siti = User::where('email', 'siti.aisyah@demo.id')->first() ?? $demoCustomer;
        $budi = User::where('email', 'budi.santoso@demo.id')->first() ?? $demoCustomer;
        $dewi = User::where('email', 'dewi.lestari@demo.id')->first() ?? $demoCustomer;

        if (! $demoCustomer || count($mitras) < 6) {
            return;
        }

        // Alamat pelanggan
        UserAddress::updateOrCreate(
            ['user_id' => $demoCustomer->id, 'label' => 'Rumah Utama'],
            [
                'recipient_name' => $demoCustomer->name,
                'phone' => $demoCustomer->phone,
                'address' => 'Jl. Ganesha No. 10, Coblong, Kota Bandung (Alamat Simulasi)',
                'province' => 'Jawa Barat',
                'city' => 'Bandung',
                'postal_code' => '40132',
                'latitude' => -6.8914800,
                'longitude' => 107.6106590,
                'is_primary' => true,
            ],
        );

        UserAddress::updateOrCreate(
            ['user_id' => $demoCustomer->id, 'label' => 'Kantor / Kampus'],
            [
                'recipient_name' => $demoCustomer->name,
                'phone' => $demoCustomer->phone,
                'address' => 'Jl. Tamansari No. 64, Bandung Wetan, Kota Bandung (Alamat Simulasi)',
                'province' => 'Jawa Barat',
                'city' => 'Bandung',
                'postal_code' => '40116',
                'latitude' => -6.8998200,
                'longitude' => 107.6083400,
                'is_primary' => false,
            ],
        );

        foreach ([$andi, $siti, $budi, $dewi] as $i => $cust) {
            if (! $cust || $cust->id === $demoCustomer->id) {
                continue;
            }
            UserAddress::updateOrCreate(
                ['user_id' => $cust->id, 'label' => 'Rumah'],
                [
                    'recipient_name' => $cust->name,
                    'phone' => $cust->phone,
                    'address' => 'Jl. Cihampelas No. ' . (20 + $i * 7) . ', Kota Bandung (Alamat Simulasi)',
                    'province' => 'Jawa Barat',
                    'city' => 'Bandung',
                    'postal_code' => '40131',
                    'latitude' => -6.8935000,
                    'longitude' => 107.6048000,
                    'is_primary' => true,
                ],
            );
        }

        // 10 Pesanan Dummy beragam status (untuk User Pesanan Saya, Mitra Dashboard/Pesanan/Gagal Pickup)
        $orderDefs = [
            [
                'marker' => '[DEMO-01] Pesanan selesai - pakaian rapi & wangi.',
                'user' => $demoCustomer,
                'mitra' => $mitras[0],
                'status' => 'selesai',
                'days_ago' => 4,
                'waktu' => '09:00',
                'service' => 'Cuci Kering + Setrika',
                'jenis' => 'kiloan',
                'harga_kg' => 8000,
                'harga_sat' => 0,
                'berat' => 4.0,
                'qty' => 1,
                'subtotal' => 32000,
                'ongkir' => 5000,
                'metode' => 'cod',
                'bayar' => 'lunas',
                'foto_barang' => 'orders/order-pickup.jpg',
                'foto_pickup' => 'orders/order-pickup.jpg',
                'foto_pengantaran' => 'orders/order-delivered.jpg',
                'history_from' => 'pengantaran',
                'history_note' => 'Pesanan telah diantar dan diterima pelanggan.',
                'alasan_gagal' => null,
                'alasan_batal' => null,
            ],
            [
                'marker' => '[DEMO-02] Pesanan diproses - mohon pisahkan pakaian putih.',
                'user' => $demoCustomer,
                'mitra' => $mitras[0],
                'status' => 'diproses',
                'days_ago' => 0,
                'waktu' => '13:00',
                'service' => 'Cuci Express',
                'jenis' => 'kiloan',
                'harga_kg' => 14000,
                'harga_sat' => 0,
                'berat' => 2.5,
                'qty' => 1,
                'subtotal' => 35000,
                'ongkir' => 5000,
                'metode' => 'transfer',
                'bayar' => 'lunas',
                'foto_barang' => 'orders/order-pickup.jpg',
                'foto_pickup' => 'orders/order-pickup.jpg',
                'foto_pengantaran' => null,
                'history_from' => 'ditimbang',
                'history_note' => 'Pakaian sedang dicuci dan disetrika oleh tim outlet.',
                'alasan_gagal' => null,
                'alasan_batal' => null,
            ],
            [
                'marker' => '[DEMO-03] Pesanan menunggu pembayaran setelah penimbangan.',
                'user' => $demoCustomer,
                'mitra' => $mitras[1],
                'status' => 'menunggu_pembayaran',
                'days_ago' => 0,
                'waktu' => '10:30',
                'service' => 'Cuci Kering + Setrika',
                'jenis' => 'kiloan',
                'harga_kg' => 7000,
                'harga_sat' => 0,
                'berat' => 3.5,
                'qty' => 1,
                'subtotal' => 24500,
                'ongkir' => 4000,
                'metode' => 'transfer',
                'bayar' => 'menunggu_pembayaran',
                'foto_barang' => 'orders/order-pickup.jpg',
                'foto_pickup' => 'orders/order-pickup.jpg',
                'foto_pengantaran' => null,
                'history_from' => 'ditimbang',
                'history_note' => 'Berat aktual 3.5 kg telah dikonfirmasi, menunggu pembayaran.',
                'alasan_gagal' => null,
                'alasan_batal' => null,
            ],
            [
                'marker' => '[DEMO-04] Pesanan baru masuk - siap dikonfirmasi mitra.',
                'user' => $andi,
                'mitra' => $mitras[0],
                'status' => 'masuk',
                'days_ago' => 0,
                'waktu' => '15:00',
                'service' => 'Cuci Kering + Setrika',
                'jenis' => 'kiloan',
                'harga_kg' => 8000,
                'harga_sat' => 0,
                'berat' => 3.0,
                'qty' => 1,
                'subtotal' => 24000,
                'ongkir' => 5000,
                'metode' => 'cod',
                'bayar' => 'menunggu_timbangan',
                'foto_barang' => 'orders/order-pickup.jpg',
                'foto_pickup' => null,
                'foto_pengantaran' => null,
                'history_from' => null,
                'history_note' => 'Pesanan baru dibuat oleh pelanggan.',
                'alasan_gagal' => null,
                'alasan_batal' => null,
            ],
            [
                'marker' => '[DEMO-05] Kurir sedang menuju lokasi pickup pelanggan.',
                'user' => $siti,
                'mitra' => $mitras[0],
                'status' => 'pickup',
                'days_ago' => 0,
                'waktu' => '11:00',
                'service' => 'Cuci Bedcover',
                'jenis' => 'satuan',
                'harga_kg' => 0,
                'harga_sat' => 30000,
                'berat' => 1.0,
                'qty' => 2,
                'subtotal' => 60000,
                'ongkir' => 5000,
                'metode' => 'cod',
                'bayar' => 'belum',
                'foto_barang' => 'orders/order-pickup.jpg',
                'foto_pickup' => null,
                'foto_pengantaran' => null,
                'history_from' => 'aktif',
                'history_note' => 'Kurir dalam perjalanan menjemput cucian.',
                'alasan_gagal' => null,
                'alasan_batal' => null,
            ],
            [
                'marker' => '[DEMO-06] Cucian selesai dicuci dan sedang diantar ke alamat.',
                'user' => $budi,
                'mitra' => $mitras[0],
                'status' => 'pengantaran',
                'days_ago' => 1,
                'waktu' => '16:00',
                'service' => 'Cuci Sepatu',
                'jenis' => 'satuan',
                'harga_kg' => 0,
                'harga_sat' => 25000,
                'berat' => 1.0,
                'qty' => 2,
                'subtotal' => 50000,
                'ongkir' => 5000,
                'metode' => 'transfer',
                'bayar' => 'lunas',
                'foto_barang' => 'orders/order-pickup.jpg',
                'foto_pickup' => 'orders/order-pickup.jpg',
                'foto_pengantaran' => 'orders/order-delivered.jpg',
                'history_from' => 'diproses',
                'history_note' => 'Sepatu bersih dan rapi, sedang dikirim oleh kurir.',
                'alasan_gagal' => null,
                'alasan_batal' => null,
            ],
            [
                'marker' => '[DEMO-07] Gagal pickup - rumah sedang kosong saat kurir datang.',
                'user' => $dewi,
                'mitra' => $mitras[0],
                'status' => 'gagal_pickup',
                'days_ago' => 2,
                'waktu' => '14:00',
                'service' => 'Cuci Kering + Setrika',
                'jenis' => 'kiloan',
                'harga_kg' => 8000,
                'harga_sat' => 0,
                'berat' => 3.0,
                'qty' => 1,
                'subtotal' => 24000,
                'ongkir' => 5000,
                'metode' => 'cod',
                'bayar' => 'belum',
                'foto_barang' => null,
                'foto_pickup' => null,
                'foto_pengantaran' => null,
                'history_from' => 'pickup',
                'history_note' => 'Kurir menunggu 15 menit namun tidak ada penerima di lokasi.',
                'alasan_gagal' => 'Rumah kosong dan nomor telepon tidak dapat dihubungi saat kurir tiba.',
                'alasan_batal' => null,
            ],
            [
                'marker' => '[DEMO-08] Pesanan dibatalkan atas permintaan pelanggan.',
                'user' => $demoCustomer,
                'mitra' => $mitras[2],
                'status' => 'dibatalkan',
                'days_ago' => 5,
                'waktu' => '10:00',
                'service' => 'Cuci Express',
                'jenis' => 'kiloan',
                'harga_kg' => 13000,
                'harga_sat' => 0,
                'berat' => 2.0,
                'qty' => 1,
                'subtotal' => 26000,
                'ongkir' => 6000,
                'metode' => 'cod',
                'bayar' => 'belum',
                'foto_barang' => null,
                'foto_pickup' => null,
                'foto_pengantaran' => null,
                'history_from' => 'masuk',
                'history_note' => 'Pelanggan mengubah jadwal penjemputan ke hari lain.',
                'alasan_gagal' => null,
                'alasan_batal' => 'Berubah jadwal keluar kota.',
            ],
            [
                'marker' => '[DEMO-09] Pesanan selesai di Klin Laundry Dago.',
                'user' => $andi,
                'mitra' => $mitras[1],
                'status' => 'selesai',
                'days_ago' => 3,
                'waktu' => '09:30',
                'service' => 'Cuci Express',
                'jenis' => 'kiloan',
                'harga_kg' => 12000,
                'harga_sat' => 0,
                'berat' => 3.0,
                'qty' => 1,
                'subtotal' => 36000,
                'ongkir' => 4000,
                'metode' => 'transfer',
                'bayar' => 'lunas',
                'foto_barang' => 'orders/order-pickup.jpg',
                'foto_pickup' => 'orders/order-pickup.jpg',
                'foto_pengantaran' => 'orders/order-delivered.jpg',
                'history_from' => 'pengantaran',
                'history_note' => 'Pesanan selesai diterima pelanggan.',
                'alasan_gagal' => null,
                'alasan_batal' => null,
            ],
            [
                'marker' => '[DEMO-10] Pesanan selesai di Kinclong Shoe & Wash.',
                'user' => $siti,
                'mitra' => $mitras[4],
                'status' => 'selesai',
                'days_ago' => 6,
                'waktu' => '13:30',
                'service' => 'Cuci Sepatu',
                'jenis' => 'satuan',
                'harga_kg' => 0,
                'harga_sat' => 30000,
                'berat' => 1.0,
                'qty' => 2,
                'subtotal' => 60000,
                'ongkir' => 7000,
                'metode' => 'transfer',
                'bayar' => 'lunas',
                'foto_barang' => 'orders/order-pickup.jpg',
                'foto_pickup' => 'orders/order-pickup.jpg',
                'foto_pengantaran' => 'orders/order-delivered.jpg',
                'history_from' => 'pengantaran',
                'history_note' => 'Sneakers bersih maksimal dan telah diterima.',
                'alasan_gagal' => null,
                'alasan_batal' => null,
            ],
        ];

        $seededOrders = [];

        foreach ($orderDefs as $def) {
            $order = Order::where('user_id', $def['user']->id)
                ->where('mitra_laundry_id', $def['mitra']->id)
                ->where('catatan', $def['marker'])
                ->first();

            if (! $order) {
                $createdAt = now()->subDays($def['days_ago']);
                $order = Order::create([
                    'user_id' => $def['user']->id,
                    'mitra_laundry_id' => $def['mitra']->id,
                    'status' => $def['status'],
                    'tanggal_pickup' => $createdAt->toDateString(),
                    'waktu_pickup' => $def['waktu'],
                    'alamat_pickup' => 'Jl. Ganesha No. 10, Coblong, Kota Bandung',
                    'alamat_pengantaran' => 'Jl. Ganesha No. 10, Coblong, Kota Bandung',
                    'foto_barang' => $def['foto_barang'],
                    'foto_pickup' => $def['foto_pickup'],
                    'foto_pengantaran' => $def['foto_pengantaran'],
                    'catatan' => $def['marker'],
                    'alasan_gagal' => $def['alasan_gagal'],
                    'alasan_batal' => $def['alasan_batal'],
                    'subtotal' => $def['subtotal'],
                    'ongkir' => $def['ongkir'],
                    'diskon' => 0,
                    'total_bayar' => $def['subtotal'] + $def['ongkir'],
                    'metode_bayar' => $def['metode'],
                    'status_bayar' => $def['bayar'],
                    'berat_aktual' => $def['berat'],
                ]);

                if ($def['days_ago'] > 0) {
                    $order->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->saveQuietly();
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'nama_layanan' => $def['service'],
                    'jenis_layanan' => $def['jenis'],
                    'harga_per_kg' => $def['harga_kg'],
                    'harga_satuan' => $def['harga_sat'],
                    'estimasi_berat' => $def['berat'],
                    'berat_aktual' => $def['berat'],
                    'qty' => $def['qty'],
                    'subtotal' => $def['subtotal'],
                ]);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'changed_by' => $def['mitra']->user_id,
                    'role_changer' => 'mitra',
                    'status_lama' => $def['history_from'],
                    'status_baru' => $def['status'],
                    'catatan' => $def['history_note'],
                    'created_at' => $createdAt,
                ]);
            }

            $seededOrders[$def['marker']] = $order;
        }

        // 8 Ulasan Dummy di berbagai toko (untuk Detail Laundry & Mitra Penilaian Toko)
        $reviews = [
            [
                'key' => ['order_id' => $seededOrders['[DEMO-01] Pesanan selesai - pakaian rapi & wangi.']->id],
                'user_id' => $demoCustomer->id,
                'mitra_id' => $mitras[0]->id,
                'rating' => 5,
                'comment' => 'Hasil cucian sangat bersih, wangi tahan lama, lipatan super rapi, dan kurir ramah!',
                'reply' => 'Terima kasih banyak atas kepercayaannya kepada CleanWash Pusat Bandung!',
                'status' => 'ok',
            ],
            [
                'key' => ['user_id' => $andi->id, 'mitra_id' => $mitras[0]->id, 'comment' => 'Pelayanan cepat, estimasi 1 hari benar-benar tepat waktu. Sangat direkomendasikan!'],
                'user_id' => $andi->id,
                'mitra_id' => $mitras[0]->id,
                'order_id' => null,
                'rating' => 5,
                'comment' => 'Pelayanan cepat, estimasi 1 hari benar-benar tepat waktu. Sangat direkomendasikan!',
                'reply' => 'Terima kasih Kak Andi! Ditunggu pesanan berikutnya ya.',
                'status' => 'ok',
            ],
            [
                'key' => ['user_id' => $siti->id, 'mitra_id' => $mitras[0]->id, 'comment' => 'Cucian bersih dan wangi, cuma waktu pickup agak mundur 15 menit karena hujan. Overall mantap!'],
                'user_id' => $siti->id,
                'mitra_id' => $mitras[0]->id,
                'order_id' => null,
                'rating' => 4,
                'comment' => 'Cucian bersih dan wangi, cuma waktu pickup agak mundur 15 menit karena hujan. Overall mantap!',
                'reply' => null,
                'status' => 'ok',
            ],
            [
                'key' => ['user_id' => $budi->id, 'mitra_id' => $mitras[0]->id, 'comment' => 'Cucian oke tapi ada 1 kemeja bagian kerah masih sedikit kusut, semoga bisa lebih teliti lagi.'],
                'user_id' => $budi->id,
                'mitra_id' => $mitras[0]->id,
                'order_id' => null,
                'rating' => 3,
                'comment' => 'Cucian oke tapi ada 1 kemeja bagian kerah masih sedikit kusut, semoga bisa lebih teliti lagi.',
                'reply' => null,
                'status' => 'ok',
            ],
            [
                'key' => ['order_id' => $seededOrders['[DEMO-09] Pesanan selesai di Klin Laundry Dago.']->id],
                'user_id' => $andi->id,
                'mitra_id' => $mitras[1]->id,
                'rating' => 5,
                'comment' => 'Harga ramah di kantong mahasiswa Dago, hasilnya bersih dan harum banget.',
                'reply' => 'Makasih banyak Kak Andi, senang bisa membantu!',
                'status' => 'ok',
            ],
            [
                'key' => ['user_id' => $dewi->id, 'mitra_id' => $mitras[2]->id, 'comment' => 'Cuci express-nya beneran kilat! Pagi dijemput, sore sudah sampai rumah dalam keadaan hangat dan rapi.'],
                'user_id' => $dewi->id,
                'mitra_id' => $mitras[2]->id,
                'order_id' => null,
                'rating' => 5,
                'comment' => 'Cuci express-nya beneran kilat! Pagi dijemput, sore sudah sampai rumah dalam keadaan hangat dan rapi.',
                'reply' => null,
                'status' => 'ok',
            ],
            [
                'key' => ['user_id' => $demoCustomer->id, 'mitra_id' => $mitras[3]->id, 'comment' => 'Parfumnya enak tidak menyengat dan bedcover jadi empuk seperti baru.'],
                'user_id' => $demoCustomer->id,
                'mitra_id' => $mitras[3]->id,
                'order_id' => null,
                'rating' => 4,
                'comment' => 'Parfumnya enak tidak menyengat dan bedcover jadi empuk seperti baru.',
                'reply' => 'Terima kasih review-nya Kak!',
                'status' => 'ok',
            ],
            [
                'key' => ['order_id' => $seededOrders['[DEMO-10] Pesanan selesai di Kinclong Shoe & Wash.']->id],
                'user_id' => $siti->id,
                'mitra_id' => $mitras[4]->id,
                'rating' => 5,
                'comment' => 'Sneakers putih saya balik kinclong lagi, noda membandel di midsole hilang total!',
                'reply' => 'Mantap Kak Siti, terima kasih sudah percayakan sepatunya ke Kinclong!',
                'status' => 'ok',
            ],
        ];

        foreach ($reviews as $rev) {
            Review::updateOrCreate(
                $rev['key'],
                [
                    'user_id' => $rev['user_id'],
                    'mitra_id' => $rev['mitra_id'],
                    'order_id' => $rev['order_id'] ?? ($rev['key']['order_id'] ?? null),
                    'rating' => $rev['rating'],
                    'comment' => $rev['comment'],
                    'reply' => $rev['reply'],
                    'status' => $rev['status'],
                    'approved_at' => now()->subDay(),
                ],
            );
        }

        // Seed thread percakapan chat dummy (idempoten: hanya jika tabel messages masih kosong)
        if (Message::count() === 0) {
            $mitraUtamaUser = $mitras[0]->user_id;
            $mitraDagoUser = $mitras[1]->user_id;

            $chatMessages = [
                [$demoCustomer->id, $mitraUtamaUser, 'Halo kak, untuk pesanan cuci express saya apakah bisa selesai sore ini?', 180],
                [$mitraUtamaUser, $demoCustomer->id, 'Halo Kak! Saat ini pakaian sedang tahap setrika uap, estimasi pukul 17.00 WIB kurir kami antar ya.', 165],
                [$demoCustomer->id, $mitraUtamaUser, 'Siap terima kasih kak, nanti kalau sudah dekat rumah boleh kabari di sini ya.', 150],
                [$mitraUtamaUser, $demoCustomer->id, 'Baik Kak, pasti kami kabari sebelum kurir berangkat. Terima kasih!', 140],

                [$demoCustomer->id, $mitraDagoUser, 'Permisi kak, apakah menerima cuci sepatu kanvas warna putih?', 95],
                [$mitraDagoUser, $demoCustomer->id, 'Halo Kak, menerima! Untuk deep clean sepatu kanvas Rp 28.000 estimasi 2 hari.', 80],

                [$andi->id, $mitraUtamaUser, 'Kak saya baru buat pesanan kiloan 3 kg, bisa dijemput jam 3 sore?', 45],
                [$mitraUtamaUser, $andi->id, 'Halo Kak Andi, pesanan sudah kami terima. Kurir akan menjemput pukul 15.00 WIB ya.', 30],
                [$andi->id, $mitraUtamaUser, 'Oke siap kak, tas cuciannya sudah saya taruh di teras depan.', 15],
            ];

            foreach ($chatMessages as [$senderId, $receiverId, $text, $minsAgo]) {
                $msg = Message::create([
                    'sender_id' => $senderId,
                    'receiver_id' => $receiverId,
                    'message' => $text,
                    'is_read' => true,
                ]);
                $ts = now()->subMinutes($minsAgo);
                $msg->forceFill(['created_at' => $ts, 'updated_at' => $ts])->saveQuietly();
            }
        }
    }
}
