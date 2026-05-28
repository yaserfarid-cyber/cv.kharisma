<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use App\Models\User;

class LaporanController extends Controller
{
    public function index(Request $request)
{
    $keyword = $request->keyword;

    $transaksis = Transaksi::with(['pelanggan', 'detail.mobil', 'detail.paket'])
        ->when($keyword, function ($query) use ($keyword) {
            $query->where('kode_transaksi', 'like', '%' . $keyword . '%')
                ->orWhere('status_transaksi', 'like', '%' . $keyword . '%')
                ->orWhere('tanggal_transaksi', 'like', '%' . $keyword . '%')
                ->orWhereHas('pelanggan', function ($q) use ($keyword) {
                    $q->where('keterangan', 'like', '%' . $keyword . '%')
                        ->orWhere('nama', 'like', '%' . $keyword . '%');
                })
                ->orWhereHas('detail.mobil', function ($q) use ($keyword) {
                    $q->where('nama_mobil', 'like', '%' . $keyword . '%')
                        ->orWhere('no_polisi', 'like', '%' . $keyword . '%')
                        ->orWhere('merk', 'like', '%' . $keyword . '%');
                })
                ->orWhereHas('detail.paket', function ($q) use ($keyword) {
                    $q->where('nama_paket', 'like', '%' . $keyword . '%')
                        ->orWhere('kode_paket', 'like', '%' . $keyword . '%');
                });
        })
        ->orderBy('id', 'DESC')
        ->get();

    return view('laporan.index', compact('transaksis', 'keyword'));
}

    public function invoice(Request $request)
    {
        $keyword = $request->keyword;

        $transaksis = Transaksi::with(['pelanggan', 'detail.mobil', 'detail.paket'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('kode_transaksi', 'like', '%' . $keyword . '%')
                    ->orWhereHas('pelanggan', function ($q) use ($keyword) {
                        $q->where('keterangan', 'like', '%' . $keyword . '%')
                            ->orWhere('no_polisi', 'like', '%' . $keyword . '%')
                            ->orWhere('kode_paket', 'like', '%' . $keyword . '%');
                    });
            })
            ->orderBy('id', 'DESC')
            ->get();

        return view('dokumen.invoice', compact('transaksis', 'keyword'));
    }

    public function keuangan(Request $request)
    {
        $keyword = $request->keyword;

        $pembayarans = Pembayaran::with('pelanggan')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('metode_bayar', 'like', '%' . $keyword . '%')
                    ->orWhere('status_bayar', 'like', '%' . $keyword . '%')
                    ->orWhereHas('pelanggan', function ($q) use ($keyword) {
                        $q->where('keterangan', 'like', '%' . $keyword . '%')
                            ->orWhere('no_polisi', 'like', '%' . $keyword . '%')
                            ->orWhere('kode_paket', 'like', '%' . $keyword . '%');
                    });
            })
            ->orderBy('id', 'DESC')
            ->get();

        $totalPendapatan = $pembayarans->sum('jumlah_bayar');
        $totalLunas = $pembayarans->where('status_bayar', 'lunas')->sum('jumlah_bayar');
        $totalBelumLunas = $pembayarans->where('status_bayar', 'belum lunas')->sum('jumlah_bayar');

        return view('dokumen.keuangan', compact(
            'pembayarans',
            'keyword',
            'totalPendapatan',
            'totalLunas',
            'totalBelumLunas'
        ));
    }

    public function manajemenUser(Request $request)
    {
        $keyword = $request->keyword;

        $users = User::when($keyword, function ($query) use ($keyword) {
                $query->where('name', 'like', '%' . $keyword . '%')
                    ->orWhere('email', 'like', '%' . $keyword . '%')
                    ->orWhere('role', 'like', '%' . $keyword . '%')
                    ->orWhere('status', 'like', '%' . $keyword . '%');
            })
            ->orderBy('id', 'DESC')
            ->get();

        return view('sistem.user', compact('users', 'keyword'));
    }

    public function pengaturan()
    {
        $jumlahMobil = Mobil::count();
        $jumlahPelanggan = Pelanggan::count();
        $jumlahTransaksi = Transaksi::count();
        $jumlahUser = User::count();

        return view('sistem.pengaturan', compact(
            'jumlahMobil',
            'jumlahPelanggan',
            'jumlahTransaksi',
            'jumlahUser'
        ));
    }
}