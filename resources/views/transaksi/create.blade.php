@extends('layouts.app')

@section('title', 'Tambah Transaksi Rental')
@section('page_title', 'Tambah Transaksi Rental')
@section('page_subtitle', 'Input transaksi penyewaan kendaraan pelanggan')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Form Transaksi Rental</h2>
            <p>Lengkapi data transaksi penyewaan kendaraan</p>
        </div>
        <a href="{{ route('transaksi.index') }}" class="btn btn-light">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert" style="background:#fee2e2; color:#991b1b;">
            <strong>Terjadi kesalahan!</strong>
            <ul style="margin: 8px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        <label>Pelanggan</label>
        <select name="pelanggan_id" required>
            <option value="">-- Pilih Pelanggan --</option>
            @foreach($pelanggans as $pelanggan)
                <option value="{{ $pelanggan->id }}" {{ old('pelanggan_id') == $pelanggan->id ? 'selected' : '' }}>
                    {{ $pelanggan->nama_pelanggan }} - {{ $pelanggan->no_hp }}
                </option>
            @endforeach
        </select>

        <label>Mobil Tersedia</label>
        <select name="mobil_id" id="mobil_id" required>
            <option value="">-- Pilih Mobil --</option>
            @foreach($mobils as $mobil)
                <option value="{{ $mobil->id }}">
                    {{ $mobil->nama_mobil }} - {{ $mobil->no_polisi }} - Rp {{ number_format($mobil->harga_sewa, 0, ',', '.') }}/hari
                </option>
            @endforeach
        </select>

        <label>Paket Rental</label>
        <select name="paket_id" id="paket_id" required>
            <option value="">-- Pilih Paket --</option>
            @foreach($pakets as $paket)
                <option 
                    value="{{ $paket->id }}"
                    data-harga="{{ $paket->harga_satuan }}"
                    data-bulan="{{ $paket->durasi_bulan }}"
                >
                    {{ $paket->kode_paket }} - {{ $paket->nama_paket }} - Rp {{ number_format($paket->harga_satuan, 0, ',', '.') }}
                </option>
            @endforeach
        </select>

        <label>Tanggal Mulai Sewa</label>
        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required>

        <label>Tanggal Selesai Sewa</label>
        <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required>

        <label>Harga Satuan</label>
        <input type="number" name="harga_satuan" id="harga_satuan" value="{{ old('harga_satuan') }}" required>

        <label>QTY</label>
        <input type="number" name="qty" id="qty" value="{{ old('qty', 1) }}" min="1" required>

        <label>BLN</label>
        <input type="number" name="bln" id="bln" value="{{ old('bln', 1) }}" min="1" required>

        <label>Diskon</label>
        <input type="number" name="diskon" id="diskon" value="{{ old('diskon', 0) }}" min="0">

        <label>Denda</label>
        <input type="number" name="denda" id="denda" value="{{ old('denda', 0) }}" min="0">

        <label>Status Pembayaran</label>
        <select name="status" required>
            <option value="belum bayar">Belum Bayar</option>
            <option value="dp">DP</option>
            <option value="lunas">Lunas</option>
        </select>

        <label>Total Biaya</label>
        <input type="text" id="total_tampil" value="Rp 0" readonly>

        <label>Catatan</label>
        <textarea name="catatan" rows="4" placeholder="Catatan tambahan transaksi">{{ old('catatan') }}</textarea>

        <button type="submit" class="btn btn-success">Simpan Transaksi</button>
        <a href="{{ route('transaksi.index') }}" class="btn btn-light">Batal</a>
    </form>
</div>

<script>
    const paketSelect = document.getElementById('paket_id');
    const hargaInput = document.getElementById('harga_satuan');
    const qtyInput = document.getElementById('qty');
    const blnInput = document.getElementById('bln');
    const diskonInput = document.getElementById('diskon');
    const dendaInput = document.getElementById('denda');
    const totalTampil = document.getElementById('total_tampil');

    function formatRupiah(angka) {
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function hitungTotal() {
        let harga = parseInt(hargaInput.value) || 0;
        let qty = parseInt(qtyInput.value) || 0;
        let bln = parseInt(blnInput.value) || 0;
        let diskon = parseInt(diskonInput.value) || 0;
        let denda = parseInt(dendaInput.value) || 0;

        let jumlah = harga * qty * bln;
        let total = jumlah - diskon + denda;

        totalTampil.value = formatRupiah(total);
    }

    paketSelect.addEventListener('change', function () {
        let selected = this.options[this.selectedIndex];

        let harga = selected.getAttribute('data-harga') || 0;
        let bulan = selected.getAttribute('data-bulan') || 1;

        hargaInput.value = harga;
        blnInput.value = bulan;

        hitungTotal();
    });

    hargaInput.addEventListener('input', hitungTotal);
    qtyInput.addEventListener('input', hitungTotal);
    blnInput.addEventListener('input', hitungTotal);
    diskonInput.addEventListener('input', hitungTotal);
    dendaInput.addEventListener('input', hitungTotal);

    hitungTotal();
</script>

@endsection