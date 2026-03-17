<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;
use App\Models\RiwayatTransaksi;

class KasirPagesController extends Controller
{
    public function produk()
    {
        if (!Session::has('role') || Session::get('role') !== 'kasir') return Redirect::to('/');
        $barang = Cache::remember('barang_list_kasir_paginated_' . (request('page', 1)), 5, function () {
            return Barang::select('id_barang','nama_barang','stok','harga_barang')
                ->orderBy('nama_barang')
                ->paginate(25);
        });
        return view('kasir.kelola_produk', compact('barang'));
    }

    public function riwayat(Request $request)
    {
        if (!Session::has('role') || Session::get('role') !== 'kasir') return Redirect::to('/');
        $tanggal = $request->query('tanggal','');
        
        // Query untuk mengelompokkan berdasarkan id_transaksi
        // Semua barang dalam satu transaksi digabung menjadi satu baris
        $query = RiwayatTransaksi::select(
            'id_transaksi',
            'tanggal',
            DB::raw('GROUP_CONCAT(CONCAT(nama_barang, " (", jumlah, "x)") ORDER BY nama_barang SEPARATOR ", ") as nama_barang'),
            DB::raw('SUM(jumlah) as jumlah'),
            DB::raw('SUM(total) as total')
        )
        ->groupBy('id_transaksi', 'tanggal');
        
        if (!empty($tanggal)) {
            $query->whereDate('tanggal', $tanggal);
        }
        
        $result = $query->orderByDesc('tanggal')
            ->orderBy('id_transaksi')
            ->paginate(25);
        
        return view('kasir.riwayat', ['data'=>$result, 'tanggal'=>$tanggal]);
    }
}


