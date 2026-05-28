<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $pembayarans = Pembayaran::with('pelanggan')
            ->when($keyword, function ($query) use ($keyword) {
                $query->whereHas('pelanggan', function ($q) use ($keyword) {
                    $q->where('keterangan', 'like', '%' . $keyword . '%')
                        ->orWhere('no_polisi', 'like', '%' . $keyword . '%')
                        ->orWhere('kode_paket', 'like', '%' . $keyword . '%');
                })
                ->orWhere('metode_bayar', 'like', '%' . $keyword . '%')
                ->orWhere('status_bayar', 'like', '%' . $keyword . '%');
            })
            ->orderBy('id', 'DESC')
            ->get();

        return view('pembayaran.index', compact('pembayarans', 'keyword'));
    }

    public function customerIndex(Request $request)
    {
        $keyword = $request->keyword;

        $pembayarans = Pembayaran::with('pelanggan')
            ->whereHas('pelanggan', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('metode_bayar', 'like', '%' . $keyword . '%')
                        ->orWhere('status_bayar', 'like', '%' . $keyword . '%')
                        ->orWhere('tanggal_bayar', 'like', '%' . $keyword . '%')
                        ->orWhereHas('pelanggan', function ($p) use ($keyword) {
                            $p->where('keterangan', 'like', '%' . $keyword . '%')
                                ->orWhere('no_polisi', 'like', '%' . $keyword . '%')
                                ->orWhere('kode_paket', 'like', '%' . $keyword . '%');
                        });
                });
            })
            ->orderBy('id', 'DESC')
            ->get();

        return view('user.pembayaran.index', compact('pembayarans', 'keyword'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('id', 'DESC')->get();

        return view('pembayaran.create', compact('pelanggans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required',
            'tanggal_bayar' => 'required|date',
            'metode_bayar' => 'required',
            'jumlah_bayar' => 'required|numeric|min:0',
            'status_bayar' => 'required',
        ]);

        Pembayaran::create([
            'pelanggan_id' => $request->pelanggan_id,
            'tanggal_bayar' => $request->tanggal_bayar,
            'metode_bayar' => $request->metode_bayar,
            'jumlah_bayar' => $request->jumlah_bayar,
            'status_bayar' => $request->status_bayar,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Data pembayaran berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $pembayaran = Pembayaran::with('pelanggan')->findOrFail($id);

        return view('pembayaran.show', compact('pembayaran'));
    }

    public function destroy(string $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')
            ->with('success', 'Data pembayaran berhasil dihapus.');
    }
}