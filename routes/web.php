<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;



Route::get('/login' , [LoginController::class,'showLogin'])->name('login');
Route::post('/actionLogin' , [LoginController::class,'actionLogin'])->name('action.login');
Route::get('/logout' , [LoginController::class,'actionLogout'])->name('action.logout');



/** ini route dashboard */
Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard.index');

/** ini route produk */
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
Route::post('/produk/store', [ProdukController::class, 'store'])->name('produk.store');
Route::put('/produk/{produk}update', [ProdukController::class, 'update'])->name('produk.update');
Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');

/** ini route penjualan */

Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
/** cetak struk */
Route::get('/penjualan/{id}/struk', [PenjualanController::class, 'struk'])->name('penjualan.struk');
Route::get('/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
Route::get('/penjualan/{id}', [PenjualanController::class,'show'])->name('penjualan.show');
Route::delete('/penjualan/{id}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');


/** ini route pelanggan */
Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
Route::post('/pelanggan/store', [PelangganController::class, 'store'])->name('pelanggan.store');
Route::put('/pelanggan/update', [PelangganController::class,'update'])->name('pelanggan.update');
Route::get('/pelanggan/{pelanggan}', [PelangganController::class, 'edit'])->name('pelanggan.edit');
Route::delete('/pelanggan/{pelanggan}', [PelangganController::class,'destroy'])->name('pelanggan.destroy');

/** ini route kasir */
Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
Route::get('/kasir/create', [KasirController::class, 'create'])->name('kasir.create');
Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');
Route::get('/kasir/{id}/edit', [KasirController::class, 'edit'])->name('kasir.edit');
Route::put('/kasir/{id}', [KasirController::class, 'update'])->name('kasir.update');
Route::delete('/kasir/{id}', [KasirController::class, 'destroy'])->name('kasir.destroy');



