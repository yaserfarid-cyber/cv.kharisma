@extends('layouts.app')

@section('title', 'Tambah Transaksi Rental')
@section('page_title', 'Tambah Transaksi Rental')
@section('page_subtitle', 'Input transaksi penyewaan kendaraan pelanggan')

@section('content')

<style>
    .form-card{background:#fff;border-radius:22px;padding:32px;box-shadow:0 12px 30px rgba(15,23,42,.08)}
    .form-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:26px;padding-bottom:18px;border-bottom:1px solid #e5e7eb}
    .form-header h2{font-size:28px;font-weight:800;margin:0;color:#0f172a}
    .form-header p{margin:6px 0 0;color:#64748b}
    .note{background:#eff6ff;color:#1e40af;padding:14px 16px;border-radius:14px;margin-bottom:22px}
    .form-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
    .form-group label{display:block;font-weight:700;margin-bottom:8px;color:#334155}
    .form-group input,.form-group select,.form-group textarea{width:100%;border:1px solid #dbe3ef;border-radius:14px;padding:0 14px;background:#f8fafc;font-size:15px}
    .form-group input,.form-group select{height:48px}
    .form-group textarea{padding-top:12px;min-height:110px}
    .form-group input:focus,.form-group select:focus,.form-group textarea:focus{outline:none;border-color:#2563eb;background:#fff;box-shadow:0 0 0 4px rgba(37,99,235,.12)}
    .col-span-2{grid-column:span 2}
    .col-span-3{grid-column:span 3}
    .btn-area{margin-top:28px;display:flex;justify-content:flex-end;gap:12px}
    .btn-back,.btn-cancel,.btn-save{border:none;border-radius:14px;padding:13px 22px;font-weight:700;text-decoration:none;cursor:pointer}
    .btn-back,.btn-cancel{background:#f1f5f9;color:#475569}
    .btn-save{background:#2563eb;color:white;box-shadow:0 10px 22px rgba(37,99,235,.25)}
    @media(max-width:768px){.form-grid{grid-template-columns:1fr}.col-span-2,.col-span-3{grid-column:auto}.form-header{flex-direction:column;align-items:flex-start;gap:14px}}
</style>

<div class="form-card">
    <div class="form-header">
        <div>
            <h2>🚘 Form Transaksi Rental</h2>
            <p>Lengkapi data transaksi penyewaan kendaraan</p>
        </div>
        <a href="{{ route('transaksi.index') }}" class="btn-back">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="note" style="background:#fee2e2;color:#991b1b;">
            <strong>Terjadi kesalahan!</strong>
            <ul style="margin:8px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="note">
        <strong>Catatan:</strong> Harga sewa diambil langsung dari data mobil per bulan. Paket rental sudah tidak digunakan.
    </div>

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label>Pelanggan</label>
                <select name="pelanggan_id" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}" {{ old('pelanggan_id') == $pelanggan->id ? 'selected' : '' }}>
                            {{ $pelanggan->nama_pelanggan ?? $pelanggan->keterangan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-span-2">
                <label>Mobil Tersedia</label>
                <select name="mobil_id" id="mobil_id" required>
                    <option value="">-- Pilih Mobil --</option>
                    @foreach($mobils as $mobil)
                        <option value="{{ $mobil->id }}">
                            {{ $mobil->nama_mobil }} - {{ $mobil->no_polisi }} - Rp {{ number_format($mobil->harga_sewa, 0, ',', '.') }}/bulan
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Mulai Sewa</label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required>
            </div>

            <div class="form-group">
                <label>Tanggal Selesai Sewa</label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required>
            </div>

            <div class="form-group">
                <label>Harga Sewa / Bulan</label>
                <input type="number" id="harga_satuan" value="0" readonly>
            </div>

            <div class="form-group">
                <label>QTY</label>
                <input type="number" name="qty" id="qty" value="{{ old('qty', 1) }}" min="1" required>
            </div>

            <div class="form-group">
                <label>BLN</label>
                <input type="number" name="bln" id="bln" value="{{ old('bln', 1) }}" min="1" required>
            </div>

            <div class="form-group">
                <label>Diskon</label>
                <input type="number" name="diskon" id="diskon" value="{{ old('diskon', 0) }}" min="0">
            </div>

            <div class="form-group">
                <label>Denda</label>
                <input type="number" name="denda" id="denda" value="{{ old('denda', 0) }}" min="0">
            </div>

            <div class="form-group">
                <label>Status Pembayaran</label>
                <select name="status" required>
                    <option value="belum bayar">Belum Bayar</option>
                    <option value="dp">DP</option>
                    <option value="lunas">Lunas</option>
                </select>
            </div>

            <div class="form-group">
                <label>Total Biaya</label>
                <input type="text" id="total_tampil" value="Rp 0" readonly>
            </div>

            <div class="form-group col-span-3">
                <label>Catatan</label>
                <textarea name="catatan" placeholder="Catatan tambahan transaksi">{{ old('catatan') }}</textarea>
            </div>
        </div>

        <div class="btn-area">
            <a href="{{ route('transaksi.index') }}" class="btn-cancel">Batal</a>
            <button type="submit" class="btn-save">Simpan Transaksi</button>
        </div>
    </form>
</div>

<script>
    const mobilSelect = document.getElementById('mobil_id');
    const hargaInput = document.getElementById('harga_satuan');
    const qtyInput = document.getElementById('qty');
    const blnInput = document.getElementById('bln');
    const diskonInput = document.getElementById('diskon');
    const dendaInput = document.getElementById('denda');
    const totalTampil = document.getElementById('total_tampil');

    const hargaMobil = {
        @foreach($mobils as $mobil)
            "{{ $mobil->id }}": {{ $mobil->harga_sewa ?? 0 }},
        @endforeach
    };

    function formatRupiah(angka) {
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function hitungTotal() {
        let harga = parseInt(hargaInput.value) || 0;
        let qty = parseInt(qtyInput.value) || 0;
        let bln = parseInt(blnInput.value) || 0;
        let diskon = parseInt(diskonInput.value) || 0;
        let denda = parseInt(dendaInput.value) || 0;

        let total = (harga * qty * bln) - diskon + denda;
        totalTampil.value = formatRupiah(total);
    }

    mobilSelect.addEventListener('change', function () {
        hargaInput.value = hargaMobil[this.value] || 0;
        hitungTotal();
    });

    qtyInput.addEventListener('input', hitungTotal);
    blnInput.addEventListener('input', hitungTotal);
    diskonInput.addEventListener('input', hitungTotal);
    dendaInput.addEventListener('input', hitungTotal);

    hitungTotal();
</script>

@endsection