@extends('layouts.app')

@section('title', 'Invoice')
@section('page_title', 'Invoice')
@section('page_subtitle', 'Daftar invoice transaksi rental mobil')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Data Invoice</h2>
            <p>Daftar invoice berdasarkan transaksi rental mobil</p>
        </div>
    </div>

    <form action="{{ route('invoice.index') }}" method="GET" class="search-form">
        <input type="text" name="keyword" value="{{ $keyword ?? '' }}" placeholder="Cari kode transaksi, pelanggan, no polisi, atau kode paket...">
        <button type="submit">Cari</button>
        <a href="{{ route('invoice.index') }}" class="btn-reset">Reset</a>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Invoice</th>
                    <th>Kode Transaksi</th>
                    <th>Pelanggan</th>
                    <th>Mobil</th>
                    <th>No Polisi</th>
                    <th>Paket</th>
                    <th>Status</th>
                    <th>Cetak</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $transaksi)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>INV-{{ str_pad($transaksi->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                        <td>{{ $transaksi->kode_transaksi }}</td>
                        <td>{{ $transaksi->pelanggan->keterangan ?? '-' }}</td>
                        <td>{{ $transaksi->detail->mobil->nama_mobil ?? '-' }}</td>
                        <td>{{ $transaksi->detail->mobil->no_polisi ?? '-' }}</td>
                        <td>{{ $transaksi->detail->paket->kode_paket ?? '-' }}</td>
                        <td>
                            <span class="badge">
                                {{ strtoupper($transaksi->status_transaksi ?? '-') }}
                            </span>
                        </td>
                        <td>
                            <button onclick="window.print()" class="btn-print">Print</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center;">Belum ada data invoice.</td>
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
    .btn-reset,
    .btn-print {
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

    .btn-print {
        background: #16a34a;
    }

    .badge {
        background: #dbeafe;
        color: #1d4ed8;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: bold;
    }

    @media print {
        .sidebar,
        .topbar,
        .search-form,
        .btn-print {
            display: none !important;
        }

        .main {
            margin: 0 !important;
            width: 100% !important;
        }
    }
</style>

@endsection