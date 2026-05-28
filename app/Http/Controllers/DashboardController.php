<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Paket;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use App\Models\Pengembalian;
use App\Models\Denda;
use App\Models\ServisKendaraan;
=======
use Illuminate\Support\Facades\DB;
>>>>>>> b5f53bc857b4b3bd93a3347a185752fdb8da528a

class DashboardController extends Controller
{
    public function index()
    {
<<<<<<< HEAD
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
=======
        $jumlahMobil = DB::table('mobils')->count();
        $mobilTersedia = DB::table('mobils')->where('status', 'tersedia')->count();
        $mobilDisewa = DB::table('mobils')->where('status', 'disewa')->count();
        $mobilServis = DB::table('mobils')->where('status', 'servis')->count();

        $jumlahPelanggan = DB::table('pelanggans')->count();
        $jumlahTransaksi = DB::table('transaksis')->count();

        $totalPendapatan = DB::table('detail_transaksis')
            ->select(DB::raw('SUM((harga_satuan * qty * bln) - COALESCE(diskon, 0) + COALESCE(denda, 0)) as total'))
            ->value('total') ?? 0;

        $pendapatanBulanIni = DB::table('transaksis')
            ->join('detail_transaksis', 'transaksis.id', '=', 'detail_transaksis.transaksi_id')
            ->whereMonth('transaksis.tanggal_transaksi', date('m'))
            ->whereYear('transaksis.tanggal_transaksi', date('Y'))
            ->select(DB::raw('SUM((detail_transaksis.harga_satuan * detail_transaksis.qty * detail_transaksis.bln) - COALESCE(detail_transaksis.diskon, 0) + COALESCE(detail_transaksis.denda, 0)) as total'))
            ->value('total') ?? 0;

        $transaksiBerjalan = DB::table('transaksis')->where('status_transaksi', 'berjalan')->count();
        $transaksiSelesai = DB::table('transaksis')->where('status_transaksi', 'selesai')->count();
        $transaksiBatal = DB::table('transaksis')->where('status_transaksi', 'batal')->count();

        $transaksiTerbaru = DB::table('transaksis')
            ->join('pelanggans', 'transaksis.pelanggan_id', '=', 'pelanggans.id')
            ->join('detail_transaksis', 'transaksis.id', '=', 'detail_transaksis.transaksi_id')
            ->join('mobils', 'detail_transaksis.mobil_id', '=', 'mobils.id')
            ->join('pakets', 'detail_transaksis.paket_id', '=', 'pakets.id')
            ->select(
                'transaksis.kode_transaksi',
                'transaksis.tanggal_transaksi',
                'transaksis.status_transaksi',

                // Ini yang diperbaiki:
                // sebelumnya pelanggans.nama_pelanggan
                'pelanggans.keterangan as nama_pelanggan',

                'mobils.nama_mobil',
                'mobils.no_polisi',
                'pakets.kode_paket',
                'detail_transaksis.status as status_bayar',
                DB::raw('((detail_transaksis.harga_satuan * detail_transaksis.qty * detail_transaksis.bln) - COALESCE(detail_transaksis.diskon, 0) + COALESCE(detail_transaksis.denda, 0)) as total')
            )
            ->orderBy('transaksis.id', 'DESC')
            ->limit(5)
            ->get();

        $persentaseTersedia = $jumlahMobil > 0 ? round(($mobilTersedia / $jumlahMobil) * 100) : 0;
        $persentaseDisewa = $jumlahMobil > 0 ? round(($mobilDisewa / $jumlahMobil) * 100) : 0;
        $persentaseServis = $jumlahMobil > 0 ? round(($mobilServis / $jumlahMobil) * 100) : 0;

        return view('dashboard.index', compact(
            'jumlahMobil',
            'mobilTersedia',
            'mobilDisewa',
            'mobilServis',
            'jumlahPelanggan',
            'jumlahTransaksi',
            'totalPendapatan',
            'pendapatanBulanIni',
            'transaksiBerjalan',
            'transaksiSelesai',
            'transaksiBatal',
            'transaksiTerbaru',
            'persentaseTersedia',
            'persentaseDisewa',
            'persentaseServis'
        ));
    }
>>>>>>> b5f53bc857b4b3bd93a3347a185752fdb8da528a
}