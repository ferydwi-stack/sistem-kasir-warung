# Sistem Kasir Warung Bu Sri - Laravel 12

Sistem kasir dan manajemen berbasis web untuk Warung Bu Sri, dibangun dengan Laravel 12.

## 🚀 Fitur Utama

- ✅ **Transaksi Otomatis** - Pencatatan transaksi digital dengan nota otomatis
- ✅ **Manajemen Stok Real-Time** - Update stok otomatis saat transaksi
- ✅ **Laporan Penjualan** - Laporan harian, mingguan, bulanan, tahunan dengan grafik
- ✅ **Dashboard Interaktif** - Monitoring pendapatan, stok, dan statistik
- ✅ **Kelola Akun Kasir** - Manajemen akun kasir dengan password hashing
- ✅ **Export Excel** - Export laporan ke format Excel

## 📋 Requirements

- PHP >= 8.2
- Composer
- MySQL/MariaDB
- Node.js & NPM (untuk assets)

## 🔧 Installation

### 1. Clone/Download Project
```bash
cd warung_kasir_laravel
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vitamin_kasir
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Jalankan Migrations
```bash
php artisan migrate
```

**Catatan:** Jika database sudah ada, migrations akan skip tabel yang sudah ada.

### 6. Copy Assets (Jika belum)
```bash
# Windows PowerShell
powershell -ExecutionPolicy Bypass -File copy-assets.ps1

# Atau manual copy folder:
# - css/ → public/css/
# - js/ → public/js/
# - icon/ → public/icon/
# - logo/ → public/logo/
```

### 7. Jalankan Server
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## 🔐 Login

### Default Credentials (dari database)
- **Admin:** 
  - Username: `vitamin`
  - Password: (cek di database, sudah di-hash)
  
- **Kasir:**
  - Username: `amar`, Password: `123`
  - Username: `fery`, Password: `fery`

**Catatan:** Password kasir lama masih plain text. Setelah login pertama kali dan di-update melalui admin, password akan otomatis di-hash.

## 📁 Struktur Project

```
warung_kasir_laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Controllers
│   │   └── Middleware/       # Middleware (CheckRole)
│   └── Models/              # Eloquent Models
├── database/
│   └── migrations/          # Database migrations
├── public/                  # Public assets (CSS, JS, images)
├── resources/
│   └── views/               # Blade templates
└── routes/
    └── web.php              # Routes
```

## 🛠️ Development

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Generate Autoload
```bash
composer dump-autoload
```

## 🔒 Security Features

- ✅ Password hashing dengan bcrypt
- ✅ CSRF protection otomatis
- ✅ SQL injection protection (Eloquent ORM)
- ✅ Input validation
- ✅ Role-based access control (Middleware)
- ✅ Password tidak ditampilkan di tabel

## 📝 Routes

### Public
- `GET /` - Login page
- `POST /login` - Login process
- `POST /logout` - Logout

### Admin (requires `role:admin`)
- `GET /admin/dashboard` - Dashboard
- `GET /admin/produk` - Kelola produk
- `POST /admin/produk/tambah` - Tambah produk
- `POST /admin/produk/update` - Update produk
- `GET /admin/akun` - Kelola akun kasir
- `POST /admin/akun/tambah` - Tambah kasir
- `POST /admin/akun/update` - Update kasir
- `POST /admin/akun/hapus` - Hapus kasir
- `GET /admin/laporan` - Laporan penjualan
- `GET /admin/laporan/export` - Export Excel

### Kasir (requires `role:kasir`)
- `GET /kasir/transaksi` - Halaman transaksi
- `POST /kasir/transaksi/tambah` - Tambah item ke transaksi
- `POST /kasir/transaksi/reset` - Reset transaksi
- `POST /kasir/transaksi/bayar` - Selesaikan transaksi
- `GET /kasir/produk` - Produk tersedia
- `GET /kasir/riwayat` - Riwayat transaksi

## 🐛 Troubleshooting

### Error: "Class not found"
```bash
composer dump-autoload
```

### Error: "Route not defined"
```bash
php artisan route:clear
php artisan route:cache
```

### Error: "View not found"
```bash
php artisan view:clear
```

### Assets tidak muncul
- Pastikan file sudah di-copy ke `public/`
- Gunakan `asset()` helper di Blade: `{{ asset('css/style.css') }}`
- Clear cache: `php artisan cache:clear`

### Database connection error
- Cek konfigurasi di `.env`
- Pastikan database `vitamin_kasir` sudah ada
- Pastikan user database memiliki akses

## 📚 Dokumentasi Lengkap

Lihat `MIGRASI_LARAVEL.md` untuk dokumentasi lengkap tentang migrasi dari PHP native ke Laravel.

## 👥 Credits

- **Developer:** Kelompok Vitamin
- **Project:** Sistem Kasir Warung Bu Sri
- **Framework:** Laravel 12

---

**Status:** ✅ Production Ready
