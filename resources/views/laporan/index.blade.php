@extends('layouts.app')

@section('title', 'Laporan Rental')
@section('page_title', 'Laporan Rental')
@section('page_subtitle', 'Rekap data transaksi rental mobil perusahaan')

@section('content')

<div class="stat-grid">
    <div class="stat-card">
        <div class="icon">🧾</div>
        <h3>Total Transaksi</h3>
        <p>{{ $transaksis->count() }}</p>
        <span>Seluruh transaksi rental</span>
    </div>

    <div class="stat-card">
        <div class="icon">🔵</div>
        <h3>Transaksi Berjalan</h3>
        <p>{{ $transaksis->where('status_transaksi', 'berjalan')->count() }}</p>
        <span>Rental masih aktif</span>
    </div>

    <div class="stat-card">
        <div class="icon">✅</div>
        <h3>Transaksi Selesai</h3>
        <p>{{ $transaksis->where('status_transaksi', 'selesai')->count() }}</p>
        <span>Rental sudah selesai</span>
    </div>

    <div class="stat-card">
        <div class="icon">❌</div>
        <h3>Transaksi Batal</h3>
        <p>{{ $transaksis->where('status_transaksi', 'batal')->count() }}</p>
        <span>Transaksi dibatalkan</span>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div>
            <h2>Data Laporan Rental</h2>
            <p>Daftar transaksi rental berdasarkan data pelanggan, mobil, paket, dan status rental</p>
        </div>

        <button onclick="window.print()" class="btn-print">
            🖨️ Cetak Laporan
        </button>
    </div>

    <form action="{{ route('laporan.index') }}" method="GET" class="search-form">
        <input 
            type="text" 
            name="keyword" 
            value="{{ $keyword ?? request('keyword') }}" 
            placeholder="Cari kode transaksi, pelanggan, mobil, paket, no polisi, atau status..."
        >

        <button type="submit">Cari</button>

        <a href="{{ route('laporan.index') }}" class="btn-reset">
            Reset
        </a>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Transaksi</th>
                    <th>Tanggal Transaksi</th>
                    <th>Pelanggan</th>
                    <th>Mobil</th>
                    <th>No Polisi</th>
                    <th>Paket</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                    <th>Catatan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transaksis as $transaksi)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $transaksi->kode_transaksi ?? '-' }}</strong>
                        </td>

                        <td>
                            {{ $transaksi->tanggal_transaksi ?? '-' }}
                        </td>

                        <td>
                            {{ $transaksi->pelanggan->keterangan ?? $transaksi->pelanggan->nama ?? '-' }}
                        </td>

                        <td>
                            {{ $transaksi->detail->mobil->nama_mobil ?? '-' }}
                        </td>

                        <td>
                            {{ $transaksi->detail->mobil->no_polisi ?? '-' }}
                        </td>

                        <td>
                            {{ $transaksi->detail->paket->nama_paket ?? $transaksi->detail->paket->kode_paket ?? '-' }}
                        </td>

                        <td>
                            {{ $transaksi->tanggal_mulai ?? '-' }}
                        </td>

                        <td>
                            {{ $transaksi->tanggal_selesai ?? '-' }}
                        </td>

                        <td>
                            @if($transaksi->status_transaksi == 'berjalan')
                                <span class="badge badge-blue">Berjalan</span>
                            @elseif($transaksi->status_transaksi == 'selesai')
                                <span class="badge badge-green">Selesai</span>
                            @elseif($transaksi->status_transaksi == 'batal')
                                <span class="badge badge-red">Batal</span>
                            @else
                                <span class="badge badge-yellow">
                                    {{ $transaksi->status_transaksi ?? '-' }}
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ $transaksi->catatan ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" style="text-align: center; padding: 30px;">
                            Belum ada data laporan rental.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    @media print {
        .sidebar,
        .topbar,
        .search-form,
        .btn-print,
        .btn-reset {
            display: none !important;
        }

        .main {
            margin-left: 0 !important;
            width: 100% !important;
        }

        .content {
            padding: 0 !important;
        }

        .card,
        .stat-card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }

        body {
            background: white !important;
        }
    }
</style>

@endsection