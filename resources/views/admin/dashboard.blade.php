<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f4f6f8;
        }

        .navbar {
            background: #1e3c72;
            color: white;
            padding: 16px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h3 {
            margin: 0;
        }

        .logout-btn {
            background: #dc3545;
            border: none;
            color: white;
            padding: 9px 15px;
            border-radius: 6px;
            cursor: pointer;
        }

        .container {
            padding: 30px;
        }

        .welcome {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        .card h4 {
            margin: 0 0 10px;
            color: #555;
        }

        .card h2 {
            margin: 0;
            color: #1e3c72;
        }

        .menu {
            margin-top: 25px;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        .menu a {
            display: inline-block;
            margin: 8px 8px 8px 0;
            padding: 10px 14px;
            background: #1e3c72;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        @media(max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .navbar {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h3>Dashboard Admin</h3>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="logout-btn" type="submit">Logout</button>
        </form>
    </div>

    <div class="container">
        <div class="welcome">
            <h2>Selamat datang, {{ Auth::user()->name }}</h2>
            <p>Anda login sebagai <b>{{ Auth::user()->role }}</b>.</p>
        </div>

        <div class="cards">
            <div class="card">
                <h4>Total Mobil</h4>
                <h2>Data Mobil</h2>
            </div>

            <div class="card">
                <h4>Total Paket</h4>
                <h2>Data Paket</h2>
            </div>

            <div class="card">
                <h4>Transaksi</h4>
                <h2>Data Rental</h2>
            </div>

            <div class="card">
                <h4>Pembayaran</h4>
                <h2>Data Bayar</h2>
            </div>
        </div>

        <div class="menu">
            <h3>Menu Admin</h3>
            <a href="#">Manajemen Mobil</a>
            <a href="#">Data Paket</a>
            <a href="#">Data Pelanggan</a>
            <a href="#">Data Transaksi</a>
            <a href="#">Data Pembayaran</a>
        </div>
    </div>

</body>
</html>