@extends('layouts.app')

@section('title', 'Data Kedinasan')
@section('page_title', 'Data Kedinasan')
@section('page_subtitle', 'Kelola data kontrak rental mobil untuk kebutuhan kedinasan')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Data Kedinasan Rental</h2>
            <p>Daftar data sewa mobil kedinasan yang terdaftar dalam sistem perusahaan</p>
        </div>
        <a href="{{ route('pelanggan.create') }}" class="btn">+ Tambah Data</a>
    </div>

    <form action="{{ route('pelanggan.index') }}" method="GET" style="margin-bottom: 18px;">
        <div style="display: flex; gap: 10px;">
            <input 
                type="text" 
                name="keyword" 
                value="{{ $keyword ?? '' }}"
                placeholder="Cari keterangan, no polisi, kode paket, atau status..."
                style="margin-bottom: 0;"
            >
            <button type="submit" class="btn">Cari</button>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-light">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table-style-sample">
            <thead class="thead-style-sample">
                <tr>
                    <th>NO</th>
                    <th>KETERANGAN</th>
                    <th>NO POLISI</th>
                    <th>KODE PAKET</th>
                    <th>HARGA<br>SATUAN</th>
                    <th>QTY</th>
                    <th>BLN</th>
                    <th>JUMLAH</th>
                    <th>TOTAL</th>
                    <th>STATUS</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pelanggans as $pelanggan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $pelanggan->keterangan }}</strong>
                        </td>

                        <td>{{ $pelanggan->no_polisi ?? '-' }}</td>

                        <td>{{ $pelanggan->kode_paket ?? '-' }}</td>

                        <td>
                            Rp {{ number_format($pelanggan->harga_satuan ?? 0, 0, ',', '.') }}
                        </td>

                        <td>{{ $pelanggan->qty ?? 1 }}</td>

                        <td>{{ $pelanggan->bln ?? 1 }}</td>

                        <td>
                            Rp {{ number_format($pelanggan->jumlah ?? 0, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($pelanggan->total ?? 0, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($pelanggan->status_pelanggan == 'aktif')
                                <span class="badge badge-green">AKTIF</span>
                            @else
                                <span class="badge badge-red">NONAKTIF</span>
                            @endif

                            <div style="margin-top: 8px; display: flex; gap: 5px; flex-wrap: wrap;">
                                <a href="{{ route('pelanggan.show', $pelanggan->id) }}" class="btn btn-light">Detail</a>
                                <a href="{{ route('pelanggan.edit', $pelanggan->id) }}" class="btn btn-warning">Edit</a>

                                <form action="{{ route('pelanggan.destroy', $pelanggan->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button 
                                        type="submit" 
                                        class="btn btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align: center;">
                            Data kedinasan belum tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection