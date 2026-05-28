@extends('layouts.app')

@section('title', 'Edit Pelanggan')
@section('page_title', 'Edit Pelanggan')
@section('page_subtitle', 'Perbarui data identitas pelanggan')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Form Edit Pelanggan</h2>
            <p>Pastikan perubahan data pelanggan sudah sesuai</p>
        </div>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-light">Kembali</a>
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

    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" required>

        <label>NIK / Nomor KTP</label>
        <input type="text" name="nik" value="{{ old('nik', $pelanggan->nik) }}" required>

        <label>No HP</label>
        <input type="text" name="no_hp" value="{{ old('no_hp', $pelanggan->no_hp) }}" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $pelanggan->email) }}">

        <label>No SIM</label>
        <input type="text" name="no_sim" value="{{ old('no_sim', $pelanggan->no_sim) }}">

        <label>Alamat Lengkap</label>
        <textarea name="alamat" rows="4" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>

        <button type="submit" class="btn btn-success">Update Data Pelanggan</button>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-light">Batal</a>
    </form>
</div>

@endsection