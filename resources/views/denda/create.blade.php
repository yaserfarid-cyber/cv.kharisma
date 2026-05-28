@extends('layouts.app')

@section('title', 'Tambah Denda & Kerusakan')
@section('page_title', 'Tambah Denda & Kerusakan')
@section('page_subtitle', 'Input data denda dan kerusakan kendaraan')

@section('content')

<div class="form-page-card">
    <div class="form-page-header">
        <div>
            <h2>Form Tambah Denda</h2>
            <p>Pilih data kedinasan dan masukkan informasi kerusakan kendaraan</p>
        </div>
        <a href="{{ route('denda.index') }}" class="btn btn-light">Kembali</a>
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

    <form action="{{ route('denda.store') }}" method="POST">
        @csrf

        <div class="form-section">
            <div class="form-section-title">Data Denda & Kerusakan</div>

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
                    <label>TANGGAL DENDA</label>
                    <input 
                        type="date" 
                        name="tanggal_denda" 
                        value="{{ old('tanggal_denda', date('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>JENIS KERUSAKAN</label>
                    <input 
                        type="text" 
                        name="jenis_kerusakan" 
                        value="{{ old('jenis_kerusakan') }}"
                        placeholder="Contoh: Bumper lecet / ban rusak / kaca retak"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>BIAYA DENDA</label>
                    <input 
                        type="number" 
                        name="biaya_denda" 
                        value="{{ old('biaya_denda', 0) }}"
                        placeholder="Contoh: 500000"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>STATUS DENDA</label>
                    <select name="status_denda" required>
                        <option value="belum dibayar" {{ old('status_denda') == 'belum dibayar' ? 'selected' : '' }}>BELUM DIBAYAR</option>
                        <option value="dibayar" {{ old('status_denda') == 'dibayar' ? 'selected' : '' }}>DIBAYAR</option>
                        <option value="dibatalkan" {{ old('status_denda') == 'dibatalkan' ? 'selected' : '' }}>DIBATALKAN</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>DESKRIPSI KERUSAKAN</label>
                    <textarea 
                        name="deskripsi_kerusakan" 
                        rows="4"
                        placeholder="Jelaskan detail kerusakan kendaraan"
                    >{{ old('deskripsi_kerusakan') }}</textarea>
                </div>

                <div class="form-group">
                    <label>CATATAN</label>
                    <textarea 
                        name="catatan" 
                        rows="4"
                        placeholder="Catatan tambahan jika ada"
                    >{{ old('catatan') }}</textarea>
                </div>

            </div>
        </div>

        <div class="form-action-bar">
            <button type="submit" class="btn btn-success">Simpan Denda</button>
            <a href="{{ route('denda.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>

@endsection