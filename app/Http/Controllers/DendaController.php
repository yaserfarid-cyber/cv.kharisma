<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class DendaController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $dendas = Denda::with('pelanggan')
            ->when($keyword, function ($query) use ($keyword) {
                $query->whereHas('pelanggan', function ($q) use ($keyword) {
                    $q->where('keterangan', 'like', '%' . $keyword . '%')
                        ->orWhere('no_polisi', 'like', '%' . $keyword . '%')
                        ->orWhere('kode_paket', 'like', '%' . $keyword . '%');
                })
                ->orWhere('jenis_kerusakan', 'like', '%' . $keyword . '%')
                ->orWhere('status_denda', 'like', '%' . $keyword . '%');
            })
            ->orderBy('id', 'DESC')
            ->get();

        return view('denda.index', compact('dendas', 'keyword'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('id', 'DESC')->get();

        return view('denda.create', compact('pelanggans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required',
            'tanggal_denda' => 'required|date',
            'jenis_kerusakan' => 'required|max:100',
            'deskripsi_kerusakan' => 'nullable',
            'biaya_denda' => 'required|numeric|min:0',
            'status_denda' => 'required',
        ]);

        Denda::create([
            'pelanggan_id' => $request->pelanggan_id,
            'tanggal_denda' => $request->tanggal_denda,
            'jenis_kerusakan' => $request->jenis_kerusakan,
            'deskripsi_kerusakan' => $request->deskripsi_kerusakan,
            'biaya_denda' => $request->biaya_denda,
            'status_denda' => $request->status_denda,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('denda.index')
            ->with('success', 'Data denda dan kerusakan berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $denda = Denda::with('pelanggan')->findOrFail($id);

        return view('denda.show', compact('denda'));
    }

    public function edit(string $id)
    {
        $denda = Denda::findOrFail($id);
        $pelanggans = Pelanggan::orderBy('id', 'DESC')->get();

        return view('denda.edit', compact('denda', 'pelanggans'));
    }

    public function update(Request $request, string $id)
    {
        $denda = Denda::findOrFail($id);

        $request->validate([
            'pelanggan_id' => 'required',
            'tanggal_denda' => 'required|date',
            'jenis_kerusakan' => 'required|max:100',
            'deskripsi_kerusakan' => 'nullable',
            'biaya_denda' => 'required|numeric|min:0',
            'status_denda' => 'required',
        ]);

        $denda->update([
            'pelanggan_id' => $request->pelanggan_id,
            'tanggal_denda' => $request->tanggal_denda,
            'jenis_kerusakan' => $request->jenis_kerusakan,
            'deskripsi_kerusakan' => $request->deskripsi_kerusakan,
            'biaya_denda' => $request->biaya_denda,
            'status_denda' => $request->status_denda,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('denda.index')
            ->with('success', 'Data denda dan kerusakan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $denda = Denda::findOrFail($id);
        $denda->delete();

        return redirect()->route('denda.index')
            ->with('success', 'Data denda dan kerusakan berhasil dihapus.');
    }
}