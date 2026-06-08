@extends('layouts.app')

@section('title', 'Tambah Pengembalian')
@section('page_title', 'Tambah Pengembalian')
@section('page_subtitle', 'Input pengembalian mobil sewa kedinasan')

@section('content')

<style>
    .form-page-card{background:#fff;border-radius:22px;padding:32px;box-shadow:0 12px 30px rgba(15,23,42,.08)}
    .form-page-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:26px;padding-bottom:18px;border-bottom:1px solid #e5e7eb}
    .form-page-header h2{font-size:28px;font-weight:800;margin:0;color:#0f172a}
    .form-page-header p{margin:6px 0 0;color:#64748b}
    .form-section-title{font-size:18px;font-weight:800;color:#1e293b;margin-bottom:18px}
    .form-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
    .form-group label{display:block;font-weight:700;margin-bottom:8px;color:#334155;font-size:14px}
    .form-group input,.form-group select,.form-group textarea{width:100%;border:1px solid #dbe3ef;border-radius:14px;padding:0 14px;background:#f8fafc;font-size:15px}
    .form-group input,.form-group select{height:48px}
    .form-group textarea{min-height:120px;padding-top:12px;resize:vertical}
    .form-group input:focus,.form-group select:focus,.form-group textarea:focus{outline:none;border-color:#2563eb;background:#fff;box-shadow:0 0 0 4px rgba(37,99,235,.12)}
    .col-span-2{grid-column:span 2}
    .col-span-3{grid-column:span 3}
    .alert-box{border-radius:14px;padding:14px 16px;margin-bottom:20px}
    .alert-error{background:#fee2e2;color:#991b1b}
    .form-action-bar{margin-top:28px;display:flex;justify-content:flex-end;gap:12px}
    .btn-light,.btn-success{border:none;border-radius:14px;padding:13px 22px;font-weight:700;text-decoration:none;cursor:pointer}
    .btn-light{background:#f1f5f9;color:#475569}
    .btn-success{background:#2563eb;color:white;box-shadow:0 10px 22px rgba(37,99,235,.25)}
    @media(max-width:768px){.form-grid{grid-template-columns:1fr}.col-span-2,.col-span-3{grid-column:auto}.form-page-header{flex-direction:column;align-items:flex-start;gap:14px}}
</style>

<div class="form-page-card">
    <div class="form-page-header">
        <div>
            <h2>🔁 Form Tambah Pengembalian</h2>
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
                <div class="form-group col-span-3">
                    <label>DATA KEDINASAN</label>
                    <select name="pelanggan_id" required>
                        <option value="">-- Pilih Data Kedinasan --</option>
                        @foreach($pelanggans as $pelanggan)
                            <option value="{{ $pelanggan->id }}">
                                {{ $pelanggan->keterangan }} - {{ $pelanggan->no_polisi }} - {{ $pelanggan->kode_paket }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>TANGGAL KEMBALI</label>
                    <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', date('Y-m-d')) }}" required>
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
                    <input type="number" name="denda" value="{{ old('denda', 0) }}" placeholder="Contoh: 250000">
                </div>

                <div class="form-group">
                    <label>STATUS PENGEMBALIAN</label>
                    <select name="status_pengembalian" required>
                        <option value="dikembalikan" {{ old('status_pengembalian') == 'dikembalikan' ? 'selected' : '' }}>DIKEMBALIKAN</option>
                        <option value="belum dikembalikan" {{ old('status_pengembalian') == 'belum dikembalikan' ? 'selected' : '' }}>BELUM DIKEMBALIKAN</option>
                    </select>
                </div>

                <div class="form-group col-span-2">
                    <label>CATATAN</label>
                    <textarea name="catatan" rows="4" placeholder="Catatan kondisi kendaraan jika ada">{{ old('catatan') }}</textarea>
                </div>
            </div>
        </div>

        <div class="form-action-bar">
            <a href="{{ route('pengembalian.index') }}" class="btn btn-light">Batal</a>
            <button type="submit" class="btn btn-success">Simpan Pengembalian</button>
        </div>
    </form>
</div>

@endsection