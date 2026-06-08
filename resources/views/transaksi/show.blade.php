@extends('layouts.app')

@section('title', 'Detail Transaksi Rental')
@section('page_title', 'Detail Transaksi Rental')
@section('page_subtitle', 'Informasi lengkap transaksi penyewaan kendaraan')

@section('content')

@php
    $detail = $transaksi->detail;
    $jumlah = $detail ? ($detail->harga_satuan * $detail->qty * $detail->bln) : 0;
    $total = $detail ? ($jumlah - $detail->diskon + $detail->denda) : 0;
@endphp

<div class="card">
    <div class="card-header">
        <div>
            <h2>Detail Transaksi</h2>
            <p>Rincian transaksi rental kendaraan pelanggan</p>
        </div>
        <a href="{{ route('transaksi.index') }}" class="btn btn-light">Kembali</a>
    </div>

    <table>
        <tr>
            <th style="width: 260px;">Kode Transaksi</th>
            <td><strong>{{ $transaksi->kode_transaksi }}</strong></td>
        </tr>
        <tr>
            <th>Tanggal Transaksi</th>
            <td>{{ date('d/m/Y', strtotime($transaksi->tanggal_transaksi)) }}</td>
        </tr>
        <tr>
            <th>Nama Pelanggan</th>
            <td>{{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}</td>
        </tr>
        <tr>
            <th>No HP Pelanggan</th>
            <td>{{ $transaksi->pelanggan->no_hp ?? '-' }}</td>
        </tr>
        <tr>
            <th>Mobil</th>
            <td>{{ $detail->mobil->nama_mobil ?? '-' }}</td>
        </tr>
        <tr>
            <th>No Polisi</th>
            <td>{{ $detail->mobil->no_polisi ?? '-' }}</td>
        </tr>
        <tr>
            <th>Paket</th>
            <td>{{ $detail->paket->kode_paket ?? '-' }} - {{ $detail->paket->nama_paket ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tanggal Mulai</th>
            <td>{{ date('d/m/Y', strtotime($transaksi->tanggal_mulai)) }}</td>
        </tr>
        <tr>
            <th>Tanggal Selesai</th>
            <td>{{ date('d/m/Y', strtotime($transaksi->tanggal_selesai)) }}</td>
        </tr>
        <tr>
            <th>Harga Satuan</th>
            <td>Rp {{ number_format($detail->harga_satuan ?? 0, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>QTY</th>
            <td>{{ $detail->qty ?? 0 }}</td>
        </tr>
        <tr>
            <th>BLN</th>
            <td>{{ $detail->bln ?? 0 }}</td>
        </tr>
        <tr>
            <th>Jumlah</th>
            <td>Rp {{ number_format($jumlah, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Diskon</th>
            <td>Rp {{ number_format($detail->diskon ?? 0, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Denda</th>
            <td>Rp {{ number_format($detail->denda ?? 0, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Total</th>
            <td><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <th>Status Rental</th>
            <td>{{ strtoupper($transaksi->status_transaksi) }}</td>
        </tr>
        <tr>
            <th>Status Pembayaran</th>
            <td>{{ strtoupper($detail->status ?? '-') }}</td>
        </tr>
        <tr>
            <th>Catatan</th>
            <td>{{ $transaksi->catatan ?? '-' }}</td>
        </tr>
    </table>
</div>

@endsection