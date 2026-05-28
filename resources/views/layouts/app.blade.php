<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Rental Mobil Perusahaan')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #0f172a;
        }

        a {
            text-decoration: none;
        }

        .app {
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            width: 280px;
            background: #0f172a;
            color: white;
            padding: 24px 18px;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 30px;
            padding-bottom: 22px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }

        .brand-logo {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 24px;
            color: white;
        }

        .brand-text h2 {
            font-size: 20px;
            margin-bottom: 6px;
        }

        .brand-text span {
            color: #cbd5e1;
            font-size: 13px;
            line-height: 1.4;
        }

        .menu-title {
            color: #94a3b8;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
            margin: 24px 0 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e2e8f0;
            padding: 14px 16px;
            border-radius: 13px;
            margin-bottom: 8px;
            font-size: 15px;
            transition: 0.25s;
        }

        .sidebar a:hover {
            background: #1e293b;
            transform: translateX(3px);
        }

        .sidebar a.active {
            background: #1d4ed8;
            color: white;
            font-weight: bold;
        }

        .main {
            margin-left: 280px;
            width: calc(100% - 280px);
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 22px 34px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .topbar-title h1 {
            font-size: 28px;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .topbar-title p {
            color: #64748b;
            font-size: 15px;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .user-avatar {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: #2563eb;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 22px;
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

        .logout-form button {
            border: none;
            background: #dc2626;
            color: white;
            padding: 13px 20px;
            border-radius: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.25s;
        }

        .logout-form button:hover {
            background: #b91c1c;
            transform: translateY(-2px);
        }

        .content {
            padding: 34px;
        }

        .alert {
            background: #dcfce7;
            color: #166534;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            border: 1px solid #bbf7d0;
        }

        .card {
            background: white;
            border-radius: 22px;
            padding: 28px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            margin-bottom: 24px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .card-header h2 {
            font-size: 24px;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .card-header p {
            color: #64748b;
            font-size: 14px;
        }

        .search-form {
            display: flex;
            gap: 12px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .search-form input {
            flex: 1;
            min-width: 260px;
            padding: 14px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-size: 15px;
            outline: none;
            background: #f8fafc;
        }

        .search-form input:focus {
            border-color: #2563eb;
            background: white;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .search-form button,
        .btn-primary,
        .btn-reset,
        .btn-edit,
        .btn-delete,
        .btn-detail,
        .btn-print {
            border: none;
            padding: 12px 18px;
            border-radius: 12px;
            font-weight: bold;
            cursor: pointer;
            display: inline-block;
            text-align: center;
            font-size: 14px;
        }

        .search-form button,
        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-reset {
            background: #e2e8f0;
            color: #0f172a;
        }

        .btn-edit {
            background: #f59e0b;
            color: white;
        }

        .btn-delete {
            background: #dc2626;
            color: white;
        }

        .btn-detail {
            background: #0ea5e9;
            color: white;
        }

        .btn-print {
            background: #16a34a;
            color: white;
        }

        .table-responsive {
            overflow-x: auto;
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        thead {
            background: #f1f5f9;
        }

        th {
            padding: 15px 14px;
            text-align: left;
            color: #334155;
            font-size: 14px;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 15px 14px;
            color: #334155;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            vertical-align: middle;
        }

        tbody tr:hover td {
            background: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-green {
            background: #dcfce7;
            color: #15803d;
        }

        .badge-blue {
            background: #dbeafe;
            color: #2563eb;
        }

        .badge-yellow {
            background: #fef3c7;
            color: #b45309;
        }

        .badge-red {
            background: #fee2e2;
            color: #dc2626;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border-radius: 22px;
            padding: 24px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        .stat-card .icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: #eff6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 16px;
        }

        .stat-card h3 {
            color: #64748b;
            font-size: 15px;
            margin-bottom: 10px;
        }

        .stat-card p {
            font-size: 30px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .stat-card span {
            color: #64748b;
            font-size: 14px;
        }

        .action-group {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        @media(max-width: 900px) {
            .app {
                flex-direction: column;
            }

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="app">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-logo">KJ</div>
            <div class="brand-text">
                <h2>KHARISMA JAYA</h2>
                <span>Company Management System</span>
            </div>
        </div>

        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('owner.dashboard') || request()->routeIs('karyawan.dashboard') ? 'active' : '' }}">
            <span>🏠</span> Dashboard
        </a>

        <a href="{{ route('mobil.index') }}" class="{{ request()->routeIs('mobil.*') ? 'active' : '' }}">
            <span>🚗</span> Manajemen Mobil
        </a>

        <a href="{{ route('pelanggan.index') }}" class="{{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
            <span>👥</span> Data Pelanggan
        </a>

        <a href="{{ route('paket.index') }}" class="{{ request()->routeIs('paket.*') ? 'active' : '' }}">
            <span>📦</span> Paket Rental
        </a>

        <a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
            <span>🧾</span> Transaksi Rental
        </a>

        <div class="menu-title">Operasional</div>

        <a href="{{ route('pembayaran.index') }}" class="{{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">
            <span>💳</span> Pembayaran
        </a>

        <a href="{{ route('pengembalian.index') }}" class="{{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
            <span>↩️</span> Pengembalian
        </a>

        <a href="{{ route('denda.index') }}" class="{{ request()->routeIs('denda.*') ? 'active' : '' }}">
            <span>⚠️</span> Denda & Kerusakan
        </a>

        <a href="{{ route('servis.index') }}" class="{{ request()->routeIs('servis.*') ? 'active' : '' }}">
            <span>🛠️</span> Servis Kendaraan
        </a>

        <div class="menu-title">Dokumen & Laporan</div>

        <a href="{{ route('invoice.index') }}" class="{{ request()->routeIs('invoice.*') ? 'active' : '' }}">
            <span>📄</span> Invoice
        </a>

        <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.index') ? 'active' : '' }}">
            <span>📊</span> Laporan Rental
        </a>

        <a href="{{ route('laporan.keuangan') }}" class="{{ request()->routeIs('laporan.keuangan') ? 'active' : '' }}">
            <span>📈</span> Laporan Keuangan
        </a>

        <div class="menu-title">Sistem</div>

        <a href="{{ route('manajemen-user.index') }}" class="{{ request()->routeIs('manajemen-user.*') ? 'active' : '' }}">
            <span>👤</span> Manajemen User
        </a>

        <a href="{{ route('pengaturan.index') }}" class="{{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
            <span>⚙️</span> Pengaturan
        </a>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="topbar-title">
                <h1>@yield('page_title', 'Dashboard')</h1>
                <p>@yield('page_subtitle', 'Sistem informasi manajemen rental mobil perusahaan')</p>
            </div>

            <div class="user-box">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>

                <div class="user-info">
                    <strong>{{ Auth::user()->name ?? 'Admin Rental' }}</strong>
                    <span>{{ ucfirst(Auth::user()->role ?? 'Admin') }}</span>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </header>

        <section class="content">
            @if(session('success'))
                <div class="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert" style="background:#fee2e2;color:#991b1b;border-color:#fecaca;">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </section>
    </main>

</div>

</body>
</html>