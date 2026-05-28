<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard User - Rental Mobil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f1f5f9;
            color: #0f172a;
        }

        .user-layout {
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            width: 280px;
            background: #0f172a;
            color: white;
            padding: 28px 22px;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 35px;
        }

        .brand-logo {
            width: 52px;
            height: 52px;
            background: #16a34a;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 22px;
        }

        .brand h2 {
            margin: 0;
            font-size: 20px;
        }

        .brand span {
            color: #94a3b8;
            font-size: 13px;
        }

        .menu-title {
            color: #94a3b8;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 24px 0 12px;
        }

        .sidebar a,
        .logout-sidebar button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 12px;
            color: #e2e8f0;
            text-decoration: none;
            font-size: 15px;
            margin-bottom: 8px;
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
        }

        .sidebar a:hover {
            background: #1e293b;
        }

        .sidebar a.active {
            background: #15803d;
            color: white;
        }

        .logout-sidebar button {
            background: #dc2626;
            color: white;
            margin-top: 20px;
            font-weight: bold;
        }

        .logout-sidebar button:hover {
            background: #b91c1c;
        }

        .main {
            margin-left: 280px;
            width: calc(100% - 280px);
        }

        .topbar {
            background: white;
            padding: 22px 34px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .topbar h1 {
            margin: 0;
            font-size: 26px;
        }

        .topbar p {
            margin: 6px 0 0;
            color: #64748b;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .avatar {
            width: 50px;
            height: 50px;
            background: #16a34a;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 20px;
        }

        .user-info strong {
            display: block;
            font-size: 15px;
        }

        .user-info span {
            color: #64748b;
            font-size: 13px;
        }

        .content {
            padding: 34px;
        }

        .welcome-card {
            background: linear-gradient(135deg, #15803d, #22c55e);
            color: white;
            padding: 34px;
            border-radius: 22px;
            box-shadow: 0 16px 35px rgba(21, 128, 61, 0.25);
            margin-bottom: 26px;
        }

        .welcome-card h2 {
            margin: 0 0 10px;
            font-size: 30px;
        }

        .welcome-card p {
            margin: 0;
            font-size: 16px;
            opacity: 0.95;
        }

        .quick-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-bottom: 26px;
        }

        .stat-card {
            background: white;
            padding: 26px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            border-radius: 15px;
            background: #dcfce7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 18px;
        }

        .stat-card h3 {
            margin: 0 0 10px;
            color: #334155;
            font-size: 18px;
        }

        .stat-card p {
            margin: 0;
            color: #64748b;
            line-height: 1.6;
        }

        .menu-section {
            background: white;
            padding: 28px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            margin-bottom: 26px;
        }

        .menu-section h3 {
            margin: 0 0 20px;
            font-size: 22px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .menu-card {
            display: block;
            padding: 24px;
            border-radius: 18px;
            text-decoration: none;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            transition: 0.2s;
        }

        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
            border-color: #16a34a;
        }

        .menu-card .icon {
            font-size: 28px;
            margin-bottom: 14px;
        }

        .menu-card strong {
            display: block;
            color: #0f172a;
            margin-bottom: 8px;
            font-size: 16px;
        }

        .menu-card span {
            color: #64748b;
            font-size: 13px;
            line-height: 1.5;
        }

        .info-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 22px;
        }

        .info-card {
            background: white;
            padding: 28px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        .info-card h3 {
            margin: 0 0 12px;
            font-size: 20px;
        }

        .info-card p {
            color: #64748b;
            line-height: 1.7;
            margin: 0;
        }

        .status-list {
            margin-top: 18px;
        }

        .status-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }

        .badge {
            background: #dcfce7;
            color: #15803d;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
        }

        @media(max-width: 1000px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .user-layout {
                flex-direction: column;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .quick-stats,
            .menu-grid,
            .info-section {
                grid-template-columns: 1fr;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }
        }
    </style>
</head>
<body>

<div class="user-layout">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-logo">KJ</div>
            <div>
                <h2>KHARISMA JAYA</h2>
                <span>Customer Rental System</span>
            </div>
        </div>

        <div class="menu-title">Menu User</div>

        <a href="{{ route('customer.dashboard') }}" class="active">
            <span>🏠</span> Dashboard
        </a>

        <a href="{{ route('mobil.index') }}">
            <span>🚗</span> Lihat Mobil
        </a>

        <a href="{{ route('paket.index') }}">
            <span>📦</span> Paket Rental
        </a>

        <a href="{{ route('transaksi.index') }}">
            <span>🧾</span> Riwayat Transaksi
        </a>

        <a href="{{ route('pembayaran.index') }}">
            <span>💳</span> Pembayaran
        </a>

        <div class="menu-title">Akun</div>

        <form action="{{ route('logout') }}" method="POST" class="logout-sidebar">
            @csrf
            <button type="submit">
                🚪 Logout
            </button>
        </form>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h1>Dashboard User</h1>
                <p>Ringkasan aktivitas dan layanan rental mobil Anda</p>
            </div>

            <div class="user-box">
                <div class="avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="user-info">
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>{{ ucfirst(Auth::user()->role) }}</span>
                </div>
            </div>
        </header>

        <section class="content">
            @if(session('success'))
                <div style="background:#dcfce7;color:#166534;padding:14px 18px;border-radius:12px;margin-bottom:20px;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="welcome-card">
                <h2>Halo, {{ Auth::user()->name }}</h2>
                <p>Selamat datang di dashboard pelanggan. Anda dapat melihat mobil, paket rental, riwayat transaksi, dan status pembayaran.</p>
            </div>

            <div class="quick-stats">
                <div class="stat-card">
                    <div class="stat-icon">🧾</div>
                    <h3>Riwayat Rental</h3>
                    <p>Lihat riwayat transaksi rental mobil Anda.</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">💳</div>
                    <h3>Status Pembayaran</h3>
                    <p>Cek status pembayaran rental Anda.</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">↩️</div>
                    <h3>Pengembalian</h3>
                    <p>Lihat informasi pengembalian kendaraan.</p>
                </div>
            </div>

            <div class="menu-section">
                <h3>Menu User</h3>

                <div class="menu-grid">
                    <a href="{{ route('mobil.index') }}" class="menu-card">
                        <div class="icon">🚗</div>
                        <strong>Lihat Mobil</strong>
                        <span>Lihat daftar mobil yang tersedia untuk disewa.</span>
                    </a>

                    <a href="{{ route('paket.index') }}" class="menu-card">
                        <div class="icon">📦</div>
                        <strong>Paket Rental</strong>
                        <span>Pilih paket rental sesuai kebutuhan Anda.</span>
                    </a>

                    <a href="{{ route('transaksi.index') }}" class="menu-card">
                        <div class="icon">🧾</div>
                        <strong>Riwayat Transaksi</strong>
                        <span>Lihat riwayat dan status transaksi rental.</span>
                    </a>

                    <a href="{{ route('pembayaran.index') }}" class="menu-card">
                        <div class="icon">💳</div>
                        <strong>Pembayaran</strong>
                        <span>Cek informasi dan status pembayaran.</span>
                    </a>
                </div>
            </div>

            <div class="info-section">
                <div class="info-card">
                    <h3>Informasi Layanan</h3>
                    <p>
                        Dashboard ini digunakan untuk memudahkan pelanggan dalam mengakses layanan rental mobil.
                        Anda dapat melihat data mobil, paket rental, riwayat transaksi, dan pembayaran secara lebih mudah.
                    </p>
                </div>

                <div class="info-card">
                    <h3>Status Akun</h3>

                    <div class="status-list">
                        <div class="status-item">
                            <span>Nama</span>
                            <strong>{{ Auth::user()->name }}</strong>
                        </div>

                        <div class="status-item">
                            <span>Email</span>
                            <strong>{{ Auth::user()->email }}</strong>
                        </div>

                        <div class="status-item">
                            <span>Role</span>
                            <span class="badge">{{ ucfirst(Auth::user()->role) }}</span>
                        </div>

                        <div class="status-item">
                            <span>Status</span>
                            <span class="badge">{{ ucfirst(Auth::user()->status ?? 'Aktif') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

</div>

</body>
</html>