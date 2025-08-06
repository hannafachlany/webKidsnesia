<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\AdminPembelianEventController;
use App\Http\Controllers\AdminPembelianMerchController;
use App\Http\Controllers\FotoKegiatanController;
use App\Http\Controllers\AdminVideoController;


// Redirect ke halaman login admin
Route::get('/', function () {
    return redirect()->route('admin.login');
});

// ========== AUTH ADMIN ==========
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// ========== ADMIN AREA ==========
Route::middleware(['admin'])->group(function () {

    // DASHBOARD
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
      Route::get('/admin/laporan', [AdminDashboardController::class, 'laporanView']);

    // PELANGGAN
    Route::get('/admin/pelanggan', [PelangganController::class, 'index'])->name('admin.pelanggan');
    Route::delete('/admin/pelanggan/{id}', [PelangganController::class, 'destroy'])->name('admin.pelanggan.hapus');
    Route::get('/admin/pembayaran-membership/{id}', [PelangganController::class, 'getPembayaran']);
    Route::put('/admin/pembayaran-membership/{id}', [PelangganController::class, 'updateStatus']);

    // PRODUK (EVENT & MERCH)
    Route::get('/admin/produk', [ProdukController::class, 'index'])->name('admin.produk');
    Route::post('/event', [ProdukController::class, 'storeEvent'])->name('produk.event.store');
    Route::post('/merch', [ProdukController::class, 'storeMerch'])->name('produk.merch.store');
    Route::put('/admin/produk/event/{id}', [ProdukController::class, 'updateEvent'])->name('admin.produk.event.update');
    Route::put('/admin/produk/merchandise/{id}', [ProdukController::class, 'updateMerch'])->name('admin.produk.merchandise.update');

    // PEMBELIAN EVENT & MERCH
    Route::get('/admin/pembelian/event', [AdminPembelianEventController::class, 'index'])->name('admin.pembelian.event');
    Route::get('/admin/pembelian-event/{id}', [AdminPembelianEventController::class, 'show']);
    Route::get('/admin/pembayaran-event/{id}', [AdminPembelianEventController::class, 'showPembayaran']);

    Route::get('/admin/pembelian/merch', [AdminPembelianMerchController::class, 'index'])->name('admin.pembelian.merch');
    Route::get('/admin/foto-kegiatan', [FotoKegiatanController::class, 'index'])->name('admin.foto-kegiatan.index');
    Route::post('/admin/foto-kegiatan/store', [FotoKegiatanController::class, 'store'])->name('admin.foto-kegiatan.store');
    Route::patch('/admin/foto-kegiatan/{id}', [FotoKegiatanController::class, 'update'])->name('admin.foto-kegiatan.update');
    Route::delete('/admin/foto-kegiatan/{id}', [FotoKegiatanController::class, 'destroy'])->name('admin.foto-kegiatan.destroy');

    Route::get('/admin/videos', [AdminVideoController::class, 'index'])->name('admin.videos.index');
    Route::post('/admin/videos', [AdminVideoController::class, 'store'])->name('admin.videos.store');
    Route::patch('/admin/videos/{id}', [AdminVideoController::class, 'update'])->name('admin.videos.update');
    Route::delete('/admin/videos/{id}', [AdminVideoController::class, 'destroy'])->name('admin.videos.destroy');
    


});
