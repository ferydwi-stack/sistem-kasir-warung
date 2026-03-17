<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Penjualan - Sistem Kasir Warung Bu Sri</title>
  @include('components.app-head')
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="m-0 p-0 font-sans bg-gray-100">
  <!-- Header -->
  <div class="bg-white shadow-md flex items-center gap-4 p-4">
    <img src="{{ asset('logo/logo_login.jpg') }}" alt="Logo" class="h-12 w-auto">
    <h5 class="text-lg font-bold text-gray-800">WARUNG BU SRI - SISTEM KASIR ADMIN</h5>
  </div>

  <div class="flex h-[calc(100vh-80px)]">
    <!-- Sidebar -->
    <div class="w-48 bg-gray-800 text-white flex flex-col h-full">
      <div class="p-4 font-bold text-lg border-b border-gray-700">Admin</div>
      <div class="flex-1 flex flex-col p-2">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 p-3 rounded hover:bg-gray-700 transition-colors text-gray-300 hover:text-white">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
          </svg> Dashboard
        </a>
        <a href="{{ route('admin.produk') }}" class="flex items-center gap-3 p-3 rounded hover:bg-gray-700 transition-colors text-gray-300 hover:text-white">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
          </svg> Kelola Produk
        </a>
        <a href="#" class="flex items-center gap-3 p-3 rounded bg-gray-700 text-white">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
          </svg> Laporan Penjualan
        </a>
        <a href="{{ route('admin.kelola_akun') }}" class="flex items-center gap-3 p-3 rounded hover:bg-gray-700 transition-colors text-gray-300 hover:text-white">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
          </svg> Kelola Akun
        </a>
        <div class="mt-auto pt-3">
          <form method="post" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center gap-3 p-3 rounded hover:bg-gray-700 transition-colors text-gray-300 hover:text-white w-full text-left bg-transparent border-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
              </svg> Log out
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <main class="flex-1 p-6 overflow-y-auto">
      <h3 class="text-2xl font-bold mb-6 text-gray-800">Laporan Penjualan</h3>

      <!-- Filter Form -->
      <form method="GET" class="mb-6 flex flex-wrap gap-4 items-end bg-white p-4 rounded-lg shadow">
        <div class="flex-1 min-w-[200px]">
          <label class="block text-sm font-medium text-gray-700 mb-2">Periode</label>
          <select name="periode" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">-- Pilih Periode --</option>
            <option value="hari" {{ $periode=='hari'?'selected':'' }}>Harian</option>
            <option value="minggu" {{ $periode=='minggu'?'selected':'' }}>Mingguan</option>
            <option value="bulan" {{ $periode=='bulan'?'selected':'' }}>Bulanan</option>
            <option value="tahun" {{ $periode=='tahun'?'selected':'' }}>Tahunan</option>
          </select>
        </div>
        <div class="flex-1 min-w-[200px]">
          <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
          <input type="date" name="tanggal" value="{{ $tanggal }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="flex-1 min-w-[200px]">
          <label class="block text-sm font-medium text-gray-700 mb-2">Cari Barang</label>
          <input type="text" name="cari_barang" placeholder="Cari Nama Barang" value="{{ $cariBarang }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="flex-1 min-w-[200px]">
          <label class="block text-sm font-medium text-gray-700 mb-2">Cari Transaksi</label>
          <input type="text" name="cari_transaksi" placeholder="Cari No Transaksi" value="{{ $cariTransaksi }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="flex gap-2">
          <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">FILTER</button>
          <a href="{{ route('admin.laporan.export', request()->query()) }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition-colors">📄 Export Excel</a>
        </div>
      </form>

      <!-- Summary Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="bg-green-500 text-white rounded-lg p-6 shadow-lg">
          <h4 class="text-lg font-bold mb-2">Total Keuntungan</h4>
          <p class="text-2xl font-bold">Rp. {{ number_format($totalKeuntungan, 0, ',', '.') }}</p>
        </div>
        <div class="bg-yellow-500 text-white rounded-lg p-6 shadow-lg">
          <h4 class="text-lg font-bold mb-2">Total Barang Terjual</h4>
          <p class="text-2xl font-bold">{{ number_format($totalBarangTerjual) }} pcs</p>
        </div>
      </div>

      <!-- Chart -->
      @if (!empty($grafik_data) && count($grafik_data) > 0)
        <div class="bg-white rounded-lg shadow p-6 mb-6">
          <h4 class="text-lg font-bold mb-4">Grafik Penjualan - Periode {{ ucfirst($periode) }}</h4>
          <canvas id="chartPenjualan" class="max-h-64"></canvas>
        </div>
      @endif

      @if (!request()->has('periode') && !request()->has('tanggal') && !request()->has('cari_barang'))
        <div class="mb-4">
          <h4 class="text-lg font-bold text-gray-800">Transaksi Hari Ini ({{ date('d-m-Y') }})</h4>
        </div>
      @endif

      <!-- Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">KASIR</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NO TRANSAKSI</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">BARANG</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">JUMLAH</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">HARGA</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TOTAL</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TANGGAL</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            @forelse($data as $row)
              <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->nama_kasir }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->id_transaksi }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->nama_barang }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->jumlah }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($row->harga, 0, ',', '.') }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($row->total, 0, ',', '.') }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->tanggal }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada data transaksi.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </main>
  </div>

  <div class="footer bg-gray-200 text-center py-2 text-sm text-gray-600">editor bay @vitamin</div>

  <script>
    @if (!empty($grafik_data) && count($grafik_data) > 0)
      const ctxPenjualan = document.getElementById('chartPenjualan');
      const grafikData = @json($grafik_data);
      let chartType = ['hari','minggu','bulan'].includes('{{ $periode }}') ? 'line' : 'bar';
      new Chart(ctxPenjualan.getContext('2d'), {
        type: chartType,
        data: {
          labels: grafikData.map(d => d.label),
          datasets: [{
            label: 'Pendapatan (Rp)',
            data: grafikData.map(d => d.pendapatan),
            backgroundColor: chartType === 'bar' ? 'rgba(54, 162, 235, 0.6)' : 'rgba(75, 192, 192, 0.1)',
            borderColor: chartType === 'bar' ? 'rgba(54, 162, 235, 1)' : 'rgb(75, 192, 192)',
            borderWidth: chartType === 'bar' ? 1 : 2,
            tension: chartType === 'line' ? 0.4 : 0,
            fill: chartType === 'line'
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          plugins: {
            legend: {
              display: true
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                callback: function(v) {
                  return 'Rp. ' + v.toLocaleString('id-ID');
                }
              }
            }
          }
        }
      });
    @endif
  </script>
</body>
</html>
