<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Cache;
use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\RiwayatTransaksi;

class KasirController extends Controller
{
    public function transaksi(Request $request)
    {
        if (!Session::has('role') || Session::get('role') !== 'kasir') {
            return Redirect::to('/');
        }
        $barang = Cache::remember('barang_list_minimal', 5, function () {
            return Barang::select('id_barang','nama_barang','stok','harga_barang')
                ->orderBy('nama_barang')->get();
        });
        $transaksi = Session::get('transaksi', []);
        $totalBayar = 0;
        foreach ($transaksi as $item) {
            $totalBayar += $item['harga'] * $item['jumlah'];
        }
        return view('kasir.transaksi', [
            'barang' => $barang,
            'transaksi' => $transaksi,
            'totalBayar' => $totalBayar,
            'sukses' => $request->query('sukses'),
        ]);
    }

    public function tambah(Request $request)
    {
        if (!Session::has('role') || Session::get('role') !== 'kasir') return Redirect::to('/');
        $request->validate(['barang'=>'required','jumlah'=>'required|integer|min:1']);
        $idBarang = $request->input('barang');
        $jumlah = (int) $request->input('jumlah');
        $data = Barang::find($idBarang);
        
        if (!$data || $jumlah <= 0) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Barang tidak ditemukan atau jumlah tidak valid',
                ], 422);
            }
            return Redirect::route('kasir.transaksi');
        }
        
        $transaksi = Session::get('transaksi', []);
        
        // Generate ID transaksi jika belum ada (untuk transaksi baru)
        if (empty($transaksi) && !Session::has('id_transaksi_sementara')) {
            Session::put('id_transaksi_sementara', uniqid('trx'));
        }
        
        // Cek apakah barang sudah ada dalam transaksi
        $barangDitemukan = false;
        $totalJumlahBaru = $jumlah;
        
        foreach ($transaksi as $index => $item) {
            if ($item['id_barang'] === $idBarang) {
                // Barang sudah ada, tambahkan jumlahnya
                $totalJumlahBaru = $item['jumlah'] + $jumlah;
                
                // Validasi stok total
                if ($data->stok < $totalJumlahBaru) {
                    if ($request->expectsJson() || $request->ajax()) {
                        return response()->json([
                            'ok' => false,
                            'message' => 'Stok tidak mencukupi. Stok tersedia: ' . $data->stok . ', Jumlah yang diminta: ' . $totalJumlahBaru,
                        ], 422);
                    }
                    return Redirect::route('kasir.transaksi')
                        ->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $data->stok);
                }
                
                // Update jumlah barang yang sudah ada
                $transaksi[$index]['jumlah'] = $totalJumlahBaru;
                $barangDitemukan = true;
                break;
            }
        }
        
        // Jika barang belum ada, validasi stok dan tambahkan sebagai item baru
        if (!$barangDitemukan) {
            if ($data->stok < $jumlah) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'ok' => false,
                        'message' => 'Stok tidak mencukupi. Stok tersedia: ' . $data->stok,
                    ], 422);
                }
                return Redirect::route('kasir.transaksi')
                    ->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $data->stok);
            }
            
            // Tambahkan barang baru
            $transaksi[] = [
                'id_barang' => $data->id_barang,
                'nama_barang' => $data->nama_barang,
                'harga' => $data->harga_barang,
                'jumlah' => $jumlah,
                'tanggal' => date('Y-m-d'),
            ];
        }
        
        Session::put('transaksi', $transaksi);

        // Fast path for AJAX: return JSON for immediate UI update without full reload
        if ($request->expectsJson() || $request->ajax()) {
            $totalBayar = 0;
            $updatedItem = null;
            
            // Cari item yang diupdate/ditambahkan
            foreach ($transaksi as $item) {
                $totalBayar += $item['harga'] * $item['jumlah'];
                if ($item['id_barang'] === $idBarang) {
                    $updatedItem = $item;
                }
            }
            
            $idTransaksi = Session::get('id_transaksi_sementara', uniqid('trx'));
            return response()->json([
                'ok' => true,
                'item' => $updatedItem,
                'totalBayar' => $totalBayar,
                'count' => count($transaksi),
                'id_transaksi' => $idTransaksi,
                'isUpdate' => $barangDitemukan, // Flag untuk update atau tambah baru
            ]);
        }

        return Redirect::route('kasir.transaksi');
    }

    public function reset()
    {
        Session::forget('transaksi');
        Session::put('transaksi', []);
        return Redirect::route('kasir.transaksi');
    }

    public function bayar()
    {
        if (!Session::has('role') || Session::get('role') !== 'kasir') {
            return Redirect::to('/');
        }
        
        $transaksi = Session::get('transaksi', []);
        
        // Validasi: pastikan ada item dalam transaksi
        if (empty($transaksi)) {
            return Redirect::route('kasir.transaksi')
                ->with('error', 'Tidak ada item dalam transaksi. Silakan tambahkan barang terlebih dahulu.');
        }
        
        $usernameKasir = Session::get('username');
        $tanggalWaktu = date('Y-m-d H:i:s'); // Simpan dengan jam real-time
        
        // Gunakan ID transaksi yang sama untuk semua item dalam satu transaksi
        // Ambil dari session atau generate baru
        $idTransaksi = Session::get('id_transaksi_sementara', uniqid('trx'));
        
        try {
            foreach ($transaksi as $item) {
                // Validasi stok sebelum menyimpan
                $barang = Barang::find($item['id_barang']);
                if (!$barang) {
                    return Redirect::route('kasir.transaksi')
                        ->with('error', 'Barang dengan ID ' . $item['id_barang'] . ' tidak ditemukan.');
                }
                
                if ($barang->stok < $item['jumlah']) {
                    return Redirect::route('kasir.transaksi')
                        ->with('error', 'Stok ' . $barang->nama_barang . ' tidak mencukupi. Stok tersedia: ' . $barang->stok);
                }
                
                // Simpan transaksi dengan id_transaksi yang sama untuk semua item
                Transaksi::create([
                    'id_transaksi' => $idTransaksi,
                    'tanggal' => date('Y-m-d'), // Untuk tabel transaksi tetap date saja
                    'username_kasir' => $usernameKasir,
                    'id_barang' => $item['id_barang'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga'],
                ]);
                
                // Simpan riwayat transaksi dengan id_transaksi yang sama dan waktu real-time
                RiwayatTransaksi::create([
                    'id_transaksi' => $idTransaksi,
                    'tanggal' => $tanggalWaktu, // Simpan dengan jam
                    'nama_barang' => $item['nama_barang'],
                    'harga' => $item['harga'],
                    'jumlah' => $item['jumlah'],
                    'total' => $item['harga'] * $item['jumlah'],
                ]);
                
                // Update stok barang
                $barang->decrement('stok', $item['jumlah']);
            }
            
            // Clear cache barang list karena stok berubah
            Cache::forget('barang_list_minimal');
            
            // Hapus session transaksi setelah berhasil
            Session::forget('transaksi');
            Session::forget('id_transaksi_sementara');
            Session::put('transaksi', []);
            
            return Redirect::route('kasir.transaksi', ['sukses' => 1]);
            
        } catch (\Exception $e) {
            // Jika terjadi error, kembalikan ke halaman transaksi dengan pesan error
            return Redirect::route('kasir.transaksi')
                ->with('error', 'Terjadi kesalahan saat menyelesaikan transaksi: ' . $e->getMessage());
        }
    }
}


