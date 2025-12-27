<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Petugas\PetugasDashboardController;
use App\Http\Controllers\Petugas\TransaksiController;
use App\Http\Controllers\Petugas\PelangganController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Middleware\PreventBackHistory; 

//login
Route::get('/', fn() => redirect('/login'))->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth'); 

//admin
Route::middleware(['auth', PreventBackHistory::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    
    Route::resource('produk', ProdukController::class);
    Route::get('laporan/stok', [ProdukController::class, 'laporanStok'])->name('laporan-stok');

    Route::resource('users', UserController::class);
    Route::get('register', [UserController::class, 'create'])->name('create-user');
    Route::post('register', [UserController::class, 'store'])->name('store-user');

    Route::resource('daftarmember', MemberController::class)->except(['show'])->names([
        'index' => 'daftarmember-member',
    ]);

    // history admin
    Route::get('/transaksi/history', [TransaksiController::class, 'historyAdmin'])->name('admin.transaksi.history');
});

//petugas
Route::middleware(['auth', 'role:petugas', PreventBackHistory::class])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/', [PetugasDashboardController::class, 'index'])->name('dashboard');

    Route::get('transaksi', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::get('/produk/search', [TransaksiController::class, 'searchProducts'])->name('produk.search');
    Route::post('transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('transaksi/{id}/invoice', [TransaksiController::class, 'invoice'])->name('transaksi.invoice');
    
    Route::get('transaksi/history', [TransaksiController::class, 'history'])->name('transaksi.history');
    Route::get('laporan/transaksi', [TransaksiController::class, 'laporan'])->middleware('role:petugas,admin')->name('petugas.laporan-transaksi');

    Route::resource('pelanggan', PelangganController::class)->only([ 'create', 'store']);
});

//route untuk laporan admin dan petugas
Route::middleware(['auth', 'role:petugas,admin', PreventBackHistory::class])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('laporan/transaksi', [TransaksiController::class, 'laporan'])->name('laporan-transaksi');
});