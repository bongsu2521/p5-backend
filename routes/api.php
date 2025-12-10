<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// =========================
// AUTH
// =========================
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'index']); // untuk ambil semua admin (opsional)
Route::post('/verify', [AuthController::class, 'verify']);
Route::post('/logout', [AuthController::class, 'logout']);

// LUPA PASSWORD
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::put('/reset-password', [AuthController::class, 'resetPassword']);


// =========================
// KATEGORI CRUD
// =========================
Route::get('/kategori', [KategoriController::class, 'index']);
Route::post('/kategori', [KategoriController::class, 'store']);
Route::get('/kategori/{id}', [KategoriController::class, 'show']);
Route::put('/kategori/{id}', [KategoriController::class, 'update']);
Route::delete('/kategori/{id}', [KategoriController::class, 'destroy']);



// =========================
// PRODUK CRUD
// =========================
Route::get('/produk', [ProdukController::class, 'index']);
Route::post('/produk', [ProdukController::class, 'store']);
Route::put('/produk/{id}', [ProdukController::class, 'update']);
Route::delete('/produk/{id}', [ProdukController::class, 'destroy']);
Route::get('/produk/{id}/barcode', [ProdukController::class, 'generateBarcode']);
Route::post('/produk/kurangi-stok', [ProdukController::class, 'kurangiStok']);


// =========================
// TRANSAKSI CRUD
// =========================
Route::get('/transaksi', [TransaksiController::class, 'index']);
Route::post('/transaksi', [TransaksiController::class, 'store']);


// =========================
// ADMIN MANAJEMEN (Super Admin)
// =========================
Route::get('/admin', [AdminController::class, 'index']);
Route::get('/admin/{id}', [AdminController::class, 'show']);
Route::post('/admin/{id}', [AdminController::class, 'update']);
Route::delete('/admin/{id}', [AdminController::class, 'destroy']);
Route::put('/admin/{id}/activate', [AdminController::class, 'activate']);
Route::put('/admin/{id}/deactivate', [AdminController::class, 'deactivate']);

// ❌ Dihapus: Route blokir manual tidak dipakai
// Route::put('/admin/{id}/block', [AdminController::class, 'blockAdmin']);

Route::get('/laporan/grafik', [LaporanController::class, 'grafik']);
Route::get('/laporan/tabel', [LaporanController::class, 'tabel']);
Route::get('/laporan/export', [LaporanController::class, 'exportExcel']);
Route::get('/laporan/export-tabel', [LaporanController::class, 'exportExcelTabel']);

Route::get('/dashboard-stats', [DashboardController::class, 'index']);