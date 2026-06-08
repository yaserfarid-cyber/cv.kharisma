@extends('layouts.app')

@section('title', 'Transaksi Rental')
@section('page_title', 'Transaksi Rental')
@section('page_subtitle', 'Kelola transaksi penyewaan kendaraan pelanggan')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Data Transaksi Rental</h2>
            <p>Daftar seluruh transaksi penyewaan kendaraan perusahaan</p>
        </div>
        <a href="{{ route('transaksi.create') }}" class="btn">+ Tambah Transaksi</a>
    </div>

    <form action="{{ route('transaksi.index') }}" method="GET" style="margin-bottom: 18px;">
        <div style="display: flex; gap: 10px;">
            <input 
                type="text" 
                name="keyword" 
                value="{{ $keyword ?? '' }}"
                placeholder="Cari kode transaksi, pelanggan, mobil, atau no polisi..."
                style="margin-bottom: 0;"
            >

            <button type="submit" class="btn">Cari</button>
            <a href="{{ route('transaksi.index') }}" class="btn btn-light">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Transaksi</th>
                    <th>Pelanggan</th>
                    <th>Mobil</th>
                    <th>No Polisi</th>
                    <th>Harga / Bulan</th>
                    <th>Tanggal Sewa</th>
                    <th>Total</th>
                    <th>Status Rental</th>
                    <th>Status Bayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $transaksi)
                    @php
                        $detail = $transaksi->detail;
                        $jumlah = $detail ? ($detail->harga_satuan * $detail->qty * $detail->bln) : 0;
                        $total = $detail ? ($jumlah - $detail->diskon + $detail->denda) : 0;
                    @endphp

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $transaksi->kode_transaksi }}</strong></td>
                        <td>{{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}</td>
                        <td>{{ $detail->mobil->nama_mobil ?? '-' }}</td>
                        <td>{{ $detail->mobil->no_polisi ?? '-' }}</td>
                        <td>Rp {{ number_format($detail->harga_satuan ?? 0, 0, ',', '.') }}</td>
                        <td>
                            {{ date('d/m/Y', strtotime($transaksi->tanggal_mulai)) }}
                            -
                            {{ date('d/m/Y', strtotime($transaksi->tanggal_selesai)) }}
                        </td>
                        <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
                        <td>
                            @if($transaksi->status_transaksi == 'berjalan')
                                <span class="badge badge-blue">Berjalan</span>
                            @elseif($transaksi->status_transaksi == 'selesai')
                                <span class="badge badge-green">Selesai</span>
                            @elseif($transaksi->status_transaksi == 'batal')
                                <span class="badge badge-red">Batal</span>
                            @else
                                <span class="badge badge-gray">{{ $transaksi->status_transaksi }}</span>
                            @endif
                        </td>
                        <td>
                            @if($detail && $detail->status == 'lunas')
                                <span class="badge badge-green">Lunas</span>
                            @elseif($detail && $detail->status == 'dp')
                                <span class="badge badge-yellow">DP</span>
                            @elseif($detail && $detail->status == 'selesai')
                                <span class="badge badge-green">Selesai</span>
                            @else
                                <span class="badge badge-red">Belum Bayar</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('transaksi.show', $transaksi->id) }}" class="btn btn-light">Detail</a>

                            @if($transaksi->status_transaksi == 'berjalan')
                                <form action="{{ route('transaksi.selesai', $transaksi->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success" onclick="return confirm('Selesaikan transaksi ini?')">
                                        Selesai
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" style="text-align:center;">
                            Data transaksi belum tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection