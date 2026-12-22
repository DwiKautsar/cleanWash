<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('phone')->unique();
                $table->string('role', 20)->default('user');
                $table->string('status', 20)->default('active');
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table) {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        if (! Schema::hasTable('sessions')) {
            Schema::create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->foreignId('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }

        if (! Schema::hasTable('cache')) {
            Schema::create('cache', function (Blueprint $table) {
                $table->string('key')->primary();
                $table->mediumText('value');
                $table->integer('expiration');
            });
        }

        if (! Schema::hasTable('cache_locks')) {
            Schema::create('cache_locks', function (Blueprint $table) {
                $table->string('key')->primary();
                $table->string('owner');
                $table->integer('expiration');
            });
        }

        if (! Schema::hasTable('jobs')) {
            Schema::create('jobs', function (Blueprint $table) {
                $table->id();
                $table->string('queue')->index();
                $table->longText('payload');
                $table->unsignedTinyInteger('attempts');
                $table->unsignedInteger('reserved_at')->nullable();
                $table->unsignedInteger('available_at');
                $table->unsignedInteger('created_at');
            });
        }

        if (! Schema::hasTable('job_batches')) {
            Schema::create('job_batches', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('name');
                $table->integer('total_jobs');
                $table->integer('pending_jobs');
                $table->integer('failed_jobs');
                $table->longText('failed_job_ids');
                $table->mediumText('options')->nullable();
                $table->integer('cancelled_at')->nullable();
                $table->integer('created_at');
                $table->integer('finished_at')->nullable();
            });
        }

        if (! Schema::hasTable('failed_jobs')) {
            Schema::create('failed_jobs', function (Blueprint $table) {
                $table->id();
                $table->string('uuid')->unique();
                $table->text('connection');
                $table->text('queue');
                $table->longText('payload');
                $table->longText('exception');
                $table->timestamp('failed_at')->useCurrent();
            });
        }

        if (! Schema::hasTable('user_addresses')) {
            Schema::create('user_addresses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('label');
                $table->string('recipient_name');
                $table->string('phone');
                $table->text('address');
                $table->string('province')->nullable();
                $table->string('city')->nullable();
                $table->string('postal_code')->nullable();
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->boolean('is_primary')->default(false);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('mitra_laundries')) {
            Schema::create('mitra_laundries', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('owner_name');
                $table->string('store_name');
                $table->string('email')->nullable();
                $table->string('phone');
                $table->text('description')->nullable();
                $table->text('address')->nullable();
                $table->string('village')->nullable();
                $table->string('district')->nullable();
                $table->string('city')->nullable();
                $table->string('province')->nullable();
                $table->string('postal_code')->nullable();
                $table->string('logo')->nullable();
                $table->text('store_photos')->nullable();
                $table->string('ktp')->nullable();
                $table->string('nib')->nullable();
                $table->string('npwp')->nullable();
                $table->string('status', 30)->default('draft');
                $table->text('rejection_reason')->nullable();
                $table->text('operational_days')->nullable();
                $table->string('open_time')->nullable();
                $table->string('close_time')->nullable();
                $table->integer('service_radius')->nullable();
                $table->decimal('pickup_fee', 12, 2)->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('mitra_store_photos')) {
            Schema::create('mitra_store_photos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mitra_laundry_id')->constrained('mitra_laundries')->onDelete('cascade');
                $table->string('photo');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('mitra_business_photos')) {
            Schema::create('mitra_business_photos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mitra_laundry_id')->constrained('mitra_laundries')->onDelete('cascade');
                $table->string('photo');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('laundry_services')) {
            Schema::create('laundry_services', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mitra_laundry_id')->constrained('mitra_laundries')->onDelete('cascade');
                $table->string('service_name');
                $table->integer('base_price')->default(0);
                $table->integer('estimated_days')->default(2);
                $table->decimal('minimum_order', 8, 2)->default(1);
                $table->decimal('maximum_order', 8, 2)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('mitra_laundry_id')->constrained('mitra_laundries')->onDelete('cascade');
                $table->string('order_code')->unique();
                $table->string('status', 50)->default('masuk');
                $table->date('tanggal_pickup')->nullable();
                $table->string('waktu_pickup')->nullable();
                $table->text('alamat_pickup')->nullable();
                $table->text('alamat_pengantaran')->nullable();
                $table->string('foto_barang')->nullable();
                $table->string('foto_pengantaran')->nullable();
                $table->text('catatan')->nullable();
                $table->text('alasan_gagal')->nullable();
                $table->text('alasan_batal')->nullable();
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->decimal('ongkir', 12, 2)->default(0);
                $table->decimal('diskon', 12, 2)->default(0);
                $table->decimal('total_bayar', 12, 2)->default(0);
                $table->string('metode_bayar', 50)->default('cod');
                $table->string('status_bayar', 50)->default('belum');
                $table->string('snap_token')->nullable();
                $table->decimal('berat_aktual', 8, 2)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
                $table->string('nama_layanan');
                $table->string('jenis_layanan')->default('kiloan');
                $table->decimal('harga_per_kg', 12, 2)->default(0);
                $table->decimal('harga_satuan', 12, 2)->default(0);
                $table->decimal('estimasi_berat', 8, 2)->default(0);
                $table->decimal('berat_aktual', 8, 2)->nullable();
                $table->integer('qty')->default(1);
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('order_status_histories')) {
            Schema::create('order_status_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
                $table->unsignedBigInteger('changed_by')->nullable();
                $table->string('role_changer')->nullable();
                $table->string('status_lama')->nullable();
                $table->string('status_baru');
                $table->text('catatan')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }

        if (! Schema::hasTable('messages')) {
            Schema::create('messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('receiver_id')->constrained('users')->onDelete('cascade');
                $table->text('message');
                $table->boolean('is_read')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('laundry_services');
        Schema::dropIfExists('mitra_business_photos');
        Schema::dropIfExists('mitra_store_photos');
        Schema::dropIfExists('mitra_laundries');
        Schema::dropIfExists('user_addresses');
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
