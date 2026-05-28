@extends('layouts.app')

@section('title', 'Edit Mobil')
@section('page_title', 'Edit Mobil')
@section('page_subtitle', 'Perbarui data armada kendaraan perusahaan rental mobil')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Form Edit Mobil</h2>
            <p>Pastikan data kendaraan yang diperbarui sudah sesuai</p>
        </div>
        <a href="{{ route('mobil.index') }}" class="btn btn-light">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert" style="background:#fee2e2; color:#991b1b;">
            <strong>Terjadi kesalahan!</strong>
            <ul style="margin: 8px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mobil.update', $mobil->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Kode Mobil</label>
        <input type="text" name="kode_mobil" value="{{ old('kode_mobil', $mobil->kode_mobil) }}" required>

        <label>Nama Mobil</label>
        <input type="text" name="nama_mobil" value="{{ old('nama_mobil', $mobil->nama_mobil) }}" required>

        <label>Merk</label>
        <input type="text" name="merk" value="{{ old('merk', $mobil->merk) }}" required>

        <label>No Polisi</label>
        <input type="text" name="no_polisi" value="{{ old('no_polisi', $mobil->no_polisi) }}" required>

        <label>Tahun</label>
        <input type="number" name="tahun" value="{{ old('tahun', $mobil->tahun) }}" required>

        <label>Warna</label>
        <input type="text" name="warna" value="{{ old('warna', $mobil->warna) }}" required>

        <label>Harga Sewa Per Hari</label>
        <input type="number" name="harga_sewa" value="{{ old('harga_sewa', $mobil->harga_sewa) }}" required>

        <label>Status Mobil</label>
        <select name="status" required>
            <option value="tersedia" {{ old('status', $mobil->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="disewa" {{ old('status', $mobil->status) == 'disewa' ? 'selected' : '' }}>Disewa</option>
            <option value="servis" {{ old('status', $mobil->status) == 'servis' ? 'selected' : '' }}>Servis</option>
            <option value="tidak aktif" {{ old('status', $mobil->status) == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>

        <button type="submit" class="btn btn-success">Update Data Mobil</button>
        <a href="{{ route('mobil.index') }}" class="btn btn-light">Batal</a>
    </form>
</div>

@endsection