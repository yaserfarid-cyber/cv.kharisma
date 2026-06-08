<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Halaman Admin
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $mobils = Mobil::orderBy('id', 'DESC')->get();

        return view('mobil.index', compact('mobils'));
    }

    /*
    |--------------------------------------------------------------------------
    | Halaman Customer
    |--------------------------------------------------------------------------
    | Ini halaman khusus user/customer agar tidak masuk ke halaman admin.
    */

    public function customerIndex()
    {
        $mobils = Mobil::orderBy('id', 'DESC')->get();

        return view('user.mobil.index', compact('mobils'));
    }

    public function create()
    {
        return view('mobil.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mobil' => 'required',
            'nama_mobil' => 'required',
            'merk' => 'required',
            'no_polisi' => 'required',
            'tahun' => 'required',
            'warna' => 'required',
            'harga_sewa' => 'required|numeric',
            'status' => 'required',
        ]);

        Mobil::create([
            'kode_mobil' => $request->kode_mobil,
            'nama_mobil' => $request->nama_mobil,
            'merk' => $request->merk,
            'no_polisi' => $request->no_polisi,
            'tahun' => $request->tahun,
            'warna' => $request->warna,
            'harga_sewa' => $request->harga_sewa,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('mobil.index')
            ->with('success', 'Data mobil berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $mobil = Mobil::findOrFail($id);

        return view('mobil.show', compact('mobil'));
    }

    public function edit(string $id)
    {
        $mobil = Mobil::findOrFail($id);

        return view('mobil.edit', compact('mobil'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode_mobil' => 'required',
            'nama_mobil' => 'required',
            'merk' => 'required',
            'no_polisi' => 'required',
            'tahun' => 'required',
            'warna' => 'required',
            'harga_sewa' => 'required|numeric',
            'status' => 'required',
        ]);

        $mobil = Mobil::findOrFail($id);

        $mobil->update([
            'kode_mobil' => $request->kode_mobil,
            'nama_mobil' => $request->nama_mobil,
            'merk' => $request->merk,
            'no_polisi' => $request->no_polisi,
            'tahun' => $request->tahun,
            'warna' => $request->warna,
            'harga_sewa' => $request->harga_sewa,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('mobil.index')
            ->with('success', 'Data mobil berhasil diubah.');
    }

    public function destroy(string $id)
    {
        $mobil = Mobil::findOrFail($id);
        $mobil->delete();

        return redirect()
            ->route('mobil.index')
            ->with('success', 'Data mobil berhasil dihapus.');
    }
}