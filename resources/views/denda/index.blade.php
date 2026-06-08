@extends('layouts.app')

@section('title', 'Denda & Kerusakan')
@section('page_title', 'Denda & Kerusakan')
@section('page_subtitle', 'Kelola data denda dan kerusakan kendaraan sewa kedinasan')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Data Denda & Kerusakan</h2>
            <p>Daftar denda dan kerusakan kendaraan berdasarkan data kedinasan</p>
        </div>
        <a href="{{ route('denda.create') }}" class="btn">+ Tambah Denda</a>
    </div>

    <form action="{{ route('denda.index') }}" method="GET" style="margin-bottom: 18px;">
        <div style="display: flex; gap: 10px;">
            <input 
                type="text" 
                name="keyword" 
                value="{{ $keyword ?? '' }}"
                placeholder="Cari keterangan, no polisi, kode paket, kerusakan, atau status..."
                style="margin-bottom: 0;"
            >
            <button type="submit" class="btn">Cari</button>
            <a href="{{ route('denda.index') }}" class="btn btn-light">Reset</a>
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
                    <th>TANGGAL</th>
                    <th>JENIS KERUSAKAN</th>
                    <th>BIAYA DENDA</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dendas as $denda)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $denda->pelanggan->keterangan ?? '-' }}</strong></td>
                        <td>{{ $denda->pelanggan->no_polisi ?? '-' }}</td>
                        <td>{{ $denda->pelanggan->kode_paket ?? '-' }}</td>
                        <td>{{ date('d/m/Y', strtotime($denda->tanggal_denda)) }}</td>
                        <td>{{ $denda->jenis_kerusakan }}</td>
                        <td>Rp {{ number_format($denda->biaya_denda, 0, ',', '.') }}</td>
                        <td>
                            @if($denda->status_denda == 'dibayar')
                                <span class="badge badge-green">DIBAYAR</span>
                            @elseif($denda->status_denda == 'belum dibayar')
                                <span class="badge badge-yellow">BELUM DIBAYAR</span>
                            @else
                                <span class="badge badge-red">DIBATALKAN</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('denda.show', $denda->id) }}" class="btn btn-light">Detail</a>
                            <a href="{{ route('denda.edit', $denda->id) }}" class="btn btn-warning">Edit</a>

                            <form action="{{ route('denda.destroy', $denda->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit" 
                                    class="btn btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus data denda ini?')"
                                >
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center;">
                            Data denda dan kerusakan belum tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection