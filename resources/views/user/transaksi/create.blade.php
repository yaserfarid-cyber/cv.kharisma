@extends('layouts.user')

@section('title', 'Pesan Mobil')
@section('page_title', 'Pesan Mobil')
@section('page_subtitle', 'Lengkapi data pemesanan rental mobil Anda')

@section('content')

<style>
    .booking-wrapper {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 26px;
        align-items: start;
    }

    .booking-card {
        background: white;
        border-radius: 28px;
        padding: 28px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
    }

    .car-preview {
        background: linear-gradient(135deg, #0f172a, #16a34a);
        color: white;
        border-radius: 28px;
        padding: 32px;
        box-shadow: 0 18px 42px rgba(15, 23, 42, 0.18);
    }

    .car-icon {
        height: 190px;
        background: rgba(255,255,255,0.12);
        border: 1px solid rgba(255,255,255,0.16);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 78px;
        margin-bottom: 24px;
    }

    .car-preview h2 {
        font-size: 32px;
        margin-bottom: 10px;
    }

    .car-preview p {
        color: rgba(255,255,255,0.85);
        margin-bottom: 20px;
        line-height: 1.7;
    }

    .car-info {
        display: grid;
        gap: 12px;
    }

    .car-info-row {
        display: flex;
        justify-content: space-between;
        gap: 14px;
        background: rgba(255,255,255,0.12);
        padding: 14px;
        border-radius: 16px;
    }

    .car-info-row span {
        color: rgba(255,255,255,0.78);
    }

    .car-info-row strong {
        text-align: right;
    }

    .form-title {
        margin-bottom: 24px;
    }

    .form-title h2 {
        font-size: 28px;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .form-title p {
        color: #64748b;
        line-height: 1.6;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 800;
        color: #1e293b;
    }

    .form-control {
        width: 100%;
        padding: 15px 16px;
        border: 1px solid #cbd5e1;
        border-radius: 15px;
        font-size: 15px;
        background: #f8fafc;
        outline: none;
        transition: 0.25s;
    }

    .form-control:focus {
        background: white;
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .error-text {
        color: #dc2626;
        font-size: 13px;
        margin-top: 6px;
    }

    .summary-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 20px;
        margin: 22px 0;
    }

    .summary-box h3 {
        margin-bottom: 14px;
        color: #0f172a;
        font-size: 20px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 14px;
        padding: 11px 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .summary-row:last-child {
        border-bottom: none;
    }

    .summary-row span {
        color: #64748b;
    }

    .summary-row strong {
        color: #0f172a;
        text-align: right;
    }

    .btn-group {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-submit,
    .btn-back {
        border: none;
        padding: 15px 20px;
        border-radius: 15px;
        font-weight: 900;
        cursor: pointer;
        text-align: center;
        transition: 0.3s;
        font-size: 15px;
        text-decoration: none;
        flex: 1;
    }

    .btn-submit {
        background: linear-gradient(135deg, #16a34a, #22c55e);
        color: white;
    }

    .btn-back {
        background: #e2e8f0;
        color: #0f172a;
    }

    .btn-submit:hover,
    .btn-back:hover {
        transform: translateY(-3px);
    }

    @media(max-width: 950px) {
        .booking-wrapper {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="booking-wrapper">

    <div class="car-preview">
        <div class="car-icon">🚘</div>

        <h2>{{ $mobil->nama_mobil }}</h2>

        <p>
            Anda akan melakukan pemesanan untuk kendaraan berikut.
            Pastikan data mobil dan paket rental sudah sesuai sebelum menyimpan transaksi.
        </p>

        <div class="car-info">
            <div class="car-info-row">
                <span>Kode Mobil</span>
                <strong>{{ $mobil->kode_mobil }}</strong>
            </div>

            <div class="car-info-row">
                <span>Merk</span>
                <strong>{{ $mobil->merk }}</strong>
            </div>

            <div class="car-info-row">
                <span>No Polisi</span>
                <strong>{{ $mobil->no_polisi }}</strong>
            </div>

            <div class="car-info-row">
                <span>Tahun</span>
                <strong>{{ $mobil->tahun }}</strong>
            </div>

            <div class="car-info-row">
                <span>Warna</span>
                <strong>{{ $mobil->warna }}</strong>
            </div>

            <div class="car-info-row">
                <span>Harga Sewa Mobil</span>
                <strong>Rp {{ number_format($mobil->harga_sewa ?? 0, 0, ',', '.') }}</strong>
            </div>

            <div class="car-info-row">
                <span>Status</span>
                <strong>{{ ucfirst($mobil->status) }}</strong>
            </div>
        </div>
    </div>

    <div class="booking-card">
        <div class="form-title">
            <h2>Form Pemesanan</h2>
            <p>Isi data berikut untuk membuat transaksi rental mobil.</p>
        </div>

        @if(session('error'))
            <div style="background:#fee2e2;color:#991b1b;padding:14px;border-radius:14px;margin-bottom:18px;">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('customer.transaksi.store') }}" method="POST">
            @csrf

            <input type="hidden" name="mobil_id" value="{{ $mobil->id }}">

            <div class="form-group">
                <label>Nama Customer</label>
                <input type="text" class="form-control" value="{{ Auth::user()->name ?? '-' }}" readonly>
            </div>

            <div class="form-group">
                <label>Email Customer</label>
                <input type="text" class="form-control" value="{{ Auth::user()->email ?? '-' }}" readonly>
            </div>

            <div class="form-group">
                <label>Pilih Paket Rental</label>
                <select name="paket_id" id="paket_id" class="form-control" required onchange="updateSummary()">
                    <option value="">-- Pilih Paket --</option>

                    @foreach($pakets as $paket)
                        <option
                            value="{{ $paket->id }}"
                            data-harga="{{ $paket->harga_satuan }}"
                            data-nama="{{ $paket->nama_paket }}"
                            data-kode="{{ $paket->kode_paket }}"
                            {{ old('paket_id') == $paket->id ? 'selected' : '' }}
                        >
                            {{ $paket->kode_paket }} - {{ $paket->nama_paket }}
                            | Rp {{ number_format($paket->harga_satuan ?? 0, 0, ',', '.') }}
                            | {{ $paket->durasi_bulan }} bulan
                        </option>
                    @endforeach
                </select>

                @error('paket_id')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Tanggal Mulai Rental</label>
                <input
                    type="date"
                    name="tanggal_mulai"
                    id="tanggal_mulai"
                    class="form-control"
                    value="{{ old('tanggal_mulai', date('Y-m-d')) }}"
                    required
                    onchange="updateSummary()"
                >

                @error('tanggal_mulai')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Durasi Rental / Bulan</label>
                <input
                    type="number"
                    name="durasi_bulan"
                    id="durasi_bulan"
                    class="form-control"
                    value="{{ old('durasi_bulan', 1) }}"
                    min="1"
                    required
                    oninput="updateSummary()"
                >

                @error('durasi_bulan')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan" class="form-control" placeholder="Contoh: digunakan untuk operasional kantor">{{ old('catatan') }}</textarea>
            </div>

            <div class="summary-box">
                <h3>Ringkasan Pemesanan</h3>

                <div class="summary-row">
                    <span>Mobil</span>
                    <strong>{{ $mobil->nama_mobil }}</strong>
                </div>

                <div class="summary-row">
                    <span>Paket</span>
                    <strong id="summaryPaket">-</strong>
                </div>

                <div class="summary-row">
                    <span>Durasi</span>
                    <strong id="summaryDurasi">1 bulan</strong>
                </div>

                <div class="summary-row">
                    <span>Estimasi Total</span>
                    <strong id="summaryTotal">Rp 0</strong>
                </div>
            </div>

            <div class="btn-group">
                <a href="{{ route('customer.mobil.index') }}" class="btn-back">
                    Kembali
                </a>

                <button type="submit" class="btn-submit">
                    Simpan Pemesanan
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID').format(number);
    }

    function updateSummary() {
        const paketSelect = document.getElementById('paket_id');
        const selected = paketSelect.options[paketSelect.selectedIndex];
        const durasi = parseInt(document.getElementById('durasi_bulan').value) || 1;

        const harga = parseInt(selected.getAttribute('data-harga')) || 0;
        const namaPaket = selected.getAttribute('data-nama') || '-';

        const total = harga * durasi;

        document.getElementById('summaryPaket').innerText = namaPaket;
        document.getElementById('summaryDurasi').innerText = durasi + ' bulan';
        document.getElementById('summaryTotal').innerText = 'Rp ' + formatRupiah(total);
    }

    updateSummary();
</script>

@endsection