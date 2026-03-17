<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\Kasir;
use App\Models\Barang;
use Illuminate\Support\Facades\DB;

class ImportDataSeeder extends Seeder
{
    public function run(): void
    {
        // Insert Admin
        Admin::updateOrCreate(
            ['username' => 'vitamin'],
            ['password' => '$2y$10$y4TYhVBfFCPPwgGD0uVcQeGx8mGOV8IUZKkhRUKDObpPN2.AVoNXu']
        );

        // Insert Kasir
        Kasir::updateOrCreate(
            ['username' => 'amar'],
            [
                'password' => '123',
                'nama' => 'amar',
                'tanggal_masuk' => '2025-05-23',
                'status' => 'offline'
            ]
        );

        Kasir::updateOrCreate(
            ['username' => 'fery'],
            [
                'password' => 'fery',
                'nama' => 'fery',
                'tanggal_masuk' => '2025-05-23',
                'status' => 'offline'
            ]
        );

        // Insert Barang
        $barang = [
            ['id_barang' => 'B1', 'nama_barang' => 'Polo Pendek', 'stok' => 10, 'harga_barang' => 100000.00],
            ['id_barang' => 'B5', 'nama_barang' => 'Kaos Oversize', 'stok' => 0, 'harga_barang' => 75000.00],
            ['id_barang' => 'C1', 'nama_barang' => 'Celana Pendek', 'stok' => 1, 'harga_barang' => 120000.00],
            ['id_barang' => 'C2', 'nama_barang' => 'Celana Panjang', 'stok' => 2, 'harga_barang' => 150000.00],
            ['id_barang' => 'S1', 'nama_barang' => 'Sepatu Converse', 'stok' => 10, 'harga_barang' => 500000.00],
        ];

        foreach ($barang as $item) {
            Barang::updateOrCreate(
                ['id_barang' => $item['id_barang']],
                $item
            );
        }

        $this->command->info('Data berhasil diimport!');
        $this->command->info('Admin: username=vitamin (password sudah di-hash)');
        $this->command->info('Kasir: username=amar, password=123');
        $this->command->info('Kasir: username=fery, password=fery');
    }
}
