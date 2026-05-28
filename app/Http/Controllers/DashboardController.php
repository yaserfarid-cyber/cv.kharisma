<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Paket;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use App\Models\Pengembalian;
use App\Models\Denda;
use App\Models\ServisKendaraan;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahMobil = Mobil::count();
        $jumlahPelanggan = Pelanggan::count();
        $jumlahPaket = Paket::count();
        $jumlahTransaksi = Transaksi::count();

        $totalPendapatan = Pembayaran::sum('jumlah_bayar');

        $mobilTersedia = Mobil::where('status', 'tersedia')->count();
        $mobilDisewa = Mobil::where('status', 'disewa')->count();
        $mobilServis = Mobil::where('status', 'servis')->count();

        $jumlahPengembalian = Pengembalian::count();
        $jumlahDenda = Denda::count();
        $jumlahServis = ServisKendaraan::count();

        $transaksiBerjalan = Transaksi::where('status_transaksi', 'berjalan')->count();
        $transaksiSelesai = Transaksi::where('status_transaksi', 'selesai')->count();
        $transaksiBatal = Transaksi::where('status_transaksi', 'batal')->count();

        $pembayaranLunas = Pembayaran::where('status_bayar', 'lunas')->count();
        $pembayaranBelumLunas = Pembayaran::where('status_bayar', 'belum lunas')->count();
        $pembayaranBelumBayar = Pembayaran::where('status_bayar', 'belum dibayar')->count();

        $transaksiTerbaru = Transaksi::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'jumlahMobil',
            'jumlahPelanggan',
            'jumlahPaket',
            'jumlahTransaksi',
            'totalPendapatan',
            'mobilTersedia',
            'mobilDisewa',
            'mobilServis',
            'jumlahPengembalian',
            'jumlahDenda',
            'jumlahServis',
            'transaksiBerjalan',
            'transaksiSelesai',
            'transaksiBatal',
            'pembayaranLunas',
            'pembayaranBelumLunas',
            'pembayaranBelumBayar',
            'transaksiTerbaru'
        ));
    }

    public function customerDashboard()
    {
        $mobilTersedia = Mobil::where('status', 'tersedia')->count();

        $transaksiBerjalan = Transaksi::where('status_transaksi', 'berjalan')->count();

        $totalPendapatan = Pembayaran::sum('jumlah_bayar');

        return view('user.dashboard', compact(
            'mobilTersedia',
            'transaksiBerjalan',
            'totalPendapatan'
        ));
    }

    public function adminDashboard()
    {
        return redirect()->route('dashboard');
    }

    public function ownerDashboard()
    {
        return redirect()->route('dashboard');
    }

    public function karyawanDashboard()
    {
        return redirect()->route('dashboard');
    }
}