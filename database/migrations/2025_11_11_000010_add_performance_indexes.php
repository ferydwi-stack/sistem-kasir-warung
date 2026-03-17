<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // transaksi: sering difilter/diurutkan berdasarkan tanggal, id_barang, username_kasir
        Schema::table('transaksi', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksi', 'tanggal')) {
                return;
            }
            $table->index('tanggal', 'transaksi_tanggal_index');
            $table->index('id_barang', 'transaksi_id_barang_index');
            $table->index('username_kasir', 'transaksi_username_kasir_index');
        });

        // barang: pencarian berdasarkan nama_barang dan stok rendah
        Schema::table('barang', function (Blueprint $table) {
            if (Schema::hasColumn('barang', 'nama_barang')) {
                $table->index('nama_barang', 'barang_nama_index');
            }
            if (Schema::hasColumn('barang', 'stok')) {
                $table->index('stok', 'barang_stok_index');
            }
        });

        // kasir: filter status/username
        Schema::table('kasir', function (Blueprint $table) {
            if (Schema::hasColumn('kasir', 'status')) {
                $table->index('status', 'kasir_status_index');
            }
        });

        // riwayat_transaksi: laporan per tanggal
        if (Schema::hasTable('riwayat_transaksi')) {
            Schema::table('riwayat_transaksi', function (Blueprint $table) {
                if (Schema::hasColumn('riwayat_transaksi', 'tanggal')) {
                    $table->index('tanggal', 'riwayat_tanggal_index');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropIndex('transaksi_tanggal_index');
            $table->dropIndex('transaksi_id_barang_index');
            $table->dropIndex('transaksi_username_kasir_index');
        });
        Schema::table('barang', function (Blueprint $table) {
            $table->dropIndex('barang_nama_index');
            $table->dropIndex('barang_stok_index');
        });
        Schema::table('kasir', function (Blueprint $table) {
            $table->dropIndex('kasir_status_index');
        });
        if (Schema::hasTable('riwayat_transaksi')) {
            Schema::table('riwayat_transaksi', function (Blueprint $table) {
                $table->dropIndex('riwayat_tanggal_index');
            });
        }
    }
};


