@extends('layouts.app')

@section('title', 'Detail Pelanggan')
@section('page_title', 'Detail Pelanggan')
@section('page_subtitle', 'Informasi lengkap data pelanggan rental mobil')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Detail Data Pelanggan</h2>
            <p>Informasi identitas pelanggan yang terdaftar dalam sistem</p>
        </div>
        <div>
            <a href="{{ route('pelanggan.edit', $pelanggan->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </div>

    <table>
        <tr>
            <th style="width: 250px;">Nama Pelanggan</th>
            <td>{{ $pelanggan->nama_pelanggan }}</td>
        </tr>
        <tr>
            <th>NIK / Nomor KTP</th>
            <td>{{ $pelanggan->nik }}</td>
        </tr>
        <tr>
            <th>No HP</th>
            <td>{{ $pelanggan->no_hp }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $pelanggan->email ?? '-' }}</td>
        </tr>
        <tr>
            <th>No SIM</th>
            <td>{{ $pelanggan->no_sim ?? '-' }}</td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>{{ $pelanggan->alamat }}</td>
        </tr>
        <tr>
            <th>Tanggal Daftar</th>
            <td>{{ $pelanggan->created_at ? $pelanggan->created_at->format('d/m/Y H:i') : '-' }}</td>
        </tr>
        <tr>
            <th>Terakhir Diperbarui</th>
            <td>{{ $pelanggan->updated_at ? $pelanggan->updated_at->format('d/m/Y H:i') : '-' }}</td>
        </tr>
    </table>
</div>

@endsection