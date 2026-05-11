<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Vendora</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --v-blue: #2563EB;
            --v-blue-light: #3B82F6;
            --v-blue-xlight: #DBEAFE;
            --v-purple: #7C3AED;
            --v-purple-light: #8B5CF6;
            --v-purple-xlight: #EDE9FE;
            --v-indigo: #4F46E5;
            --v-white: #ffffff;
            --v-bg: #F5F7FF;
            --v-ink: #0F172A;
            --v-ink-soft: #334155;
            --v-muted: #94A3B8;
            --v-border: #E2E8F0;
        }

        html, body {
            height: 100%;
            font-family: 'Nunito', sans-serif;
            background: var(--v-bg);
            overflow: hidden;
        }

        .page {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* ─── LEFT: dark art panel ─── */
        .art-side {
            width: 52%;
            position: relative;
            background: #080C24;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 52px 48px;
        }

        .art-side::before {
            content: '';
            position: absolute; inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 10%, rgba(79,70,229,0.55) 0%, transparent 55%),
                radial-gradient(ellipse 60% 70% at 85% 80%, rgba(37,99,235,0.45) 0%, transparent 55%),
                radial-gradient(ellipse 50% 50% at 50% 50%, rgba(124,58,237,0.18) 0%, transparent 60%);
            animation: meshShift 8s ease-in-out infinite alternate;
        }
        @keyframes meshShift {
            0%   { opacity: 1; transform: scale(1); }
            100% { opacity: 0.85; transform: scale(1.04); }
        }

        .art-side::after {
            content: '';
            position: absolute; inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,0.06) 1px, transparent 1px);
            background-size: 28px 28px;
        }

        /* animated blobs */
        .blob {
            position: absolute;
            border-radius: 50%;
            animation: blobFloat 6s ease-in-out infinite;
        }
        .blob-1 { width: 220px; height: 220px; top: 8%; right: 5%; background: linear-gradient(135deg, rgba(99,102,241,0.55), rgba(37,99,235,0.25)); animation-delay: 0s; }
        .blob-2 { width: 140px; height: 140px; top: 38%; left: 8%; background: linear-gradient(135deg, rgba(124,58,237,0.45), rgba(99,102,241,0.2)); animation-delay: -2s; }
        .blob-3 { width: 90px; height: 90px; top: 62%; right: 18%; background: linear-gradient(135deg, rgba(59,130,246,0.55), rgba(124,58,237,0.25)); animation-delay: -4s; }
        @keyframes blobFloat {
            0%,100% { transform: translateY(0) scale(1); }
            50%      { transform: translateY(-18px) scale(1.05); }
        }

        /* glass stat cards */
        .glass-card {
            position: absolute;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-radius: 20px;
            animation: cardFloat 7s ease-in-out infinite;
            z-index: 3;
        }
        .gc-1 { top: 12%; left: 10%; padding: 16px 20px; animation-delay: -1s; }
        .gc-2 { top: 42%; right: 8%; padding: 14px 18px; animation-delay: -3.5s; }
        .gc-3 { top: 68%; left: 14%; padding: 13px 16px; animation-delay: -5s; }
        @keyframes cardFloat {
            0%,100% { transform: translateY(0) rotate(-0.8deg); }
            50%      { transform: translateY(-10px) rotate(0.8deg); }
        }
        .gc-label { font-size: 10px; font-weight: 700; color: rgba(255,255,255,0.42); text-transform: uppercase; letter-spacing: 0.12em; margin-bottom: 5px; }
        .gc-value { font-size: 19px; font-weight: 800; color: white; font-family: 'Outfit', sans-serif; }
        .gc-value span { font-size: 11px; font-weight: 600; color: #86EFAC; margin-left: 5px; }
        .gc-sub { font-size: 10px; color: rgba(255,255,255,0.32); margin-top: 3px; }
        .gc-live { display: inline-flex; align-items: center; gap: 5px; }
        .gc-live-dot { width: 6px; height: 6px; border-radius: 50%; background: #4ADE80; animation: pulseDot 2s infinite; flex-shrink: 0; }
        @keyframes pulseDot { 0%,100% { opacity:1; } 50% { opacity:0.35; } }

        /* bottom copy */
        .art-bottom { position: relative; z-index: 5; }
        .art-tag {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.14);
            border-radius: 50px; padding: 5px 14px;
            font-size: 10px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase;
            color: rgba(255,255,255,0.6); margin-bottom: 20px;
        }
        .art-tag-dot { width: 5px; height: 5px; border-radius: 50%; background: #60A5FA; }
        .art-heading {
            font-family: 'Outfit', sans-serif;
            font-size: 42px; font-weight: 800; line-height: 1.1;
            color: white; letter-spacing: -1.5px; margin-bottom: 16px;
        }
        .art-heading em {
            font-style: normal;
            background: linear-gradient(90deg, #93C5FD, #C4B5FD);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .art-desc { font-size: 14px; color: rgba(255,255,255,0.38); line-height: 1.8; max-width: 380px; margin-bottom: 36px; }
        .art-stats { display: flex; gap: 32px; }
        .stat-num { font-family: 'Outfit', sans-serif; font-size: 26px; font-weight: 800; color: white; }
        .stat-lbl { font-size: 11px; color: rgba(255,255,255,0.38); margin-top: 2px; }
        .stat-sep { width: 1px; background: rgba(255,255,255,0.1); align-self: stretch; }

        /* ─── RIGHT: form panel ─── */
        .form-side {
            width: 48%;
            background: var(--v-white);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 0 56px;
            position: relative;
            overflow: hidden;
        }
        .form-side::before {
            content: ''; position: absolute; top: -60px; right: -60px;
            width: 220px; height: 220px; border-radius: 50%;
            background: radial-gradient(circle, rgba(124,58,237,0.06) 0%, transparent 70%);
        }
        .form-side::after {
            content: ''; position: absolute; bottom: -50px; left: -50px;
            width: 170px; height: 170px; border-radius: 50%;
            background: radial-gradient(circle, rgba(37,99,235,0.05) 0%, transparent 70%);
        }

        .form-inner { max-width: 380px; width: 100%; position: relative; z-index: 1; }

        /* brand */
        .form-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 44px; }
        .form-brand-mark {
            width: 38px; height: 38px; border-radius: 12px;
            background: linear-gradient(135deg, var(--v-blue), var(--v-purple));
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 6px 18px rgba(99,102,241,0.35);
        }
        .form-brand-name { font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 800; color: var(--v-ink); letter-spacing: -0.5px; }
        .form-brand-name span { background: linear-gradient(135deg, var(--v-blue), var(--v-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        /* heading */
        .form-title { font-family: 'Outfit', sans-serif; font-size: 30px; font-weight: 800; color: var(--v-ink); letter-spacing: -0.8px; margin-bottom: 6px; }
        .form-subtitle { font-size: 14px; color: var(--v-muted); margin-bottom: 32px; }
        .form-subtitle a { color: var(--v-indigo); font-weight: 700; text-decoration: none; transition: color 0.2s; }
        .form-subtitle a:hover { color: var(--v-purple); }

        /* alerts */
        .error-banner {
            display: flex; align-items: flex-start; gap: 10px;
            background: #FEF2F2; border: 1px solid #FECACA;
            border-radius: 14px; padding: 13px 15px; margin-bottom: 20px;
        }
        .error-banner svg { flex-shrink: 0; width: 15px; height: 15px; color: #EF4444; margin-top: 1px; }
        .error-banner p { font-size: 12px; color: #DC2626; line-height: 1.5; }
        .status-banner { background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 14px; padding: 13px 15px; margin-bottom: 20px; }
        .status-banner p { font-size: 12px; color: #16A34A; }

        /* field */
        .field { margin-bottom: 16px; }
        .field-label { font-size: 11px; font-weight: 700; color: var(--v-ink-soft); letter-spacing: 0.07em; text-transform: uppercase; margin-bottom: 8px; display: block; }

        .input-pill { position: relative; display: flex; align-items: center; }
        .input-pill-icon {
            position: absolute; left: 16px;
            display: flex; align-items: center;
            color: var(--v-muted); pointer-events: none; transition: color 0.2s;
        }
        .input-pill-icon svg { width: 16px; height: 16px; }
        .input-pill input {
            width: 100%; height: 52px;
            border: 2px solid var(--v-border); border-radius: 16px;
            background: #FAFBFF; color: var(--v-ink);
            font-family: 'Nunito', sans-serif; font-size: 14px; font-weight: 500;
            padding: 0 48px 0 46px; outline: none;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
        }
        .input-pill input::placeholder { color: var(--v-muted); font-weight: 400; }
        .input-pill input:focus { border-color: var(--v-blue); background: #F8FAFF; box-shadow: 0 0 0 4px rgba(37,99,235,0.09); }
        .input-pill input:focus + .input-pill-icon { color: var(--v-blue); }
        .input-pill input.has-error { border-color: #EF4444; }

        .toggle-pw {
            position: absolute; right: 14px;
            background: none; border: none; cursor: pointer;
            color: var(--v-muted); display: flex; align-items: center;
            padding: 5px; border-radius: 8px;
            transition: color 0.15s, background 0.15s;
        }
        .toggle-pw:hover { color: var(--v-blue); background: var(--v-blue-xlight); }
        .toggle-pw svg { width: 15px; height: 15px; }

        .field-error { font-size: 11px; color: #EF4444; margin-top: 5px; }

        .options-row { display: flex; align-items: center; justify-content: space-between; margin: 20px 0 24px; }
        .check-label { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .check-label input[type="checkbox"] { width: 17px; height: 17px; accent-color: var(--v-indigo); cursor: pointer; }
        .check-label span { font-size: 13px; color: var(--v-ink-soft); }
        .link-forgot { font-size: 13px; font-weight: 700; color: var(--v-purple); text-decoration: none; transition: opacity 0.15s; }
        .link-forgot:hover { opacity: 0.7; }

        /* submit */
        .btn-submit {
            width: 100%; height: 54px;
            background: linear-gradient(135deg, var(--v-blue) 0%, var(--v-purple) 100%);
            color: white; font-family: 'Outfit', sans-serif; font-size: 15px; font-weight: 700; letter-spacing: 0.02em;
            border: none; border-radius: 16px; cursor: pointer;
            position: relative; overflow: hidden;
            box-shadow: 0 8px 28px rgba(79,70,229,0.38);
            transition: transform 0.18s, box-shadow 0.18s, filter 0.18s;
            margin-bottom: 28px;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-submit::before { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, rgba(255,255,255,0.14) 0%, transparent 50%); }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 14px 36px rgba(79,70,229,0.46); filter: brightness(1.06); }
        .btn-submit:active { transform: scale(0.98); }
        .btn-submit svg { width: 18px; height: 18px; }

        /* divider */
        .divider { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
        .divider-line { flex: 1; height: 1px; background: var(--v-border); }
        .divider span { font-size: 12px; color: var(--v-muted); }

        /* social */
        .social-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 28px; }
        .btn-social {
            height: 48px; border: 2px solid var(--v-border); border-radius: 14px;
            background: white; font-family: 'Nunito', sans-serif; font-size: 13px; font-weight: 700;
            color: var(--v-ink-soft); cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s, color 0.2s;
        }
        .btn-social:hover { border-color: var(--v-blue); background: var(--v-blue-xlight); box-shadow: 0 4px 14px rgba(37,99,235,0.1); color: var(--v-blue); }
        .btn-social svg { width: 18px; height: 18px; }

        .form-footer { text-align: center; font-size: 13px; color: var(--v-muted); }
        .form-footer a { color: var(--v-indigo); font-weight: 700; text-decoration: none; }
        .form-footer a:hover { color: var(--v-purple); }

        @media (max-width: 900px) {
            .art-side { display: none; }
            .form-side { width: 100%; padding: 40px 28px; align-items: center; }
            html, body { overflow: auto; }
        }
    </style>
</head>
<body>
<div class="page">

    {{-- LEFT PANEL --}}
    <div class="art-side">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>

        <div class="glass-card gc-1">
            <div class="gc-label">Total Penjualan</div>
            <div class="gc-value">Rp 2,4M <span>↑ 18%</span></div>
            <div class="gc-sub">Update hari ini</div>
        </div>
        <div class="glass-card gc-2">
            <div class="gc-label"><span class="gc-live"><span class="gc-live-dot"></span>Pengguna Aktif</span></div>
            <div class="gc-value">48.203</div>
            <div class="gc-sub">Online sekarang</div>
        </div>
        <div class="glass-card gc-3">
            <div class="gc-label">Pesanan Masuk</div>
            <div class="gc-value">1.847 <span>hari ini</span></div>
            <div class="gc-sub">⚡ Diproses otomatis</div>
        </div>

        <div class="art-bottom">
            <div class="art-tag"><span class="art-tag-dot"></span> Platform E-Commerce #1</div>
            <h1 class="art-heading">Jual & Beli<br>Lebih <em>Mudah</em><br>dari Sebelumnya.</h1>
            <p class="art-desc">Vendora hadir untuk mempermudah transaksi bisnis Anda — dari produk lokal hingga skala nasional, semua dalam satu platform.</p>
            <div class="art-stats">
                <div><div class="stat-num">50K+</div><div class="stat-lbl">Produk Aktif</div></div>
                <div class="stat-sep"></div>
                <div><div class="stat-num">99,8%</div><div class="stat-lbl">Uptime Sistem</div></div>
                <div class="stat-sep"></div>
                <div><div class="stat-num">24/7</div><div class="stat-lbl">Support Aktif</div></div>
            </div>
        </div>
    </div>

    {{-- RIGHT PANEL --}}
    <div class="form-side">
        <div class="form-inner">

            <div class="form-brand">
                <div class="form-brand-mark">
                    <svg width="18" height="18" fill="none" stroke="white" stroke-width="2.3"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 01-8 0"/>
                    </svg>
                </div>
                <span class="form-brand-name">Ven<span>dora</span></span>
            </div>

            <h1 class="form-title">Masuk ke Akun</h1>
            <p class="form-subtitle">Belum punya akun? <a href="{{ route('register') }}">Daftar gratis →</a></p>

            @if ($errors->any())
            <div class="error-banner">
                <svg fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <div>@foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
            </div>
            @endif

            @if (session('status'))
            <div class="status-banner"><p>{{ session('status') }}</p></div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label class="field-label" for="email">Alamat Email</label>
                    <div class="input-pill">
                        <input id="email" name="email" type="email"
                               value="{{ old('email') }}" placeholder="nama@email.com"
                               autocomplete="email" required
                               class="{{ $errors->has('email') ? 'has-error' : '' }}">
                        <div class="input-pill-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </div>
                    </div>
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label class="field-label" for="password">Kata Sandi</label>
                    <div class="input-pill">
                        <input id="password" name="password" type="password"
                               placeholder="Minimal 8 karakter"
                               autocomplete="current-password" required
                               class="{{ $errors->has('password') ? 'has-error' : '' }}">
                        <div class="input-pill-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <rect x="3" y="11" width="18" height="11" rx="2"/>
                                <path d="M7 11V7a5 5 0 0110 0v4"/>
                            </svg>
                        </div>
                        <button type="button" class="toggle-pw" onclick="togglePw()">
                            <svg id="eyeIcon" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="options-row">
                    <label class="check-label">
                        <input type="checkbox" name="remember" id="remember-me">
                        <span>Ingat saya</span>
                    </label>
                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="link-forgot">Lupa sandi?</a>
                    @endif
                </div>

                <button type="submit" class="btn-submit">
                    <svg fill="none" stroke="currentColor" stroke-width="2.2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/>
                        <polyline points="10 17 15 12 10 7"/>
                        <line x1="15" y1="12" x2="3" y2="12"/>
                    </svg>
                    Masuk Sekarang
                </button>
            </form>

            <div class="divider">
                <div class="divider-line"></div>
                <span>atau lanjutkan dengan</span>
                <div class="divider-line"></div>
            </div>

            <div class="social-row">
                <button class="btn-social" type="button">
                    <svg viewBox="0 0 24 24">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    Google
                </button>
                <button class="btn-social" type="button">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="#1877F2">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                    Facebook
                </button>
            </div>

            <div class="form-footer">
                Belum punya akun? <a href="{{ route('register') }}">Daftar Gratis Sekarang</a>
            </div>

        </div>
    </div>

</div>

<script>
    function togglePw() {
        const inp = document.getElementById('password');
        const ico = document.getElementById('eyeIcon');
        if (inp.type === 'password') {
            inp.type = 'text';
            ico.innerHTML = `<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>`;
        } else {
            inp.type = 'password';
            ico.innerHTML = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
        }
    }

    // focus icon sync
    document.querySelectorAll('.input-pill input').forEach(inp => {
        const icon = inp.closest('.input-pill').querySelector('.input-pill-icon');
        if (!icon) return;
        inp.addEventListener('focus', () => icon.style.color = '#2563EB');
        inp.addEventListener('blur',  () => icon.style.color = '');
    });
</script>
</body>
</html>