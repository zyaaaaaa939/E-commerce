<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white tracking-tight">
                    Pesanan
                </h1>
                <p class="text-sm text-slate-400 mt-1">
                    Kelola semua transaksi pelanggan
                </p>
            </div>

            <div class="hidden md:flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl border border-white/10 bg-white/[0.03]
                            flex items-center justify-center text-slate-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                        stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11
                            a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341
                            C7.67 6.165 6 8.388 6 11v3.159
                            c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1
                            a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>

                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600
                            flex items-center justify-center text-white font-semibold text-sm shadow-lg shadow-blue-500/20">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
            </div>
        </div>
    </x-slot>

    <div class="space-y-7">

        {{-- Flash --}}
        @if(session('success'))
            <div class="relative overflow-hidden rounded-3xl border border-emerald-500/20
                        bg-emerald-500/10 px-5 py-4">
                <div class="absolute inset-y-0 left-0 w-1 bg-emerald-400"></div>

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-500/15
                                flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-400" fill="none"
                            stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-emerald-300">
                            Berhasil
                        </p>
                        <p class="text-sm text-emerald-400/80">
                            {{ session('success') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Stats --}}
        @php
            $pending = $orders->getCollection()->where('status_pembayaran','Pending')->count();

            $proses = $orders->getCollection()->filter(
                fn($o) =>
                optional($o->orderUpdates->last())->status === 'Proses'
                || $o->status_pembayaran === 'Proses'
            )->count();

            $selesai = $orders->getCollection()->filter(
                fn($o) =>
                optional($o->orderUpdates->last())->status === 'Selesai'
                || $o->status_pembayaran === 'Selesai'
            )->count();

            $cards = [
                [
                    'title' => 'Total Pesanan',
                    'value' => $orders->total(),
                    'icon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2',
                    'color' => 'blue'
                ],
                [
                    'title' => 'Pending',
                    'value' => $pending,
                    'icon'  => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0',
                    'color' => 'yellow'
                ],
                [
                    'title' => 'Diproses',
                    'value' => $proses,
                    'icon'  => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9',
                    'color' => 'indigo'
                ],
                [
                    'title' => 'Selesai',
                    'value' => $selesai,
                    'icon'  => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0',
                    'color' => 'emerald'
                ],
            ];

            $styles = [
                'blue' => [
                    'bg' => 'from-blue-500/20 to-indigo-500/10',
                    'border' => 'border-blue-500/20',
                    'icon' => 'bg-blue-500/15 text-blue-400',
                    'text' => 'text-blue-300'
                ],
                'yellow' => [
                    'bg' => 'from-yellow-500/20 to-orange-500/10',
                    'border' => 'border-yellow-500/20',
                    'icon' => 'bg-yellow-500/15 text-yellow-400',
                    'text' => 'text-yellow-300'
                ],
                'indigo' => [
                    'bg' => 'from-indigo-500/20 to-violet-500/10',
                    'border' => 'border-indigo-500/20',
                    'icon' => 'bg-indigo-500/15 text-indigo-400',
                    'text' => 'text-indigo-300'
                ],
                'emerald' => [
                    'bg' => 'from-emerald-500/20 to-green-500/10',
                    'border' => 'border-emerald-500/20',
                    'icon' => 'bg-emerald-500/15 text-emerald-400',
                    'text' => 'text-emerald-300'
                ],
            ];
        @endphp

        <div class="grid grid-cols-2 xl:grid-cols-4 gap-5">
            @foreach($cards as $card)
                @php $s = $styles[$card['color']] @endphp

                <div class="relative overflow-hidden rounded-3xl border {{ $s['border'] }}
                            bg-gradient-to-br {{ $s['bg'] }}
                            backdrop-blur-xl p-5">

                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/[0.02]
                                rounded-full blur-3xl"></div>

                    <div class="relative flex items-start justify-between">
                        <div>
                            <p class="text-sm text-slate-400">
                                {{ $card['title'] }}
                            </p>

                            <h2 class="mt-3 text-3xl font-bold text-white tracking-tight">
                                {{ $card['value'] }}
                            </h2>
                        </div>

                        <div class="w-12 h-12 rounded-2xl {{ $s['icon'] }}
                                    flex items-center justify-center shadow-lg">
                            <svg class="w-5 h-5" fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="{{ $card['icon'] }}" />
                            </svg>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Main Table --}}
        <div class="relative overflow-hidden rounded-[30px]
                    border border-white/10
                    bg-[#0f172a]/80 backdrop-blur-2xl">

            {{-- Glow --}}
            <div class="absolute top-0 left-0 w-full h-px bg-gradient-to-r
                        from-transparent via-blue-400/40 to-transparent"></div>

            {{-- Header --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between
                        gap-4 px-7 py-6 border-b border-white/5">

                <div>
                    <h2 class="text-lg font-semibold text-white">
                        Semua Transaksi
                    </h2>
                    <p class="text-sm text-slate-400 mt-1">
                        Riwayat pesanan terbaru pelanggan
                    </p>
                </div>

                <div class="flex items-center gap-2 px-4 py-2 rounded-2xl
                            border border-white/10 bg-white/[0.03]">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-xs text-slate-300">
                        Live Order Tracking
                    </span>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px]">
                    <thead>
                        <tr class="border-b border-white/5">
                            <th class="px-6 py-4 text-left text-[11px] uppercase tracking-[0.2em] text-slate-500 font-semibold">
                                ID
                            </th>

                            <th class="px-6 py-4 text-left text-[11px] uppercase tracking-[0.2em] text-slate-500 font-semibold">
                                Customer
                            </th>

                            <th class="px-6 py-4 text-left text-[11px] uppercase tracking-[0.2em] text-slate-500 font-semibold">
                                Product
                            </th>

                            <th class="px-6 py-4 text-left text-[11px] uppercase tracking-[0.2em] text-slate-500 font-semibold">
                                Qty
                            </th>

                            <th class="px-6 py-4 text-left text-[11px] uppercase tracking-[0.2em] text-slate-500 font-semibold">
                                Total
                            </th>

                            <th class="px-6 py-4 text-left text-[11px] uppercase tracking-[0.2em] text-slate-500 font-semibold">
                                Status
                            </th>

                            <th class="px-6 py-4 text-left text-[11px] uppercase tracking-[0.2em] text-slate-500 font-semibold">
                                Tanggal
                            </th>

                            <th class="px-6 py-4"></th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)

                            @php
                                $currentStatus =
                                    optional($order->orderUpdates->last())->status
                                    ?? $order->status_pembayaran;

                                $statusConfig = [
                                    'Pending' => [
                                        'bg'=>'bg-yellow-500/10',
                                        'text'=>'text-yellow-300',
                                        'dot'=>'bg-yellow-400',
                                        'label'=>'Pending'
                                    ],
                                    'Proses' => [
                                        'bg'=>'bg-blue-500/10',
                                        'text'=>'text-blue-300',
                                        'dot'=>'bg-blue-400',
                                        'label'=>'Diproses'
                                    ],
                                    'Packing' => [
                                        'bg'=>'bg-indigo-500/10',
                                        'text'=>'text-indigo-300',
                                        'dot'=>'bg-indigo-400',
                                        'label'=>'Packing'
                                    ],
                                    'Pengantaran' => [
                                        'bg'=>'bg-orange-500/10',
                                        'text'=>'text-orange-300',
                                        'dot'=>'bg-orange-400',
                                        'label'=>'Dikirim'
                                    ],
                                    'Selesai' => [
                                        'bg'=>'bg-emerald-500/10',
                                        'text'=>'text-emerald-300',
                                        'dot'=>'bg-emerald-400',
                                        'label'=>'Selesai'
                                    ],
                                ];

                                $sc = $statusConfig[$currentStatus]
                                    ?? $statusConfig['Pending'];
                            @endphp

                            <tr class="border-b border-white/[0.03]
                                    hover:bg-white/[0.025]
                                    transition-all duration-200">

                                {{-- ID --}}
                                <td class="px-6 py-5">
                                    <div class="text-xs font-mono text-slate-500">
                                        #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                                    </div>
                                </td>

                                {{-- User --}}
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">

                                        <div class="w-11 h-11 rounded-2xl
                                                    bg-gradient-to-br from-blue-500 to-indigo-600
                                                    flex items-center justify-center
                                                    text-white text-sm font-bold shadow-lg shadow-blue-500/20">
                                            {{ strtoupper(substr($order->user->name ?? '?', 0, 2)) }}
                                        </div>

                                        <div>
                                            <p class="text-sm font-semibold text-white">
                                                {{ $order->user->name ?? '-' }}
                                            </p>

                                            <p class="text-xs text-slate-500 mt-0.5">
                                                {{ $order->user->email ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Product --}}
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">

                                        @if($order->product->gambar ?? null)
                                            <img src="{{ asset('storage/'.$order->product->gambar) }}"
                                                class="w-12 h-12 rounded-2xl object-cover
                                                        border border-white/10 shadow-lg">
                                        @else
                                            <div class="w-12 h-12 rounded-2xl
                                                        bg-white/[0.04]
                                                        border border-white/10
                                                        flex items-center justify-center">
                                                <svg class="w-5 h-5 text-slate-500"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.5"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                                                </svg>
                                            </div>
                                        @endif

                                        <div>
                                            <p class="text-sm font-medium text-slate-200 max-w-[220px] truncate">
                                                {{ $order->product->nama_barang ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Qty --}}
                                <td class="px-6 py-5">
                                    <div class="inline-flex items-center justify-center
                                                min-w-[42px] h-9 px-3 rounded-xl
                                                bg-white/[0.03] border border-white/5
                                                text-sm font-semibold text-slate-200">
                                        {{ $order->jumlah }}x
                                    </div>
                                </td>

                                {{-- Total --}}
                                <td class="px-6 py-5">
                                    <div class="text-sm font-bold text-white">
                                        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                    </div>
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-5">
                                    <div class="inline-flex items-center gap-2
                                                px-3 py-1.5 rounded-full
                                                {{ $sc['bg'] }} {{ $sc['text'] }}
                                                border border-white/5 text-xs font-semibold">

                                        <span class="w-2 h-2 rounded-full {{ $sc['dot'] }}"></span>

                                        {{ $sc['label'] }}
                                    </div>
                                </td>

                                {{-- Date --}}
                                <td class="px-6 py-5">
                                    <div>
                                        <p class="text-sm text-slate-300">
                                            {{ $order->created_at->format('d M Y') }}
                                        </p>

                                        <p class="text-xs text-slate-500 mt-0.5">
                                            {{ $order->created_at->format('H:i') }}
                                        </p>
                                    </div>
                                </td>

                                {{-- Action --}}
                                <td class="px-6 py-5 text-right">
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                        class="inline-flex items-center gap-2
                                                px-4 py-2 rounded-2xl
                                                border border-white/10
                                                bg-white/[0.03]
                                                text-sm font-medium text-slate-300
                                                hover:bg-blue-500/15
                                                hover:border-blue-500/30
                                                hover:text-blue-300
                                                transition-all duration-200">

                                        Detail

                                        <svg class="w-4 h-4" fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="py-28">

                                    <div class="flex flex-col items-center justify-center text-center">

                                        <div class="w-24 h-24 rounded-[30px]
                                                    bg-white/[0.03]
                                                    border border-white/5
                                                    flex items-center justify-center mb-6">

                                            <svg class="w-10 h-10 text-slate-600"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                                            </svg>
                                        </div>

                                        <h3 class="text-xl font-semibold text-white">
                                            Belum ada pesanan
                                        </h3>

                                        <p class="text-sm text-slate-500 mt-2">
                                            Pesanan pelanggan akan tampil di sini
                                        </p>
                                    </div>

                                </td>
                            </tr>

                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($orders->hasPages())
                <div class="px-6 py-5 border-t border-white/5">
                    {{ $orders->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>