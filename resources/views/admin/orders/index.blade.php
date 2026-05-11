<x-app-layout>
    <x-slot name="header">Pesanan</x-slot>

    <div class="max-w-7xl mx-auto">

        {{-- Toolbar --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-100">Daftar Pesanan</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ $orders->total() }} total pesanan masuk</p>
            </div>
        </div>

        {{-- Flash --}}
        @if(session('success'))
            <div class="flex items-center gap-3 mb-6 px-4 py-3 rounded-xl
                        bg-green-500/10 border border-green-500/20 text-green-400 text-sm">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Stat Cards --}}
        @php
            $allOrders   = $orders->getCollection();
            $pending     = $orders->getCollection()->where('status_pembayaran','Pending')->count();
$proses = $orders->getCollection()->filter(
    fn($o) =>
    optional($o->orderUpdates->last())->status === 'Proses'
    || $o->status_pembayaran === 'Proses'
)->count();

$selesai = $orders->getCollection()->filter(
    fn($o) =>
    optional($o->orderUpdates->last())->status === 'Selesai'
    || $o->status_pembayaran === 'Selesai'
)->count();        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
            @foreach([
                ['label'=>'Total Pesanan', 'value'=>$orders->total(),   'color'=>'blue',   'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                ['label'=>'Pending',       'value'=>$pending,           'color'=>'orange', 'icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0'],
                ['label'=>'Diproses',      'value'=>$proses,            'color'=>'indigo', 'icon'=>'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                ['label'=>'Selesai',       'value'=>$selesai,           'color'=>'green',  'icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0'],
            ] as $stat)
            @php
                $colors = [
                    'blue'   => ['bg'=>'bg-blue-500/10',   'border'=>'border-blue-500/20',   'icon'=>'text-blue-400',   'val'=>'text-blue-300'],
                    'orange' => ['bg'=>'bg-orange-500/10', 'border'=>'border-orange-500/20', 'icon'=>'text-orange-400', 'val'=>'text-orange-300'],
                    'indigo' => ['bg'=>'bg-indigo-500/10', 'border'=>'border-indigo-500/20', 'icon'=>'text-indigo-400', 'val'=>'text-indigo-300'],
                    'green'  => ['bg'=>'bg-green-500/10',  'border'=>'border-green-500/20',  'icon'=>'text-green-400',  'val'=>'text-green-300'],
                ];
                $c = $colors[$stat['color']];
            @endphp
            <div class="flex items-center gap-3 px-4 py-3.5 rounded-xl border
                        {{ $c['bg'] }} {{ $c['border'] }}">
                <div class="flex items-center justify-center w-9 h-9 rounded-xl {{ $c['bg'] }} flex-shrink-0">
                    <svg class="w-4 h-4 {{ $c['icon'] }}" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="{{ $stat['icon'] }}"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500">{{ $stat['label'] }}</p>
                    <p class="text-xl font-bold {{ $c['val'] }}">{{ $stat['value'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Table Card --}}
        <div class="bg-gray-800/60 border border-gray-700/60 rounded-2xl overflow-hidden">

            {{-- Table header --}}
            <div class="px-5 py-4 border-b border-gray-700/60 flex items-center justify-between">
                <p class="text-sm font-semibold text-gray-200">Semua Transaksi</p>
                <span class="text-xs text-gray-500">Terbaru ditampilkan pertama</span>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-700/60">
                            <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3">#</th>
                            <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3">Pembeli</th>
                            <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3">Produk</th>
                            <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3">Qty</th>
                            <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3">Total</th>
                            <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3">Status</th>
                            <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700/40">
                        @forelse($orders as $order)
                        @php
$currentStatus = optional($order->orderUpdates->last())->status
    ?? $order->status_pembayaran;                            $statusConfig = [
                                'Pending'     => ['bg'=>'bg-yellow-500/15',  'text'=>'text-yellow-400',  'dot'=>'bg-yellow-400',  'label'=>'Pending'],
                                'Proses'      => ['bg'=>'bg-blue-500/15',    'text'=>'text-blue-400',    'dot'=>'bg-blue-400',    'label'=>'Diproses'],
                                'Packing'     => ['bg'=>'bg-indigo-500/15',  'text'=>'text-indigo-400',  'dot'=>'bg-indigo-400',  'label'=>'Packing'],
                                'Pengantaran' => ['bg'=>'bg-orange-500/15',  'text'=>'text-orange-400',  'dot'=>'bg-orange-400',  'label'=>'Dikirim'],
                                'Selesai'     => ['bg'=>'bg-green-500/15',   'text'=>'text-green-400',   'dot'=>'bg-green-400',   'label'=>'Selesai'],
                            ];
                            $sc = $statusConfig[$currentStatus] ?? $statusConfig['Pending'];
                        @endphp
                        <tr class="hover:bg-white/[0.02] transition-colors group">

                            {{-- ID --}}
                            <td class="px-5 py-4 text-gray-500 text-xs font-mono">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>

                            {{-- Pembeli --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-blue-600
                                                flex items-center justify-center text-white text-xs font-semibold flex-shrink-0">
                                        {{ strtoupper(substr($order->user->name ?? '?', 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-200">{{ $order->user->name ?? '-' }}</p>
                                        <p class="text-xs text-gray-500">{{ $order->user->email ?? '' }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Produk --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2.5">
                                    @if($order->product->gambar ?? null)
                                        <img src="{{ asset('storage/'.$order->product->gambar) }}"
                                             class="w-9 h-9 rounded-lg object-cover flex-shrink-0 border border-gray-700">
                                    @else
                                        <div class="w-9 h-9 rounded-lg bg-gray-700 flex items-center justify-center flex-shrink-0">
                                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                                            </svg>
                                        </div>
                                    @endif
                                    <p class="text-sm text-gray-200 max-w-[140px] truncate">
                                        {{ $order->product->nama_barang ?? '-' }}
                                    </p>
                                </div>
                            </td>

                            {{-- Qty --}}
                            <td class="px-5 py-4">
                                <span class="text-sm text-gray-300 font-medium">{{ $order->jumlah }}x</span>
                            </td>

                            {{-- Total --}}
                            <td class="px-5 py-4">
                                <span class="text-sm font-semibold text-gray-100">
                                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- Status badge --}}
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold
                                             {{ $sc['bg'] }} {{ $sc['text'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $sc['dot'] }}"></span>
                                    {{ $sc['label'] }}
                                </span>
                            </td>

                            {{-- Tanggal --}}
                            <td class="px-5 py-4 text-xs text-gray-500">
                                <p>{{ $order->created_at->format('d M Y') }}</p>
                                <p class="text-gray-600">{{ $order->created_at->format('H:i') }}</p>
                            </td>

                            {{-- Action --}}
                            <td class="px-5 py-4">
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="inline-flex items-center gap-1.5 text-xs font-medium
                                          text-gray-400 hover:text-blue-400
                                          px-3 py-1.5 rounded-lg border border-gray-700
                                          hover:border-blue-500/40 hover:bg-blue-500/10
                                          transition-all duration-150">
                                    Detail
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <path d="M9 18l6-6-6-6"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-2xl bg-gray-800 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor"
                                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm text-gray-500">Belum ada pesanan masuk</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($orders->hasPages())
                <div class="px-5 py-4 border-t border-gray-700/60">
                    {{ $orders->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>