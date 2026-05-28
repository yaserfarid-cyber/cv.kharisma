<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard User') | Rental Mobil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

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

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 270px;
            background: linear-gradient(180deg, #0f172a, #111827);
            color: white;
            padding: 28px 20px;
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
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            color: white;
            box-shadow: 0 8px 18px rgba(34, 197, 94, 0.35);
        }

        .brand-text h2 {
            font-size: 22px;
            line-height: 1.1;
            margin-bottom: 4px;
        }

        .brand-text p {
            color: #cbd5e1;
            font-size: 13px;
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
            margin-left: 270px;
            width: calc(100% - 270px);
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
            gap: 18px;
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

        .hero {
            background: linear-gradient(135deg, #1d4ed8, #0f766e);
            color: white;
            border-radius: 26px;
            padding: 32px;
            margin-bottom: 25px;
            box-shadow: 0 18px 40px rgba(29, 78, 216, 0.22);
        }

        .hero h2 {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .hero p {
            font-size: 15px;
            color: rgba(255,255,255,0.92);
            line-height: 1.7;
            max-width: 800px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.07);
            border: 1px solid #eef2f7;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 35px rgba(15, 23, 42, 0.12);
        }

        .stat-icon {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: #ecfdf5;
            color: #16a34a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 16px;
        }

        .stat-card h3 {
            font-size: 17px;
            color: #475569;
            margin-bottom: 10px;
        }

        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .stat-card p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .section-card {
            background: white;
            border-radius: 24px;
            padding: 26px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.07);
            border: 1px solid #eef2f7;
            margin-bottom: 25px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .section-header h2 {
            font-size: 26px;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .section-header p {
            color: #64748b;
            font-size: 14px;
        }

        .search-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 22px;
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

        .btn {
            border: none;
            padding: 14px 20px;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-blue {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
        }

        .btn-green {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: white;
        }

        .btn-light {
            background: #e2e8f0;
            color: #0f172a;
        }

        .btn:hover {
            transform: translateY(-2px);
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

        .package-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 22px;
        }

        .package-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.07);
            border: 1px solid #eef2f7;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }

        .package-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 35px rgba(15, 23, 42, 0.12);
        }

        .package-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            height: 6px;
            width: 100%;
            background: linear-gradient(135deg, #16a34a, #2563eb);
        }

        .package-code {
            display: inline-block;
            background: #eff6ff;
            color: #1d4ed8;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .package-card h3 {
            font-size: 24px;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .package-card p {
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .price {
            font-size: 30px;
            font-weight: bold;
            color: #16a34a;
            margin-bottom: 8px;
        }

        .duration {
            color: #475569;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th {
            background: #f8fafc;
            text-align: left;
            padding: 15px;
            color: #334155;
            font-size: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
            font-size: 14px;
        }

        tr:hover td {
            background: #f8fafc;
        }

        .badge {
            padding: 7px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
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
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-logo">KJ</div>
            <div class="brand-text">
                <h2>Kharisma Jaya</h2>
                <p>Customer Rental System</p>
            </div>
        </div>

        <div class="menu-title">Menu User</div>

        <a href="{{ route('customer.dashboard') }}" class="nav-link {{ request()->routeIs('customer.dashboard') || request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <span>🏠</span> Dashboard
        </a>

        <a href="{{ route('customer.mobil.index') }}" class="nav-link {{ request()->routeIs('customer.mobil.*') ? 'active' : '' }}">
            <span>🚗</span> Daftar Mobil
        </a>

        <a href="{{ route('customer.paket.index') }}" class="nav-link {{ request()->routeIs('customer.paket.*') ? 'active' : '' }}">
            <span>📦</span> Paket Rental
        </a>

        <a href="{{ route('customer.transaksi.index') }}" class="nav-link {{ request()->routeIs('customer.transaksi.*') ? 'active' : '' }}">
            <span>🧾</span> Transaksi
        </a>

        <a href="{{ route('customer.pembayaran.index') }}" class="nav-link {{ request()->routeIs('customer.pembayaran.*') ? 'active' : '' }}">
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
                <h1>@yield('page_title', 'Dashboard User')</h1>
                <p>@yield('page_subtitle', 'Ringkasan aktivitas dan layanan rental mobil Anda')</p>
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

        @yield('content')
    </main>

</div>

</body>
</html>