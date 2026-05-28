@extends('layouts.app')

@section('title', 'Tambah Pelanggan')
@section('page_title', 'Tambah Pelanggan')
@section('page_subtitle', 'Input data pelanggan sesuai format tabel perusahaan')

@section('content')

<div class="form-page-card">
    <div class="form-page-header">
        <div>
            <h2>Form Tambah Pelanggan</h2>
            <p>Lengkapi data sesuai format tabel pelanggan rental</p>
        </div>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-light">Kembali</a>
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

    <form action="{{ route('pelanggan.store') }}" method="POST">
        @csrf

        <div class="form-section">
            <div class="form-section-title">Data Utama Pelanggan</div>

            <div class="form-grid">

                <div class="form-group">
                    <label>KETERANGAN</label>
                    <input 
                       
                    type="text" 
                    name="keterangan" 
                    value="{{ old('keterangan') }}"
                    placeholder="Contoh: SEKRETARIAT DAERAH KAB BANDUNG"
                    required
                >
                </div>

                <div class="form-group">
                    <label>NO POLISI</label>
                    <input 
                        type="text" 
                        name="no_polisi" 
                        value="{{ old('no_polisi') }}"
                        placeholder="Contoh: B 1234 ABC"
                    >
                </div>

                <div class="form-group">
                    <label>KODE PAKET</label>
                    <input 
                        type="text" 
                        name="kode_paket" 
                        value="{{ old('kode_paket') }}"
                        placeholder="Contoh: PKT-001"
                    >
                </div>

                <div class="form-group">
                    <label>HARGA SATUAN</label>
                    <input 
                        type="number" 
                        name="harga_satuan" 
                        id="harga_satuan"
                        value="{{ old('harga_satuan', 0) }}"
                        placeholder="Contoh: 7500000"
                    >
                </div>

                <div class="form-group">
                    <label>QTY</label>
                    <input 
                        type="number" 
                        name="qty" 
                        id="qty"
                        value="{{ old('qty', 1) }}"
                        min="1"
                    >
                </div>

                <div class="form-group">
                    <label>BLN</label>
                    <input 
                        type="number" 
                        name="bln" 
                        id="bln"
                        value="{{ old('bln', 1) }}"
                        min="1"
                    >
                </div>

                <div class="form-group">
                    <label>JUMLAH</label>
                    <input 
                        type="text" 
                        id="jumlah_tampil"
                        value="0"
                        readonly
                    >
                </div>

                <div class="form-group">
                    <label>TOTAL</label>
                    <input 
                        type="text" 
                        id="total_tampil"
                        value="0"
                        readonly
                    >
                </div>

                <div class="form-group">
                    <label>STATUS</label>
                    <select name="status_pelanggan" required>
                        <option value="aktif" {{ old('status_pelanggan') == 'aktif' ? 'selected' : '' }}>AKTIF</option>
                        <option value="nonaktif" {{ old('status_pelanggan') == 'nonaktif' ? 'selected' : '' }}>NONAKTIF</option>
                    </select>
                </div>

            </div>
        </div>

        <div class="form-action-bar">
            <button type="submit" class="btn btn-success">Simpan Data Pelanggan</button>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>

<script>
    const hargaSatuan = document.getElementById('harga_satuan');
    const qty = document.getElementById('qty');
    const bln = document.getElementById('bln');
    const jumlahTampil = document.getElementById('jumlah_tampil');
    const totalTampil = document.getElementById('total_tampil');

    function formatAngka(angka) {
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function hitungTotal() {
        let harga = parseInt(hargaSatuan.value) || 0;
        let jumlahQty = parseInt(qty.value) || 0;
        let jumlahBln = parseInt(bln.value) || 0;

        let jumlah = harga * jumlahQty * jumlahBln;
        let total = jumlah;

        jumlahTampil.value = formatAngka(jumlah);
        totalTampil.value = formatAngka(total);
    }

    hargaSatuan.addEventListener('input', hitungTotal);
    qty.addEventListener('input', hitungTotal);
    bln.addEventListener('input', hitungTotal);

    hitungTotal();
</script>

@endsection