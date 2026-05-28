<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Rental Mobil Perusahaan')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<<<<<<< HEAD

    <style>
        .user-box {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .user-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #2563eb;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 20px;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            line-height: 1.4;
        }

        .logout-form {
            margin: 0;
        }

        .logout-btn {
            background: #dc2626;
            color: #ffffff;
            border: none;
            padding: 10px 14px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .logout-btn:hover {
            background: #b91c1c;
        }
    </style>
=======
>>>>>>> b5f53bc857b4b3bd93a3347a185752fdb8da528a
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

<<<<<<< HEAD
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
=======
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
>>>>>>> b5f53bc857b4b3bd93a3347a185752fdb8da528a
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
<<<<<<< HEAD
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>

                <div class="user-info">
                    <strong>{{ Auth::user()->name ?? 'Admin Rental' }}</strong>
                    <span>{{ ucfirst(Auth::user()->role ?? 'Administrator') }}</span>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="logout-btn">
                        Logout
                    </button>
                </form>
=======
                <div class="user-avatar">A</div>
                <div class="user-info">
                    <strong>Admin Rental</strong>
                    <span>Administrator</span>
                </div>
>>>>>>> b5f53bc857b4b3bd93a3347a185752fdb8da528a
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