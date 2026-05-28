@extends('layouts.app')

@section('title', 'Tambah Mobil')
@section('page_title', 'Tambah Mobil')
@section('page_subtitle', 'Input data armada kendaraan baru perusahaan rental mobil')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Form Tambah Mobil</h2>
            <p>Lengkapi data kendaraan dengan benar</p>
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

    <form action="{{ route('mobil.store') }}" method="POST">
        @csrf

        <label>Kode Mobil</label>
        <input type="text" name="kode_mobil" value="{{ old('kode_mobil') }}" placeholder="Contoh: MBL006" required>

        <label>Nama Mobil</label>
        <input type="text" name="nama_mobil" value="{{ old('nama_mobil') }}" placeholder="Contoh: Avanza" required>

        <label>Merk</label>
        <input type="text" name="merk" value="{{ old('merk') }}" placeholder="Contoh: Toyota" required>

        <label>No Polisi</label>
        <input type="text" name="no_polisi" value="{{ old('no_polisi') }}" placeholder="Contoh: B 1234 ABC" required>

        <label>Tahun</label>
        <input type="number" name="tahun" value="{{ old('tahun') }}" placeholder="Contoh: 2022" required>

        <label>Warna</label>
        <input type="text" name="warna" value="{{ old('warna') }}" placeholder="Contoh: Hitam" required>

        <label>Harga Sewa Per Hari</label>
        <input type="number" name="harga_sewa" value="{{ old('harga_sewa') }}" placeholder="Contoh: 350000" required>

        <label>Status Mobil</label>
        <select name="status" required>
            <option value="">-- Pilih Status --</option>
            <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="disewa" {{ old('status') == 'disewa' ? 'selected' : '' }}>Disewa</option>
            <option value="servis" {{ old('status') == 'servis' ? 'selected' : '' }}>Servis</option>
            <option value="tidak aktif" {{ old('status') == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>

        <button type="submit" class="btn btn-success">Simpan Data Mobil</button>
        <a href="{{ route('mobil.index') }}" class="btn btn-light">Batal</a>
    </form>
</div>

@endsection