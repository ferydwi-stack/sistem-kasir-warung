<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_barang',
        'nama_barang',
        'stok',
        'harga_barang',
    ];

    protected $casts = [
        'stok' => 'integer',
        'harga_barang' => 'decimal:2',
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_barang', 'id_barang');
    }
}

