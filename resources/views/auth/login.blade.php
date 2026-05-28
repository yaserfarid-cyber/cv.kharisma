<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Rental Mobil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(34, 197, 94, 0.35), transparent 30%),
                radial-gradient(circle at bottom right, rgba(59, 130, 246, 0.35), transparent 32%),
                linear-gradient(135deg, #0f172a, #1e3a8a 48%, #0f766e);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: #0f172a;
        }

        .background-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(2px);
            opacity: 0.35;
            animation: float 7s ease-in-out infinite;
        }

        .shape-1 {
            width: 260px;
            height: 260px;
            background: #22c55e;
            top: -80px;
            left: -70px;
        }

        .shape-2 {
            width: 330px;
            height: 330px;
            background: #3b82f6;
            right: -100px;
            bottom: -100px;
            animation-delay: 1.5s;
        }

        .shape-3 {
            width: 120px;
            height: 120px;
            background: #facc15;
            right: 18%;
            top: 13%;
            opacity: 0.18;
            animation-delay: 2.3s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-22px);
            }
        }

        .page {
            width: 100%;
            max-width: 1100px;
            padding: 24px;
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr 430px;
            gap: 38px;
            align-items: center;
        }

        .hero-side {
            color: white;
            padding: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 34px;
        }

        .brand-logo {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: 900;
            backdrop-filter: blur(10px);
        }

        .brand-text h1 {
            font-size: 28px;
            margin-bottom: 4px;
        }

        .brand-text p {
            color: rgba(255, 255, 255, 0.78);
            font-size: 14px;
        }

        .hero-side h2 {
            font-size: 48px;
            line-height: 1.12;
            margin-bottom: 18px;
            max-width: 620px;
        }

        .hero-side .desc {
            font-size: 16px;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.84);
            max-width: 590px;
            margin-bottom: 28px;
        }

        .feature-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            max-width: 590px;
        }

        .feature-item {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 18px;
            padding: 16px;
            backdrop-filter: blur(10px);
        }

        .feature-item strong {
            display: block;
            margin-bottom: 6px;
            font-size: 15px;
        }

        .feature-item span {
            color: rgba(255, 255, 255, 0.75);
            font-size: 13px;
            line-height: 1.5;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            width: 100%;
            padding: 34px;
            border-radius: 28px;
            box-shadow: 0 30px 70px rgba(15, 23, 42, 0.35);
            border: 1px solid rgba(255,255,255,0.55);
            backdrop-filter: blur(18px);
            animation: cardIn 0.7s ease;
        }

        @keyframes cardIn {
            from {
                opacity: 0;
                transform: translateY(18px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .login-header {
            text-align: center;
            margin-bottom: 26px;
        }

        .login-icon {
            width: 76px;
            height: 76px;
            border-radius: 24px;
            margin: 0 auto 16px;
            background: linear-gradient(135deg, #2563eb, #16a34a);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            box-shadow: 0 16px 28px rgba(37, 99, 235, 0.25);
        }

        .login-header h2 {
            font-size: 30px;
            color: #1e3a8a;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #64748b;
            font-size: 15px;
        }

        .alert-error,
        .alert-success {
            padding: 13px 15px;
            border-radius: 14px;
            margin-bottom: 16px;
            font-size: 14px;
            line-height: 1.5;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-weight: 800;
            color: #1e293b;
            font-size: 14px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 17px;
        }

        input {
            width: 100%;
            padding: 14px 14px 14px 44px;
            border-radius: 15px;
            border: 1px solid #cbd5e1;
            outline: none;
            font-size: 15px;
            color: #0f172a;
            background: #f8fafc;
            transition: 0.25s;
        }

        input:focus {
            border-color: #2563eb;
            background: white;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.13);
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 14px;
            color: #2563eb;
            font-weight: 800;
        }

        .error-text {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .login-button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #1d4ed8, #16a34a);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            cursor: pointer;
            font-weight: 900;
            transition: 0.3s;
            box-shadow: 0 14px 26px rgba(37, 99, 235, 0.22);
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 32px rgba(37, 99, 235, 0.32);
        }

        .login-button:active {
            transform: scale(0.98);
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #475569;
            font-size: 14px;
        }

        .register-link a {
            color: #1d4ed8;
            font-weight: 900;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .info-login {
            margin-top: 22px;
            background: #f1f5f9;
            padding: 16px;
            border-radius: 16px;
            font-size: 13px;
            color: #334155;
            border: 1px solid #e2e8f0;
            line-height: 1.6;
        }

        .info-login b {
            color: #0f172a;
        }

        @media (max-width: 920px) {
            body {
                overflow: auto;
            }

            .page {
                grid-template-columns: 1fr;
                max-width: 520px;
            }

            .hero-side {
                display: none;
            }
        }

        @media (max-width: 520px) {
            .login-card {
                padding: 26px 20px;
                border-radius: 22px;
            }

            .login-header h2 {
                font-size: 25px;
            }
        }
    </style>
</head>
<body>

    <div class="background-shape shape-1"></div>
    <div class="background-shape shape-2"></div>
    <div class="background-shape shape-3"></div>

    <main class="page">
        <section class="hero-side">
            <div class="brand">
                <div class="brand-logo">KJ</div>
                <div class="brand-text">
                    <h1>Kharisma Jaya</h1>
                    <p>Customer & Company Rental System</p>
                </div>
            </div>

            <h2>Kelola Rental Mobil Lebih Cepat dan Profesional</h2>

            <p class="desc">
                Masuk ke sistem untuk mengakses dashboard, data kendaraan, paket rental,
                transaksi, pembayaran, pengembalian, dan laporan operasional rental mobil.
            </p>

            <div class="feature-list">
                <div class="feature-item">
                    <strong>🚗 Armada Terdata</strong>
                    <span>Pantau mobil tersedia, disewa, dan servis secara rapi.</span>
                </div>

                <div class="feature-item">
                    <strong>💳 Pembayaran</strong>
                    <span>Kelola status pembayaran dan laporan keuangan rental.</span>
                </div>

                <div class="feature-item">
                    <strong>🧾 Transaksi</strong>
                    <span>Data transaksi rental lebih mudah dicari dan dipantau.</span>
                </div>

                <div class="feature-item">
                    <strong>📊 Laporan</strong>
                    <span>Lihat rekap operasional untuk kebutuhan administrasi.</span>
                </div>
            </div>
        </section>

        <section class="login-card">
            <div class="login-header">
                <div class="login-icon">🚘</div>
                <h2>Login Rental Mobil</h2>
                <p>Silakan masuk sesuai akun Anda</p>
            </div>

            @if(session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Email</label>
                    <div class="input-wrap">
                        <span class="input-icon">✉️</span>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            autocomplete="email"
                        >
                    </div>
                    @error('email')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrap">
                        <span class="input-icon">🔒</span>
                        <input
                            id="passwordInput"
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                        >
                        <button type="button" class="password-toggle" onclick="togglePassword()">
                            Lihat
                        </button>
                    </div>
                    @error('password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="login-button">
                    Login
                </button>
            </form>

            <div class="register-link">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar di sini</a>
            </div>

            <div class="info-login">
                <b>Contoh akun:</b><br>
                Admin: admin@gmail.com<br>
                User: karyawan@gmail.com<br>
                Password: password
            </div>
        </section>
    </main>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('passwordInput');
            const button = document.querySelector('.password-toggle');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                button.textContent = 'Sembunyi';
            } else {
                passwordInput.type = 'password';
                button.textContent = 'Lihat';
            }
        }
    </script>

</body>
</html>