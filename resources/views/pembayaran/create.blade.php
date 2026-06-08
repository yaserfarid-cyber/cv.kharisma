@extends('layouts.app')

@section('title', 'Tambah Pembayaran')
@section('page_title', 'Tambah Pembayaran')
@section('page_subtitle', 'Input pembayaran sewa mobil kedinasan')

@section('content')

<style>
    .form-page-card {
        background: #fff;
        border-radius: 22px;
        padding: 32px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .08);
    }

    .form-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 26px;
        padding-bottom: 18px;
        border-bottom: 1px solid #e5e7eb;
    }

    .form-page-header h2 {
        font-size: 28px;
        font-weight: 800;
        margin: 0;
        color: #0f172a;
    }

    .form-page-header p {
        margin: 6px 0 0;
        color: #64748b;
    }

    .form-section-title {
        font-size: 18px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 18px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 700;
        margin-bottom: 8px;
        color: #334155;
        font-size: 14px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        border: 1px solid #dbe3ef;
        border-radius: 14px;
        padding: 0 14px;
        background: #f8fafc;
        font-size: 15px;
    }

    .form-group input,
    .form-group select {
        height: 48px;
    }

    .form-group textarea {
        min-height: 120px;
        padding-top: 12px;
        resize: vertical;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #2563eb;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, .12);
    }

    .col-span-2 {
        grid-column: span 2;
    }

    .col-span-3 {
        grid-column: span 3;
    }

    .alert-box {
        border-radius: 14px;
        padding: 14px 16px;
        margin-bottom: 20px;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
    }

    .alert-box ul {
        margin: 8px 0 0 18px;
    }

    .form-action-bar {
        margin-top: 28px;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .btn-light,
    .btn-success {
        border: none;
        border-radius: 14px;
        padding: 13px 22px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-light {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-success {
        background: #2563eb;
        color: #fff;
        box-shadow: 0 10px 22px rgba(37, 99, 235, .25);
    }

    @media(max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .col-span-2,
        .col-span-3 {
            grid-column: auto;
        }

        .form-page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 14px;
        }
    }
</style>

<div class="form-page-card">
    <div class="form-page-header">
        <div>
            <h2>💳 Form Tambah Pembayaran</h2>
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

                <div class="form-group col-span-3">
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

                <div class="form-group col-span-2">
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
            <a href="{{ route('pembayaran.index') }}" class="btn btn-light">Batal</a>
            <button type="submit" class="btn btn-success">Simpan Pembayaran</button>
        </div>
    </form>
</div>

@endsection