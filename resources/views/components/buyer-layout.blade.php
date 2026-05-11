<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'ShopBuy') }} — {{ $title ?? 'Belanja' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --orange: #F97316;
            --orange-dim: rgba(249,115,22,0.12);
            --navy: #0C1322;
            --navy-mid: #111827;
            --navy-card: #161f30;
            --navy-card2: #1a2540;
            --border: rgba(255,255,255,0.07);
            --border-hover: rgba(249,115,22,0.35);
            --text-1: #F1F5F9;
            --text-2: #94A3B8;
            --text-3: #475569;
            --font-display: 'Sora', sans-serif;
            --font-body: 'DM Sans', sans-serif;
        }
        html { scroll-behavior: smooth; }
        body {
            font-family: var(--font-body);
            background: var(--navy);
            color: var(--text-1);
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .navbar {
            position: sticky; top: 0; z-index: 50;
            height: 60px;
            background: rgba(12,19,34,0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center;
        }
        .navbar-inner {
            max-width: 1200px; margin: 0 auto;
            width: 100%; padding: 0 20px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
        }
        .brand {
            display: flex; align-items: center; gap: 8px;
            text-decoration: none; flex-shrink: 0;
        }
        .brand-icon {
            width: 32px; height: 32px;
            background: var(--orange); border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
        }
        .brand-name {
            font-family: var(--font-display);
            font-size: 17px; font-weight: 700;
            color: var(--text-1);
        }
        .brand-name span { color: var(--orange); }

        /* search bar */
        .search-wrap {
            flex: 1; max-width: 400px;
            position: relative;
        }
        .search-wrap svg {
            position: absolute; left: 12px; top: 50%;
            transform: translateY(-50%);
            width: 15px; height: 15px; color: var(--text-3);
            pointer-events: none;
        }
        .search-input {
            width: 100%; height: 38px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text-1);
            font-family: var(--font-body);
            font-size: 13px;
            padding: 0 14px 0 36px;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }
        .search-input::placeholder { color: var(--text-3); }
        .search-input:focus {
            border-color: var(--orange);
            background: rgba(249,115,22,0.06);
        }

        /* nav links */
        .nav-links { display: flex; align-items: center; gap: 4px; }
        .nav-link {
            display: flex; align-items: center; gap: 6px;
            padding: 6px 12px; border-radius: 9px;
            font-size: 13px; font-weight: 500;
            color: var(--text-2);
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }
        .nav-link:hover { background: rgba(255,255,255,0.05); color: var(--text-1); }
        .nav-link.active { background: var(--orange-dim); color: var(--orange); }
        .nav-link svg { width: 15px; height: 15px; }

        /* avatar dropdown */
        .avatar-btn {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            display: flex; align-items: center; justify-content: center;
            font-family: var(--font-display);
            font-size: 12px; font-weight: 700; color: white;
            cursor: pointer; border: none; flex-shrink: 0;
        }

        /* ── Main content ── */
        .main { max-width: 1200px; margin: 0 auto; padding: 32px 20px 64px; }

        /* ── Buttons ── */
        .btn-orange {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 0 20px; height: 44px;
            background: var(--orange); color: white;
            font-family: var(--font-display);
            font-size: 14px; font-weight: 600;
            border: none; border-radius: 11px; cursor: pointer;
            text-decoration: none;
            transition: background 0.15s, transform 0.1s, box-shadow 0.15s;
            box-shadow: 0 4px 16px rgba(249,115,22,0.3);
        }
        .btn-orange:hover { background: #ea6c0a; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(249,115,22,0.4); }
        .btn-orange:active { transform: scale(0.98); }

        .btn-ghost {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 0 20px; height: 44px;
            background: rgba(255,255,255,0.05); color: var(--text-2);
            font-family: var(--font-display);
            font-size: 14px; font-weight: 600;
            border: 1px solid var(--border); border-radius: 11px; cursor: pointer;
            text-decoration: none;
            transition: background 0.15s, color 0.15s, border-color 0.15s;
        }
        .btn-ghost:hover { background: rgba(255,255,255,0.08); color: var(--text-1); border-color: rgba(255,255,255,0.15); }

        /* ── Status badges ── */
        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 600;
        }
        .badge-dot { width: 6px; height: 6px; border-radius: 50%; }
        .badge-pending  { background: rgba(250,204,21,0.15); color: #fde047; }
        .badge-proses   { background: rgba(96,165,250,0.15); color: #93c5fd; }
        .badge-packing  { background: rgba(129,140,248,0.15); color: #a5b4fc; }
        .badge-kirim    { background: rgba(251,146,60,0.15);  color: #fdba74; }
        .badge-selesai  { background: rgba(74,222,128,0.15);  color: #86efac; }

        /* ── Flash message ── */
        .flash {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 16px; border-radius: 12px; margin-bottom: 24px;
            font-size: 13px;
        }
        .flash-success { background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.2); color: #86efac; }
        .flash-error   { background: rgba(239,68,68,0.1);  border: 1px solid rgba(239,68,68,0.2);  color: #fca5a5; }
    </style>
    @stack('styles')
</head>
<body>

{{-- Navbar --}}
<nav class="navbar">
    <div class="navbar-inner">
        <a href="{{ route('buyer.home') }}" class="brand">
            <div class="brand-icon">
                <svg width="17" height="17" fill="none" stroke="white" stroke-width="2.2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 01-8 0"/>
                </svg>
            </div>
            <span class="brand-name">shop<span>buy</span></span>
        </a>

        {{-- Search --}}
        <form action="{{ route('buyer.home') }}" method="GET" class="search-wrap" style="display:none;" id="searchForm">
            <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                 stroke-linejoin="round" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
            </svg>
            <input class="search-input" type="text" name="q"
                   value="{{ request('q') }}" placeholder="Cari produk...">
        </form>

        <div class="nav-links">
            <a href="{{ route('buyer.home') }}" class="nav-link {{ request()->routeIs('buyer.home') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                     stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                Beranda
            </a>
            <a href="{{ route('buyer.riwayat') }}" class="nav-link {{ request()->routeIs('buyer.riwayat') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                     stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Pesanan
            </a>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link" style="background:none;border:none;cursor:pointer;font-family:inherit;">
                    <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Keluar
                </button>
            </form>

            <div class="avatar-btn">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
        </div>
    </div>
</nav>

{{-- Page content --}}
<main class="main">
    {{ $slot }}
</main>

@stack('scripts')
</body>
</html>