<table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;">
    <thead>
        <tr style="background-color:#c0d6e4; font-weight:bold; text-align:center;">
            <th colspan="7" style="font-size:16px; padding:10px;">LAPORAN PENJUALAN</th>
        </tr>
        <tr style="background-color:#e2f0fb; font-weight:bold; text-align:center;">
            <th>KASIR</th>
            <th>NO TRANSAKSI</th>
            <th>BARANG</th>
            <th>JUMLAH</th>
            <th>HARGA</th>
            <th>TOTAL</th>
            <th>TANGGAL</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $row)
            <tr>
                <td>{{ $row->nama_kasir }}</td>
                <td>{{ $row->id_transaksi }}</td>
                <td>{{ $row->nama_barang }}</td>
                <td>{{ $row->jumlah }}</td>
                <td>Rp. {{ number_format($row->harga, 0, ',', '.') }}</td>
                <td>Rp. {{ number_format($row->total, 0, ',', '.') }}</td>
                <td>{{ $row->tanggal }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align:center;">Tidak ada data transaksi.</td>
            </tr>
        @endforelse
    </tbody>
</table>


