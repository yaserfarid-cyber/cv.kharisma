<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('transaksis')) {
            Schema::table('transaksis', function (Blueprint $table) {
                if (!Schema::hasColumn('transaksis', 'tanggal_mulai')) {
                    $table->date('tanggal_mulai')->nullable()->after('tanggal_transaksi');
                }
                if (!Schema::hasColumn('transaksis', 'tanggal_selesai')) {
                    $table->date('tanggal_selesai')->nullable()->after('tanggal_mulai');
                }
                if (!Schema::hasColumn('transaksis', 'catatan')) {
                    $table->text('catatan')->nullable()->after('status_transaksi');
                }
            });
        }

        if (Schema::hasTable('detail_transaksis') && Schema::hasColumn('detail_transaksis', 'paket_id')) {
            DB::statement('ALTER TABLE detail_transaksis MODIFY paket_id BIGINT UNSIGNED NULL');
        }

        if (Schema::hasTable('pembayarans')) {
            DB::statement('ALTER TABLE pembayarans MODIFY tanggal_bayar DATE NULL DEFAULT NULL');
            DB::statement('ALTER TABLE pembayarans MODIFY metode_bayar VARCHAR(50) NULL DEFAULT NULL');
            DB::statement('ALTER TABLE pembayarans MODIFY jumlah_bayar DECIMAL(15,2) NULL DEFAULT 0.00');
            DB::statement("ALTER TABLE pembayarans MODIFY status_bayar VARCHAR(50) NULL DEFAULT 'belum dibayar'");
        }
    }

    public function down(): void
    {
        // Tidak dibalik otomatis agar data lama tetap aman.
    }
};
