<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mobil | Rental Mobil</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7fb;
            color: #1e293b;
        }

        a {
            text-decoration: none;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 270px;
            background: linear-gradient(180deg, #0f172a, #111827);
            color: white;
            padding: 28px 20px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 35px;
        }

        .brand-logo {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            color: #fff;
            box-shadow: 0 8px 18px rgba(34, 197, 94, 0.35);
        }

        .brand-text h2 {
            font-size: 28px;
            line-height: 1.1;
            margin-bottom: 4px;
        }

        .brand-text p {
            color: #cbd5e1;
            font-size: 14px;
        }

        .menu-title {
            font-size: 13px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 24px 0 12px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e2e8f0;
            padding: 14px 16px;
            border-radius: 14px;
            margin-bottom: 10px;
            transition: 0.3s;
            font-size: 16px;
            font-weight: 500;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.08);
            transform: translateX(3px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: white;
            box-shadow: 0 10px 20px rgba(34, 197, 94, 0.25);
        }

        .logout-btn {
            margin-top: 28px;
            width: 100%;
            border: none;
            cursor: pointer;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            font-size: 15px;
            font-weight: 600;
            border-radius: 14px;
            padding: 14px;
            transition: 0.3s;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px rgba(239, 68, 68, 0.25);
        }

        .main {
            flex: 1;
            padding: 30px;
        }

        .topbar {
            background: #ffffff;
            border-radius: 22px;
            padding: 22px 26px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 16px;
        }

        .topbar h1 {
            font-size: 32px;
            margin-bottom: 6px;
            color: #0f172a;
        }

        .topbar p {
            color: #64748b;
            font-size: 15px;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #f8fafc;
            padding: 10px 16px;
            border-radius: 16px;
            white-space: nowrap;
        }

        .user-avatar {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            font-size: 20px;
        }

        .user-info strong {
            display: block;
            font-size: 16px;
            color: #0f172a;
        }

        .user-info span {
            color: #64748b;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 14px 18px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 14px 18px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .hero {
            background: linear-gradient(135deg, #1d4ed8, #0f766e);
            color: white;
            border-radius: 26px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 18px 40px rgba(29, 78, 216, 0.22);
            display: flex;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .hero-left h2 {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .hero-left p {
            font-size: 15px;
            color: rgba(255,255,255,0.92);
            line-height: 1.7;
            max-width: 700px;
        }

        .hero-stats {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .hero-stat {
            min-width: 150px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 18px;
            padding: 16px 18px;
            backdrop-filter: blur(8px);
        }

        .hero-stat h3 {
            font-size: 13px;
            margin-bottom: 8px;
            color: rgba(255,255,255,0.85);
            font-weight: 500;
        }

        .hero-stat p {
            font-size: 28px;
            font-weight: bold;
            color: white;
        }

        .filter-card {
            background: #fff;
            border-radius: 22px;
            padding: 22px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
            margin-bottom: 25px;
        }

        .filter-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .filter-title h3 {
            font-size: 24px;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .filter-title p {
            color: #64748b;
            font-size: 14px;
        }

        .result-badge {
            background: #ecfdf5;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 10px 14px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
        }

        .search-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .search-input {
            flex: 1;
            min-width: 260px;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid #dbe3ee;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
            background: #f8fafc;
        }

        .search-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
            background: white;
        }

        .search-btn,
        .reset-btn {
            border: none;
            padding: 14px 20px;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            display: inline-block;
        }

        .search-btn {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
        }

        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 18px rgba(37, 99, 235, 0.2);
        }

        .reset-btn {
            background: #e2e8f0;
            color: #0f172a;
        }

        .reset-btn:hover {
            background: #cbd5e1;
        }

        .car-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 22px;
        }

        .car-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.07);
            transition: 0.35s ease;
            border: 1px solid #eef2f7;
        }

        .car-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 35px rgba(15, 23, 42, 0.12);
        }

        .car-image {
            height: 210px;
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #475569;
            font-size: 60px;
            position: relative;
        }

        .car-status {
            position: absolute;
            top: 16px;
            right: 16px;
            padding: 8px 12px;
            font-size: 12px;
            font-weight: bold;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .status-tersedia {
            background: #dcfce7;
            color: #166534;
        }

        .status-disewa {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-servis {
            background: #fef3c7;
            color: #92400e;
        }

        .status-lain {
            background: #e2e8f0;
            color: #334155;
        }

        .car-body {
            padding: 22px;
        }

        .car-title {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: start;
            margin-bottom: 10px;
        }

        .car-title h3 {
            font-size: 24px;
            color: #0f172a;
            line-height: 1.2;
        }

        .car-code {
            font-size: 12px;
            background: #f1f5f9;
            color: #475569;
            padding: 6px 10px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .car-merk {
            color: #64748b;
            font-size: 15px;
            margin-bottom: 18px;
        }

        .car-specs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 18px;
        }

        .spec-box {
            background: #f8fafc;
            border: 1px solid #edf2f7;
            border-radius: 14px;
            padding: 12px;
        }

        .spec-box small {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .spec-box strong {
            font-size: 14px;
            color: #0f172a;
        }

        .price-box {
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 18px;
        }

        .price-box small {
            color: #475569;
            display: block;
            margin-bottom: 6px;
        }

        .price-box strong {
            font-size: 28px;
            color: #1d4ed8;
        }

        .price-box span {
            font-size: 14px;
            color: #475569;
            margin-left: 4px;
        }

        .card-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-primary,
        .btn-secondary,
        .btn-disabled {
            flex: 1;
            min-width: 130px;
            text-align: center;
            padding: 13px 14px;
            border-radius: 14px;
            font-weight: 600;
            font-size: 15px;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 18px rgba(34, 197, 94, 0.2);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #0f172a;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .btn-disabled {
            background: #e5e7eb;
            color: #6b7280;
            cursor: not-allowed;
            opacity: 0.8;
        }

        .empty-state {
            background: white;
            border-radius: 24px;
            padding: 50px 24px;
            text-align: center;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.07);
        }

        .empty-state .icon {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            font-size: 26px;
            margin-bottom: 10px;
            color: #0f172a;
        }

        .empty-state p {
            color: #64748b;
            font-size: 15px;
        }

        @media (max-width: 991px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                padding: 20px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 576px) {
            .hero-left h2 {
                font-size: 28px;
            }

            .topbar h1 {
                font-size: 26px;
            }

            .car-title h3 {
                font-size: 20px;
            }

            .price-box strong {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-logo">KJ</div>
            <div class="brand-text">
                <h2>Kharisma Jaya</h2>
                <p>Customer Rental System</p>
            </div>
        </div>

        <div class="menu-title">Menu User</div>

        <a href="{{ route('customer.dashboard') }}" class="nav-link">
            <span>🏠</span> Dashboard
        </a>

        <a href="{{ route('customer.mobil.index') }}" class="nav-link active">
            <span>🚗</span> Daftar Mobil
        </a>

        <a href="{{ route('customer.paket.index') }}" class="nav-link">
            <span>📦</span> Paket Rental
        </a>

        <a href="{{ route('customer.transaksi.index') }}" class="nav-link">
            <span>🧾</span> Transaksi
        </a>

        <a href="{{ route('customer.pembayaran.index') }}" class="nav-link">
            <span>💳</span> Pembayaran
        </a>

        <div class="menu-title">Akun</div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">🚪 Logout</button>
        </form>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>
                <h1>Daftar Mobil Rental</h1>
                <p>Lihat seluruh armada mobil yang tersedia untuk kebutuhan rental Anda.</p>
            </div>

            <div class="user-box">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="user-info">
                    <strong>{{ Auth::user()->name ?? 'User' }}</strong>
                    <span>{{ ucfirst(Auth::user()->role ?? 'customer') }}</span>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <section class="hero">
            <div class="hero-left">
                <h2>Pilih Mobil Terbaik untuk Perjalanan Anda</h2>
                <p>
                    Temukan berbagai pilihan mobil rental dengan harga terbaik, informasi lengkap,
                    dan status kendaraan yang jelas. Klik tombol Pesan Sekarang pada mobil yang tersedia
                    untuk membuat transaksi rental baru.
                </p>
            </div>

            <div class="hero-stats">
                <div class="hero-stat">
                    <h3>Total Armada</h3>
                    <p>{{ $mobils->count() }}</p>
                </div>

                <div class="hero-stat">
                    <h3>Tersedia</h3>
                    <p>{{ $mobils->filter(fn($item) => strtolower(trim($item->status)) == 'tersedia')->count() }}</p>
                </div>

                <div class="hero-stat">
                    <h3>Disewa</h3>
                    <p>{{ $mobils->filter(fn($item) => strtolower(trim($item->status)) == 'disewa')->count() }}</p>
                </div>
            </div>
        </section>

        <section class="filter-card">
            <div class="filter-top">
                <div class="filter-title">
                    <h3>Cari Mobil</h3>
                    <p>Gunakan kata kunci berdasarkan nama mobil, merk, warna, atau nomor polisi.</p>
                </div>

                <div class="result-badge">
                    {{ $mobils->count() }} mobil ditemukan
                </div>
            </div>

            <form action="{{ route('customer.mobil.index') }}" method="GET" class="search-form">
                <input
                    type="text"
                    name="keyword"
                    class="search-input"
                    placeholder="Cari mobil..."
                    value="{{ request('keyword') }}"
                >

                <button type="submit" class="search-btn">Cari</button>

                <a href="{{ route('customer.mobil.index') }}" class="reset-btn">
                    Reset
                </a>
            </form>
        </section>

        @if($mobils->count() > 0)
            <section class="car-grid">
                @foreach($mobils as $mobil)
                    @php
                        $status = strtolower(trim($mobil->status));

                        if ($status == 'tersedia') {
                            $statusClass = 'status-tersedia';
                        } elseif ($status == 'disewa') {
                            $statusClass = 'status-disewa';
                        } elseif ($status == 'servis') {
                            $statusClass = 'status-servis';
                        } else {
                            $statusClass = 'status-lain';
                        }
                    @endphp

                    <div class="car-card">
                        <div class="car-image">
                            <span class="car-status {{ $statusClass }}">
                                {{ ucfirst($mobil->status) }}
                            </span>

                            🚘
                        </div>

                        <div class="car-body">
                            <div class="car-title">
                                <h3>{{ $mobil->nama_mobil }}</h3>
                                <span class="car-code">{{ $mobil->kode_mobil }}</span>
                            </div>

                            <p class="car-merk">{{ $mobil->merk }}</p>

                            <div class="car-specs">
                                <div class="spec-box">
                                    <small>No Polisi</small>
                                    <strong>{{ $mobil->no_polisi }}</strong>
                                </div>

                                <div class="spec-box">
                                    <small>Tahun</small>
                                    <strong>{{ $mobil->tahun }}</strong>
                                </div>

                                <div class="spec-box">
                                    <small>Warna</small>
                                    <strong>{{ $mobil->warna }}</strong>
                                </div>

                                <div class="spec-box">
                                    <small>Status</small>
                                    <strong>{{ ucfirst($mobil->status) }}</strong>
                                </div>
                            </div>

                            <div class="price-box">
                                <small>Harga sewa mulai dari</small>
                                <strong>Rp {{ number_format($mobil->harga_sewa, 0, ',', '.') }}</strong>
                                <span>/periode</span>
                            </div>

                            <div class="card-actions">
                                @if($status == 'tersedia')
                                    <a href="{{ route('customer.transaksi.create', $mobil->id) }}" class="btn-primary">
                                        Pesan Sekarang
                                    </a>
                                @else
                                    <span class="btn-disabled">
                                        Tidak Tersedia
                                    </span>
                                @endif

                                <a href="{{ route('customer.paket.index') }}" class="btn-secondary">
                                    Lihat Paket
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </section>
        @else
            <div class="empty-state">
                <div class="icon">🚘</div>
                <h3>Mobil tidak ditemukan</h3>
                <p>Coba gunakan kata kunci lain untuk mencari mobil yang Anda inginkan.</p>
            </div>
        @endif
    </main>

</div>

</body>
</html>