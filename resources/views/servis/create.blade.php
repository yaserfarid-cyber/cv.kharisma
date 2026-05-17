@extends('layouts.app')

@section('title', 'Tambah Servis Kendaraan')
@section('page_title', 'Tambah Servis Kendaraan')
@section('page_subtitle', 'Input data perawatan kendaraan perusahaan')

@section('content')

<div class="form-page-card">
    <div class="form-page-header">
        <div>
            <h2>Form Tambah Servis</h2>
            <p>Pilih kendaraan dan masukkan data servis kendaraan</p>
        </div>
        <a href="{{ route('servis.index') }}" class="btn btn-light">Kembali</a>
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

    <form action="{{ route('servis.store') }}" method="POST">
        @csrf

        <div class="form-section">
            <div class="form-section-title">Data Servis Kendaraan</div>

            <div class="form-grid">

                <div class="form-group">
                    <label>MOBIL</label>
                    <select name="mobil_id" required>
                        <option value="">-- Pilih Mobil --</option>
                        @foreach($mobils as $mobil)
                            <option value="{{ $mobil->id }}">
                                {{ $mobil->nama_mobil }} - {{ $mobil->no_polisi }} - {{ strtoupper($mobil->status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>TANGGAL SERVIS</label>
                    <input 
                        type="date" 
                        name="tanggal_servis" 
                        value="{{ old('tanggal_servis', date('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>JENIS SERVIS</label>
                    <input 
                        type="text" 
                        name="jenis_servis" 
                        value="{{ old('jenis_servis') }}"
                        placeholder="Contoh: Ganti oli / tune up / servis rem"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>BENGKEL</label>
                    <input 
                        type="text" 
                        name="bengkel" 
                        value="{{ old('bengkel') }}"
                        placeholder="Contoh: Bengkel Jaya Motor"
                    >
                </div>

                <div class="form-group">
                    <label>BIAYA SERVIS</label>
                    <input 
                        type="number" 
                        name="biaya_servis" 
                        value="{{ old('biaya_servis', 0) }}"
                        placeholder="Contoh: 750000"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>STATUS SERVIS</label>
                    <select name="status_servis" required>
                        <option value="proses" {{ old('status_servis') == 'proses' ? 'selected' : '' }}>PROSES</option>
                        <option value="selesai" {{ old('status_servis') == 'selesai' ? 'selected' : '' }}>SELESAI</option>
                        <option value="dibatalkan" {{ old('status_servis') == 'dibatalkan' ? 'selected' : '' }}>DIBATALKAN</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>CATATAN</label>
                    <textarea 
                        name="catatan" 
                        rows="4"
                        placeholder="Catatan tambahan servis kendaraan"
                    >{{ old('catatan') }}</textarea>
                </div>

            </div>
        </div>

        <div class="form-action-bar">
            <button type="submit" class="btn btn-success">Simpan Servis</button>
            <a href="{{ route('servis.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>

@endsection