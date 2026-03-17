<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Warung Bu Sri - Kelola Akun</title>
  @include('components.app-head')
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
        <a href="{{ route('admin.laporan') }}" class="flex items-center gap-3 p-3 rounded hover:bg-gray-700 transition-colors text-gray-300 hover:text-white">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
          </svg> Laporan Penjualan
        </a>
        <a href="#" class="flex items-center gap-3 p-3 rounded bg-gray-700 text-white">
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
      <h3 class="text-2xl font-bold mb-6 text-gray-800">Data Kasir</h3>

      <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
        + Tambah Kasir
      </button>

      @if (session('pesan'))
        <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">{{ session('pesan') }}</div>
      @endif

      <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Masuk</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            @php $no=1; @endphp
            @foreach($kasir as $row)
              <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $no++ }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->username }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->nama }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->tanggal_masuk }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">kasir</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->status }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                  <button onclick='bukaModalEdit("{{ $row->username }}","{{ $row->nama }}","{{ $row->status }}")' class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition-colors">
                    Perbarui
                  </button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </main>
  </div>

  <!-- Modal Tambah -->
  <div id="modalTambah" class="hidden fixed inset-0 bg-black/30 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4 relative">
      <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
      <h3 class="text-xl font-bold mb-4">Tambah Kasir</h3>
      <form method="POST" action="{{ route('admin.kelola_akun.store') }}">
        @csrf
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Username:</label>
          <input type="text" name="username" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Password:</label>
          <input type="password" name="password" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap:</label>
          <input type="text" name="nama" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition-colors">Simpan</button>
      </form>
    </div>
  </div>

  <!-- Modal Edit -->
  <div id="modalEdit" class="hidden fixed inset-0 bg-black/30 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4 relative">
      <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
      <h3 class="text-xl font-bold mb-4">Edit Kasir</h3>
      <form method="POST" action="{{ route('admin.kelola_akun.update') }}">
        @csrf
        <input type="hidden" name="username_lama" id="edit_username_lama">
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Username:</label>
          <input type="text" name="username" id="edit_username" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru:</label>
          <input type="password" name="password" id="edit_password" placeholder="Kosongkan jika tidak ingin mengubah" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
          <small class="text-xs text-gray-500">Kosongkan jika tidak ingin mengubah password</small>
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap:</label>
          <input type="text" name="nama" id="edit_nama" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition-colors mb-2">Simpan Perubahan</button>
      </form>
      <form method="POST" action="{{ route('admin.kelola_akun.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus kasir ini?')">
        @csrf
        <input type="hidden" name="username_hapus" id="hapus_username">
        <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition-colors">Hapus Kasir</button>
      </form>
    </div>
  </div>

  <div class="footer bg-gray-200 text-center py-2 text-sm text-gray-600">editor bay @vitamin</div>

  <script>
    function bukaModalEdit(username, nama, status) {
      document.getElementById('modalEdit').classList.remove('hidden');
      document.getElementById('edit_username').value = username;
      document.getElementById('edit_password').value = '';
      document.getElementById('edit_nama').value = nama;
      document.getElementById('edit_username_lama').value = username;
      document.getElementById('hapus_username').value = username;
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
