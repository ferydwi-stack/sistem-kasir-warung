<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Sistem Kasir Warung Bu Sri</title>
  @include('components.app-head')
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="m-0 p-0 font-sans bg-gray-100">
  <!-- Header -->
  <div class="bg-white shadow-md flex items-center gap-4 p-4">
    <img src="{{ asset('logo/logo_login.jpg') }}" alt="Logo" class="h-12 w-auto" loading="lazy" width="48" height="48">
    <h5 class="text-lg font-bold text-gray-800">WARUNG BU SRI - SISTEM KASIR ADMIN</h5>
  </div>

  <div class="flex h-[calc(100vh-80px)]">
    <!-- Sidebar -->
    <div class="w-48 bg-gray-800 text-white flex flex-col h-full">
      <div class="p-4 font-bold text-lg border-b border-gray-700">Admin</div>
      <div class="flex-1 flex flex-col p-2">
        <a href="#" class="flex items-center gap-3 p-3 rounded bg-gray-700 text-white">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
          </svg> Dashboard
        </a>
        <a href="{{ route('admin.produk') }}" class="flex items-center gap-3 p-3 rounded hover:bg-gray-700 transition-colors text-gray-300 hover:text-white">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
          </svg> Kelola Produk
        </a>
        <a href="{{ route('admin.laporan') }}" class="flex items-center gap-3 p-3 rounded hover:bg-gray-700 transition-colors text-gray-300 hover:text-white">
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
      <h2 class="text-3xl font-bold mb-6 text-gray-800">Dashboard Pemantauan Usaha</h2>
      
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        <div class="bg-gradient-to-br from-purple-500 to-purple-700 rounded-lg p-6 text-white shadow-lg">
          <h5 class="text-sm font-medium mb-2 opacity-90">Pendapatan Hari Ini</h5>
          <h3 class="text-2xl font-bold">Rp. {{ number_format($pendapatan_hari_ini, 0, ',', '.') }}</h3>
          <small class="text-xs opacity-75">{{ $transaksi_hari_ini }} transaksi</small>
        </div>
        <div class="bg-gradient-to-br from-pink-500 to-red-500 rounded-lg p-6 text-white shadow-lg">
          <h5 class="text-sm font-medium mb-2 opacity-90">Pendapatan Bulan Ini</h5>
          <h3 class="text-2xl font-bold">Rp. {{ number_format($pendapatan_bulan_ini, 0, ',', '.') }}</h3>
          <small class="text-xs opacity-75">{{ $transaksi_bulan_ini }} transaksi</small>
        </div>
        <div class="bg-gradient-to-br from-blue-400 to-cyan-400 rounded-lg p-6 text-white shadow-lg">
          <h5 class="text-sm font-medium mb-2 opacity-90">Pendapatan Tahun Ini</h5>
          <h3 class="text-2xl font-bold">Rp. {{ number_format($pendapatan_tahun_ini, 0, ',', '.') }}</h3>
          <small class="text-xs opacity-75">{{ $transaksi_tahun_ini }} transaksi</small>
        </div>
      </div>

      <!-- Barang Terlaris Hari Ini -->
      <div class="bg-white rounded-lg shadow p-6 mb-6 border-4 border-yellow-400">
        <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
          <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
          </svg>
          Barang Terlaris Hari Ini
        </h3>
        @if($barang_terlaris_hari_ini->isEmpty())
          <div class="bg-gray-100 border border-gray-300 text-gray-600 px-4 py-3 rounded">Belum ada penjualan hari ini.</div>
        @else
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            @foreach($barang_terlaris_hari_ini as $index => $barang)
              <div class="border-2 border-yellow-300 rounded-lg p-4 hover:shadow-lg transition-shadow bg-gradient-to-br from-yellow-50 to-yellow-100">
                <div class="flex items-center justify-between mb-2">
                  <span class="text-xs font-bold text-yellow-600 bg-yellow-200 px-2 py-1 rounded">#{{ $index + 1 }}</span>
                  <span class="text-xs text-gray-600">{{ $barang->total_terjual }} pcs</span>
                </div>
                <h5 class="font-bold text-gray-800 mb-2 text-sm">{{ $barang->nama_barang }}</h5>
                <p class="text-xs text-gray-600 mb-2">ID: {{ $barang->id_barang }}</p>
                <a href="{{ route('admin.produk') }}" class="inline-block w-full text-center px-3 py-2 bg-yellow-500 text-white text-xs rounded hover:bg-yellow-600 transition-colors font-medium">
                  Lihat Detail
                </a>
              </div>
            @endforeach
          </div>
        @endif
      </div>

      <!-- Charts -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
          <h4 class="text-lg font-bold mb-4 text-gray-800">Grafik Penjualan 7 Hari Terakhir</h4>
          <canvas id="chart7hari" class="max-h-64"></canvas>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
          <h4 class="text-lg font-bold mb-4 text-gray-800">Grafik Penjualan 12 Bulan Terakhir</h4>
          <canvas id="chart12bulan" class="max-h-64"></canvas>
        </div>
      </div>

      <!-- Stok Menipis -->
      <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold text-red-600 mb-4">Stok Menipis</h3>
        @if($stok_rendah->isEmpty())
          <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">Tidak ada barang dengan stok di bawah 10. Semua stok dalam kondisi aman.</div>
        @else
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($stok_rendah as $barang)
              <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                <h5 class="font-bold text-gray-800 mb-2">{{ $barang->nama_barang }}</h5>
                <p class="text-sm text-gray-600 mb-3">Stok: <strong class="text-red-600">{{ $barang->stok }}</strong></p>
                <a href="{{ route('admin.produk') }}" class="inline-block px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 transition-colors">Perbarui Stok</a>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </main>
  </div>

  <div class="footer bg-gray-200 text-center py-2 text-sm text-gray-600">editor bay @vitamin</div>

  <script>
    const data7hari = @json($grafik_7_hari);
    const data12bulan = @json($grafik_12_bulan);
    const ctx7hari = document.getElementById('chart7hari').getContext('2d');
    new Chart(ctx7hari, {
      type: 'line',
      data: {
        labels: data7hari.map(d => d.tanggal),
        datasets: [{
          label: 'Pendapatan (Rp)',
          data: data7hari.map(d => d.pendapatan),
          borderColor: 'rgb(75, 192, 192)',
          backgroundColor: 'rgba(75, 192, 192, 0.1)',
          tension: 0.4,
          fill: true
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
    const ctx12bulan = document.getElementById('chart12bulan').getContext('2d');
    new Chart(ctx12bulan, {
      type: 'bar',
      data: {
        labels: data12bulan.map(d => d.bulan),
        datasets: [{
          label: 'Pendapatan (Rp)',
          data: data12bulan.map(d => d.pendapatan),
          backgroundColor: 'rgba(54, 162, 235, 0.6)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1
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
  </script>
</body>
</html>
