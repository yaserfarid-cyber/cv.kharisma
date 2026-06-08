<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $pelanggans = Pelanggan::when($keyword, function ($query) use ($keyword) {
                $query->where('keterangan', 'like', '%' . $keyword . '%')
                    ->orWhere('no_polisi', 'like', '%' . $keyword . '%')
                    ->orWhere('kode_paket', 'like', '%' . $keyword . '%')
                    ->orWhere('status_pelanggan', 'like', '%' . $keyword . '%');
            })
            ->orderBy('id', 'DESC')
            ->get();

        return view('pelanggan.index', compact('pelanggans', 'keyword'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'keterangan' => 'required|max:255',
            'no_polisi' => 'nullable|max:30',
            'kode_paket' => 'nullable|max:50',
            'harga_satuan' => 'nullable|numeric|min:0',
            'qty' => 'nullable|numeric|min:1',
            'bln' => 'nullable|numeric|min:1',
            'status_pelanggan' => 'required',
        ]);

        $hargaSatuan = $request->harga_satuan ?? 0;
        $qty = $request->qty ?? 1;
        $bln = $request->bln ?? 1;

        $jumlah = $hargaSatuan * $qty * $bln;
        $total = $jumlah;

        Pelanggan::create([
            'keterangan' => $request->keterangan,
            'no_polisi' => $request->no_polisi,
            'kode_paket' => $request->kode_paket,
            'harga_satuan' => $hargaSatuan,
            'qty' => $qty,
            'bln' => $bln,
            'jumlah' => $jumlah,
            'total' => $total,
            'status_pelanggan' => $request->status_pelanggan,
        ]);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data kedinasan berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return view('pelanggan.show', compact('pelanggan'));
    }

    public function edit(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $request->validate([
            'keterangan' => 'required|max:255',
            'no_polisi' => 'nullable|max:30',
            'kode_paket' => 'nullable|max:50',
            'harga_satuan' => 'nullable|numeric|min:0',
            'qty' => 'nullable|numeric|min:1',
            'bln' => 'nullable|numeric|min:1',
            'status_pelanggan' => 'required',
        ]);

        $hargaSatuan = $request->harga_satuan ?? 0;
        $qty = $request->qty ?? 1;
        $bln = $request->bln ?? 1;

        $jumlah = $hargaSatuan * $qty * $bln;
        $total = $jumlah;

        $pelanggan->update([
            'keterangan' => $request->keterangan,
            'no_polisi' => $request->no_polisi,
            'kode_paket' => $request->kode_paket,
            'harga_satuan' => $hargaSatuan,
            'qty' => $qty,
            'bln' => $bln,
            'jumlah' => $jumlah,
            'total' => $total,
            'status_pelanggan' => $request->status_pelanggan,
        ]);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data kedinasan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data kedinasan berhasil dihapus.');
    }
}