@extends('layouts.user')

@section('title', 'Riwayat Transaksi')
@section('page_title', 'Riwayat Transaksi')
@section('page_subtitle', 'Pantau seluruh transaksi rental Anda')

@section('content')

<section class="hero">
    <h2>Riwayat Transaksi Rental</h2>
    <p>
        Halaman ini menampilkan transaksi rental yang terhubung dengan akun Anda.
        Anda dapat melihat kode transaksi, kendaraan, harga sewa, tanggal rental, dan status transaksi.
    </p>
</section>

<section class="section-card">
    <div class="section-header">
        <div>
            <h2>Data Transaksi</h2>
            <p>Cari transaksi berdasarkan kode, status, atau nama mobil.</p>
        </div>

        <div class="result-badge">
            {{ $transaksis->count() }} transaksi ditemukan
        </div>
    </div>

    <form action="{{ route('customer.transaksi.index') }}" method="GET" class="search-form">
        <input
            type="text"
            name="keyword"
            class="search-input"
            placeholder="Cari transaksi..."
            value="{{ request('keyword') }}"
        >

        <button type="submit" class="btn btn-blue">Cari</button>
        <a href="{{ route('customer.transaksi.index') }}" class="btn btn-light">Reset</a>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Mobil</th>
                    <th>No Polisi</th>
                    <th>Harga / Bulan</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transaksis as $transaksi)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $transaksi->kode_transaksi }}</strong></td>
                        <td>{{ $transaksi->tanggal_transaksi ?? '-' }}</td>
                        <td>{{ $transaksi->detail->mobil->nama_mobil ?? '-' }}</td>
                        <td>{{ $transaksi->detail->mobil->no_polisi ?? '-' }}</td>
                        <td>Rp {{ number_format($transaksi->detail->harga_satuan ?? 0, 0, ',', '.') }}</td>
                        <td>{{ $transaksi->tanggal_mulai ?? '-' }}</td>
                        <td>{{ $transaksi->tanggal_selesai ?? '-' }}</td>
                        <td>
                            @if($transaksi->status_transaksi == 'berjalan')
                                <span class="badge badge-blue">Berjalan</span>
                            @elseif($transaksi->status_transaksi == 'selesai')
                                <span class="badge badge-green">Selesai</span>
                            @elseif($transaksi->status_transaksi == 'batal')
                                <span class="badge badge-red">Batal</span>
                            @else
                                <span class="badge badge-yellow">{{ $transaksi->status_transaksi ?? '-' }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center;">
                            Belum ada data transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

@endsection