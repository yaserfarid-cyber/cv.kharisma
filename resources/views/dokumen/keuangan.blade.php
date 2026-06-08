@extends('layouts.app')

@section('title', 'Laporan Keuangan')
@section('page_title', 'Laporan Keuangan')
@section('page_subtitle', 'Ringkasan pemasukan pembayaran rental mobil')

@section('content')

<div class="stat-grid" style="margin-bottom: 24px;">
    <div class="stat-card">
        <div class="icon">💰</div>
        <h3>Total Pendapatan</h3>
        <p>Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</p>
        <span>Semua pembayaran tercatat</span>
    </div>

    <div class="stat-card">
        <div class="icon">✅</div>
        <h3>Pembayaran Lunas</h3>
        <p>Rp {{ number_format($totalLunas ?? 0, 0, ',', '.') }}</p>
        <span>Total pembayaran lunas</span>
    </div>

    <div class="stat-card">
        <div class="icon">⏳</div>
        <h3>Belum Lunas</h3>
        <p>Rp {{ number_format($totalBelumLunas ?? 0, 0, ',', '.') }}</p>
        <span>Pembayaran belum selesai</span>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div>
            <h2>Data Keuangan</h2>
            <p>Daftar pembayaran dan status keuangan rental</p>
        </div>
    </div>

    <form action="{{ route('laporan.keuangan') }}" method="GET" class="search-form">
        <input type="text" name="keyword" value="{{ $keyword ?? '' }}" placeholder="Cari metode, status, pelanggan, no polisi, atau paket...">
        <button type="submit">Cari</button>
        <a href="{{ route('laporan.keuangan') }}" class="btn-reset">Reset</a>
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
                        <td>Rp {{ number_format($pembayaran->jumlah_bayar ?? 0, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge">
                                {{ strtoupper($pembayaran->status_bayar ?? '-') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;">Belum ada data keuangan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .search-form {
        display: flex;
        gap: 12px;
        margin: 20px 0;
    }

    .search-form input {
        flex: 1;
        padding: 14px;
        border: 1px solid #d1d5db;
        border-radius: 12px;
    }

    .search-form button,
    .btn-reset {
        padding: 12px 18px;
        border-radius: 12px;
        border: none;
        background: #2563eb;
        color: white;
        cursor: pointer;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-reset {
        background: #e5e7eb;
        color: #111827;
    }

    .badge {
        background: #fef3c7;
        color: #92400e;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: bold;
    }
</style>

@endsection