@extends('layouts.app')

@section('title', 'Pengembalian')
@section('page_title', 'Pengembalian')
@section('page_subtitle', 'Kelola pengembalian mobil sewa kedinasan')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Data Pengembalian</h2>
            <p>Daftar pengembalian kendaraan berdasarkan data kedinasan</p>
        </div>
        <a href="{{ route('pengembalian.create') }}" class="btn">+ Tambah Pengembalian</a>
    </div>

    <form action="{{ route('pengembalian.index') }}" method="GET" style="margin-bottom: 18px;">
        <div style="display: flex; gap: 10px;">
            <input 
                type="text" 
                name="keyword" 
                value="{{ $keyword ?? '' }}"
                placeholder="Cari keterangan, no polisi, kode paket, kondisi, atau status..."
                style="margin-bottom: 0;"
            >
            <button type="submit" class="btn">Cari</button>
            <a href="{{ route('pengembalian.index') }}" class="btn btn-light">Reset</a>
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
                    <th>TANGGAL KEMBALI</th>
                    <th>KONDISI MOBIL</th>
                    <th>DENDA</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengembalians as $pengembalian)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $pengembalian->pelanggan->keterangan ?? '-' }}</strong></td>
                        <td>{{ $pengembalian->pelanggan->no_polisi ?? '-' }}</td>
                        <td>{{ $pengembalian->pelanggan->kode_paket ?? '-' }}</td>
                        <td>{{ date('d/m/Y', strtotime($pengembalian->tanggal_kembali)) }}</td>
                        <td>{{ strtoupper($pengembalian->kondisi_mobil) }}</td>
                        <td>Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}</td>
                        <td>
                            @if($pengembalian->status_pengembalian == 'dikembalikan')
                                <span class="badge badge-green">DIKEMBALIKAN</span>
                            @else
                                <span class="badge badge-yellow">BELUM</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('pengembalian.show', $pengembalian->id) }}" class="btn btn-light">Detail</a>

                            <form action="{{ route('pengembalian.destroy', $pengembalian->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit" 
                                    class="btn btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus data pengembalian ini?')"
                                >
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center;">
                            Data pengembalian belum tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection