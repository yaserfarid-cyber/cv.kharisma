<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN ADMIN / KARYAWAN / OWNER
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $transaksis = Transaksi::with(['pelanggan', 'detail.mobil', 'detail.paket'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('kode_transaksi', 'like', '%' . $keyword . '%')
                        ->orWhere('status_transaksi', 'like', '%' . $keyword . '%')
                        ->orWhere('tanggal_transaksi', 'like', '%' . $keyword . '%')
                        ->orWhereHas('pelanggan', function ($p) use ($keyword) {
                            $p->where('keterangan', 'like', '%' . $keyword . '%')
                                ->orWhere('no_polisi', 'like', '%' . $keyword . '%')
                                ->orWhere('kode_paket', 'like', '%' . $keyword . '%');
                        })
                        ->orWhereHas('detail.mobil', function ($m) use ($keyword) {
                            $m->where('nama_mobil', 'like', '%' . $keyword . '%')
                                ->orWhere('merk', 'like', '%' . $keyword . '%')
                                ->orWhere('no_polisi', 'like', '%' . $keyword . '%');
                        })
                        ->orWhereHas('detail.paket', function ($p) use ($keyword) {
                            $p->where('nama_paket', 'like', '%' . $keyword . '%')
                                ->orWhere('kode_paket', 'like', '%' . $keyword . '%');
                        });
                });
            })
            ->orderBy('id', 'DESC')
            ->get();

        return view('transaksi.index', compact('transaksis', 'keyword'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('id', 'DESC')->get();

        $mobils = Mobil::where('status', 'tersedia')
            ->orderBy('nama_mobil', 'ASC')
            ->get();

        $pakets = Paket::where('status', 'aktif')
            ->orderBy('kode_paket', 'ASC')
            ->get();

        return view('transaksi.create', compact('pelanggans', 'mobils', 'pakets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'mobil_id' => 'required|exists:mobils,id',
            'paket_id' => 'required|exists:pakets,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'harga_satuan' => 'required|numeric|min:0',
            'qty' => 'required|numeric|min:1',
            'bln' => 'required|numeric|min:1',
            'diskon' => 'nullable|numeric|min:0',
            'denda' => 'nullable|numeric|min:0',
            'status' => 'required',
            'catatan' => 'nullable',
        ]);

        DB::beginTransaction();

        try {
            $mobil = Mobil::findOrFail($request->mobil_id);
            $paket = Paket::findOrFail($request->paket_id);

            if (strtolower($mobil->status) != 'tersedia') {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Mobil tidak tersedia untuk disewa.');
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
                'status' => 'disewa',
            ]);

            DB::commit();

            return redirect()->route('transaksi.index')
                ->with('success', 'Transaksi rental berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan transaksi: ' . $e->getMessage());
        }
    }

    public function show(string $id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'detail.mobil', 'detail.paket'])
            ->findOrFail($id);

        return view('transaksi.show', compact('transaksi'));
    }

    public function destroy(string $id)
    {
        DB::beginTransaction();

        try {
            $transaksi = Transaksi::with('detail')->findOrFail($id);

            if ($transaksi->detail) {
                Mobil::where('id', $transaksi->detail->mobil_id)->update([
                    'status' => 'tersedia',
                ]);

                $transaksi->detail->delete();
            }

            $transaksi->delete();

            DB::commit();

            return redirect()->route('transaksi.index')
                ->with('success', 'Transaksi rental berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }

    public function selesai(string $id)
    {
        DB::beginTransaction();

        try {
            $transaksi = Transaksi::with('detail')->findOrFail($id);

            $transaksi->update([
                'status_transaksi' => 'selesai',
            ]);

            if ($transaksi->detail) {
                $transaksi->detail->update([
                    'status' => 'selesai',
                ]);

                Mobil::where('id', $transaksi->detail->mobil_id)->update([
                    'status' => 'tersedia',
                ]);
            }

            DB::commit();

            return redirect()->route('transaksi.index')
                ->with('success', 'Transaksi rental berhasil diselesaikan.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Gagal menyelesaikan transaksi: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN CUSTOMER / USER
    |--------------------------------------------------------------------------
    */

    public function customerIndex(Request $request)
    {
        $keyword = $request->keyword;

        $transaksis = Transaksi::with(['pelanggan', 'detail.mobil', 'detail.paket'])
            ->whereHas('pelanggan', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('kode_transaksi', 'like', '%' . $keyword . '%')
                        ->orWhere('status_transaksi', 'like', '%' . $keyword . '%')
                        ->orWhere('tanggal_transaksi', 'like', '%' . $keyword . '%')
                        ->orWhereHas('detail.mobil', function ($m) use ($keyword) {
                            $m->where('nama_mobil', 'like', '%' . $keyword . '%')
                                ->orWhere('merk', 'like', '%' . $keyword . '%')
                                ->orWhere('no_polisi', 'like', '%' . $keyword . '%');
                        })
                        ->orWhereHas('detail.paket', function ($p) use ($keyword) {
                            $p->where('nama_paket', 'like', '%' . $keyword . '%')
                                ->orWhere('kode_paket', 'like', '%' . $keyword . '%');
                        });
                });
            })
            ->orderBy('id', 'DESC')
            ->get();

        return view('user.transaksi.index', compact('transaksis', 'keyword'));
    }

    public function customerCreate($mobilId)
    {
        $mobil = Mobil::findOrFail($mobilId);

        if (strtolower($mobil->status) != 'tersedia') {
            return redirect()->route('customer.mobil.index')
                ->with('error', 'Mobil ini sedang tidak tersedia untuk dipesan.');
        }

        $pakets = Paket::where('status', 'aktif')
            ->orderBy('kode_paket', 'ASC')
            ->get();

        return view('user.transaksi.create', compact('mobil', 'pakets'));
    }

    public function customerStore(Request $request)
{
    $request->validate([
        'mobil_id' => 'required|exists:mobils,id',
        'paket_id' => 'required|exists:pakets,id',
        'tanggal_mulai' => 'required|date',
        'durasi_bulan' => 'required|numeric|min:1',
        'catatan' => 'nullable',
    ], [
        'mobil_id.required' => 'Mobil wajib dipilih.',
        'paket_id.required' => 'Paket rental wajib dipilih.',
        'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
        'durasi_bulan.required' => 'Durasi rental wajib diisi.',
    ]);

    DB::beginTransaction();

    try {
        $mobil = Mobil::findOrFail($request->mobil_id);
        $paket = Paket::findOrFail($request->paket_id);

        if (strtolower($mobil->status) != 'tersedia') {
            return redirect()->route('customer.mobil.index')
                ->with('error', 'Mobil ini sudah tidak tersedia.');
        }

        $tanggalMulai = $request->tanggal_mulai;
        $durasiBulan = (int) $request->durasi_bulan;

        $tanggalSelesai = date(
            'Y-m-d',
            strtotime('+' . $durasiBulan . ' month', strtotime($tanggalMulai))
        );

        $hargaSatuan = $paket->harga_satuan;
        $qty = 1;
        $diskon = 0;
        $denda = 0;

        $jumlah = $hargaSatuan * $qty * $durasiBulan;
        $total = $jumlah - $diskon + $denda;

        $kodeTransaksi = 'TRX-' . date('YmdHis');

        /*
        |--------------------------------------------------------------------------
        | 1. Simpan ke tabel pelanggans
        |--------------------------------------------------------------------------
        */

        $pelanggan = Pelanggan::create([
            'user_id' => Auth::id(),
            'keterangan' => Auth::user()->name ?? 'Customer Rental',
            'no_polisi' => $mobil->no_polisi,
            'kode_paket' => $paket->kode_paket,
            'harga_satuan' => $hargaSatuan,
            'qty' => $qty,
            'bln' => $durasiBulan,
            'jumlah' => $jumlah,
            'total' => $total,
            'status_pelanggan' => 'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 2. Simpan ke tabel transaksis
        |--------------------------------------------------------------------------
        */

        $transaksi = Transaksi::create([
            'kode_transaksi' => $kodeTransaksi,
            'pelanggan_id' => $pelanggan->id,
            'tanggal_transaksi' => date('Y-m-d'),
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'status_transaksi' => 'berjalan',
            'catatan' => $request->catatan,
        ]);

        /*
        |--------------------------------------------------------------------------
        | 3. Simpan ke tabel detail_transaksis
        |--------------------------------------------------------------------------
        */

        DetailTransaksi::create([
            'transaksi_id' => $transaksi->id,
            'mobil_id' => $mobil->id,
            'paket_id' => $paket->id,
            'keterangan' => 'Sewa ' . $mobil->nama_mobil . ' - ' . $paket->nama_paket,
            'harga_satuan' => $hargaSatuan,
            'qty' => $qty,
            'bln' => $durasiBulan,
            'diskon' => $diskon,
            'denda' => $denda,
            'status' => 'belum bayar',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 4. Simpan otomatis ke tabel pembayarans
        |--------------------------------------------------------------------------
        | Ini yang membuat data langsung muncul di halaman customer/pembayaran.
        */

        Pembayaran::create([
            'pelanggan_id' => $pelanggan->id,
            'tanggal_bayar' => null,
            'metode_bayar' => 'Belum Dipilih',
            'jumlah_bayar' => 0,
            'status_bayar' => 'belum dibayar',
            'catatan' => 'Pembayaran otomatis dibuat dari transaksi ' . $kodeTransaksi,
        ]);

        /*
        |--------------------------------------------------------------------------
        | 5. Ubah status mobil menjadi disewa
        |--------------------------------------------------------------------------
        */

        $mobil->update([
            'status' => 'disewa',
        ]);

        DB::commit();

        return redirect()->route('customer.transaksi.index')
            ->with('success', 'Pemesanan mobil berhasil dibuat. Silakan cek halaman pembayaran.');
    } catch (\Exception $e) {
        DB::rollBack();

        return redirect()->back()
            ->withInput()
            ->with('error', 'Gagal membuat pemesanan: ' . $e->getMessage());
    }
}
}