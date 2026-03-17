<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('riwayat_transaksi')) {
            Schema::create('riwayat_transaksi', function (Blueprint $table) {
                $table->string('id_transaksi', 20)->nullable();
                $table->date('tanggal')->nullable();
                $table->string('nama_barang', 100)->nullable();
                $table->decimal('harga', 10, 2)->nullable();
                $table->integer('jumlah')->nullable();
                $table->decimal('total', 10, 2)->nullable();
                
                $table->foreign('id_transaksi')
                    ->references('id_transaksi')
                    ->on('transaksi');
                    
                $table->index('id_transaksi');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_transaksi');
    }
};

