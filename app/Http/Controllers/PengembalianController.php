<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $pengembalians = Pengembalian::with('pelanggan')
            ->when($keyword, function ($query) use ($keyword) {
                $query->whereHas('pelanggan', function ($q) use ($keyword) {
                    $q->where('keterangan', 'like', '%' . $keyword . '%')
                        ->orWhere('no_polisi', 'like', '%' . $keyword . '%')
                        ->orWhere('kode_paket', 'like', '%' . $keyword . '%');
                })
                ->orWhere('kondisi_mobil', 'like', '%' . $keyword . '%')
                ->orWhere('status_pengembalian', 'like', '%' . $keyword . '%');
            })
            ->orderBy('id', 'DESC')
            ->get();

        return view('pengembalian.index', compact('pengembalians', 'keyword'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::where('status_pelanggan', 'aktif')
            ->orderBy('id', 'DESC')
            ->get();

        return view('pengembalian.create', compact('pelanggans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required',
            'tanggal_kembali' => 'required|date',
            'kondisi_mobil' => 'required',
            'denda' => 'nullable|numeric|min:0',
            'status_pengembalian' => 'required',
        ]);

        DB::transaction(function () use ($request) {
            Pengembalian::create([
                'pelanggan_id' => $request->pelanggan_id,
                'tanggal_kembali' => $request->tanggal_kembali,
                'kondisi_mobil' => $request->kondisi_mobil,
                'denda' => $request->denda ?? 0,
                'status_pengembalian' => $request->status_pengembalian,
                'catatan' => $request->catatan,
            ]);

            if ($request->status_pengembalian == 'dikembalikan') {
                Pelanggan::where('id', $request->pelanggan_id)
                    ->update([
                        'status_pelanggan' => 'nonaktif'
                    ]);
            }
        });

        return redirect()->route('pengembalian.index')
            ->with('success', 'Data pengembalian berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $pengembalian = Pengembalian::with('pelanggan')->findOrFail($id);

        return view('pengembalian.show', compact('pengembalian'));
    }

    public function destroy(string $id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->delete();

        return redirect()->route('pengembalian.index')
            ->with('success', 'Data pengembalian berhasil dihapus.');
    }
}