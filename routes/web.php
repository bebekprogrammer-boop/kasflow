<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\StokBarangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DashboardBosController;

// Public routes - Tidak butuh authentication
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes - Hanya untuk BOS
Route::middleware(['auth', 'role:bos'])->prefix('bos')->group(function () {
    // Dashboard Bos
    Route::get('/dashboard', [DashboardBosController::class, 'bosDashboard'])->name('dashboard.bos');
    Route::get('/laporan/harian', [DashboardBosController::class, 'laporanHarian'])->name('laporan.harian-bos');
    Route::get('/laporan/bulanan', [DashboardBosController::class, 'laporanBulanan'])->name('laporan.bulanan-bos');
    Route::get('/laporan/menu', [DashboardBosController::class, 'laporanMenu'])->name('laporan.menu-bos');

});

// Protected routes - Hanya untuk KARYAWAN
Route::middleware(['auth', 'role:karyawan'])->group(function () {
    // Dashboard Karyawan
    Route::get('/dashboard', [DashboardController::class, 'karyawanDashboard'])->name('dashboard.karyawan');

  //stok barang
Route::resource('stokbarang', StokBarangController::class);

//menu
Route::resource('menu', MenuController::class);
Route::patch('/menu/{menu}/toggle-tersedia', [MenuController::class, 'toggleTersedia'])->name('menu.toggle-tersedia');

//transaksi
Route::resource('transaksi', TransaksiController::class);
Route::get('/transaksi/pengeluaran/create', [TransaksiController::class, 'createPengeluaran'])->name('transaksi.pengeluaran.create');
Route::post('/transaksi/pengeluaran', [TransaksiController::class, 'storePengeluaran'])->name('transaksi.pengeluaran.store');

//meja
Route::resource('meja', MejaController::class);
Route::post('/meja/{meja}/tambah-pesanan', [MejaController::class, 'tambahPesanan'])->name('meja.tambah-pesanan');
Route::delete('/meja/{meja}/hapus-pesanan/{index}', [MejaController::class, 'hapusPesanan'])->name('meja.hapus-pesanan');
Route::post('/meja/{meja}/pindah-meja', [MejaController::class, 'pindahMeja'])->name('meja.pindah-meja');
Route::post('/meja/{meja}/proses-pembayaran', [MejaController::class, 'prosesPembayaran'])->name('meja.proses-pembayaran');

});

// Protected routes - Untuk kedua role (Bos dan Karyawan)
Route::middleware(['auth'])->group(function () {
    // Route yang bisa diakses kedua role
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
});
