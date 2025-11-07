<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PembelianDetailController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// halaman default diarahkan ke dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');

// route dashboard eksplisit
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

Route::resource('resep', ResepController::class);
Route::resource('obat', ObatController::class);
Route::resource('pegawai', PegawaiController::class);
Route::resource('pembelian', PembelianController::class);
Route::resource('pembelian_detail', PembelianDetailController::class);
