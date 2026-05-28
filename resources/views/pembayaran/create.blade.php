@extends('layouts.app')

@section('title', 'Tambah Pembayaran')
@section('page_title', 'Tambah Pembayaran')
@section('page_subtitle', 'Input pembayaran sewa mobil kedinasan')

@section('content')

<div class="form-page-card">
    <div class="form-page-header">
        <div>
            <h2>Form Tambah Pembayaran</h2>
            <p>Pilih data kedinasan dan masukkan pembayaran</p>
        </div>
        <a href="{{ route('pembayaran.index') }}" class="btn btn-light">Kembali</a>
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

    <form action="{{ route('pembayaran.store') }}" method="POST">
        @csrf

        <div class="form-section">
            <div class="form-section-title">Data Pembayaran</div>

            <div class="form-grid">

                <div class="form-group">
                    <label>DATA KEDINASAN</label>
                    <select name="pelanggan_id" required>
                        <option value="">-- Pilih Data Kedinasan --</option>
                        @foreach($pelanggans as $pelanggan)
                            <option value="{{ $pelanggan->id }}">
                                {{ $pelanggan->keterangan }} - 
                                {{ $pelanggan->no_polisi }} - 
                                {{ $pelanggan->kode_paket }} - 
                                Rp {{ number_format($pelanggan->total, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>TANGGAL BAYAR</label>
                    <input 
                        type="date" 
                        name="tanggal_bayar" 
                        value="{{ old('tanggal_bayar', date('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>METODE BAYAR</label>
                    <select name="metode_bayar" required>
                        <option value="">-- Pilih Metode --</option>
                        <option value="cash" {{ old('metode_bayar') == 'cash' ? 'selected' : '' }}>CASH</option>
                        <option value="transfer" {{ old('metode_bayar') == 'transfer' ? 'selected' : '' }}>TRANSFER</option>
                        <option value="qris" {{ old('metode_bayar') == 'qris' ? 'selected' : '' }}>QRIS</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>JUMLAH BAYAR</label>
                    <input 
                        type="number" 
                        name="jumlah_bayar" 
                        value="{{ old('jumlah_bayar') }}"
                        placeholder="Contoh: 5000000"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>STATUS BAYAR</label>
                    <select name="status_bayar" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="dp" {{ old('status_bayar') == 'dp' ? 'selected' : '' }}>DP</option>
                        <option value="lunas" {{ old('status_bayar') == 'lunas' ? 'selected' : '' }}>LUNAS</option>
                        <option value="belum lunas" {{ old('status_bayar') == 'belum lunas' ? 'selected' : '' }}>BELUM LUNAS</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>CATATAN</label>
                    <textarea 
                        name="catatan" 
                        rows="4"
                        placeholder="Catatan pembayaran jika ada"
                    >{{ old('catatan') }}</textarea>
                </div>

            </div>
        </div>

        <div class="form-action-bar">
            <button type="submit" class="btn btn-success">Simpan Pembayaran</button>
            <a href="{{ route('pembayaran.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>

@endsection