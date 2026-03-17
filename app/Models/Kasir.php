<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kasir extends Model
{
    protected $table = 'kasir';
    protected $primaryKey = 'username';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
        'nama',
        'tanggal_masuk',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'username_kasir', 'username');
    }
}

