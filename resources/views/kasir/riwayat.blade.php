<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Warung Bu Sri - Riwayat Penjualan</title>
  @include('components.app-head')
</head>
<body class="m-0 p-0 font-sans bg-gray-100">
  <!-- Header -->
  <div class="bg-white shadow-md flex items-center gap-4 p-4">
    <img src="{{ asset('logo/logo_login.jpg') }}" alt="Logo" class="h-12 w-auto">
    <h5 class="text-lg font-bold text-gray-800">WARUNG BU SRI - SISTEM KASIR</h5>
  </div>

  <div class="flex h-[calc(100vh-80px)]">
    <!-- Sidebar -->
    <div class="w-48 bg-gray-800 text-white flex flex-col h-full">
      <div class="p-4 font-bold text-lg border-b border-gray-700">Kasir</div>
      <div class="flex-1 flex flex-col p-2">
        <a href="{{ route('kasir.produk') }}" class="flex items-center gap-3 p-3 rounded hover:bg-gray-700 transition-colors text-gray-300 hover:text-white">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
          </svg> Produk Tersedia
        </a>
        <a href="{{ route('kasir.transaksi') }}" class="flex items-center gap-3 p-3 rounded hover:bg-gray-700 transition-colors text-gray-300 hover:text-white">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
          </svg> Transaksi
        </a>
        <a href="#" class="flex items-center gap-3 p-3 rounded bg-gray-700 text-white">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg> Riwayat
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
      <h3 class="text-2xl font-bold mb-6 text-gray-800">Riwayat Penjualan</h3>

      <!-- Filter -->
      <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form class="flex flex-wrap gap-4 items-end" method="GET">
          <div class="flex-1 min-w-[200px]">
            <label class="block text-sm font-medium text-gray-700 mb-2" for="tanggal">Filter Tanggal:</label>
            <input type="date" name="tanggal" id="tanggal" value="{{ $tanggal }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">Filter</button>
            <a href="{{ route('kasir.riwayat') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition-colors">Reset</a>
          </div>
        </form>
      </div>

      <!-- Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Transaksi</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Total</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pembayaran</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            @php $no=1; $total=0; $found=false; @endphp
            @foreach($data as $row)
              @php $found=true; $total += $row->total; @endphp
              <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $no++ }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->id_transaksi }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  @if($row->tanggal)
                    {{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y H:i:s') }}
                  @else
                    {{ $row->tanggal }}
                  @endif
                </td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $row->nama_barang }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->jumlah }} pcs</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($row->total, 0, ',', '.') }}</td>
              </tr>
            @endforeach
            @if (!$found)
              <tr>
                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada transaksi{{ !empty($tanggal) ? ' pada tanggal '.$tanggal : '' }}</td>
              </tr>
            @else
              <tr class="bg-gray-100 font-bold">
                <td colspan="5" class="px-6 py-4 text-right text-sm text-gray-900">Total Keseluruhan:</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($total, 0, ',', '.') }}</td>
              </tr>
            @endif
          </tbody>
        </table>
      </div>

      @if ($found)
        <div class="mt-4">
          <small class="text-sm text-gray-600">Total {{ $no-1 }} transaksi{{ !empty($tanggal) ? ' pada tanggal '.$tanggal : '' }}</small>
        </div>
      @endif
    </main>
  </div>

  <div class="footer bg-gray-200 text-center py-2 text-sm text-gray-600">editor bay @vitamin</div>
</body>
</html>
