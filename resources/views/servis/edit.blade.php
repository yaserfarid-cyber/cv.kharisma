@extends('layouts.app')

@section('title', 'Edit Servis Kendaraan')
@section('page_title', 'Edit Servis Kendaraan')
@section('page_subtitle', 'Perbarui data servis kendaraan perusahaan')

@section('content')

<div class="form-page-card">
    <div class="form-page-header">
        <div>
            <h2>Form Edit Servis</h2>
            <p>Ubah data servis dan perawatan kendaraan perusahaan</p>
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

    <form action="{{ route('servis.update', $servis->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-section">
            <div class="form-section-title">Data Servis Kendaraan</div>

            <div class="form-grid">

                <div class="form-group">
                    <label>MOBIL</label>
                    <select name="mobil_id" required>
                        <option value="">-- Pilih Mobil --</option>

                        @foreach($mobils as $mobil)
                            <option 
                                value="{{ $mobil->id }}"
                                {{ old('mobil_id', $servis->mobil_id) == $mobil->id ? 'selected' : '' }}
                            >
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
                        value="{{ old('tanggal_servis', $servis->tanggal_servis) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>JENIS SERVIS</label>
                    <input 
                        type="text" 
                        name="jenis_servis" 
                        value="{{ old('jenis_servis', $servis->jenis_servis) }}"
                        placeholder="Contoh: Ganti oli / tune up / servis rem"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>BENGKEL</label>
                    <input 
                        type="text" 
                        name="bengkel" 
                        value="{{ old('bengkel', $servis->bengkel) }}"
                        placeholder="Contoh: Bengkel Jaya Motor"
                    >
                </div>

                <div class="form-group">
                    <label>BIAYA SERVIS</label>
                    <input 
                        type="number" 
                        name="biaya_servis" 
                        value="{{ old('biaya_servis', $servis->biaya_servis) }}"
                        placeholder="Contoh: 750000"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>STATUS SERVIS</label>
                    <select name="status_servis" required>
                        <option 
                            value="proses" 
                            {{ old('status_servis', $servis->status_servis) == 'proses' ? 'selected' : '' }}
                        >
                            PROSES
                        </option>

                        <option 
                            value="selesai" 
                            {{ old('status_servis', $servis->status_servis) == 'selesai' ? 'selected' : '' }}
                        >
                            SELESAI
                        </option>

                        <option 
                            value="dibatalkan" 
                            {{ old('status_servis', $servis->status_servis) == 'dibatalkan' ? 'selected' : '' }}
                        >
                            DIBATALKAN
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>CATATAN</label>
                    <textarea 
                        name="catatan" 
                        rows="4"
                        placeholder="Catatan tambahan servis kendaraan"
                    >{{ old('catatan', $servis->catatan) }}</textarea>
                </div>

            </div>
        </div>

        <div class="form-action-bar">
            <button type="submit" class="btn btn-success">Update Servis</button>
            <a href="{{ route('servis.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>

@endsection