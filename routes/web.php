<?php

use App\Http\Controllers\AdminPesananController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KantinController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PesananMasukController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'dashboard' : 'login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Laporan untuk semua peran (isinya menyesuaikan peran)
Route::get('/laporan', [LaporanController::class, 'index'])
    ->middleware('auth')
    ->name('laporan.index');

// Halaman khusus admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('kategori', KategoriController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('kantin', KantinController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::get('/admin/pesanan', [AdminPesananController::class, 'index'])->name('admin-pesanan.index');
    Route::get('/admin/pesanan/{pesanan}', [AdminPesananController::class, 'show'])->name('admin-pesanan.show');
});

// Halaman untuk admin dan penjual
Route::middleware(['auth', 'role:admin,penjual'])->group(function () {
    Route::resource('menu', MenuController::class)
        ->only(['index', 'store', 'update', 'destroy']);
});

// Halaman khusus penjual
Route::middleware(['auth', 'role:penjual'])->group(function () {
    Route::get('/pesanan-masuk', [PesananMasukController::class, 'index'])->name('pesanan-masuk.index');
    Route::get('/pesanan-masuk/{pesanan}', [PesananMasukController::class, 'show'])->name('pesanan-masuk.show');
    Route::patch('/pesanan-masuk/{pesanan}/status', [PesananMasukController::class, 'ubahStatus'])->name('pesanan-masuk.status');
    Route::patch('/pesanan-masuk/{pesanan}/batal', [PesananMasukController::class, 'batalkan'])->name('pesanan-masuk.batal');
});

// Halaman khusus pembeli
Route::middleware(['auth', 'role:pembeli'])->group(function () {
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');

    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::put('/keranjang/{menu}', [KeranjangController::class, 'ubah'])->name('keranjang.ubah');
    Route::delete('/keranjang/{menu}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');
    Route::delete('/keranjang', [KeranjangController::class, 'kosongkan'])->name('keranjang.kosongkan');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/buat', [PesananController::class, 'buat'])->name('pesanan.buat');
    Route::post('/pesanan', [PesananController::class, 'simpan'])->name('pesanan.simpan');
    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{pesanan}/batal', [PesananController::class, 'batalkan'])->name('pesanan.batalkan');
});

require __DIR__.'/auth.php';