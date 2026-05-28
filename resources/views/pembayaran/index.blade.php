@extends('layouts.app')

@section('title', 'Pembayaran')
@section('page_title', 'Pembayaran')
@section('page_subtitle', 'Kelola pembayaran sewa mobil kedinasan')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Data Pembayaran</h2>
            <p>Daftar pembayaran berdasarkan data kedinasan rental mobil</p>
        </div>
        <a href="{{ route('pembayaran.create') }}" class="btn">+ Tambah Pembayaran</a>
    </div>

    <form action="{{ route('pembayaran.index') }}" method="GET" style="margin-bottom: 18px;">
        <div style="display: flex; gap: 10px;">
            <input 
                type="text" 
                name="keyword" 
                value="{{ $keyword ?? '' }}"
                placeholder="Cari keterangan, no polisi, kode paket, metode, atau status..."
                style="margin-bottom: 0;"
            >
            <button type="submit" class="btn">Cari</button>
            <a href="{{ route('pembayaran.index') }}" class="btn btn-light">Reset</a>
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
                    <th>TOTAL KONTRAK</th>
                    <th>TANGGAL BAYAR</th>
                    <th>METODE</th>
                    <th>JUMLAH BAYAR</th>
                    <th>STATUS BAYAR</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayarans as $pembayaran)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $pembayaran->pelanggan->keterangan ?? '-' }}</strong></td>
                        <td>{{ $pembayaran->pelanggan->no_polisi ?? '-' }}</td>
                        <td>{{ $pembayaran->pelanggan->kode_paket ?? '-' }}</td>
                        <td>Rp {{ number_format($pembayaran->pelanggan->total ?? 0, 0, ',', '.') }}</td>
                        <td>{{ date('d/m/Y', strtotime($pembayaran->tanggal_bayar)) }}</td>
                        <td>{{ strtoupper($pembayaran->metode_bayar) }}</td>
                        <td>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                        <td>
                            @if($pembayaran->status_bayar == 'lunas')
                                <span class="badge badge-green">LUNAS</span>
                            @elseif($pembayaran->status_bayar == 'dp')
                                <span class="badge badge-yellow">DP</span>
                            @else
                                <span class="badge badge-red">BELUM LUNAS</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('pembayaran.show', $pembayaran->id) }}" class="btn btn-light">Detail</a>

                            <form action="{{ route('pembayaran.destroy', $pembayaran->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit" 
                                    class="btn btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus pembayaran ini?')"
                                >
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align: center;">
                            Data pembayaran belum tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection