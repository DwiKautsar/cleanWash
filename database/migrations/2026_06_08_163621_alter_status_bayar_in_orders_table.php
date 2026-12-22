<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Alter ENUM only on MySQL; SQLite already uses string columns from the base migration.
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status_bayar ENUM('belum', 'lunas', 'menunggu_timbangan') DEFAULT 'belum'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status_bayar ENUM('belum', 'lunas') DEFAULT 'belum'");
        }
    }
};
