<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Warung Bu Sri - Transaksi Kasir</title>
  @include('components.app-head')
</head>
<body class="m-0 p-0 font-sans bg-gray-100">
  <!-- Header -->
  <div class="bg-white shadow-md flex items-center gap-4 p-4">
    <img src="{{ asset('logo/logo_login.jpg') }}" alt="Logo" class="h-12 w-auto" loading="lazy" width="48" height="48">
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
        <a href="#" class="flex items-center gap-3 p-3 rounded bg-gray-700 text-white">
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
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Form & Table -->
        <div class="lg:col-span-2">
          <h3 class="text-2xl font-bold mb-6 text-gray-800">Transaksi</h3>
          
          @if ($sukses)
            <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">Transaksi berhasil diselesaikan.</div>
          @endif

          <!-- Form -->
          <div class="bg-white rounded-lg shadow p-6 mb-6">
            <form id="formTambah" method="POST" action="{{ route('kasir.transaksi.tambah') }}">
              @csrf
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Cari Barang</label>
                  <select name="barang" id="barangSelect" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach ($barang as $row)
                      <option value="{{ $row->id_barang }}">{{ $row->nama_barang }} - Stok: {{ $row->stok }}</option>
                    @endforeach
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
                  <input type="number" name="jumlah" id="jumlahSelect" min="1" value="1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
              </div>
              <div class="flex gap-2">
                <button id="btnTambah" type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">Tambah</button>
              </div>
            </form>
            <form method="POST" action="{{ route('kasir.transaksi.reset') }}" class="mt-2">
              @csrf
              <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition-colors">Ulangi</button>
            </form>
          </div>

          <!-- Table -->
          <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Barang</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                </tr>
              </thead>
              <tbody id="transaksiBody" class="bg-white divide-y divide-gray-200">
                @if (count($transaksi) == 0)
                  <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada transaksi</td>
                  </tr>
                @else
                  @foreach ($transaksi as $i => $item)
                    <tr class="hover:bg-gray-50">
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $i + 1 }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item['id_barang'] }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item['tanggal'] }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item['nama_barang'] }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($item['harga'], 0, ',', '.') }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item['jumlah'] }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</td>
                    </tr>
                  @endforeach
                @endif
              </tbody>
            </table>
          </div>
        </div>

        <!-- Right Column - Nota -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-lg shadow p-6 sticky top-6">
            <div class="text-center mb-4">
              <div class="text-sm text-gray-600 mb-2">No. {{ uniqid('trx') }}</div>
              <div id="totalBayar" class="text-3xl font-bold text-blue-600">Rp. {{ number_format($totalBayar, 0, ',', '.') }}</div>
            </div>
            <form method="POST" action="{{ route('kasir.transaksi.bayar') }}">
              @csrf
              <button type="submit" class="w-full px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-bold text-lg">
                Selesaikan Transaksi
              </button>
            </form>
          </div>
        </div>
      </div>
    </main>
  </div>

  <div class="footer bg-gray-200 text-center py-2 text-sm text-gray-600">editor bay @vitamin</div>

  <script>
    function formatRupiah(n) {
      try {
        return 'Rp. ' + (Math.round(n).toLocaleString('id-ID'));
      } catch (e) {
        return 'Rp. ' + n;
      }
    }

    const formTambah = document.getElementById('formTambah');
    const btnTambah = document.getElementById('btnTambah');
    const tbody = document.getElementById('transaksiBody');
    const totalBayarEl = document.getElementById('totalBayar');
    const barangSelect = document.getElementById('barangSelect');
    const jumlahSelect = document.getElementById('jumlahSelect');

    if (formTambah) {
      formTambah.addEventListener('submit', async function (e) {
        e.preventDefault();
        if (!barangSelect.value) return;
        btnTambah.disabled = true;
        btnTambah.classList.add('opacity-60', 'cursor-not-allowed');
        const formData = new FormData(formTambah);
        // ensure JSON response
        const url = formTambah.getAttribute('action');
        try {
          const res = await fetch(url, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
          });
          if (!res.ok) {
            const err = await res.json().catch(()=>({message:'Gagal menambah item'}));
            alert(err.message || 'Gagal menambah item');
          } else {
            const data = await res.json();
            if (data && data.ok && data.item) {
              // Remove empty row if exists
              const emptyRow = tbody.querySelector('td[colspan]');
              if (emptyRow && emptyRow.closest('tr')) {
                emptyRow.closest('tr').remove();
              }
              
              // Jika item sudah ada (update), cari dan update baris yang sudah ada
              if (data.isUpdate) {
                const rows = tbody.querySelectorAll('tr');
                for (let row of rows) {
                  const idBarangCell = row.querySelector('td:nth-child(2)');
                  if (idBarangCell && idBarangCell.textContent.trim() === data.item.id_barang) {
                    // Update baris yang sudah ada
                    row.innerHTML = `
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${row.querySelector('td:first-child').textContent}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${data.item.id_barang}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${data.item.tanggal}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${data.item.nama_barang}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${formatRupiah(data.item.harga)}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${data.item.jumlah}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${formatRupiah(data.item.harga * data.item.jumlah)}</td>
                    `;
                    break;
                  }
                }
              } else {
                // Tambah baris baru
                const i = data.count;
                const tr = document.createElement('tr');
                tr.className = 'hover:bg-gray-50';
                tr.innerHTML = `
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${i}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${data.item.id_barang}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${data.item.tanggal}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${data.item.nama_barang}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${formatRupiah(data.item.harga)}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${data.item.jumlah}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${formatRupiah(data.item.harga * data.item.jumlah)}</td>
                `;
                tbody.appendChild(tr);
              }
              
              // Update nomor urut semua baris
              const rows = tbody.querySelectorAll('tr');
              rows.forEach((row, index) => {
                const firstCell = row.querySelector('td:first-child');
                if (firstCell && !firstCell.hasAttribute('colspan')) {
                  firstCell.textContent = index + 1;
                }
              });
              
              totalBayarEl.textContent = formatRupiah(data.totalBayar);
              // Update nomor transaksi jika ada
              if (data.id_transaksi) {
                const noTransaksiEl = document.getElementById('noTransaksi');
                if (noTransaksiEl) {
                  noTransaksiEl.textContent = 'No. ' + data.id_transaksi;
                }
              }
              // reset selects for faster input
              jumlahSelect.value = '1';
              barangSelect.selectedIndex = 0;
              barangSelect.focus();
            }
          }
        } catch (err) {
          alert('Terjadi kesalahan jaringan');
        } finally {
          btnTambah.disabled = false;
          btnTambah.classList.remove('opacity-60', 'cursor-not-allowed');
        }
      });
    }
  </script>
</body>
</html>
