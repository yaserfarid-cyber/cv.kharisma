<?php

use Illuminate\Support\Facades\Route;
<<<<<<< HEAD
use App\Http\Controllers\AuthController;
=======
>>>>>>> b5f53bc857b4b3bd93a3347a185752fdb8da528a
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

<<<<<<< HEAD
/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
| Route untuk login, register, dan logout.
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Route yang wajib login
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard utama admin / owner / karyawan
    |--------------------------------------------------------------------------
    */

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/owner/dashboard', [DashboardController::class, 'index'])
        ->name('owner.dashboard');

    Route::get('/karyawan/dashboard', [DashboardController::class, 'index'])
        ->name('karyawan.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Dashboard Customer / User
    |--------------------------------------------------------------------------
    */

    Route::get('/user/dashboard', [DashboardController::class, 'customerDashboard'])
        ->name('user.dashboard');

    Route::get('/customer/dashboard', [DashboardController::class, 'customerDashboard'])
        ->name('customer.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Menu utama aplikasi rental mobil
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | Laporan
    |--------------------------------------------------------------------------
    */

    Route::get('/laporan-rental', [LaporanController::class, 'index'])
        ->name('laporan.index');
});
=======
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
>>>>>>> b5f53bc857b4b3bd93a3347a185752fdb8da528a
