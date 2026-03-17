<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Warung Bu Sri - Kelola Produk</title>
  @include('components.app-head')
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
        <a href="#" class="flex items-center gap-3 p-3 rounded bg-gray-700 text-white">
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
      <h3 class="text-2xl font-bold mb-6 text-gray-800">Kelola Produk</h3>

      <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
        + Tambah Barang
      </button>

      <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Opsi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            @foreach($barang as $row)
              <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->id_barang }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->nama_barang }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->stok }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($row->harga_barang, 0, ',', '.') }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                  <button onclick="openEditModal('{{ $row->id_barang }}', '{{ addslashes($row->nama_barang) }}', {{ $row->stok }}, {{ $row->harga_barang }})" class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition-colors">
                    Perbarui
                  </button>
                </td>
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

  <!-- Modal Tambah -->
  <div id="modalTambah" class="hidden fixed inset-0 bg-black/30 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
      <h3 class="text-xl font-bold mb-4">Tambah Barang</h3>
      <form method="POST" action="{{ route('admin.produk.store') }}">
        @csrf
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">ID Barang:</label>
          <input type="text" name="id_barang" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Nama Barang:</label>
          <input type="text" name="nama_barang" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Stok:</label>
          <input type="number" name="stok" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Harga Barang:</label>
          <input type="number" name="harga_barang" step="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="flex gap-2">
          <button type="submit" class="flex-1 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition-colors">Simpan</button>
          <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="flex-1 px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition-colors">Batal</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Edit -->
  <div id="modalEdit" class="hidden fixed inset-0 bg-black/30 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
      <h3 class="text-xl font-bold mb-4">Perbarui Barang</h3>
      <form method="POST" action="{{ route('admin.produk.update') }}">
        @csrf
        <input type="hidden" name="id_barang" id="edit_id_barang">
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Nama Barang:</label>
          <input type="text" name="nama_barang" id="edit_nama_barang" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Stok:</label>
          <input type="number" name="stok" id="edit_stok" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Harga Barang:</label>
          <input type="number" name="harga_barang" id="edit_harga_barang" step="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="flex flex-col gap-2">
          <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition-colors">Simpan Perubahan</button>
          <button type="submit" name="hapus" value="1" onclick="return confirm('Yakin ingin menghapus barang ini?')" class="w-full px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition-colors">Hapus Barang</button>
          <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="w-full px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition-colors">Batal</button>
        </div>
      </form>
    </div>
  </div>

  <div class="footer bg-gray-200 text-center py-2 text-sm text-gray-600">editor bay @vitamin</div>

  <script>
    function openEditModal(id, nama, stok, harga) {
      document.getElementById('modalEdit').classList.remove('hidden');
      document.getElementById('edit_id_barang').value = id;
      document.getElementById('edit_nama_barang').value = nama;
      document.getElementById('edit_stok').value = stok;
      document.getElementById('edit_harga_barang').value = harga;
    }
    window.onclick = function(event) {
      const modalTambah = document.getElementById('modalTambah');
      const modalEdit = document.getElementById('modalEdit');
      if (event.target === modalTambah) modalTambah.classList.add('hidden');
      if (event.target === modalEdit) modalEdit.classList.add('hidden');
    }
  </script>
</body>
</html>
