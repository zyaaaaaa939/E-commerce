<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — SnapBuy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --orange: #F97316;
            --orange-hover: #ea6c0a;
            --orange-dim: rgba(249,115,22,0.1);
            --orange-glow: rgba(249,115,22,0.25);
            --white: #ffffff;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-700: #334155;
            --navy: #0f1e35;
            --navy-mid: #162032;
        }
        html, body { height: 100%; font-family: 'DM Sans', sans-serif; }

        .page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
        @media(max-width: 768px) {
            .page { grid-template-columns: 1fr; }
            .left-panel { display: none; }
        }

        /* ══ LEFT PANEL ══ */
        .left-panel {
            background: var(--navy);
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px 40px;
            overflow: hidden;
        }

        /* grid bg */
        .left-panel::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* orange orb */
        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -120px; left: -120px;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(249,115,22,0.18) 0%, transparent 65%);
            pointer-events: none;
        }

        .left-orb-top {
            position: absolute;
            top: -80px; right: -80px;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(249,115,22,0.1) 0%, transparent 65%);
        }

        .left-content {
            position: relative; z-index: 1;
            display: flex; flex-direction: column;
            align-items: center; text-align: center; gap: 0;
        }

        /* brand */
        .brand {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 48px;
        }
        .brand-icon {
            width: 40px; height: 40px; border-radius: 12px;
            background: var(--orange);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 20px var(--orange-glow);
        }
        .brand-name {
            font-family: 'Sora', sans-serif;
            font-size: 22px; font-weight: 800; color: var(--white);
        }
        .brand-name span { color: var(--orange); }

        /* illustration */
        .illustration {
            width: 100%; max-width: 340px;
            margin-bottom: 36px;
            animation: float 4s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        .left-title {
            font-family: 'Sora', sans-serif;
            font-size: 24px; font-weight: 800;
            color: var(--white); line-height: 1.3;
            margin-bottom: 10px;
        }
        .left-title span { color: var(--orange); }
        .left-sub {
            font-size: 14px; color: rgba(255,255,255,0.4);
            line-height: 1.6; max-width: 300px;
        }

        /* floating badges */
        .badge-float {
            position: absolute; z-index: 2;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            backdrop-filter: blur(12px);
            border-radius: 12px; padding: 10px 14px;
            display: flex; align-items: center; gap: 8px;
            animation: floatBadge 5s ease-in-out infinite;
        }
        .badge-float-1 {
            top: 18%; left: 6%;
            animation-delay: 0s;
        }
        .badge-float-2 {
            bottom: 22%; right: 6%;
            animation-delay: -2.5s;
        }
        @keyframes floatBadge {
            0%, 100% { transform: translateY(0) rotate(-1deg); }
            50% { transform: translateY(-8px) rotate(1deg); }
        }
        .badge-float-icon {
            width: 28px; height: 28px; border-radius: 8px;
            background: var(--orange-dim);
            display: flex; align-items: center; justify-content: center;
        }
        .badge-float-icon svg { width: 14px; height: 14px; color: var(--orange); }
        .badge-float-text p:first-child { font-size: 11px; font-weight: 600; color: rgba(255,255,255,0.8); }
        .badge-float-text p:last-child  { font-size: 10px; color: rgba(255,255,255,0.35); }

        /* ══ RIGHT PANEL ══ */
        .right-panel {
            background: var(--white);
            display: flex; align-items: center; justify-content: center;
            padding: 40px 32px;
        }

        .form-wrap {
            width: 100%; max-width: 400px;
        }

        .form-head {
            margin-bottom: 28px;
        }
        .form-head h1 {
            font-family: 'Sora', sans-serif;
            font-size: 26px; font-weight: 800;
            color: var(--navy); margin-bottom: 6px;
        }
        .form-head p {
            font-size: 14px; color: var(--gray-500);
        }
        .form-head p a {
            color: var(--orange); font-weight: 600;
            text-decoration: none;
            transition: opacity 0.15s;
        }
        .form-head p a:hover { opacity: 0.75; }

        /* inputs */
        .field { margin-bottom: 18px; }
        .field label {
            display: block;
            font-size: 12px; font-weight: 600;
            color: var(--gray-700);
            letter-spacing: 0.03em;
            margin-bottom: 8px;
        }
        .input-wrap { position: relative; }
        .input-wrap svg.input-icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            width: 16px; height: 16px; color: var(--gray-400);
            pointer-events: none;
            transition: color 0.2s;
        }
        .input-wrap input {
            width: 100%; height: 48px;
            border: 1.5px solid var(--gray-200);
            border-radius: 12px;
            background: var(--gray-50);
            color: var(--navy);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            padding: 0 14px 0 44px;
            outline: none;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
        }
        .input-wrap input::placeholder { color: var(--gray-400); font-size: 13px; }
        .input-wrap input:focus {
            border-color: var(--orange);
            background: #fff8f4;
            box-shadow: 0 0 0 3px rgba(249,115,22,0.1);
        }
        .input-wrap input:focus ~ svg.input-icon { color: var(--orange); }
        .input-wrap input.error { border-color: #ef4444; }

        /* toggle password */
        .toggle-pw {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: var(--gray-400); padding: 0;
            display: flex; align-items: center;
            transition: color 0.15s;
        }
        .toggle-pw:hover { color: var(--orange); }
        .toggle-pw svg { width: 16px; height: 16px; }

        /* error */
        .field-error { font-size: 11px; color: #ef4444; margin-top: 5px; }

        /* error banner */
        .error-banner {
            display: flex; align-items: flex-start; gap: 10px;
            background: #fef2f2; border: 1px solid #fecaca;
            border-radius: 12px; padding: 12px 14px;
            margin-bottom: 18px;
        }
        .error-banner svg { flex-shrink: 0; margin-top: 1px; width: 15px; height: 15px; color: #ef4444; }
        .error-banner p { font-size: 12px; color: #dc2626; line-height: 1.5; }

        /* status banner */
        .status-banner {
            background: #f0fdf4; border: 1px solid #bbf7d0;
            border-radius: 12px; padding: 12px 14px;
            margin-bottom: 18px;
        }
        .status-banner p { font-size: 12px; color: #16a34a; }

        /* remember + forgot */
        .row-options {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 22px;
        }
        .remember {
            display: flex; align-items: center; gap: 8px; cursor: pointer;
        }
        .remember input[type="checkbox"] {
            width: 16px; height: 16px;
            accent-color: var(--orange); cursor: pointer;
        }
        .remember span { font-size: 13px; color: var(--gray-500); }
        .forgot-link {
            font-size: 13px; font-weight: 600;
            color: var(--orange); text-decoration: none;
            transition: opacity 0.15s;
        }
        .forgot-link:hover { opacity: 0.7; }

        /* button */
        .btn-login {
            width: 100%; height: 50px;
            background: var(--orange); color: white;
            font-family: 'Sora', sans-serif;
            font-size: 15px; font-weight: 700;
            border: none; border-radius: 13px; cursor: pointer;
            position: relative; overflow: hidden;
            transition: background 0.15s, transform 0.1s, box-shadow 0.15s;
            box-shadow: 0 6px 20px rgba(249,115,22,0.35);
            margin-bottom: 22px;
        }
        .btn-login::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 55%);
        }
        .btn-login:hover {
            background: var(--orange-hover);
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(249,115,22,0.45);
        }
        .btn-login:active { transform: scale(0.98); }

        /* divider */
        .divider {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 18px;
        }
        .divider-line { flex: 1; height: 1px; background: var(--gray-200); }
        .divider span { font-size: 12px; color: var(--gray-400); white-space: nowrap; }

        /* register link */
        .register-row {
            text-align: center; margin-top: 24px;
            font-size: 13px; color: var(--gray-500);
        }
        .register-row a {
            color: var(--orange); font-weight: 600;
            text-decoration: none; transition: opacity 0.15s;
        }
        .register-row a:hover { opacity: 0.7; }

        /* trust row */
        .trust-row {
            display: flex; align-items: center; justify-content: center;
            gap: 16px; margin-top: 20px; padding-top: 20px;
            border-top: 1px solid var(--gray-100);
        }
        .trust-item {
            display: flex; align-items: center; gap: 5px;
            font-size: 11px; color: var(--gray-400);
        }
        .trust-item svg { width: 13px; height: 13px; color: var(--orange); }
    </style>
</head>
<body>
<div class="page">

    {{-- ══ LEFT PANEL ══ --}}
    <div class="left-panel">
        <div class="left-orb-top"></div>

        {{-- Floating badge 1 --}}
        <div class="badge-float badge-float-1">
            <div class="badge-float-icon">
                <svg fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 01-8 0"/>
                </svg>
            </div>
            <div class="badge-float-text">
                <p>124 Produk</p>
                <p>Tersedia sekarang</p>
            </div>
        </div>

        {{-- Floating badge 2 --}}
        <div class="badge-float badge-float-2">
            <div class="badge-float-icon">
                <svg fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="badge-float-text">
                <p>Transaksi Aman</p>
                <p>100% terjamin</p>
            </div>
        </div>

        <div class="left-content">
            {{-- Brand --}}
            <div class="brand">
                <div class="brand-icon">
                    <svg width="20" height="20" fill="none" stroke="white" stroke-width="2.2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 01-8 0"/>
                    </svg>
                </div>
                <span class="brand-name">Snap<span>buy</span></span>
            </div>

            {{-- SVG Illustration --}}
            <svg class="illustration" viewBox="0 0 400 320" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Ground shadow -->
                <ellipse cx="200" cy="295" rx="130" ry="14" fill="rgba(0,0,0,0.25)"/>

                <!-- Road/platform -->
                <rect x="60" y="275" width="280" height="20" rx="10" fill="#1a2d4a"/>
                <rect x="100" y="282" width="40" height="4" rx="2" fill="rgba(255,255,255,0.1)"/>
                <rect x="180" y="282" width="40" height="4" rx="2" fill="rgba(255,255,255,0.1)"/>
                <rect x="260" y="282" width="40" height="4" rx="2" fill="rgba(255,255,255,0.1)"/>

                <!-- Building body -->
                <rect x="110" y="140" width="180" height="140" rx="8" fill="#1e3a5f"/>
                <rect x="110" y="140" width="180" height="140" rx="8" fill="url(#buildGrad)"/>

                <!-- Building roof -->
                <polygon points="95,145 200,75 305,145" fill="#F97316"/>
                <polygon points="95,145 200,75 305,145" fill="url(#roofGrad)"/>
                <!-- Roof ridge -->
                <line x1="200" y1="75" x2="200" y2="145" stroke="rgba(255,255,255,0.15)" stroke-width="2"/>

                <!-- Roof decoration -->
                <circle cx="200" cy="72" r="8" fill="white" opacity="0.9"/>
                <circle cx="200" cy="72" r="4" fill="#F97316"/>

                <!-- Door -->
                <rect x="172" y="215" width="56" height="65" rx="6" fill="#0f1e35"/>
                <rect x="172" y="215" width="56" height="65" rx="6" fill="url(#doorGrad)"/>
                <!-- Door knob -->
                <circle cx="220" cy="248" r="3" fill="#F97316"/>
                <!-- Door arch -->
                <path d="M172 225 Q200 205 228 225" stroke="rgba(249,115,22,0.4)" stroke-width="2" fill="none"/>

                <!-- Windows -->
                <!-- Left window -->
                <rect x="124" y="175" width="50" height="45" rx="5" fill="#0a1628"/>
                <rect x="124" y="175" width="50" height="45" rx="5" fill="url(#winGrad)"/>
                <line x1="149" y1="175" x2="149" y2="220" stroke="rgba(255,255,255,0.1)" stroke-width="1.5"/>
                <line x1="124" y1="197" x2="174" y2="197" stroke="rgba(255,255,255,0.1)" stroke-width="1.5"/>
                <!-- Window glow -->
                <rect x="126" y="177" width="21" height="19" rx="2" fill="rgba(249,115,22,0.15)"/>
                <rect x="151" y="177" width="21" height="19" rx="2" fill="rgba(249,115,22,0.25)"/>

                <!-- Right window -->
                <rect x="226" y="175" width="50" height="45" rx="5" fill="#0a1628"/>
                <rect x="226" y="175" width="50" height="45" rx="5" fill="url(#winGrad)"/>
                <line x1="251" y1="175" x2="251" y2="220" stroke="rgba(255,255,255,0.1)" stroke-width="1.5"/>
                <line x1="226" y1="197" x2="276" y2="197" stroke="rgba(255,255,255,0.1)" stroke-width="1.5"/>
                <rect x="228" y="177" width="21" height="19" rx="2" fill="rgba(249,115,22,0.2)"/>
                <rect x="253" y="177" width="21" height="19" rx="2" fill="rgba(249,115,22,0.1)"/>

                <!-- Shopping bag character -->
                <!-- Bag body -->
                <rect x="155" y="230" width="50" height="44" rx="8" fill="#F97316"/>
                <rect x="155" y="230" width="50" height="44" rx="8" fill="url(#bagGrad)"/>
                <!-- Bag handle -->
                <path d="M168 230 Q168 218 180 218 Q192 218 192 230" stroke="#0f1e35" stroke-width="4" stroke-linecap="round" fill="none"/>
                <!-- Bag S letter -->
                <text x="180" y="258" font-family="Sora, sans-serif" font-size="18" font-weight="800"
                      fill="white" text-anchor="middle" opacity="0.9">S</text>
                <!-- Bag face eyes -->
                <circle cx="172" cy="244" r="3.5" fill="white"/>
                <circle cx="188" cy="244" r="3.5" fill="white"/>
                <circle cx="173" cy="244.5" r="1.5" fill="#0f1e35"/>
                <circle cx="189" cy="244.5" r="1.5" fill="#0f1e35"/>
                <!-- Bag smile -->
                <path d="M171 252 Q180 258 189 252" stroke="white" stroke-width="2" stroke-linecap="round" fill="none"/>

                <!-- Delivery scooter left side -->
                <g transform="translate(42, 220)">
                    <!-- body -->
                    <ellipse cx="30" cy="38" rx="16" ry="8" fill="#162840" opacity="0.6"/>
                    <rect x="8" y="10" width="45" height="24" rx="8" fill="#1e3a5f"/>
                    <rect x="12" y="14" width="37" height="16" rx="5" fill="#243f6a"/>
                    <!-- box on scooter -->
                    <rect x="30" y="4" width="26" height="18" rx="4" fill="#F97316"/>
                    <line x1="43" y1="4" x2="43" y2="22" stroke="rgba(255,255,255,0.3)" stroke-width="1.5"/>
                    <line x1="30" y1="13" x2="56" y2="13" stroke="rgba(255,255,255,0.3)" stroke-width="1.5"/>
                    <!-- wheels -->
                    <circle cx="15" cy="38" r="9" fill="#0f1e35"/>
                    <circle cx="15" cy="38" r="5" fill="#1e3a5f"/>
                    <circle cx="15" cy="38" r="2" fill="#F97316"/>
                    <circle cx="48" cy="38" r="9" fill="#0f1e35"/>
                    <circle cx="48" cy="38" r="5" fill="#1e3a5f"/>
                    <circle cx="48" cy="38" r="2" fill="#F97316"/>
                    <!-- handlebar -->
                    <rect x="2" y="12" width="8" height="3" rx="1.5" fill="#F97316"/>
                </g>

                <!-- Stars / sparkles -->
                <g opacity="0.7">
                    <circle cx="68" cy="100" r="2.5" fill="#F97316"/>
                    <circle cx="332" cy="95" r="2" fill="white"/>
                    <circle cx="350" cy="160" r="3" fill="#F97316"/>
                    <circle cx="55" cy="185" r="2" fill="white"/>
                    <!-- sparkle cross -->
                    <path d="M320 120 L320 128 M316 124 L324 124" stroke="rgba(249,115,22,0.6)" stroke-width="2" stroke-linecap="round"/>
                    <path d="M75 150 L75 158 M71 154 L79 154" stroke="rgba(255,255,255,0.3)" stroke-width="2" stroke-linecap="round"/>
                </g>

                <!-- Defs -->
                <defs>
                    <linearGradient id="buildGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="rgba(255,255,255,0.05)"/>
                        <stop offset="100%" stop-color="rgba(0,0,0,0.2)"/>
                    </linearGradient>
                    <linearGradient id="roofGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="rgba(255,255,255,0.2)"/>
                        <stop offset="100%" stop-color="rgba(0,0,0,0.1)"/>
                    </linearGradient>
                    <linearGradient id="doorGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="rgba(255,255,255,0.05)"/>
                        <stop offset="100%" stop-color="rgba(0,0,0,0.3)"/>
                    </linearGradient>
                    <linearGradient id="winGrad" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="rgba(249,115,22,0.08)"/>
                        <stop offset="100%" stop-color="rgba(255,255,255,0.02)"/>
                    </linearGradient>
                    <linearGradient id="bagGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="rgba(255,255,255,0.2)"/>
                        <stop offset="100%" stop-color="rgba(0,0,0,0.15)"/>
                    </linearGradient>
                </defs>
            </svg>

            <h2 class="left-title">Belanja <span>Mudah</span> &<br>Terpercaya</h2>
            <p class="left-sub">Temukan ribuan produk pilihan. Pesan sekarang, diterima besok.</p>
        </div>
    </div>

    {{-- ══ RIGHT PANEL ══ --}}
    <div class="right-panel">
        <div class="form-wrap">

            <div class="form-head">
                <h1>Selamat Datang 👋</h1>
                <p>Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
            </div>

            {{-- Error --}}
            @if ($errors->any())
                <div class="error-banner">
                    <svg fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <div>
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (session('status'))
                <div class="status-banner">
                    <p>{{ session('status') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-wrap">
                        <input id="email" name="email" type="email"
                               value="{{ old('email') }}"
                               placeholder="contoh@email.com"
                               autocomplete="email" required
                               class="{{ $errors->has('email') ? 'error' : '' }}">
                        <svg class="input-icon" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </div>
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                {{-- Password --}}
                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <div class="input-wrap">
                        <input id="password" name="password" type="password"
                               placeholder="••••••••"
                               autocomplete="current-password" required
                               class="{{ $errors->has('password') ? 'error' : '' }}">
                        <svg class="input-icon" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                        <button type="button" class="toggle-pw" onclick="togglePassword()" id="toggleBtn">
                            <svg id="eyeIcon" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                {{-- Options --}}
                <div class="row-options">
                    <label class="remember">
                        <input type="checkbox" name="remember" id="remember-me">
                        <span>Ingat saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Lupa kata sandi?</a>
                    @endif
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-login">Masuk</button>

            </form>

            {{-- Divider --}}
            <div class="divider">
                <div class="divider-line"></div>
                <span>atau daftar dengan</span>
                <div class="divider-line"></div>
            </div>

            {{-- Register link --}}
            <div class="register-row">
                Belum punya akun? <a href="{{ route('register') }}">Daftar Gratis</a>
            </div>

            {{-- Trust --}}
            <div class="trust-row">
                <div class="trust-item">
                    <svg fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                    Aman & Terpercaya
                </div>
                <div class="trust-item">
                    <svg fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                        <path d="M7 11V7a5 5 0 0110 0v4"/>
                    </svg>
                    Data Terenkripsi
                </div>
                <div class="trust-item">
                    <svg fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    Transaksi Aman
                </div>
            </div>

        </div>
    </div>

</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon  = document.getElementById('eyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = `
                <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/>
                <line x1="1" y1="1" x2="23" y2="23"/>`;
        } else {
            input.type = 'password';
            icon.innerHTML = `
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>`;
        }
    }

    // focus icon color sync
    document.querySelectorAll('.input-wrap input').forEach(input => {
        const icon = input.parentElement.querySelector('.input-icon');
        if (!icon) return;
        input.addEventListener('focus', () => icon.style.color = '#F97316');
        input.addEventListener('blur',  () => icon.style.color = '');
    });
</script>
</body>
</html>