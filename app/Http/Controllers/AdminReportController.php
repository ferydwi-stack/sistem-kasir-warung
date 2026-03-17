<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        if (!Session::has('role') || Session::get('role') !== 'admin') {
            return Redirect::to('/');
        }
        $periode = $request->query('periode', 'hari');
        $tanggal = $request->query('tanggal', date('Y-m-d'));
        $cariBarang = $request->query('cari_barang', '');
        $cariTransaksi = $request->query('cari_transaksi', '');

        $query = DB::table('transaksi as t')
            ->join('kasir as k', 't.username_kasir', '=', 'k.username')
            ->join('barang as b', 't.id_barang', '=', 'b.id_barang')
            ->select('t.id_transaksi','t.tanggal','k.nama as nama_kasir','b.nama_barang','t.jumlah','t.harga_satuan as harga', DB::raw('(t.jumlah * t.harga_satuan) as total'))
            ->orderByDesc('t.tanggal');

        if (!empty($cariTransaksi)) {
            $query->where('t.id_transaksi','like',"%$cariTransaksi%");
        } else {
            $tanggalObj = date('Y-m-d', strtotime($tanggal));
            if ($periode === 'hari') {
                $query->whereDate('t.tanggal', $tanggalObj);
            } elseif ($periode === 'minggu') {
                $dayOfWeek = date('w', strtotime($tanggal));
                $weekStart = date('Y-m-d', strtotime("-$dayOfWeek days", strtotime($tanggal)));
                $weekEnd = date('Y-m-d', strtotime("+6 days", strtotime($weekStart)));
                $query->whereBetween('t.tanggal', [$weekStart, $weekEnd]);
            } elseif ($periode === 'bulan') {
                $bulan = date('m', strtotime($tanggal));
                $tahun = date('Y', strtotime($tanggal));
                $query->whereRaw('MONTH(t.tanggal) = ?', [$bulan])
                      ->whereRaw('YEAR(t.tanggal) = ?', [$tahun]);
            } elseif ($periode === 'tahun') {
                $tahun = date('Y', strtotime($tanggal));
                $query->whereRaw('YEAR(t.tanggal) = ?', [$tahun]);
            }
        }

        if (!empty($cariBarang)) {
            $query->where('b.nama_barang','like',"%$cariBarang%");
        }

        $result = $query->limit(50)->get();

        $summary = DB::table('transaksi as t')
            ->join('barang as b', 't.id_barang', '=', 'b.id_barang');
        // Apply same filters
        if (!empty($cariTransaksi)) {
            $summary->where('t.id_transaksi','like',"%$cariTransaksi%");
        } else {
            $tanggalObj = date('Y-m-d', strtotime($tanggal));
            if ($periode === 'hari') {
                $summary->whereDate('t.tanggal', $tanggalObj);
            } elseif ($periode === 'minggu') {
                $dayOfWeek = date('w', strtotime($tanggal));
                $weekStart = date('Y-m-d', strtotime("-$dayOfWeek days", strtotime($tanggal)));
                $weekEnd = date('Y-m-d', strtotime("+6 days", strtotime($weekStart)));
                $summary->whereBetween('t.tanggal', [$weekStart, $weekEnd]);
            } elseif ($periode === 'bulan') {
                $bulan = date('m', strtotime($tanggal));
                $tahun = date('Y', strtotime($tanggal));
                $summary->whereRaw('MONTH(t.tanggal) = ?', [$bulan])
                        ->whereRaw('YEAR(t.tanggal) = ?', [$tahun]);
            } elseif ($periode === 'tahun') {
                $tahun = date('Y', strtotime($tanggal));
                $summary->whereRaw('YEAR(t.tanggal) = ?', [$tahun]);
            }
        }
        if (!empty($cariBarang)) {
            $summary->where('b.nama_barang','like',"%$cariBarang%");
        }
        $summary = $summary->selectRaw('SUM(t.jumlah * t.harga_satuan) AS total_keuntungan, SUM(t.jumlah) AS total_barang_terjual')->first();

        // Grafik data
        $grafik_data = [];
        if ($periode === 'hari') {
            $tanggalObj = date('Y-m-d', strtotime($tanggal));
            for ($i=6; $i>=0; $i--) {
                $tanggal_hari = date('Y-m-d', strtotime("-$i days", strtotime($tanggalObj)));
                $pendapatan = (float) (DB::table('transaksi')->whereDate('tanggal', $tanggal_hari)
                    ->selectRaw('SUM(jumlah * harga_satuan) AS total')->value('total') ?? 0);
                $grafik_data[] = ['label'=>date('d/m', strtotime($tanggal_hari)), 'pendapatan'=>$pendapatan];
            }
        } elseif ($periode === 'minggu') {
            $dayOfWeek = date('w', strtotime($tanggal));
            $weekStart = date('Y-m-d', strtotime("-$dayOfWeek days", strtotime($tanggal)));
            for ($i=0;$i<7;$i++) {
                $tanggal_minggu = date('Y-m-d', strtotime("+$i days", strtotime($weekStart)));
                $pendapatan = (float) (DB::table('transaksi')->whereDate('tanggal', $tanggal_minggu)
                    ->selectRaw('SUM(jumlah * harga_satuan) AS total')->value('total') ?? 0);
                $grafik_data[] = ['label'=>date('d/m', strtotime($tanggal_minggu)), 'pendapatan'=>$pendapatan];
            }
        } elseif ($periode === 'bulan') {
            $bulan = date('m', strtotime($tanggal));
            $tahun = date('Y', strtotime($tanggal));
            $jumlah_hari = date('t', strtotime("$tahun-$bulan-01"));
            for ($i=1;$i<=$jumlah_hari;$i++) {
                $tanggal_bulan = date('Y-m-d', strtotime("$tahun-$bulan-$i"));
                $pendapatan = (float) (DB::table('transaksi')->whereDate('tanggal', $tanggal_bulan)
                    ->selectRaw('SUM(jumlah * harga_satuan) AS total')->value('total') ?? 0);
                $grafik_data[] = ['label'=>date('d', strtotime($tanggal_bulan)), 'pendapatan'=>$pendapatan];
            }
        } elseif ($periode === 'tahun') {
            $tahun = date('Y', strtotime($tanggal));
            for ($i=1;$i<=12;$i++) {
                $bulan_nama = date('M', strtotime("$tahun-$i-01"));
                $tanggal_awal = date('Y-m-01', strtotime("$tahun-$i-01"));
                $tanggal_akhir = date('Y-m-t', strtotime("$tahun-$i-01"));
                $pendapatan = (float) (DB::table('transaksi')->whereBetween('tanggal', [$tanggal_awal, $tanggal_akhir])
                    ->selectRaw('SUM(jumlah * harga_satuan) AS total')->value('total') ?? 0);
                $grafik_data[] = ['label'=>$bulan_nama, 'pendapatan'=>$pendapatan];
            }
        }

        return view('admin.laporan_penjualan', [
            'data' => $result,
            'periode' => $periode,
            'tanggal' => $tanggal,
            'cariBarang' => $cariBarang,
            'cariTransaksi' => $cariTransaksi,
            'totalKeuntungan' => (float) ($summary->total_keuntungan ?? 0),
            'totalBarangTerjual' => (int) ($summary->total_barang_terjual ?? 0),
            'grafik_data' => $grafik_data,
        ]);
    }

    public function exportExcel(Request $request)
    {
        if (!Session::has('role') || Session::get('role') !== 'admin') {
            return Redirect::to('/');
        }
        // Reuse index filters
        $html = view('admin.export_excel', $this->index($request)->getData())->render();
        $fileName = 'laporan_penjualan.xls';
        return new Response($html, 200, [
            'Content-Type' => 'application/vnd-ms-excel',
            'Content-Disposition' => 'attachment; filename='.$fileName,
        ]);
    }
}


