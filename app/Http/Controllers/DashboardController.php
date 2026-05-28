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
        // Jumlah data utama
        $jumlahMobil = Mobil::count();
        $jumlahPelanggan = Pelanggan::count();
        $jumlahPaket = Paket::count();
        $jumlahTransaksi = Transaksi::count();

        // Total pendapatan
        $totalPendapatan = Pembayaran::sum('jumlah_bayar');

        // Status mobil
        $mobilTersedia = Mobil::where('status', 'tersedia')->count();
        $mobilDisewa = Mobil::where('status', 'disewa')->count();
        $mobilServis = Mobil::where('status', 'servis')->count();

        // Data operasional
        $jumlahPengembalian = Pengembalian::count();
        $jumlahDenda = Denda::count();
        $jumlahServis = ServisKendaraan::count();

        // Status transaksi
        $transaksiBerjalan = Transaksi::where('status_transaksi', 'berjalan')->count();
        $transaksiSelesai = Transaksi::where('status_transaksi', 'selesai')->count();
        $transaksiBatal = Transaksi::where('status_transaksi', 'batal')->count();

        // Status pembayaran
        $pembayaranLunas = Pembayaran::where('status_bayar', 'lunas')->count();
        $pembayaranBelumLunas = Pembayaran::where('status_bayar', 'belum lunas')->count();
        $pembayaranBelumBayar = Pembayaran::where('status_bayar', 'belum dibayar')->count();

        // Data terbaru untuk tabel dashboard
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
        return view('user.dashboard');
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