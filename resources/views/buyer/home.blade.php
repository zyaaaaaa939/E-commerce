<x-buyer-layout>
    <x-slot name="title">Belanja</x-slot>

    @push('styles')
    <style>
        .hero {
            position: relative;
            background: linear-gradient(135deg, #161f30 0%, #1a2540 100%);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 20px;
            padding: 40px 40px;
            margin-bottom: 36px;
            overflow: hidden;
            display: flex; align-items: center; justify-content: space-between; gap: 24px;
        }
        .hero::before {
            content: '';
            position: absolute; top: -80px; right: -80px;
            width: 300px; height: 300px; border-radius: 50%;
            background: radial-gradient(circle, rgba(249,115,22,0.15) 0%, transparent 70%);
        }
        .hero-grid {
            position: absolute; inset: 0;
            background-image: linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 32px 32px;
        }
        .hero-content { position: relative; z-index: 1; }
        .hero-tag {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(249,115,22,0.12); border: 1px solid rgba(249,115,22,0.25);
            color: #fb923c; font-size: 11px; font-weight: 600;
            padding: 4px 10px; border-radius: 20px; margin-bottom: 12px;
            letter-spacing: 0.04em; text-transform: uppercase;
        }
        .hero h1 {
            font-family: 'Sora', sans-serif;
            font-size: 28px; font-weight: 800;
            line-height: 1.2; margin-bottom: 10px;
        }
        .hero h1 span { color: #F97316; }
        .hero p { font-size: 14px; color: #64748b; max-width: 360px; line-height: 1.6; }
        .hero-badge {
            position: relative; z-index: 1;
            display: flex; flex-direction: column; align-items: center; gap: 4px;
            background: rgba(249,115,22,0.1); border: 1px solid rgba(249,115,22,0.2);
            border-radius: 16px; padding: 20px 28px; text-align: center; flex-shrink: 0;
        }
        .hero-badge-num {
            font-family: 'Sora', sans-serif;
            font-size: 32px; font-weight: 800; color: #F97316; line-height: 1;
        }
        .hero-badge-label { font-size: 12px; color: #64748b; }

        /* filter / sort bar */
        .filter-bar {
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px; margin-bottom: 20px; flex-wrap: wrap;
        }
        .filter-bar-left { display: flex; align-items: center; gap: 8px; }
        .search-box {
            position: relative;
        }
        .search-box svg {
            position: absolute; left: 11px; top: 50%; transform: translateY(-50%);
            width: 14px; height: 14px; color: #475569;
        }
        .search-box input {
            height: 38px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 10px; color: #f1f5f9;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px; padding: 0 14px 0 34px;
            outline: none; width: 220px;
            transition: border-color 0.2s, background 0.2s;
        }
        .search-box input::placeholder { color: #475569; }
        .search-box input:focus { border-color: #F97316; background: rgba(249,115,22,0.05); }

        .sort-select {
            height: 38px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 10px; color: #94a3b8;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px; padding: 0 12px;
            outline: none; cursor: pointer;
            transition: border-color 0.2s;
        }
        .sort-select:focus { border-color: #F97316; }

        .results-count { font-size: 13px; color: #475569; }

        /* product grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 16px;
        }

        .product-card {
            background: #161f30;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 16px; overflow: hidden;
            text-decoration: none;
            display: flex; flex-direction: column;
            transition: border-color 0.2s, transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
            animation: fadeUp 0.4s ease both;
        }
        .product-card:hover {
            border-color: rgba(249,115,22,0.35);
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.4), 0 0 0 1px rgba(249,115,22,0.1);
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .product-img {
            position: relative;
            width: 100%; aspect-ratio: 1;
            background: #1a2540; overflow: hidden;
        }
        .product-img img {
            width: 100%; height: 100%; object-fit: cover;
            transition: transform 0.3s;
        }
        .product-card:hover .product-img img { transform: scale(1.05); }
        .product-img-placeholder {
            width: 100%; height: 100%;
            display: flex; align-items: center; justify-content: center;
        }
        .product-img-badge {
            position: absolute; top: 8px; left: 8px;
            font-size: 10px; font-weight: 600; padding: 3px 8px;
            border-radius: 20px; backdrop-filter: blur(8px);
        }
        .badge-cod     { background: rgba(34,197,94,0.2);  color: #86efac; border: 1px solid rgba(34,197,94,0.3); }
        .badge-transfer { background: rgba(96,165,250,0.2); color: #93c5fd; border: 1px solid rgba(96,165,250,0.3); }

        .product-body { padding: 14px; display: flex; flex-direction: column; gap: 4px; flex: 1; }
        .product-name {
            font-size: 13px; font-weight: 600; color: #e2e8f0;
            line-height: 1.4; display: -webkit-box;
            -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .product-price {
            font-family: 'Sora', sans-serif;
            font-size: 15px; font-weight: 700; color: #F97316; margin-top: 4px;
        }
        .product-footer {
            display: flex; align-items: center; justify-content: space-between;
            margin-top: auto; padding-top: 10px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        .product-stok { font-size: 11px; color: #475569; }
        .product-stok-low { color: #f87171; }
        .btn-beli {
            display: inline-flex; align-items: center; justify-content: center;
            width: 30px; height: 30px; border-radius: 8px;
            background: rgba(249,115,22,0.15); color: #F97316;
            border: 1px solid rgba(249,115,22,0.25);
            transition: background 0.15s, transform 0.1s;
        }
        .product-card:hover .btn-beli { background: #F97316; color: white; }

        /* empty state */
        .empty-state {
            display: flex; flex-direction: column; align-items: center;
            padding: 80px 20px; text-align: center; gap: 12px;
        }
        .empty-icon {
            width: 64px; height: 64px; border-radius: 20px;
            background: rgba(255,255,255,0.04);
            display: flex; align-items: center; justify-content: center;
        }
        .empty-state h3 { font-family: 'Sora', sans-serif; font-size: 16px; color: #475569; }
        .empty-state p  { font-size: 13px; color: #334155; }

        /* pagination */
        .pagination-wrap { margin-top: 32px; display: flex; justify-content: center; }
        .pagination-wrap .pagination { display: flex; gap: 4px; }
        .pagination-wrap span, .pagination-wrap a {
            display: flex; align-items: center; justify-content: center;
            width: 36px; height: 36px; border-radius: 10px;
            font-size: 13px; font-weight: 500;
            border: 1px solid rgba(255,255,255,0.07);
            color: #64748b; text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }
        .pagination-wrap a:hover { background: rgba(249,115,22,0.1); color: #F97316; border-color: rgba(249,115,22,0.3); }
        .pagination-wrap span[aria-current] {
            background: rgba(249,115,22,0.15); color: #F97316;
            border-color: rgba(249,115,22,0.3); font-weight: 700;
        }
    </style>
    @endpush

    {{-- Flash --}}
    @if(session('success'))
        <div class="flash flash-success">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Hero --}}
    <div class="hero">
        <div class="hero-grid"></div>
        <div class="hero-content">
            <div class="hero-tag">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                Produk Pilihan
            </div>
            <h1>Temukan Produk<br><span>Terbaik</span> untuk Kamu</h1>
            <p>Belanja mudah, cepat, dan aman. Ribuan produk tersedia untuk kebutuhanmu.</p>
        </div>
        <div class="hero-badge">
            <span class="hero-badge-num">{{ $products->total() }}</span>
            <span class="hero-badge-label">Produk Tersedia</span>
        </div>
    </div>

    {{-- Filter bar --}}
    <div class="filter-bar">
        <div class="filter-bar-left">
            <form action="{{ route('buyer.home') }}" method="GET" class="search-box">
                <svg fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk...">
            </form>
        </div>
        <p class="results-count">
            Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }} dari {{ $products->total() }} produk
        </p>
    </div>

    {{-- Grid --}}
    @if($products->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">
                <svg width="28" height="28" fill="none" stroke="#475569" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 01-8 0"/>
                </svg>
            </div>
            <h3>Produk tidak ditemukan</h3>
            <p>Coba kata kunci lain atau lihat semua produk</p>
            @if(request('q'))
                <a href="{{ route('buyer.home') }}" class="btn-ghost" style="margin-top:8px;height:38px;font-size:13px;">
                    Lihat Semua Produk
                </a>
            @endif
        </div>
    @else
        <div class="product-grid">
            @foreach($products as $i => $product)
            <a href="{{ route('buyer.product.show', $product->id) }}"
               class="product-card"
               style="animation-delay: {{ ($i % 12) * 0.04 }}s">

                <div class="product-img">
                    @if($product->gambar)
                        <img src="{{ asset('storage/'.$product->gambar) }}" alt="{{ $product->nama_barang }}">
                    @else
                        <div class="product-img-placeholder">
                            <svg width="32" height="32" fill="none" stroke="#334155" stroke-width="1.2"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="18" height="18" rx="3"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <path d="M21 15l-5-5L5 21"/>
                            </svg>
                        </div>
                    @endif
                    <span class="product-img-badge {{ $product->jenis_pembayaran === 'COD' ? 'badge-cod' : 'badge-transfer' }}">
                        {{ $product->jenis_pembayaran }}
                    </span>
                </div>

                <div class="product-body">
                    <p class="product-name">{{ $product->nama_barang }}</p>
                    <p class="product-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                    <div class="product-footer">
                        <span class="product-stok {{ $product->stok < 5 ? 'product-stok-low' : '' }}">
                            {{ $product->stok < 5 ? 'Sisa ' . $product->stok : 'Stok: ' . $product->stok }}
                        </span>
                        <span class="btn-beli">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
            <div class="pagination-wrap">
                {{ $products->links() }}
            </div>
        @endif
    @endif
</x-buyer-layout>