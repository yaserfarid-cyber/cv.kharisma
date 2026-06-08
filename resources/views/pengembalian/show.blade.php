@extends('layouts.app')

@section('title', 'Detail Pengembalian')
@section('page_title', 'Detail Pengembalian')
@section('page_subtitle', 'Informasi detail pengembalian mobil kedinasan')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Detail Pengembalian</h2>
            <p>Rincian data pengembalian kendaraan</p>
        </div>
        <a href="{{ route('pengembalian.index') }}" class="btn btn-light">Kembali</a>
    </div>

    <table>
        <tr>
            <th style="width: 260px;">Keterangan</th>
            <td>{{ $pengembalian->pelanggan->keterangan ?? '-' }}</td>
        </tr>
        <tr>
            <th>No Polisi</th>
            <td>{{ $pengembalian->pelanggan->no_polisi ?? '-' }}</td>
        </tr>
        <tr>
            <th>Kode Paket</th>
            <td>{{ $pengembalian->pelanggan->kode_paket ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tanggal Kembali</th>
            <td>{{ date('d/m/Y', strtotime($pengembalian->tanggal_kembali)) }}</td>
        </tr>
        <tr>
            <th>Kondisi Mobil</th>
            <td>{{ strtoupper($pengembalian->kondisi_mobil) }}</td>
        </tr>
        <tr>
            <th>Denda</th>
            <td>Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Status Pengembalian</th>
            <td>{{ strtoupper($pengembalian->status_pengembalian) }}</td>
        </tr>
        <tr>
            <th>Catatan</th>
            <td>{{ $pengembalian->catatan ?? '-' }}</td>
        </tr>
    </table>
</div>

@endsection