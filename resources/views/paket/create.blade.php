@extends('layouts.app')

@section('title', 'Tambah Paket Rental')
@section('page_title', 'Tambah Paket Rental')
@section('page_subtitle', 'Input paket harga sewa kendaraan baru')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Form Tambah Paket Rental</h2>
            <p>Lengkapi data paket sewa sesuai kebijakan perusahaan</p>
        </div>
        <a href="{{ route('paket.index') }}" class="btn btn-light">Kembali</a>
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

    <form action="{{ route('paket.store') }}" method="POST">
        @csrf

        <label>Kode Paket</label>
        <input 
            type="text" 
            name="kode_paket" 
            value="{{ old('kode_paket') }}" 
            placeholder="Contoh: PKT-006"
            required
        >

        <label>Nama Paket</label>
        <input 
            type="text" 
            name="nama_paket" 
            value="{{ old('nama_paket') }}" 
            placeholder="Contoh: Paket Rental Bulanan Avanza"
            required
        >

        <label>Keterangan Paket</label>
        <textarea 
            name="keterangan" 
            rows="4" 
            placeholder="Contoh: Sewa mobil Avanza selama 1 bulan tanpa sopir"
        >{{ old('keterangan') }}</textarea>

        <label>Harga Satuan</label>
        <input 
            type="number" 
            name="harga_satuan" 
            value="{{ old('harga_satuan') }}" 
            placeholder="Contoh: 7500000"
            required
        >

        <label>Durasi Bulan</label>
        <input 
            type="number" 
            name="durasi_bulan" 
            value="{{ old('durasi_bulan', 1) }}" 
            min="1"
            required
        >

        <label>Status Paket</label>
        <select name="status" required>
            <option value="">-- Pilih Status --</option>
            <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="tidak aktif" {{ old('status') == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>

        <button type="submit" class="btn btn-success">Simpan Paket Rental</button>
        <a href="{{ route('paket.index') }}" class="btn btn-light">Batal</a>
    </form>
</div>

@endsection