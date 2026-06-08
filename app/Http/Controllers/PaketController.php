<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaketController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $pakets = Paket::when($keyword, function ($query) use ($keyword) {
                $query->where('kode_paket', 'like', '%' . $keyword . '%')
                    ->orWhere('nama_paket', 'like', '%' . $keyword . '%')
                    ->orWhere('keterangan', 'like', '%' . $keyword . '%')
                    ->orWhere('status', 'like', '%' . $keyword . '%');
            })
            ->orderBy('id', 'DESC')
            ->get();

        return view('paket.index', compact('pakets', 'keyword'));
    }

    public function customerIndex(Request $request)
    {
        $keyword = $request->keyword;

        $pakets = Paket::when($keyword, function ($query) use ($keyword) {
                $query->where('kode_paket', 'like', '%' . $keyword . '%')
                    ->orWhere('nama_paket', 'like', '%' . $keyword . '%')
                    ->orWhere('keterangan', 'like', '%' . $keyword . '%')
                    ->orWhere('status', 'like', '%' . $keyword . '%');
            })
            ->where('status', 'aktif')
            ->orderBy('id', 'DESC')
            ->get();

        return view('user.paket.index', compact('pakets', 'keyword'));
    }

    public function create()
    {
        return view('paket.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_paket' => 'required|max:30|unique:pakets,kode_paket',
            'nama_paket' => 'required|max:100',
            'keterangan' => 'nullable',
            'harga_satuan' => 'required|numeric|min:0',
            'durasi_bulan' => 'required|numeric|min:1',
            'status' => 'required',
        ], [
            'kode_paket.required' => 'Kode paket wajib diisi.',
            'kode_paket.unique' => 'Kode paket sudah digunakan.',
            'nama_paket.required' => 'Nama paket wajib diisi.',
            'harga_satuan.required' => 'Harga satuan wajib diisi.',
            'durasi_bulan.required' => 'Durasi bulan wajib diisi.',
            'status.required' => 'Status paket wajib dipilih.',
        ]);

        Paket::create([
            'kode_paket' => $request->kode_paket,
            'nama_paket' => $request->nama_paket,
            'keterangan' => $request->keterangan,
            'harga_satuan' => $request->harga_satuan,
            'durasi_bulan' => $request->durasi_bulan,
            'status' => $request->status,
        ]);

        return redirect()->route('paket.index')
            ->with('success', 'Data paket rental berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $paket = Paket::findOrFail($id);

        return view('paket.show', compact('paket'));
    }

    public function edit(string $id)
    {
        $paket = Paket::findOrFail($id);

        return view('paket.edit', compact('paket'));
    }

    public function update(Request $request, string $id)
    {
        $paket = Paket::findOrFail($id);

        $request->validate([
            'kode_paket' => 'required|max:30|unique:pakets,kode_paket,' . $paket->id,
            'nama_paket' => 'required|max:100',
            'keterangan' => 'nullable',
            'harga_satuan' => 'required|numeric|min:0',
            'durasi_bulan' => 'required|numeric|min:1',
            'status' => 'required',
        ]);

        $paket->update([
            'kode_paket' => $request->kode_paket,
            'nama_paket' => $request->nama_paket,
            'keterangan' => $request->keterangan,
            'harga_satuan' => $request->harga_satuan,
            'durasi_bulan' => $request->durasi_bulan,
            'status' => $request->status,
        ]);

        return redirect()->route('paket.index')
            ->with('success', 'Data paket rental berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $paket = Paket::findOrFail($id);

        $dipakaiTransaksi = DB::table('detail_transaksis')
            ->where('paket_id', $paket->id)
            ->exists();

        if ($dipakaiTransaksi) {
            return redirect()->route('paket.index')
                ->with('success', 'Paket tidak dapat dihapus karena sudah digunakan dalam transaksi.');
        }

        $paket->delete();

        return redirect()->route('paket.index')
            ->with('success', 'Data paket rental berhasil dihapus.');
    }
}