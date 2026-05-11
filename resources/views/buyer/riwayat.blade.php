<x-buyer-layout>
    <x-slot name="title">Riwayat Pesanan</x-slot>

    @push('styles')
    <style>
        .page-header { margin-bottom: 24px; }
        .page-header h1 {
            font-family: 'Sora', sans-serif;
            font-size: 22px; font-weight: 800; color: #f1f5f9;
        }
        .page-header p { font-size: 13px; color: #475569; margin-top: 4px; }

        /* stat strip */
        .stat-strip {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px;
            margin-bottom: 28px;
        }
        @media(max-width:640px) { .stat-strip { grid-template-columns: repeat(2,1fr); } }
        .stat-chip {
            background: #161f30; border: 1px solid rgba(255,255,255,0.07);
            border-radius: 14px; padding: 14px 16px;
            display: flex; flex-direction: column; gap: 4px;
        }
        .stat-chip-val {
            font-family: 'Sora', sans-serif;
            font-size: 22px; font-weight: 800; line-height: 1;
        }
        .stat-chip-label { font-size: 11px; color: #475569; }

        /* order cards */
        .order-list { display: flex; flex-direction: column; gap: 14px; }

        .order-card {
            background: #161f30;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 18px; overflow: hidden;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .order-card:hover {
            border-color: rgba(249,115,22,0.2);
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        /* card top */
        .order-card-top {
            display: flex; align-items: center; gap: 14px;
            padding: 16px 20px;
        }

        .order-img {
            width: 60px; height: 60px; border-radius: 12px;
            overflow: hidden; flex-shrink: 0;
            background: #1a2540; border: 1px solid rgba(255,255,255,0.07);
        }
        .order-img img { width: 100%; height: 100%; object-fit: cover; }
        .order-img-placeholder {
            width: 100%; height: 100%;
            display: flex; align-items: center; justify-content: center;
        }

        .order-info { flex: 1; min-width: 0; }
        .order-name {
            font-size: 14px; font-weight: 600; color: #e2e8f0;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            margin-bottom: 4px;
        }
        .order-meta { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .order-meta-item { font-size: 12px; color: #475569; }
        .order-meta-dot {
            width: 3px; height: 3px; border-radius: 50%;
            background: #334155; flex-shrink: 0;
        }

        .order-right { display: flex; flex-direction: column; align-items: flex-end; gap: 6px; flex-shrink: 0; }
        .order-price {
            font-family: 'Sora', sans-serif;
            font-size: 16px; font-weight: 700; color: #F97316;
        }

        /* status badge */
        .status-badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 600;
        }
        .status-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
        .s-pending     { background: rgba(250,204,21,0.12); color: #fde047; }
        .s-pending .status-dot     { background: #fde047; }
        .s-proses      { background: rgba(96,165,250,0.12); color: #93c5fd; }
        .s-proses .status-dot      { background: #93c5fd; animation: pulse 2s infinite; }
        .s-packing     { background: rgba(129,140,248,0.12); color: #a5b4fc; }
        .s-packing .status-dot     { background: #a5b4fc; animation: pulse 2s infinite; }
        .s-pengantaran { background: rgba(251,146,60,0.12); color: #fdba74; }
        .s-pengantaran .status-dot { background: #fdba74; animation: pulse 2s infinite; }
        .s-selesai     { background: rgba(74,222,128,0.12); color: #86efac; }
        .s-selesai .status-dot     { background: #86efac; }
        @keyframes pulse {
            0%,100% { opacity: 1; } 50% { opacity: 0.4; }
        }

        /* progress bar */
        .order-card-bottom {
            border-top: 1px solid rgba(255,255,255,0.05);
            padding: 12px 20px;
        }
        .progress-track {
            display: flex; align-items: center; gap: 0;
        }
        .progress-step {
            display: flex; flex-direction: column; align-items: center; gap: 4px;
            flex: 1; position: relative;
        }
        .progress-step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 9px; left: calc(50% + 10px);
            width: calc(100% - 20px); height: 2px;
            border-radius: 2px;
            background: rgba(255,255,255,0.06);
            z-index: 0;
        }
        .progress-step.done:not(:last-child)::after { background: #22c55e; }
        .progress-dot {
            width: 18px; height: 18px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 9px; font-weight: 700;
            background: rgba(255,255,255,0.05);
            border: 1.5px solid rgba(255,255,255,0.08);
            color: #475569; z-index: 1; flex-shrink: 0;
            transition: all 0.3s;
        }
        .progress-step.done .progress-dot {
            background: #22c55e; border-color: #22c55e; color: white;
        }
        .progress-step.current .progress-dot {
            background: #3b82f6; border-color: #3b82f6; color: white;
            box-shadow: 0 0 8px rgba(59,130,246,0.5);
        }
        .progress-step-label {
            font-size: 9px; color: #334155; white-space: nowrap;
        }
        .progress-step.done .progress-step-label    { color: #64748b; }
        .progress-step.current .progress-step-label { color: #93c5fd; }

        /* empty state */
        .empty-state {
            display: flex; flex-direction: column; align-items: center;
            padding: 80px 20px; text-align: center; gap: 14px;
        }
        .empty-icon {
            width: 72px; height: 72px; border-radius: 20px;
            background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.07);
            display: flex; align-items: center; justify-content: center;
        }
        .empty-state h3 {
            font-family: 'Sora', sans-serif; font-size: 17px; font-weight: 700; color: #334155;
        }
        .empty-state p { font-size: 13px; color: #1e293b; }

        /* pagination */
        .pagination-wrap { margin-top: 28px; display: flex; justify-content: center; }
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

    {{-- Header --}}
    <div class="page-header">
        <h1>Riwayat Pesanan</h1>
        <p>Pantau status semua pesananmu di sini</p>
    </div>

    {{-- Stat strip --}}
    @php
        $allOrders    = $orders->getCollection();
        $statPending  = $allOrders->filter(fn($o) => (optional($o->orderUpdate)->status ?? $o->status_pembayaran) === 'Pending')->count();
        $statProses   = $allOrders->filter(fn($o) => in_array(optional($o->orderUpdate)->status ?? $o->status_pembayaran, ['Proses','Packing','Pengantaran']))->count();
        $statSelesai  = $allOrders->filter(fn($o) => (optional($o->orderUpdate)->status ?? $o->status_pembayaran) === 'Selesai')->count();
        $statTotal    = $allOrders->sum('total_harga');
    @endphp
    <div class="stat-strip">
        <div class="stat-chip">
            <span class="stat-chip-val" style="color:#f1f5f9;">{{ $orders->total() }}</span>
            <span class="stat-chip-label">Total Pesanan</span>
        </div>
        <div class="stat-chip">
            <span class="stat-chip-val" style="color:#fde047;">{{ $statPending }}</span>
            <span class="stat-chip-label">Menunggu</span>
        </div>
        <div class="stat-chip">
            <span class="stat-chip-val" style="color:#93c5fd;">{{ $statProses }}</span>
            <span class="stat-chip-label">Diproses</span>
        </div>
        <div class="stat-chip">
            <span class="stat-chip-val" style="color:#86efac;">{{ $statSelesai }}</span>
            <span class="stat-chip-label">Selesai</span>
        </div>
    </div>

    {{-- Order list --}}
    @if($orders->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">
                <svg width="30" height="30" fill="none" stroke="#334155" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <h3>Belum ada pesanan</h3>
            <p>Yuk mulai belanja dan temukan produk favoritmu!</p>
            <a href="{{ route('buyer.home') }}" class="btn-orange" style="margin-top:4px;">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="order-list">
            @foreach($orders as $order)
            @php
                $currentStatus = optional($order->orderUpdate)->status ?? $order->status_pembayaran;
                $steps = ['Pending','Proses','Packing','Pengantaran','Selesai'];
                $stepLabels = ['Pending','Diproses','Packing','Dikirim','Selesai'];
                $currentIdx = array_search($currentStatus, $steps);

                $badgeClass = match($currentStatus) {
                    'Pending'     => 's-pending',
                    'Proses'      => 's-proses',
                    'Packing'     => 's-packing',
                    'Pengantaran' => 's-pengantaran',
                    'Selesai'     => 's-selesai',
                    default       => 's-pending',
                };
                $badgeLabel = match($currentStatus) {
                    'Pending'     => 'Menunggu',
                    'Proses'      => 'Diproses',
                    'Packing'     => 'Packing',
                    'Pengantaran' => 'Dikirim',
                    'Selesai'     => 'Selesai',
                    default       => $currentStatus,
                };
            @endphp

            <div class="order-card">
                {{-- Top row --}}
                <div class="order-card-top">
                    {{-- Gambar produk --}}
                    <div class="order-img">
                        @if($order->product->gambar ?? null)
                            <img src="{{ asset('storage/'.$order->product->gambar) }}"
                                 alt="{{ $order->product->nama_barang ?? '' }}">
                        @else
                            <div class="order-img-placeholder">
                                <svg width="22" height="22" fill="none" stroke="#334155"
                                     stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                                    <path d="M21 15l-5-5L5 21"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="order-info">
                        <p class="order-name">{{ $order->product->nama_barang ?? 'Produk dihapus' }}</p>
                        <div class="order-meta">
                            <span class="order-meta-item">{{ $order->jumlah }}x item</span>
                            <span class="order-meta-dot"></span>
                            <span class="order-meta-item">{{ $order->created_at->locale('id')->isoFormat('D MMM Y') }}</span>
                            <span class="order-meta-dot"></span>
                            <span class="order-meta-item">{{ $order->product->jenis_pembayaran ?? '-' }}</span>
                        </div>
                    </div>

                    {{-- Harga + status --}}
                    <div class="order-right">
                        <span class="order-price">
                            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                        </span>
                        <span class="status-badge {{ $badgeClass }}">
                            <span class="status-dot"></span>
                            {{ $badgeLabel }}
                        </span>
                    </div>
                </div>

                {{-- Progress tracker --}}
                <div class="order-card-bottom">
                    <div class="progress-track">
                        @foreach($steps as $i => $step)
                        @php
                            $isDone    = $i < $currentIdx;
                            $isCurrent = $i === $currentIdx;
                        @endphp
                        <div class="progress-step {{ $isDone ? 'done' : ($isCurrent ? 'current' : '') }}">
                            <div class="progress-dot">
                                @if($isDone)
                                    <svg width="9" height="9" fill="none" stroke="white" stroke-width="3"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <path d="M5 13l4 4L19 7"/>
                                    </svg>
                                @else
                                    {{ $i + 1 }}
                                @endif
                            </div>
                            <span class="progress-step-label">{{ $stepLabels[$i] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($orders->hasPages())
            <div class="pagination-wrap">
                {{ $orders->links() }}
            </div>
        @endif
    @endif

    @push('scripts')
    <script>
        // Auto-dismiss flash after 4s
        const flash = document.querySelector('.flash');
        if (flash) setTimeout(() => {
            flash.style.transition = 'opacity 0.5s';
            flash.style.opacity = '0';
            setTimeout(() => flash.remove(), 500);
        }, 4000);
    </script>
    @endpush

</x-buyer-layout>