<x-buyer-layout>
    <x-slot name="title">{{ $product->nama_barang }}</x-slot>

    @push('styles')
    <style>
        .back-link {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 13px; color: #64748b; text-decoration: none;
            margin-bottom: 24px; transition: color 0.15s;
        }
        .back-link:hover { color: #F97316; }
        .back-link svg { width: 15px; height: 15px; transition: transform 0.15s; }
        .back-link:hover svg { transform: translateX(-2px); }

        .detail-wrap {
            display: grid; grid-template-columns: 1fr 1fr; gap: 32px; align-items: start;
        }
        @media(max-width: 720px) { .detail-wrap { grid-template-columns: 1fr; } }

        /* Image side */
        .img-main {
            aspect-ratio: 1; border-radius: 20px; overflow: hidden;
            background: #161f30; border: 1px solid rgba(255,255,255,0.07);
            position: relative;
        }
        .img-main img { width: 100%; height: 100%; object-fit: cover; }
        .img-placeholder {
            width: 100%; height: 100%;
            display: flex; align-items: center; justify-content: center;
        }

        /* Info side */
        .info-side { display: flex; flex-direction: column; gap: 0; }

        .info-tag {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;
            margin-bottom: 12px; letter-spacing: 0.03em;
        }
        .tag-cod      { background: rgba(34,197,94,0.12); color: #86efac; border: 1px solid rgba(34,197,94,0.25); }
        .tag-transfer { background: rgba(96,165,250,0.12); color: #93c5fd; border: 1px solid rgba(96,165,250,0.25); }

        .info-name {
            font-family: 'Sora', sans-serif;
            font-size: 24px; font-weight: 800; color: #f1f5f9;
            line-height: 1.3; margin-bottom: 10px;
        }

        .info-price {
            font-family: 'Sora', sans-serif;
            font-size: 28px; font-weight: 700; color: #F97316;
            margin-bottom: 20px;
        }

        .info-divider {
            height: 1px; background: rgba(255,255,255,0.06); margin: 16px 0;
        }

        .info-meta { display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px; }
        .info-meta-row { display: flex; align-items: center; justify-content: space-between; }
        .info-meta-label { font-size: 12px; color: #475569; }
        .info-meta-value { font-size: 13px; font-weight: 600; color: #cbd5e1; }
        .stok-low { color: #f87171 !important; }

        .info-desc-label {
            font-size: 11px; font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.06em; color: #475569; margin-bottom: 8px;
        }
        .info-desc {
            font-size: 14px; color: #94a3b8; line-height: 1.7;
            margin-bottom: 24px;
        }

        /* Qty selector */
        .qty-label {
            font-size: 12px; font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.06em; color: #475569; margin-bottom: 10px;
        }
        .qty-wrap { display: flex; align-items: center; gap: 0; margin-bottom: 20px; width: fit-content; }
        .qty-btn {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            color: #94a3b8; font-size: 18px; font-weight: 300;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            transition: background 0.15s, color 0.15s;
        }
        .qty-btn:first-child { border-radius: 9px 0 0 9px; }
        .qty-btn:last-child  { border-radius: 0 9px 9px 0; }
        .qty-btn:hover { background: rgba(249,115,22,0.1); color: #F97316; }
        .qty-input {
            width: 48px; height: 36px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-left: none; border-right: none;
            color: #f1f5f9; font-family: 'Sora', sans-serif;
            font-size: 14px; font-weight: 600;
            text-align: center; outline: none;
        }

        .btn-checkout {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; height: 48px;
            background: #F97316; color: white;
            font-family: 'Sora', sans-serif; font-size: 15px; font-weight: 700;
            border: none; border-radius: 13px; cursor: pointer; text-decoration: none;
            transition: background 0.15s, transform 0.1s, box-shadow 0.15s;
            box-shadow: 0 6px 20px rgba(249,115,22,0.3);
        }
        .btn-checkout:hover { background: #ea6c0a; transform: translateY(-1px); box-shadow: 0 8px 24px rgba(249,115,22,0.4); }
        .btn-checkout:active { transform: scale(0.98); }

        /* Trust badges */
        .trust-row {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-top: 16px;
        }
        .trust-item {
            display: flex; flex-direction: column; align-items: center; gap: 5px;
            padding: 10px; border-radius: 10px;
            background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.06);
        }
        .trust-item svg { width: 16px; height: 16px; color: #F97316; }
        .trust-item span { font-size: 10px; color: #64748b; text-align: center; line-height: 1.3; }
    </style>
    @endpush

    <a href="{{ route('buyer.home') }}" class="back-link">
        <svg fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <path d="M19 12H5M12 5l-7 7 7 7"/>
        </svg>
        Kembali Belanja
    </a>

    <div class="detail-wrap">

        {{-- Gambar --}}
        <div class="img-main">
            @if($product->gambar)
                <img src="{{ asset('storage/'.$product->gambar) }}" alt="{{ $product->nama_barang }}">
            @else
                <div class="img-placeholder">
                    <svg width="56" height="56" fill="none" stroke="#334155" stroke-width="1"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <path d="M21 15l-5-5L5 21"/>
                    </svg>
                </div>
            @endif
        </div>

        {{-- Info --}}
        <div class="info-side">
            <span class="info-tag {{ $product->jenis_pembayaran === 'COD' ? 'tag-cod' : 'tag-transfer' }}">
                {{ $product->jenis_pembayaran }}
            </span>

            <h1 class="info-name">{{ $product->nama_barang }}</h1>
            <p class="info-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>

            <div class="info-meta">
                <div class="info-meta-row">
                    <span class="info-meta-label">Stok tersedia</span>
                    <span class="info-meta-value {{ $product->stok < 5 ? 'stok-low' : '' }}">
                        {{ $product->stok }} unit{{ $product->stok < 5 ? ' — hampir habis!' : '' }}
                    </span>
                </div>
                <div class="info-meta-row">
                    <span class="info-meta-label">Metode pembayaran</span>
                    <span class="info-meta-value">{{ $product->jenis_pembayaran }}</span>
                </div>
            </div>

            <div class="info-divider"></div>

            @if($product->deskripsi)
                <p class="info-desc-label">Deskripsi Produk</p>
                <p class="info-desc">{{ $product->deskripsi }}</p>
            @endif

            <a href="{{ route('buyer.checkout', $product->id) }}" class="btn-checkout">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 001.99 1.61h9.72a2 2 0 001.99-1.61L23 6H6"/>
                </svg>
                Beli Sekarang
            </a>

            <div class="trust-row">
                <div class="trust-item">
                    <svg fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                    <span>Transaksi Aman</span>
                </div>
                <div class="trust-item">
                    <svg fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <rect x="1" y="3" width="15" height="13" rx="2"/>
                        <path d="M16 8h4a2 2 0 012 2v6a2 2 0 01-2 2h-1"/>
                        <circle cx="6.5" cy="18.5" r="2.5"/>
                        <circle cx="18.5" cy="18.5" r="2.5"/>
                    </svg>
                    <span>Pengiriman Cepat</span>
                </div>
                <div class="trust-item">
                    <svg fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    <span>Kualitas Terjamin</span>
                </div>
            </div>
        </div>
    </div>

</x-buyer-layout>