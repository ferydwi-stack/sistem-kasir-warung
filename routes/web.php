<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminAccountController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\KasirPagesController;

// Public routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes with middleware
Route::middleware(['web', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/produk', [AdminProductController::class, 'index'])->name('admin.produk');
    Route::post('/produk/tambah', [AdminProductController::class, 'store'])->name('admin.produk.store');
    Route::post('/produk/update', [AdminProductController::class, 'update'])->name('admin.produk.update');

    Route::get('/akun', [AdminAccountController::class, 'index'])->name('admin.kelola_akun');
    Route::post('/akun/tambah', [AdminAccountController::class, 'store'])->name('admin.kelola_akun.store');
    Route::post('/akun/update', [AdminAccountController::class, 'update'])->name('admin.kelola_akun.update');
    Route::post('/akun/hapus', [AdminAccountController::class, 'destroy'])->name('admin.kelola_akun.destroy');

    Route::get('/laporan', [AdminReportController::class, 'index'])->name('admin.laporan');
    Route::get('/laporan/export', [AdminReportController::class, 'exportExcel'])->name('admin.laporan.export');
});

// Kasir routes with middleware
Route::middleware(['web', 'role:kasir'])->prefix('kasir')->group(function () {
    Route::get('/transaksi', [KasirController::class, 'transaksi'])->name('kasir.transaksi');
    Route::post('/transaksi/tambah', [KasirController::class, 'tambah'])->name('kasir.transaksi.tambah');
    Route::post('/transaksi/reset', [KasirController::class, 'reset'])->name('kasir.transaksi.reset');
    Route::post('/transaksi/bayar', [KasirController::class, 'bayar'])->name('kasir.transaksi.bayar');

    Route::get('/produk', [KasirPagesController::class, 'produk'])->name('kasir.produk');
    Route::get('/riwayat', [KasirPagesController::class, 'riwayat'])->name('kasir.riwayat');
});
