<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Rental Mobil Perusahaan')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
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

        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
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

        <a   href="{{ route('pembayaran.index') }}" class="{{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">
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

        <a href="#">
            <span>📄</span> Invoice
        </a>

        <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <span>📊</span> Laporan Rental
        </a>

        <a href="#">
            <span>📈</span> Laporan Keuangan
        </a>

        <div class="menu-title">Sistem</div>

        <a href="#">
            <span>👤</span> Manajemen User
        </a>

        <a href="#">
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
                <div class="user-avatar">A</div>
                <div class="user-info">
                    <strong>Admin Rental</strong>
                    <span>Administrator</span>
                </div>
            </div>
        </header>

        <section class="content">
            @if(session('success'))
                <div class="alert">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </section>
    </main>

</div>

</body>
</html>