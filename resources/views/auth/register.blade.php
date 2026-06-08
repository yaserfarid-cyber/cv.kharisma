<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun - Rental Mobil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-card {
            width: 430px;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            margin: 0;
            color: #0f172a;
        }

        p {
            text-align: center;
            color: #64748b;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            margin-bottom: 14px;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error-text {
            color: #dc2626;
            font-size: 13px;
            margin-top: -8px;
            margin-bottom: 10px;
        }

        .login-link {
            margin-top: 18px;
            text-align: center;
            font-size: 14px;
            color: #64748b;
        }

        .login-link a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-card">
    <h2>Daftar Akun</h2>
    <p>Buat akun baru sebagai customer rental mobil</p>

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap">
        @error('name')
            <div class="error-text">{{ $message }}</div>
        @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email">
        @error('email')
            <div class="error-text">{{ $message }}</div>
        @enderror

        <label>No HP</label>
        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="Masukkan nomor HP">
        @error('no_hp')
            <div class="error-text">{{ $message }}</div>
        @enderror

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password">
        @error('password')
            <div class="error-text">{{ $message }}</div>
        @enderror

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation" placeholder="Ulangi password">

        <button type="submit">Daftar Sekarang</button>
    </form>

    <div class="login-link">
        Sudah punya akun?
        <a href="{{ route('login') }}">Login di sini</a>
    </div>
</div>

</body>
</html>