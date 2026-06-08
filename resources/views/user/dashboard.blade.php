@extends('layouts.user')

@section('title', 'Dashboard User')
@section('page_title', 'Dashboard User')
@section('page_subtitle', 'Ringkasan layanan rental mobil Anda')

@section('content')

<style>
    .customer-hero {
        background: linear-gradient(135deg, #0f172a 0%, #14532d 48%, #22c55e 100%);
        border-radius: 32px;
        padding: 42px;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 25px 55px rgba(15, 23, 42, 0.22);
        margin-bottom: 30px;
    }

    .customer-hero::after {
        content: "";
        position: absolute;
        right: -80px;
        top: -80px;
        width: 260px;
        height: 260px;
        background: rgba(255,255,255,0.12);
        border-radius: 50%;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1.4fr 0.9fr;
        gap: 30px;
        align-items: center;
    }

    .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255,255,255,0.14);
        border: 1px solid rgba(255,255,255,0.18);
        padding: 9px 14px;
        border-radius: 999px;
        font-size: 14px;
        margin-bottom: 18px;
        backdrop-filter: blur(8px);
    }

    .hero-text h1 {
        font-size: 44px;
        line-height: 1.12;
        margin-bottom: 16px;
        max-width: 760px;
    }

    .hero-text p {
        color: rgba(255,255,255,0.9);
        font-size: 16px;
        line-height: 1.8;
        max-width: 760px;
    }

    .hero-actions {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
        margin-top: 26px;
    }

    .hero-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 14px 20px;
        border-radius: 15px;
        font-weight: 800;
        transition: 0.3s;
    }

    .hero-btn-primary {
        background: #ffffff;
        color: #14532d;
    }

    .hero-btn-secondary {
        background: rgba(255,255,255,0.14);
        color: white;
        border: 1px solid rgba(255,255,255,0.2);
    }

    .hero-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 24px rgba(0,0,0,0.18);
    }

    .hero-card {
        background: rgba(255,255,255,0.13);
        border: 1px solid rgba(255,255,255,0.18);
        border-radius: 26px;
        padding: 26px;
        backdrop-filter: blur(10px);
    }

    .hero-card h3 {
        font-size: 20px;
        margin-bottom: 18px;
    }

    .hero-card-row {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        padding: 13px 0;
        border-bottom: 1px solid rgba(255,255,255,0.15);
    }

    .hero-card-row:last-child {
        border-bottom: none;
    }

    .hero-card-row span {
        color: rgba(255,255,255,0.78);
    }

    .hero-card-row strong {
        text-align: right;
    }

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 22px;
        margin-bottom: 30px;
    }

    .stat-box {
        background: #ffffff;
        border-radius: 26px;
        padding: 26px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
        transition: 0.3s;
        position: relative;
        overflow: hidden;
    }

    .stat-box::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        height: 5px;
        width: 100%;
        background: linear-gradient(135deg, #16a34a, #2563eb);
    }

    .stat-box:hover {
        transform: translateY(-6px);
        box-shadow: 0 22px 42px rgba(15, 23, 42, 0.13);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        background: #ecfdf5;
        color: #16a34a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        margin-bottom: 18px;
    }

    .stat-box h3 {
        color: #475569;
        font-size: 16px;
        margin-bottom: 10px;
    }

    .stat-number {
        color: #0f172a;
        font-size: 34px;
        font-weight: 900;
        margin-bottom: 8px;
    }

    .stat-box p {
        color: #64748b;
        font-size: 14px;
        line-height: 1.6;
    }

    .section-panel {
        background: white;
        border-radius: 28px;
        padding: 30px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
        margin-bottom: 30px;
    }

    .section-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 18px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .section-head h2 {
        font-size: 30px;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .section-head p {
        color: #64748b;
        line-height: 1.6;
    }

    .pill {
        padding: 10px 15px;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 800;
        background: #ecfdf5;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
    }

    .feature-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 24px;
        transition: 0.3s;
    }

    .feature-card:hover {
        background: white;
        transform: translateY(-6px);
        border-color: #22c55e;
        box-shadow: 0 18px 34px rgba(15, 23, 42, 0.12);
    }

    .feature-icon {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: #dcfce7;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin-bottom: 18px;
    }

    .feature-card h3 {
        font-size: 20px;
        color: #0f172a;
        margin-bottom: 10px;
    }

    .feature-card p {
        color: #64748b;
        font-size: 14px;
        line-height: 1.7;
    }

    .car-preview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 22px;
    }

    .car-preview-card {
        background: white;
        border-radius: 26px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.07);
        transition: 0.3s;
    }

    .car-preview-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 22px 42px rgba(15, 23, 42, 0.13);
    }

    .car-image {
        height: 180px;
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 64px;
        position: relative;
    }

    .car-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #dcfce7;
        color: #166534;
        padding: 7px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 900;
    }

    .car-body {
        padding: 22px;
    }

    .car-body h3 {
        font-size: 22px;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .car-meta {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .car-price {
        color: #16a34a;
        font-size: 24px;
        font-weight: 900;
        margin-bottom: 18px;
    }

    .car-action {
        display: block;
        text-align: center;
        background: linear-gradient(135deg, #16a34a, #22c55e);
        color: white;
        padding: 13px;
        border-radius: 14px;
        font-weight: 900;
        transition: 0.3s;
    }

    .car-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 22px rgba(34, 197, 94, 0.22);
    }

    .two-column {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 24px;
        margin-bottom: 30px;
    }

    .step-list {
        display: grid;
        gap: 16px;
    }

    .step-item {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
    }

    .step-number {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: #16a34a;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        flex-shrink: 0;
    }

    .step-item h3 {
        font-size: 17px;
        margin-bottom: 6px;
        color: #0f172a;
    }

    .step-item p {
        color: #64748b;
        font-size: 14px;
        line-height: 1.6;
    }

    .profile-list {
        display: grid;
        gap: 12px;
    }

    .profile-row {
        display: flex;
        justify-content: space-between;
        gap: 14px;
        padding: 15px;
        background: #f8fafc;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
    }

    .profile-row span {
        color: #64748b;
    }

    .profile-row strong {
        color: #0f172a;
        text-align: right;
    }

    @media(max-width: 1000px) {
        .hero-content,
        .two-column {
            grid-template-columns: 1fr;
        }

        .hero-text h1 {
            font-size: 34px;
        }

        .customer-hero {
            padding: 30px;
        }
    }

    @media(max-width: 640px) {
        .hero-text h1 {
            font-size: 28px;
        }

        .section-head h2 {
            font-size: 24px;
        }
    }
</style>

<section class="customer-hero">
    <div class="hero-content">
        <div class="hero-text">
            <div class="hero-label">
                ⭐ Customer Rental Dashboard
            </div>

            <h1>Temukan Mobil Rental yang Nyaman, Cepat, dan Sesuai Kebutuhan</h1>

            <p>
                Halo, {{ Auth::user()->name ?? 'Customer' }}. Dashboard ini membantu Anda melihat mobil tersedia,
                memilih paket rental, memantau transaksi, dan mengecek pembayaran dalam satu halaman yang lebih rapi
                dan mudah digunakan.
            </p>

            <div class="hero-actions">
                <a href="{{ route('customer.mobil.index') }}" class="hero-btn hero-btn-primary">
                    🚗 Lihat Mobil
                </a>

                <a href="{{ route('customer.paket.index') }}" class="hero-btn hero-btn-secondary">
                    📦 Lihat Paket
                </a>

                <a href="{{ route('customer.pembayaran.index') }}" class="hero-btn hero-btn-secondary">
                    💳 Cek Pembayaran
                </a>
            </div>
        </div>

        <div class="hero-card">
            <h3>Ringkasan Akun</h3>

            <div class="hero-card-row">
                <span>Nama</span>
                <strong>{{ Auth::user()->name ?? '-' }}</strong>
            </div>

            <div class="hero-card-row">
                <span>Email</span>
                <strong>{{ Auth::user()->email ?? '-' }}</strong>
            </div>

            <div class="hero-card-row">
                <span>Role</span>
                <strong>{{ ucfirst(Auth::user()->role ?? 'Customer') }}</strong>
            </div>

            <div class="hero-card-row">
                <span>Status</span>
                <strong>{{ ucfirst(Auth::user()->status ?? 'Aktif') }}</strong>
            </div>
        </div>
    </div>
</section>

<section class="dashboard-stats">
    <div class="stat-box">
        <div class="stat-icon">🚗</div>
        <h3>Mobil Tersedia</h3>
        <div class="stat-number">{{ $mobilTersedia ?? 0 }}</div>
        <p>Kendaraan yang siap digunakan pelanggan untuk kebutuhan rental.</p>
    </div>

    <div class="stat-box">
        <div class="stat-icon">🧾</div>
        <h3>Transaksi Berjalan</h3>
        <div class="stat-number">{{ $transaksiBerjalan ?? 0 }}</div>
        <p>Jumlah transaksi rental yang sedang berjalan dalam sistem.</p>
    </div>

    <div class="stat-box">
        <div class="stat-icon">💳</div>
        <h3>Total Pembayaran</h3>
        <div class="stat-number">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</div>
        <p>Total pembayaran yang sudah tercatat pada sistem rental.</p>
    </div>
</section>

<section class="section-panel">
    <div class="section-head">
        <div>
            <h2>Kenapa Memilih Kharisma Jaya?</h2>
            <p>Layanan rental dibuat agar pelanggan lebih mudah memilih kendaraan dan memantau proses rental.</p>
        </div>

        <span class="pill">Layanan Customer</span>
    </div>

    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">🕒</div>
            <h3>Fleksibel</h3>
            <p>Pelanggan dapat memilih mobil dan paket rental sesuai kebutuhan penggunaan.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🚘</div>
            <h3>Armada Beragam</h3>
            <p>Data mobil ditampilkan lengkap mulai dari merk, tahun, warna, harga, dan status kendaraan.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">💰</div>
            <h3>Harga Jelas</h3>
            <p>Harga sewa ditampilkan langsung agar pelanggan dapat membandingkan pilihan dengan mudah.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">⚡</div>
            <h3>Akses Cepat</h3>
            <p>Menu mobil, paket, transaksi, dan pembayaran bisa diakses langsung dari dashboard.</p>
        </div>
    </div>
</section>

<section class="section-panel">
    <div class="section-head">
        <div>
            <h2>Menu Layanan Utama</h2>
            <p>Pilih layanan yang ingin Anda gunakan.</p>
        </div>

        <span class="pill">Interaktif</span>
    </div>

    <div class="features-grid">
        <a href="{{ route('customer.mobil.index') }}" class="feature-card">
            <div class="feature-icon">🚗</div>
            <h3>Daftar Mobil</h3>
            <p>Lihat armada mobil, harga sewa, status, nomor polisi, dan informasi kendaraan.</p>
        </a>

        <a href="{{ route('customer.paket.index') }}" class="feature-card">
            <div class="feature-icon">📦</div>
            <h3>Paket Rental</h3>
            <p>Pilih paket rental berdasarkan durasi dan harga yang tersedia.</p>
        </a>

        <a href="{{ route('customer.transaksi.index') }}" class="feature-card">
            <div class="feature-icon">📋</div>
            <h3>Riwayat Transaksi</h3>
            <p>Pantau transaksi rental yang pernah dilakukan atau sedang berjalan.</p>
        </a>

        <a href="{{ route('customer.pembayaran.index') }}" class="feature-card">
            <div class="feature-icon">💳</div>
            <h3>Pembayaran</h3>
            <p>Cek status pembayaran dan jumlah bayar yang tercatat pada sistem.</p>
        </a>
    </div>
</section>

<section class="section-panel">
    <div class="section-head">
        <div>
            <h2>Rekomendasi Armada</h2>
            <p>Contoh tampilan armada populer pada dashboard user.</p>
        </div>

        <a href="{{ route('customer.mobil.index') }}" class="pill">Lihat Semua Mobil</a>
    </div>

    <div class="car-preview-grid">
        <div class="car-preview-card">
            <div class="car-image">
                <span class="car-badge">Tersedia</span>
                🚙
            </div>
            <div class="car-body">
                <h3>Pajero Sport</h3>
                <div class="car-meta">SUV • Nyaman • Premium</div>
                <div class="car-price">Rp 850.000</div>
                <a href="{{ route('customer.mobil.index') }}" class="car-action">Lihat Detail</a>
            </div>
        </div>

        <div class="car-preview-card">
            <div class="car-image">
                <span class="car-badge">Tersedia</span>
                🚘
            </div>
            <div class="car-body">
                <h3>Innova Reborn</h3>
                <div class="car-meta">MPV • Keluarga • Nyaman</div>
                <div class="car-price">Rp 550.000</div>
                <a href="{{ route('customer.mobil.index') }}" class="car-action">Lihat Detail</a>
            </div>
        </div>

        <div class="car-preview-card">
            <div class="car-image">
                <span class="car-badge">Tersedia</span>
                🚗
            </div>
            <div class="car-body">
                <h3>Brio</h3>
                <div class="car-meta">City Car • Hemat • Praktis</div>
                <div class="car-price">Rp 300.000</div>
                <a href="{{ route('customer.mobil.index') }}" class="car-action">Lihat Detail</a>
            </div>
        </div>
    </div>
</section>

<section class="two-column">
    <div class="section-panel" style="margin-bottom: 0;">
        <div class="section-head">
            <div>
                <h2>Cara Menggunakan Dashboard</h2>
                <p>Alur sederhana untuk pelanggan.</p>
            </div>
        </div>

        <div class="step-list">
            <div class="step-item">
                <div class="step-number">1</div>
                <div>
                    <h3>Pilih Mobil</h3>
                    <p>Buka halaman daftar mobil dan pilih kendaraan yang sesuai kebutuhan.</p>
                </div>
            </div>

            <div class="step-item">
                <div class="step-number">2</div>
                <div>
                    <h3>Cek Paket Rental</h3>
                    <p>Lihat paket rental yang tersedia berdasarkan durasi dan harga.</p>
                </div>
            </div>

            <div class="step-item">
                <div class="step-number">3</div>
                <div>
                    <h3>Pantau Transaksi</h3>
                    <p>Cek riwayat transaksi dan status rental melalui menu transaksi.</p>
                </div>
            </div>

            <div class="step-item">
                <div class="step-number">4</div>
                <div>
                    <h3>Cek Pembayaran</h3>
                    <p>Lihat status pembayaran dan jumlah yang sudah tercatat.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="section-panel" style="margin-bottom: 0;">
        <div class="section-head">
            <div>
                <h2>Profil Pengguna</h2>
                <p>Informasi akun yang sedang login.</p>
            </div>
        </div>

        <div class="profile-list">
            <div class="profile-row">
                <span>Nama</span>
                <strong>{{ Auth::user()->name ?? '-' }}</strong>
            </div>

            <div class="profile-row">
                <span>Email</span>
                <strong>{{ Auth::user()->email ?? '-' }}</strong>
            </div>

            <div class="profile-row">
                <span>No HP</span>
                <strong>{{ Auth::user()->no_hp ?? '-' }}</strong>
            </div>

            <div class="profile-row">
                <span>Role</span>
                <strong>{{ ucfirst(Auth::user()->role ?? 'Customer') }}</strong>
            </div>

            <div class="profile-row">
                <span>Status</span>
                <strong>{{ ucfirst(Auth::user()->status ?? 'Aktif') }}</strong>
            </div>
        </div>
    </div>
</section>

@endsection