<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Cache;
use App\Models\Barang;
use App\Models\Transaksi;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!Session::has('role') || Session::get('role') !== 'admin') {
            return Redirect::to('/');
        }

        $stokRendah = Cache::remember('admin_stok_rendah', 30, function () {
            return Barang::select('id_barang', 'nama_barang', 'stok')
                ->where('stok', '<', 10)
                ->orderBy('stok')
                ->get();
        });

        $tanggalHariIni = date('Y-m-d');
        [$pendapatanHariIni, $transaksiHariIni] = Cache::remember('admin_hari_ini_'.$tanggalHariIni, 30, function () use ($tanggalHariIni) {
            $pendapatan = (float) (Transaksi::where('tanggal', $tanggalHariIni)
                ->selectRaw('SUM(jumlah * harga_satuan) as total')->value('total') ?? 0);
            $trx = (int) (Transaksi::where('tanggal', $tanggalHariIni)
                ->distinct('id_transaksi')->count('id_transaksi') ?? 0);
            return [$pendapatan, $trx];
        });

        $bulanIni = date('m');
        $tahunIni = date('Y');
        [$pendapatanBulanIni, $transaksiBulanIni] = Cache::remember("admin_bulan_{$tahunIni}_{$bulanIni}", 30, function () use ($bulanIni, $tahunIni) {
            $pendapatan = (float) (Transaksi::whereMonth('tanggal', $bulanIni)->whereYear('tanggal', $tahunIni)
                ->selectRaw('SUM(jumlah * harga_satuan) as total')->value('total') ?? 0);
            $trx = (int) (Transaksi::whereMonth('tanggal', $bulanIni)->whereYear('tanggal', $tahunIni)
                ->distinct('id_transaksi')->count('id_transaksi') ?? 0);
            return [$pendapatan, $trx];
        });

        [$pendapatanTahunIni, $transaksiTahunIni] = Cache::remember("admin_tahun_{$tahunIni}", 30, function () use ($tahunIni) {
            $pendapatan = (float) (Transaksi::whereYear('tanggal', $tahunIni)
                ->selectRaw('SUM(jumlah * harga_satuan) as total')->value('total') ?? 0);
            $trx = (int) (Transaksi::whereYear('tanggal', $tahunIni)
                ->distinct('id_transaksi')->count('id_transaksi') ?? 0);
            return [$pendapatan, $trx];
        });

        // Barang terlaris hari ini
        $barangTerlarisHariIni = Cache::remember('admin_barang_terlaris_hari_ini_'.$tanggalHariIni, 30, function () use ($tanggalHariIni) {
            return Transaksi::join('barang', 'transaksi.id_barang', '=', 'barang.id_barang')
                ->where('transaksi.tanggal', $tanggalHariIni)
                ->select('barang.id_barang', 'barang.nama_barang')
                ->selectRaw('SUM(transaksi.jumlah) as total_terjual')
                ->groupBy('barang.id_barang', 'barang.nama_barang')
                ->orderByDesc('total_terjual')
                ->limit(5)
                ->get();
        });

        $grafik7Hari = Cache::remember('admin_grafik_7_hari', 30, function () {
            $arr = [];
            for ($i = 6; $i >= 0; $i--) {
                $tanggal = date('Y-m-d', strtotime("-$i days"));
                $pendapatan = (float) (Transaksi::where('tanggal', $tanggal)
                    ->selectRaw('SUM(jumlah * harga_satuan) as total')->value('total') ?? 0);
                $arr[] = [
                    'tanggal' => date('d/m', strtotime($tanggal)),
                    'pendapatan' => $pendapatan,
                ];
            }
            return $arr;
        });

        $grafik12Bulan = Cache::remember('admin_grafik_12_bulan', 30, function () {
            $arr = [];
            for ($i = 11; $i >= 0; $i--) {
                $tanggalAwal = date('Y-m-01', strtotime("-$i months"));
                $tanggalAkhir = date('Y-m-t', strtotime("-$i months"));
                $pendapatan = (float) (Transaksi::whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
                    ->selectRaw('SUM(jumlah * harga_satuan) as total')->value('total') ?? 0);
                $arr[] = [
                    'bulan' => date('M Y', strtotime($tanggalAwal)),
                    'pendapatan' => $pendapatan,
                ];
            }
            return $arr;
        });

        return view('admin.dashboard', [
            'stok_rendah' => $stokRendah,
            'pendapatan_hari_ini' => $pendapatanHariIni,
            'transaksi_hari_ini' => $transaksiHariIni,
            'pendapatan_bulan_ini' => $pendapatanBulanIni,
            'transaksi_bulan_ini' => $transaksiBulanIni,
            'pendapatan_tahun_ini' => $pendapatanTahunIni,
            'transaksi_tahun_ini' => $transaksiTahunIni,
            'barang_terlaris_hari_ini' => $barangTerlarisHariIni,
            'grafik_7_hari' => $grafik7Hari,
            'grafik_12_bulan' => $grafik12Bulan,
        ]);
    }
}


