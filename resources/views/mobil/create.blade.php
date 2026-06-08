```php
@extends('layouts.app')

@section('title', 'Tambah Mobil')
@section('page_title', 'Tambah Mobil')
@section('page_subtitle', 'Input data armada kendaraan baru perusahaan rental mobil')

@section('content')

<style>
    .form-card{
        background:#fff;
        border-radius:20px;
        padding:30px;
        box-shadow:0 10px 25px rgba(0,0,0,.08);
    }

    .form-grid{
        display:grid;
        grid-template-columns:repeat(3,1fr);
        gap:20px;
    }

    .form-group label{
        display:block;
        font-weight:600;
        margin-bottom:8px;
        color:#334155;
    }

    .form-group input,
    .form-group select{
        width:100%;
        height:48px;
        border:1px solid #dbe3ef;
        border-radius:12px;
        padding:0 15px;
        background:#f8fafc;
    }

    .form-group input:focus,
    .form-group select:focus{
        outline:none;
        border-color:#2563eb;
    }

    .col-span-2{
        grid-column:span 2;
    }

    .btn-area{
        margin-top:25px;
        display:flex;
        justify-content:flex-end;
        gap:10px;
    }

    .btn-cancel{
        background:#e2e8f0;
        color:#334155;
        padding:12px 20px;
        border-radius:12px;
        text-decoration:none;
    }

    .btn-save{
        background:#2563eb;
        color:white;
        border:none;
        padding:12px 20px;
        border-radius:12px;
        font-weight:600;
    }

    @media(max-width:768px){
        .form-grid{
            grid-template-columns:1fr;
        }

        .col-span-2{
            grid-column:auto;
        }
    }
</style>

<div class="form-card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">🚗 Form Tambah Mobil</h3>
            <p class="text-muted mb-0">Lengkapi data kendaraan dengan benar</p>
        </div>

        <a href="{{ route('mobil.index') }}" class="btn-cancel">
            Kembali
        </a>
    </div>

    {{-- GANTI BAGIAN INI --}}
    <form method="POST" action="{{ route('mobil.store') }}">
        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>Kode Mobil</label>
                <input type="text" name="kode_mobil" placeholder="Contoh: MBL006">
            </div>

            <div class="form-group">
                <label>Nama Mobil</label>
                <input type="text" name="nama_mobil" placeholder="Contoh: Toyota Avanza">
            </div>

            <div class="form-group">
                <label>Merk</label>
                <input type="text" name="merk" placeholder="Contoh: Toyota">
            </div>

            <div class="form-group">
                <label>No Polisi</label>
                <input type="text" name="no_polisi" placeholder="Contoh: D 1234 ABC">
            </div>

            <div class="form-group">
                <label>Tahun</label>
                <input type="number" name="tahun" placeholder="2024">
            </div>

            <div class="form-group">
                <label>Warna</label>
                <input type="text" name="warna" placeholder="Hitam">
            </div>

            <div class="form-group col-span-2">
                <label>Harga Sewa Per Bulan</label>
                <input type="number" name="harga_sewa" placeholder="13950000">
            </div>

            <div class="form-group">
                <label>Status Mobil</label>
                <select name="status">
                    <option value="">-- Pilih Status --</option>
                    <option value="tersedia">Tersedia</option>
                    <option value="disewa">Disewa</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>

        </div>

        <div class="btn-area">
          <a href="{{ route('mobil.index') }}" class="btn-cancel">
    Batal
            </a>

            <button type="submit" class="btn-save">
                Simpan Data Mobil
            </button>
        </div>

    </form>

</div>

@endsection
```
