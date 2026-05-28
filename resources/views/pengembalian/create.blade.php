@extends('layouts.app')

@section('title', 'Tambah Pengembalian')
@section('page_title', 'Tambah Pengembalian')
@section('page_subtitle', 'Input pengembalian mobil sewa kedinasan')

@section('content')

<div class="form-page-card">
    <div class="form-page-header">
        <div>
            <h2>Form Tambah Pengembalian</h2>
            <p>Pilih data kedinasan dan masukkan informasi pengembalian mobil</p>
        </div>
        <a href="{{ route('pengembalian.index') }}" class="btn btn-light">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert-box alert-error">
            <strong>Terjadi kesalahan!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pengembalian.store') }}" method="POST">
        @csrf

        <div class="form-section">
            <div class="form-section-title">Data Pengembalian</div>

            <div class="form-grid">

                <div class="form-group">
                    <label>DATA KEDINASAN</label>
                    <select name="pelanggan_id" required>
                        <option value="">-- Pilih Data Kedinasan --</option>
                        @foreach($pelanggans as $pelanggan)
                            <option value="{{ $pelanggan->id }}">
                                {{ $pelanggan->keterangan }} - 
                                {{ $pelanggan->no_polisi }} - 
                                {{ $pelanggan->kode_paket }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>TANGGAL KEMBALI</label>
                    <input 
                        type="date" 
                        name="tanggal_kembali" 
                        value="{{ old('tanggal_kembali', date('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>KONDISI MOBIL</label>
                    <select name="kondisi_mobil" required>
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="baik" {{ old('kondisi_mobil') == 'baik' ? 'selected' : '' }}>BAIK</option>
                        <option value="rusak ringan" {{ old('kondisi_mobil') == 'rusak ringan' ? 'selected' : '' }}>RUSAK RINGAN</option>
                        <option value="rusak berat" {{ old('kondisi_mobil') == 'rusak berat' ? 'selected' : '' }}>RUSAK BERAT</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>DENDA</label>
                    <input 
                        type="number" 
                        name="denda" 
                        value="{{ old('denda', 0) }}"
                        placeholder="Contoh: 250000"
                    >
                </div>

                <div class="form-group">
                    <label>STATUS PENGEMBALIAN</label>
                    <select name="status_pengembalian" required>
                        <option value="dikembalikan" {{ old('status_pengembalian') == 'dikembalikan' ? 'selected' : '' }}>DIKEMBALIKAN</option>
                        <option value="belum dikembalikan" {{ old('status_pengembalian') == 'belum dikembalikan' ? 'selected' : '' }}>BELUM DIKEMBALIKAN</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>CATATAN</label>
                    <textarea 
                        name="catatan" 
                        rows="4"
                        placeholder="Catatan kondisi kendaraan jika ada"
                    >{{ old('catatan') }}</textarea>
                </div>

            </div>
        </div>

        <div class="form-action-bar">
            <button type="submit" class="btn btn-success">Simpan Pengembalian</button>
            <a href="{{ route('pengembalian.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>

@endsection