@extends('layouts.app')

@section('title', 'Detail Paket Rental')
@section('page_title', 'Detail Paket Rental')
@section('page_subtitle', 'Informasi lengkap paket harga sewa kendaraan')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Detail Paket Rental</h2>
            <p>Informasi lengkap paket rental yang tersedia dalam sistem</p>
        </div>
        <div>
            <a href="{{ route('paket.edit', $paket->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('paket.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </div>

    <table>
        <tr>
            <th style="width: 250px;">Kode Paket</th>
            <td><strong>{{ $paket->kode_paket }}</strong></td>
        </tr>
        <tr>
            <th>Nama Paket</th>
            <td>{{ $paket->nama_paket }}</td>
        </tr>
        <tr>
            <th>Keterangan</th>
            <td>{{ $paket->keterangan ?? '-' }}</td>
        </tr>
        <tr>
            <th>Harga Satuan</th>
            <td>Rp {{ number_format($paket->harga_satuan, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Durasi</th>
            <td>{{ $paket->durasi_bulan }} Bulan</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                @if($paket->status == 'aktif')
                    <span class="badge badge-green">Aktif</span>
                @else
                    <span class="badge badge-red">Tidak Aktif</span>
                @endif
            </td>
        </tr>
        <tr>
            <th>Tanggal Dibuat</th>
            <td>{{ $paket->created_at ? $paket->created_at->format('d/m/Y H:i') : '-' }}</td>
        </tr>
        <tr>
            <th>Terakhir Diperbarui</th>
            <td>{{ $paket->updated_at ? $paket->updated_at->format('d/m/Y H:i') : '-' }}</td>
        </tr>
    </table>
</div>

@endsection