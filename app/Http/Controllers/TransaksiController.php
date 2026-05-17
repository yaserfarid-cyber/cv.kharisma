<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Pelanggan;
use App\Models\Mobil;
use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $transaksis = Transaksi::with(['pelanggan', 'detail.mobil', 'detail.paket'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('kode_transaksi', 'like', '%' . $keyword . '%')
                    ->orWhereHas('pelanggan', function ($q) use ($keyword) {
                        $q->where('nama_pelanggan', 'like', '%' . $keyword . '%');
                    })
                    ->orWhereHas('detail.mobil', function ($q) use ($keyword) {
                        $q->where('nama_mobil', 'like', '%' . $keyword . '%')
                          ->orWhere('no_polisi', 'like', '%' . $keyword . '%');
                    });
            })
            ->orderBy('id', 'DESC')
            ->get();

        return view('transaksi.index', compact('transaksis', 'keyword'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama_pelanggan', 'ASC')->get();
        $mobils = Mobil::where('status', 'tersedia')->orderBy('nama_mobil', 'ASC')->get();
        $pakets = Paket::where('status', 'aktif')->orderBy('kode_paket', 'ASC')->get();

        return view('transaksi.create', compact('pelanggans', 'mobils', 'pakets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required',
            'mobil_id' => 'required',
            'paket_id' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'harga_satuan' => 'required|numeric|min:0',
            'qty' => 'required|numeric|min:1',
            'bln' => 'required|numeric|min:1',
            'diskon' => 'nullable|numeric|min:0',
            'denda' => 'nullable|numeric|min:0',
            'status' => 'required',
        ]);

        DB::transaction(function () use ($request) {
            $mobil = Mobil::findOrFail($request->mobil_id);
            $paket = Paket::findOrFail($request->paket_id);

            if ($mobil->status != 'tersedia') {
                abort( back()->with('error', 'Mobil tidak tersedia untuk disewa.') );
            }

            $kodeTransaksi = 'TRX-' . date('YmdHis');

            $transaksi = Transaksi::create([
                'kode_transaksi' => $kodeTransaksi,
                'pelanggan_id' => $request->pelanggan_id,
                'tanggal_transaksi' => date('Y-m-d'),
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'status_transaksi' => 'berjalan',
                'catatan' => $request->catatan,
            ]);

            DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'mobil_id' => $request->mobil_id,
                'paket_id' => $request->paket_id,
                'keterangan' => 'Sewa ' . $mobil->nama_mobil . ' - ' . $paket->nama_paket,
                'harga_satuan' => $request->harga_satuan,
                'qty' => $request->qty,
                'bln' => $request->bln,
                'diskon' => $request->diskon ?? 0,
                'denda' => $request->denda ?? 0,
                'status' => $request->status,
            ]);

            $mobil->update([
                'status' => 'disewa'
            ]);
        });

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi rental berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'detail.mobil', 'detail.paket'])
            ->findOrFail($id);

        return view('transaksi.show', compact('transaksi'));
    }

    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            $transaksi = Transaksi::with('detail')->findOrFail($id);

            if ($transaksi->detail) {
                Mobil::where('id', $transaksi->detail->mobil_id)->update([
                    'status' => 'tersedia'
                ]);
            }

            $transaksi->delete();
        });

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi rental berhasil dihapus.');
    }

    public function selesai(string $id)
    {
        DB::transaction(function () use ($id) {
            $transaksi = Transaksi::with('detail')->findOrFail($id);

            $transaksi->update([
                'status_transaksi' => 'selesai'
            ]);

            if ($transaksi->detail) {
                $transaksi->detail->update([
                    'status' => 'selesai'
                ]);

                Mobil::where('id', $transaksi->detail->mobil_id)->update([
                    'status' => 'tersedia'
                ]);
            }
        });

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi rental berhasil diselesaikan.');
    }
}