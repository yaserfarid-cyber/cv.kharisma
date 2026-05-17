@extends('layouts.app')

@section('title', 'Detail Denda & Kerusakan')
@section('page_title', 'Detail Denda & Kerusakan')
@section('page_subtitle', 'Informasi lengkap denda dan kerusakan kendaraan')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Detail Denda & Kerusakan</h2>
            <p>Rincian data denda kendaraan rental kedinasan</p>
        </div>
        <a href="{{ route('denda.index') }}" class="btn btn-light">Kembali</a>
    </div>

    <table>
        <tr>
            <th style="width: 260px;">Keterangan</th>
            <td>{{ $denda->pelanggan->keterangan ?? '-' }}</td>
        </tr>

        <tr>
            <th>No Polisi</th>
            <td>{{ $denda->pelanggan->no_polisi ?? '-' }}</td>
        </tr>

        <tr>
            <th>Kode Paket</th>
            <td>{{ $denda->pelanggan->kode_paket ?? '-' }}</td>
        </tr>

        <tr>
            <th>Tanggal Denda</th>
            <td>{{ date('d/m/Y', strtotime($denda->tanggal_denda)) }}</td>
        </tr>

        <tr>
            <th>Jenis Kerusakan</th>
            <td>{{ $denda->jenis_kerusakan }}</td>
        </tr>

        <tr>
            <th>Deskripsi Kerusakan</th>
            <td>{{ $denda->deskripsi_kerusakan ?? '-' }}</td>
        </tr>

        <tr>
            <th>Biaya Denda</th>
            <td>Rp {{ number_format($denda->biaya_denda, 0, ',', '.') }}</td>
        </tr>

        <tr>
            <th>Status Denda</th>
            <td>
                @if($denda->status_denda == 'dibayar')
                    <span class="badge badge-green">DIBAYAR</span>
                @elseif($denda->status_denda == 'belum dibayar')
                    <span class="badge badge-yellow">BELUM DIBAYAR</span>
                @else
                    <span class="badge badge-red">DIBATALKAN</span>
                @endif
            </td>
        </tr>

        <tr>
            <th>Catatan</th>
            <td>{{ $denda->catatan ?? '-' }}</td>
        </tr>

        <tr>
            <th>Tanggal Input</th>
            <td>{{ $denda->created_at ? $denda->created_at->format('d/m/Y H:i') : '-' }}</td>
        </tr>
    </table>
</div>

@endsection