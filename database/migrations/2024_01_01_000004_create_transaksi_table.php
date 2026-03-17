<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->string('id_transaksi', 20)->primary();
            $table->date('tanggal')->nullable();

            // Relasi ke kasir
            $table->string('username_kasir', 50)->nullable();
            $table->foreign('username_kasir')
                ->references('username')
                ->on('kasir')
                ->onDelete('set null');

            // Relasi ke barang
            $table->string('id_barang', 20)->nullable();
            $table->foreign('id_barang')
                ->references('id_barang')
                ->on('barang')
                ->onDelete('set null'); // ✅ Aman saat hapus barang

            // Data transaksi
            $table->integer('jumlah')->nullable();
            $table->decimal('harga_satuan', 10, 2)->nullable();

            // Index untuk performa
            $table->index(['id_barang', 'username_kasir']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
