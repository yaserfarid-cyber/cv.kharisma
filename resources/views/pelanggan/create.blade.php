@extends('layouts.app')

@section('title', 'Tambah Pelanggan')
@section('page_title', 'Tambah Pelanggan')
@section('page_subtitle', 'Input data pelanggan sesuai format tabel perusahaan')

@section('content')

<style>
    .form-card {
        background: #fff;
        border-radius: 22px;
        padding: 32px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .08);
    }

    .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
        padding-bottom: 18px;
        border-bottom: 1px solid #e5e7eb;
    }

    .form-header h3 {
        font-size: 28px;
        font-weight: 800;
        margin: 0;
        color: #0f172a;
    }

    .form-header p {
        margin: 6px 0 0;
        color: #64748b;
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
    }

    .form-group input,
    .form-group select {
        width: 100%;
        height: 48px;
        border: 1px solid #dbe3ef;
        border-radius: 14px;
        padding: 0 14px;
        background: #f8fafc;
        font-size: 15px;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #2563eb;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, .12);
    }

    .col-span-2 {
        grid-column: span 2;
    }

    .btn-area {
        margin-top: 28px;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .btn-cancel,
    .btn-save,
    .btn-back {
        border: none;
        border-radius: 14px;
        padding: 13px 22px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-back,
    .btn-cancel {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-save {
        background: #2563eb;
        color: #fff;
        box-shadow: 0 10px 22px rgba(37, 99, 235, .25);
    }

    @media(max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .col-span-2 {
            grid-column: auto;
        }

        .form-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 14px;
        }
    }
</style>

<div class="form-card">
    <div class="form-header">
        <div>
            <h3>👤 Form Tambah Pelanggan</h3>
            <p>Lengkapi data pelanggan rental dengan benar</p>
        </div>

        <a href="{{ route('pelanggan.index') }}" class="btn-back">Kembali</a>
    </div>

    <form method="POST" action="{{ route('pelanggan.store') }}">
        @csrf

        <div class="form-grid">
            <div class="form-group col-span-2">
                <label>Keterangan</label>
                <input type="text" name="keterangan" placeholder="Contoh: SEKRETARIAT DAERAH KAB BANDUNG" required>
            </div>

            <div class="form-group">
                <label>No Polisi</label>
                <input type="text" name="no_polisi" placeholder="Contoh: D 1234 ABC">
            </div>

            <div class="form-group">
                <label>Kode Paket</label>
                <input type="text" name="kode_paket" placeholder="Contoh: PKT-001">
            </div>

            <div class="form-group">
                <label>Harga Satuan</label>
                <input type="number" name="harga_satuan" placeholder="0">
            </div>

            <div class="form-group">
                <label>Qty</label>
                <input type="number" name="qty" value="1">
            </div>

            <div class="form-group">
                <label>Bulan</label>
                <input type="number" name="bln" value="1">
            </div>

            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" placeholder="0">
            </div>

            <div class="form-group">
                <label>Total</label>
                <input type="number" name="total" placeholder="0">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status_pelanggan">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="btn-area">
            <a href="{{ route('pelanggan.index') }}" class="btn-cancel">Batal</a>
            <button type="submit" class="btn-save">Simpan Data Pelanggan</button>
        </div>
    </form>
</div>

@endsection