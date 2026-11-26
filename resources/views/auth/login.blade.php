<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin | SembakoKu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, sans-serif;
            color: #111c16;
            background: linear-gradient(125deg, #d7f2e3 0%, #ccebe8 45%, #e3f5d9 100%);
            background-size: 250% 250%;
            animation: loginBgFlow 15s ease-in-out infinite;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
        }
        @keyframes loginBgFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .brand-panel {
            background: linear-gradient(155deg, #091a12 0%, #0e2e20 55%, #065f46 100%);
            color: #ffffff;
            padding: 48px 52px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::after {
            content: '';
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.24), transparent 68%);
            right: -120px;
            bottom: -120px;
            pointer-events: none;
            animation: floatOrb 8s ease-in-out infinite;
        }

        .brand-panel::before {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(52, 211, 153, 0.14), transparent 70%);
            left: -80px;
            top: 22%;
            pointer-events: none;
            animation: floatOrb 10s ease-in-out infinite reverse;
        }

        @keyframes floatOrb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(-14px, -18px) scale(1.06); }
        }
        @keyframes slideFadeIn {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .brand-top {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #10b981, #047857);
            display: grid;
            place-items: center;
            box-shadow: 0 10px 24px rgba(16, 185, 129, 0.35);
        }

        .brand-name {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .hero-copy h2 {
            font-size: 36px;
            line-height: 1.2;
            letter-spacing: -0.03em;
            margin: 0 0 16px;
            max-width: 460px;
        }

        .hero-copy p {
            color: #b7d2c4;
            font-size: 15px;
            line-height: 1.65;
            max-width: 440px;
            margin: 0 0 28px;
        }

        .feature-list {
            display: grid;
            gap: 12px;
            max-width: 420px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 13.5px;
            color: #e6f2ec;
            opacity: 0;
            animation: slideFadeIn .5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            transition: transform .2s ease, background .2s ease;
        }
        .feature-item:nth-child(1) { animation-delay: .12s; }
        .feature-item:nth-child(2) { animation-delay: .22s; }
        .feature-item:nth-child(3) { animation-delay: .32s; }
        .feature-item:hover {
            transform: translateX(4px);
            background: rgba(255, 255, 255, 0.1);
        }

        .feature-dot {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: rgba(16, 185, 129, 0.22);
            color: #34d399;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .brand-footer {
            font-size: 12.5px;
            color: #82a795;
        }

        .auth-panel {
            display: grid;
            place-items: center;
            padding: 36px 24px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid #e2e8e4;
            border-radius: 20px;
            padding: 36px 32px;
            box-shadow: 0 12px 32px rgba(12, 31, 23, 0.06);
            animation: slideFadeIn .48s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .mobile-brand {
            display: none;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            font-weight: 800;
            font-size: 18px;
            color: #0c1f17;
        }

        h1 {
            margin: 0 0 6px;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .subtitle {
            margin: 0 0 24px;
            color: #6b7b72;
            font-size: 14px;
            line-height: 1.5;
        }

        .field { margin-bottom: 18px; }
        label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            color: #33433b;
        }

        .input-wrap {
            position: relative;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cdd7d1;
            border-radius: 11px;
            background: #fbfcfb;
            font-family: inherit;
            font-size: 14px;
            color: #111c16;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        input:focus {
            border-color: #059669;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14);
        }

        .toggle-pw {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #6b7b72;
            cursor: pointer;
            padding: 5px;
            font-size: 12px;
            font-weight: 600;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #55645c;
        }
        .remember label { margin: 0; font-weight: 500; cursor: pointer; }

        .btn-submit {
            width: 100%;
            padding: 13px 16px;
            border: 0;
            border-radius: 11px;
            background: #059669;
            color: #ffffff;
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.25);
            transition: background .15s, transform .15s;
        }
        .btn-submit:hover {
            background: #047857;
            transform: translateY(-1px);
        }

        .alert {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.5;
        }
        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }

        @media (max-width: 900px) {
            body { grid-template-columns: 1fr; }
            .brand-panel { display: none; }
            .mobile-brand { display: flex; }
        }
    </style>
</head>
<body>
    <section class="brand-panel">
        <div class="brand-top">
            <div class="logo-box">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </div>
            <div class="brand-name">SembakoKu</div>
        </div>

        <div class="hero-copy">
            <h2>Kelola stok &amp; transaksi toko sembako dengan presisi.</h2>
            <p>Pantau persediaan gudang, catat penjualan kasir multi-item, cetak struk, dan analisa laba harian dalam satu panel terpadu.</p>

            <div class="feature-list">
                <div class="feature-item">
                    <span class="feature-dot">✓</span>
                    <span>Kasir POS cepat dengan kalkulator kembalian &amp; cetak struk</span>
                </div>
                <div class="feature-item">
                    <span class="feature-dot">✓</span>
                    <span>Notifikasi stok menipis &amp; riwayat mutasi barang masuk</span>
                </div>
                <div class="feature-item">
                    <span class="feature-dot">✓</span>
                    <span>Laporan omzet, estimasi laba bersih &amp; ekspor CSV</span>
                </div>
            </div>
        </div>

        <div class="brand-footer">&copy; {{ date('Y') }} SembakoKu &middot; Sistem Inventaris &amp; Kasir UMKM</div>
    </section>

    <section class="auth-panel">
        <main class="login-card">
            <div class="mobile-brand">
                <div class="logo-box" style="width:36px;height:36px;">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                        <path d="M3 6h18"/>
                    </svg>
                </div>
                <span>SembakoKu</span>
            </div>

            <h1>Masuk ke Panel</h1>
            <p class="subtitle">Silakan masukkan email dan password admin toko Anda.</p>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="email">Email Admin</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           placeholder="admin@sembakoku.com" autocomplete="username" required autofocus>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input id="password" type="password" name="password"
                               placeholder="Masukkan password" autocomplete="current-password" required>
                        <button type="button" class="toggle-pw" onclick="togglePw()">Lihat</button>
                    </div>
                </div>

                <div class="remember">
                    <input type="checkbox" id="remember" name="remember" value="1">
                    <label for="remember">Ingat sesi login saya</label>
                </div>

                <button type="submit" class="btn-submit">Masuk ke Dashboard</button>
            </form>
        </main>
    </section>

    <script>
        function togglePw() {
            const input = document.getElementById('password');
            const btn = document.querySelector('.toggle-pw');
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Sembunyi';
            } else {
                input.type = 'password';
                btn.textContent = 'Lihat';
            }
        }
    </script>
</body>
</html>
