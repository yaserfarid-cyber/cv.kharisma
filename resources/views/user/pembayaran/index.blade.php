@extends('layouts.user')

@section('title', 'Pembayaran')
@section('page_title', 'Pembayaran')
@section('page_subtitle', 'Cek status dan riwayat pembayaran rental Anda')

@section('content')

<section class="hero">
    <h2>Status Pembayaran</h2>
    <p>
        Pantau pembayaran rental Anda secara mudah. Halaman ini menampilkan metode pembayaran,
        jumlah pembayaran, tanggal bayar, dan status pembayaran.
    </p>
</section>

<section class="section-card">
    <div class="section-header">
        <div>
            <h2>Data Pembayaran</h2>
            <p>Cari pembayaran berdasarkan metode, status, tanggal, atau keterangan pelanggan.</p>
        </div>

        <div class="result-badge">
            {{ $pembayarans->count() }} pembayaran ditemukan
        </div>
    </div>

    <form action="{{ route('customer.pembayaran.index') }}" method="GET" class="search-form">
        <input
            type="text"
            name="keyword"
            class="search-input"
            placeholder="Cari pembayaran..."
            value="{{ request('keyword') }}"
        >

        <button type="submit" class="btn btn-blue">Cari</button>
        <a href="{{ route('customer.pembayaran.index') }}" class="btn btn-light">Reset</a>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Keterangan</th>
                    <th>No Polisi</th>
                    <th>Kode Paket</th>
                    <th>Tanggal Bayar</th>
                    <th>Metode</th>
                    <th>Jumlah Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pembayarans as $pembayaran)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pembayaran->pelanggan->keterangan ?? '-' }}</td>
                        <td>{{ $pembayaran->pelanggan->no_polisi ?? '-' }}</td>
                        <td>{{ $pembayaran->pelanggan->kode_paket ?? '-' }}</td>
                        <td>{{ $pembayaran->tanggal_bayar ?? '-' }}</td>
                        <td>{{ strtoupper($pembayaran->metode_bayar ?? '-') }}</td>
                        <td>
                            Rp {{ number_format($pembayaran->jumlah_bayar ?? 0, 0, ',', '.') }}
                        </td>
                        <td>
                            @if($pembayaran->status_bayar == 'lunas')
                                <span class="badge badge-green">Lunas</span>
                            @elseif($pembayaran->status_bayar == 'belum lunas')
                                <span class="badge badge-yellow">Belum Lunas</span>
                            @elseif($pembayaran->status_bayar == 'belum dibayar')
                                <span class="badge badge-red">Belum Dibayar</span>
                            @else
                                <span class="badge badge-blue">{{ $pembayaran->status_bayar ?? '-' }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;">
                            Belum ada data pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

@endsection