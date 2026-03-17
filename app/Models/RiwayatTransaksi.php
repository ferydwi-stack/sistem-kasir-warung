<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatTransaksi extends Model
{
    protected $table = 'riwayat_transaksi';
    public $timestamps = false;

    protected $fillable = [
        'id_transaksi',
        'tanggal',
        'nama_barang',
        'harga',
        'jumlah',
        'total',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'harga' => 'decimal:2',
        'jumlah' => 'integer',
        'total' => 'decimal:2',
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }
}

