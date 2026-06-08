@extends('layouts.app')

@section('title', 'Edit Paket Rental')
@section('page_title', 'Edit Paket Rental')
@section('page_subtitle', 'Perbarui data paket harga sewa kendaraan')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Form Edit Paket Rental</h2>
            <p>Pastikan data paket rental sudah sesuai sebelum diperbarui</p>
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

    <form action="{{ route('paket.update', $paket->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Kode Paket</label>
        <input 
            type="text" 
            name="kode_paket" 
            value="{{ old('kode_paket', $paket->kode_paket) }}" 
            required
        >

        <label>Nama Paket</label>
        <input 
            type="text" 
            name="nama_paket" 
            value="{{ old('nama_paket', $paket->nama_paket) }}" 
            required
        >

        <label>Keterangan Paket</label>
        <textarea name="keterangan" rows="4">{{ old('keterangan', $paket->keterangan) }}</textarea>

        <label>Harga Satuan</label>
        <input 
            type="number" 
            name="harga_satuan" 
            value="{{ old('harga_satuan', $paket->harga_satuan) }}" 
            required
        >

        <label>Durasi Bulan</label>
        <input 
            type="number" 
            name="durasi_bulan" 
            value="{{ old('durasi_bulan', $paket->durasi_bulan) }}" 
            min="1"
            required
        >

        <label>Status Paket</label>
        <select name="status" required>
            <option value="aktif" {{ old('status', $paket->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="tidak aktif" {{ old('status', $paket->status) == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>

        <button type="submit" class="btn btn-success">Update Paket Rental</button>
        <a href="{{ route('paket.index') }}" class="btn btn-light">Batal</a>
    </form>
</div>

@endsection