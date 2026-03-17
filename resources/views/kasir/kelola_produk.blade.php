<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Warung Bu Sri - Dashboard Kasir</title>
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
        <a href="#" class="flex items-center gap-3 p-3 rounded bg-gray-700 text-white">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
          </svg> Produk Tersedia
        </a>
        <a href="{{ route('kasir.transaksi') }}" class="flex items-center gap-3 p-3 rounded hover:bg-gray-700 transition-colors text-gray-300 hover:text-white">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
          </svg> Transaksi
        </a>
        <a href="{{ route('kasir.riwayat') }}" class="flex items-center gap-3 p-3 rounded hover:bg-gray-700 transition-colors text-gray-300 hover:text-white">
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
      <h3 class="text-2xl font-bold mb-6 text-gray-800">Produk Tersedia</h3>
      
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Id</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Barang</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            @foreach($barang as $row)
              <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->id_barang }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->nama_barang }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->stok }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($row->harga_barang, 0, ',', '.') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
        <div class="p-4">
          {{ $barang->links() }}
        </div>
      </div>
    </main>
  </div>

  <div class="footer bg-gray-200 text-center py-2 text-sm text-gray-600">editor bay @vitamin</div>
</body>
</html>
