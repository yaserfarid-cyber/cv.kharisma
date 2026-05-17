<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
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
}