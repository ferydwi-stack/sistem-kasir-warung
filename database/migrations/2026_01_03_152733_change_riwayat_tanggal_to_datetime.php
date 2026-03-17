<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('riwayat_transaksi') && Schema::hasColumn('riwayat_transaksi', 'tanggal')) {
            Schema::table('riwayat_transaksi', function (Blueprint $table) {
                $table->dateTime('tanggal')->nullable()->change();
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('riwayat_transaksi') && Schema::hasColumn('riwayat_transaksi', 'tanggal')) {
            Schema::table('riwayat_transaksi', function (Blueprint $table) {
                $table->date('tanggal')->nullable()->change();
        });
        }
    }
};
