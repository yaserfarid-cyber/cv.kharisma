<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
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

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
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
    | Redirect halaman awal berdasarkan role
    |--------------------------------------------------------------------------
    */

    Route::get('/', function () {
        if (auth()->user()->role === 'customer') {
            return redirect()->route('customer.dashboard');
        }

        return redirect()->route('dashboard');
    });

    /*
    |--------------------------------------------------------------------------
    | Dashboard Admin / Owner / Karyawan
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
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
    | Route khusus Customer
    |--------------------------------------------------------------------------
    | Route ini dipakai oleh dashboard user agar tidak masuk ke halaman admin.
    */

    Route::get('/customer/mobil', [MobilController::class, 'customerIndex'])
        ->name('customer.mobil.index');

    Route::get('/customer/paket', [PaketController::class, 'customerIndex'])
        ->name('customer.paket.index');

    Route::get('/customer/transaksi', [TransaksiController::class, 'customerIndex'])
        ->name('customer.transaksi.index');

    Route::get('/customer/pembayaran', [PembayaranController::class, 'customerIndex'])
        ->name('customer.pembayaran.index');

    /*
    |--------------------------------------------------------------------------
    | Route Admin / Owner / Karyawan
    |--------------------------------------------------------------------------
    | Route ini tetap untuk halaman admin.
    */

    Route::resource('mobil', MobilController::class);

    Route::resource('pelanggan', PelangganController::class);

    Route::resource('paket', PaketController::class);

    Route::get('/customer/transaksi/create/{mobil}', [TransaksiController::class, 'customerCreate'])
    ->name('customer.transaksi.create');

    Route::post('/customer/transaksi/store', [TransaksiController::class, 'customerStore'])
    ->name('customer.transaksi.store');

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

        /*
|--------------------------------------------------------------------------
| Dokumen & Laporan
|--------------------------------------------------------------------------
*/

Route::get('/invoice', [LaporanController::class, 'invoice'])
    ->name('invoice.index');

Route::get('/laporan-keuangan', [LaporanController::class, 'keuangan'])
    ->name('laporan.keuangan');

/*
|--------------------------------------------------------------------------
| Sistem
|--------------------------------------------------------------------------
*/

Route::get('/manajemen-user', [LaporanController::class, 'manajemenUser'])
    ->name('manajemen-user.index');

Route::get('/pengaturan', [LaporanController::class, 'pengaturan'])
    ->name('pengaturan.index');
});

/*
|--------------------------------------------------------------------------
| Reset Password Admin
|--------------------------------------------------------------------------
*/

Route::get('/reset-admin-password', function () {

    \App\Models\User::where('email', 'admin@gmail.com')->update([
        'password' => \Illuminate\Support\Facades\Hash::make('password')
    ]);

    return 'Password admin@gmail.com berhasil diubah menjadi password';
});