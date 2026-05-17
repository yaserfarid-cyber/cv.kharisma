@extends('layouts.app')

@section('title', 'Detail Servis Kendaraan')
@section('page_title', 'Detail Servis Kendaraan')
@section('page_subtitle', 'Informasi lengkap servis kendaraan perusahaan')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Detail Servis Kendaraan</h2>
            <p>Rincian data servis dan perawatan kendaraan</p>
        </div>
        <a href="{{ route('servis.index') }}" class="btn btn-light">Kembali</a>
    </div>

    <table>
        <tr>
            <th style="width: 260px;">Nama Mobil</th>
            <td>{{ $servis->mobil->nama_mobil ?? '-' }}</td>
        </tr>

        <tr>
            <th>Merk</th>
            <td>{{ $servis->mobil->merk ?? '-' }}</td>
        </tr>

        <tr>
            <th>No Polisi</th>
            <td>{{ $servis->mobil->no_polisi ?? '-' }}</td>
        </tr>

        <tr>
            <th>Tanggal Servis</th>
            <td>{{ date('d/m/Y', strtotime($servis->tanggal_servis)) }}</td>
        </tr>

        <tr>
            <th>Jenis Servis</th>
            <td>{{ $servis->jenis_servis }}</td>
        </tr>

        <tr>
            <th>Bengkel</th>
            <td>{{ $servis->bengkel ?? '-' }}</td>
        </tr>

        <tr>
            <th>Biaya Servis</th>
            <td>Rp {{ number_format($servis->biaya_servis, 0, ',', '.') }}</td>
        </tr>

        <tr>
            <th>Status Servis</th>
            <td>
                @if($servis->status_servis == 'proses')
                    <span class="badge badge-yellow">PROSES</span>
                @elseif($servis->status_servis == 'selesai')
                    <span class="badge badge-green">SELESAI</span>
                @else
                    <span class="badge badge-red">DIBATALKAN</span>
                @endif
            </td>
        </tr>

        <tr>
            <th>Catatan</th>
            <td>{{ $servis->catatan ?? '-' }}</td>
        </tr>

        <tr>
            <th>Tanggal Input</th>
            <td>{{ $servis->created_at ? $servis->created_at->format('d/m/Y H:i') : '-' }}</td>
        </tr>

        <tr>
            <th>Terakhir Diperbarui</th>
            <td>{{ $servis->updated_at ? $servis->updated_at->format('d/m/Y H:i') : '-' }}</td>
        </tr>
    </table>
</div>

@endsection