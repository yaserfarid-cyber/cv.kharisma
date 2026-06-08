<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $transaksis = Transaksi::with(['pelanggan', 'detail.mobil'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('kode_transaksi', 'like', '%' . $keyword . '%')
                        ->orWhere('status_transaksi', 'like', '%' . $keyword . '%')
                        ->orWhere('tanggal_transaksi', 'like', '%' . $keyword . '%')
                        ->orWhereHas('pelanggan', function ($p) use ($keyword) {
                            $p->where('keterangan', 'like', '%' . $keyword . '%');
                        })
                        ->orWhereHas('detail.mobil', function ($m) use ($keyword) {
                            $m->where('nama_mobil', 'like', '%' . $keyword . '%')
                                ->orWhere('merk', 'like', '%' . $keyword . '%')
                                ->orWhere('no_polisi', 'like', '%' . $keyword . '%');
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

        return view('transaksi.create', compact('pelanggans', 'mobils'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'mobil_id' => 'required|exists:mobils,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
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

            if (strtolower($mobil->status) != 'tersedia') {
                return redirect()->back()->withInput()->with('error', 'Mobil tidak tersedia untuk disewa.');
            }

            $hargaSatuan = (float) $mobil->harga_sewa;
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
                'mobil_id' => $mobil->id,
                'keterangan' => 'Sewa ' . $mobil->nama_mobil,
                'harga_satuan' => $hargaSatuan,
                'qty' => $request->qty,
                'bln' => $request->bln,
                'diskon' => $request->diskon ?? 0,
                'denda' => $request->denda ?? 0,
                'status' => $request->status,
            ]);

            $mobil->update(['status' => 'disewa']);

            DB::commit();

            return redirect()->route('transaksi.index')->with('success', 'Transaksi rental berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan transaksi: ' . $e->getMessage());
        }
    }

    public function show(string $id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'detail.mobil'])->findOrFail($id);
        return view('transaksi.show', compact('transaksi'));
    }

    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $transaksi = Transaksi::with('detail')->findOrFail($id);
            if ($transaksi->detail) {
                Mobil::where('id', $transaksi->detail->mobil_id)->update(['status' => 'tersedia']);
                $transaksi->detail->delete();
            }
            $transaksi->delete();
            DB::commit();
            return redirect()->route('transaksi.index')->with('success', 'Transaksi rental berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }

    public function selesai(string $id)
    {
        DB::beginTransaction();
        try {
            $transaksi = Transaksi::with('detail')->findOrFail($id);
            $transaksi->update(['status_transaksi' => 'selesai']);
            if ($transaksi->detail) {
                $transaksi->detail->update(['status' => 'selesai']);
                Mobil::where('id', $transaksi->detail->mobil_id)->update(['status' => 'tersedia']);
            }
            DB::commit();
            return redirect()->route('transaksi.index')->with('success', 'Transaksi rental berhasil diselesaikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyelesaikan transaksi: ' . $e->getMessage());
        }
    }

    public function customerIndex(Request $request)
    {
        $keyword = $request->keyword;

        $transaksis = Transaksi::with(['pelanggan', 'detail.mobil'])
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
            return redirect()->route('customer.mobil.index')->with('error', 'Mobil ini sedang tidak tersedia untuk dipesan.');
        }

        return view('user.transaksi.create', compact('mobil'));
    }

    public function customerStore(Request $request)
    {
        $request->validate([
            'mobil_id' => 'required|exists:mobils,id',
            'tanggal_mulai' => 'required|date',
            'durasi_bulan' => 'required|numeric|min:1',
            'catatan' => 'nullable',
        ], [
            'mobil_id.required' => 'Mobil wajib dipilih.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'durasi_bulan.required' => 'Durasi rental wajib diisi.',
        ]);

        DB::beginTransaction();

        try {
            $mobil = Mobil::findOrFail($request->mobil_id);

            if (strtolower($mobil->status) != 'tersedia') {
                return redirect()->route('customer.mobil.index')->with('error', 'Mobil ini sudah tidak tersedia.');
            }

            $tanggalMulai = $request->tanggal_mulai;
            $durasiBulan = (int) $request->durasi_bulan;
            $tanggalSelesai = date('Y-m-d', strtotime('+' . $durasiBulan . ' month', strtotime($tanggalMulai)));
            $hargaSatuan = (float) $mobil->harga_sewa;
            $qty = 1;
            $diskon = 0;
            $denda = 0;
            $jumlah = $hargaSatuan * $qty * $durasiBulan;
            $total = $jumlah - $diskon + $denda;
            $kodeTransaksi = 'TRX-' . date('YmdHis');

            $pelanggan = Pelanggan::create([
                'user_id' => Auth::id(),
                'keterangan' => Auth::user()->name ?? 'Customer Rental',
            ]);

            $transaksi = Transaksi::create([
                'kode_transaksi' => $kodeTransaksi,
                'pelanggan_id' => $pelanggan->id,
                'tanggal_transaksi' => date('Y-m-d'),
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
                'status_transaksi' => 'berjalan',
                'catatan' => $request->catatan,
            ]);

            DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'mobil_id' => $mobil->id,
                'keterangan' => 'Sewa ' . $mobil->nama_mobil,
                'harga_satuan' => $hargaSatuan,
                'qty' => $qty,
                'bln' => $durasiBulan,
                'diskon' => $diskon,
                'denda' => $denda,
                'status' => 'belum bayar',
            ]);

            Pembayaran::create([
                'pelanggan_id' => $pelanggan->id,
                'tanggal_bayar' => date('Y-m-d'),
                'metode_bayar' => 'Belum Dipilih',
                'jumlah_bayar' => 0,
                'status_bayar' => 'belum dibayar',
                'catatan' => 'Tagihan otomatis dibuat dari transaksi ' . $kodeTransaksi . '. Total sewa: Rp ' . number_format($total, 0, ',', '.'),
            ]);

            $mobil->update(['status' => 'disewa']);

            DB::commit();

            return redirect()->route('customer.transaksi.index')->with('success', 'Pemesanan mobil berhasil dibuat. Silakan cek halaman pembayaran.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal membuat pemesanan: ' . $e->getMessage());
        }
    }
}
