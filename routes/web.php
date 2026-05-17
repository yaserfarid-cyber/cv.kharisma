<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\ServisKendaraanController;
use App\Http\Controllers\LaporanController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('mobil', MobilController::class);
Route::resource('pelanggan', PelangganController::class);
Route::resource('paket', PaketController::class);
Route::resource('transaksi', TransaksiController::class);

Route::patch('/transaksi/{id}/selesai', [TransaksiController::class, 'selesai'])
    ->name('transaksi.selesai');

Route::resource('pembayaran', PembayaranController::class);
Route::resource('pengembalian', PengembalianController::class);
Route::resource('denda', DendaController::class);
Route::resource('servis', ServisKendaraanController::class);

Route::get('/laporan-rental', [LaporanController::class, 'index'])
    ->name('laporan.index');