@extends('layouts.app')

@section('title', 'Detail Pembayaran')
@section('page_title', 'Detail Pembayaran')
@section('page_subtitle', 'Informasi detail pembayaran sewa mobil kedinasan')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Detail Pembayaran</h2>
            <p>Rincian data pembayaran rental kedinasan</p>
        </div>
        <a href="{{ route('pembayaran.index') }}" class="btn btn-light">Kembali</a>
    </div>

    <table>
        <tr>
            <th style="width: 260px;">Keterangan</th>
            <td>{{ $pembayaran->pelanggan->keterangan ?? '-' }}</td>
        </tr>
        <tr>
            <th>No Polisi</th>
            <td>{{ $pembayaran->pelanggan->no_polisi ?? '-' }}</td>
        </tr>
        <tr>
            <th>Kode Paket</th>
            <td>{{ $pembayaran->pelanggan->kode_paket ?? '-' }}</td>
        </tr>
        <tr>
            <th>Total Kontrak</th>
            <td>Rp {{ number_format($pembayaran->pelanggan->total ?? 0, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Tanggal Bayar</th>
            <td>{{ date('d/m/Y', strtotime($pembayaran->tanggal_bayar)) }}</td>
        </tr>
        <tr>
            <th>Metode Bayar</th>
            <td>{{ strtoupper($pembayaran->metode_bayar) }}</td>
        </tr>
        <tr>
            <th>Jumlah Bayar</th>
            <td>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Status Bayar</th>
            <td>{{ strtoupper($pembayaran->status_bayar) }}</td>
        </tr>
        <tr>
            <th>Catatan</th>
            <td>{{ $pembayaran->catatan ?? '-' }}</td>
        </tr>
    </table>
</div>

@endsection