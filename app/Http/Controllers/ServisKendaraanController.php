<?php

namespace App\Http\Controllers;

use App\Models\ServisKendaraan;
use App\Models\Mobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServisKendaraanController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $servis = ServisKendaraan::with('mobil')
            ->when($keyword, function ($query) use ($keyword) {
                $query->whereHas('mobil', function ($q) use ($keyword) {
                    $q->where('nama_mobil', 'like', '%' . $keyword . '%')
                        ->orWhere('merk', 'like', '%' . $keyword . '%')
                        ->orWhere('no_polisi', 'like', '%' . $keyword . '%');
                })
                ->orWhere('jenis_servis', 'like', '%' . $keyword . '%')
                ->orWhere('bengkel', 'like', '%' . $keyword . '%')
                ->orWhere('status_servis', 'like', '%' . $keyword . '%');
            })
            ->orderBy('id', 'DESC')
            ->get();

        return view('servis.index', compact('servis', 'keyword'));
    }

    public function create()
    {
        $mobils = Mobil::orderBy('nama_mobil', 'ASC')->get();

        return view('servis.create', compact('mobils'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mobil_id' => 'required',
            'tanggal_servis' => 'required|date',
            'jenis_servis' => 'required|max:100',
            'bengkel' => 'nullable|max:150',
            'biaya_servis' => 'required|numeric|min:0',
            'status_servis' => 'required',
            'catatan' => 'nullable',
        ]);

        DB::transaction(function () use ($request) {
            ServisKendaraan::create([
                'mobil_id' => $request->mobil_id,
                'tanggal_servis' => $request->tanggal_servis,
                'jenis_servis' => $request->jenis_servis,
                'bengkel' => $request->bengkel,
                'biaya_servis' => $request->biaya_servis,
                'status_servis' => $request->status_servis,
                'catatan' => $request->catatan,
            ]);

            if ($request->status_servis == 'proses') {
                Mobil::where('id', $request->mobil_id)->update([
                    'status' => 'servis'
                ]);
            }

            if ($request->status_servis == 'selesai') {
                Mobil::where('id', $request->mobil_id)->update([
                    'status' => 'tersedia'
                ]);
            }
        });

        return redirect()->route('servis.index')
            ->with('success', 'Data servis kendaraan berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $servis = ServisKendaraan::with('mobil')->findOrFail($id);

        return view('servis.show', compact('servis'));
    }

    public function edit(string $id)
    {
        $servis = ServisKendaraan::findOrFail($id);
        $mobils = Mobil::orderBy('nama_mobil', 'ASC')->get();

        return view('servis.edit', compact('servis', 'mobils'));
    }

    public function update(Request $request, string $id)
    {
        $servis = ServisKendaraan::findOrFail($id);

        $request->validate([
            'mobil_id' => 'required',
            'tanggal_servis' => 'required|date',
            'jenis_servis' => 'required|max:100',
            'bengkel' => 'nullable|max:150',
            'biaya_servis' => 'required|numeric|min:0',
            'status_servis' => 'required',
            'catatan' => 'nullable',
        ]);

        DB::transaction(function () use ($request, $servis) {
            $servis->update([
                'mobil_id' => $request->mobil_id,
                'tanggal_servis' => $request->tanggal_servis,
                'jenis_servis' => $request->jenis_servis,
                'bengkel' => $request->bengkel,
                'biaya_servis' => $request->biaya_servis,
                'status_servis' => $request->status_servis,
                'catatan' => $request->catatan,
            ]);

            if ($request->status_servis == 'proses') {
                Mobil::where('id', $request->mobil_id)->update([
                    'status' => 'servis'
                ]);
            }

            if ($request->status_servis == 'selesai') {
                Mobil::where('id', $request->mobil_id)->update([
                    'status' => 'tersedia'
                ]);
            }

            if ($request->status_servis == 'dibatalkan') {
                Mobil::where('id', $request->mobil_id)->update([
                    'status' => 'tersedia'
                ]);
            }
        });

        return redirect()->route('servis.index')
            ->with('success', 'Data servis kendaraan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $servis = ServisKendaraan::findOrFail($id);
        $servis->delete();

        return redirect()->route('servis.index')
            ->with('success', 'Data servis kendaraan berhasil dihapus.');
    }
}