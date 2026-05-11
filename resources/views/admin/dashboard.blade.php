<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- ── Greeting ── --}}
        <div class="flex items-center justify-between">
            @if($pesananPending > 0)
                <a href="{{ route('admin.orders.index') }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold
                          bg-orange-500/15 text-orange-400 border border-orange-500/25
                          hover:bg-orange-500/25 transition-all duration-150">
                    <span class="w-2 h-2 rounded-full bg-orange-400 animate-pulse"></span>
                    {{ $pesananPending }} pesanan menunggu
                </a>
            @endif
        </div>

        {{-- ── Stat Cards ── --}}
        @php
            $stats = [
                [
                    'label'  => 'Total Pendapatan',
                    'value'  => 'Rp ' . number_format($totalPendapatan, 0, ',', '.'),
                    'sub'    => 'Dari pesanan selesai',
                    'color'  => 'blue',
                    'icon'   => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                ],
                [
                    'label'  => 'Total Pesanan',
                    'value'  => number_format($totalPesanan),
                    'sub'    => $pesananPending . ' menunggu konfirmasi',
                    'color'  => 'orange',
                    'icon'   => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                ],
                [
                    'label'  => 'Total Produk',
                    'value'  => number_format($totalProduk),
                    'sub'    => 'Produk terdaftar',
                    'color'  => 'indigo',
                    'icon'   => 'M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4zM3 6h18M16 10a4 4 0 01-8 0',
                ],
                [
                    'label'  => 'Total Pembeli',
                    'value'  => number_format($totalPembeli),
                    'sub'    => 'Akun pembeli aktif',
                    'color'  => 'green',
                    'icon'   => 'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 7a4 4 0 100 8 4 4 0 000-8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75',
                ],
            ];
            $cardColors = [
                'blue'   => ['ring'=>'ring-blue-500/20',   'bg'=>'bg-blue-500/10',   'icon'=>'text-blue-400',   'val'=>'text-gray-100', 'sub'=>'text-blue-400/60'],
                'orange' => ['ring'=>'ring-orange-500/20', 'bg'=>'bg-orange-500/10', 'icon'=>'text-orange-400', 'val'=>'text-gray-100', 'sub'=>'text-orange-400/60'],
                'indigo' => ['ring'=>'ring-indigo-500/20', 'bg'=>'bg-indigo-500/10', 'icon'=>'text-indigo-400', 'val'=>'text-gray-100', 'sub'=>'text-indigo-400/60'],
                'green'  => ['ring'=>'ring-green-500/20',  'bg'=>'bg-green-500/10',  'icon'=>'text-green-400',  'val'=>'text-gray-100', 'sub'=>'text-green-400/60'],
            ];
        @endphp

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($stats as $s)
            @php $c = $cardColors[$s['color']]; @endphp
            <div class="relative flex flex-col gap-4 p-5 rounded-2xl
                        bg-gray-800/60 border border-gray-700/60
                        hover:border-gray-600/80 hover:-translate-y-0.5
                        transition-all duration-200 overflow-hidden group">
                {{-- bg glow --}}
                <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full opacity-20
                             {{ $c['bg'] }} blur-xl group-hover:opacity-30 transition-opacity"></div>

                <div class="flex items-center justify-between relative">
                    <div class="w-10 h-10 rounded-xl {{ $c['bg'] }} flex items-center justify-center">
                        <svg class="w-5 h-5 {{ $c['icon'] }}" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="{{ $s['icon'] }}"/>
                        </svg>
                    </div>
                </div>

                <div class="relative">
                    <p class="text-2xl font-bold text-gray-100 leading-tight">{{ $s['value'] }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $s['label'] }}</p>
                    <p class="text-xs {{ $c['sub'] }} mt-1">{{ $s['sub'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- ── Charts Row ── --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            {{-- Line chart: penjualan 7 hari --}}
            <div class="lg:col-span-2 bg-gray-800/60 border border-gray-700/60 rounded-2xl p-5">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <p class="text-sm font-semibold text-gray-200">Tren Penjualan</p>
                        <p class="text-xs text-gray-500 mt-0.5">7 hari terakhir</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button onclick="toggleChart('order')" id="btn-order"
                                class="text-xs px-3 py-1.5 rounded-lg font-medium transition-all duration-150
                                       bg-blue-500/20 text-blue-400 border border-blue-500/30">
                            Order
                        </button>
                        <button onclick="toggleChart('revenue')" id="btn-revenue"
                                class="text-xs px-3 py-1.5 rounded-lg font-medium transition-all duration-150
                                       bg-gray-700/60 text-gray-400 border border-gray-700">
                            Pendapatan
                        </button>
                    </div>
                </div>
                <div style="height:220px;position:relative;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            {{-- Donut chart: status breakdown --}}
            <div class="bg-gray-800/60 border border-gray-700/60 rounded-2xl p-5">
                <div class="mb-5">
                    <p class="text-sm font-semibold text-gray-200">Status Pesanan</p>
                    <p class="text-xs text-gray-500 mt-0.5">Distribusi semua pesanan</p>
                </div>
                <div style="height:160px;position:relative;" class="mb-4">
                    <canvas id="donutChart"></canvas>
                </div>
                {{-- Legend --}}
                <div class="space-y-2">
                    @php
                        $donutColors = [
                            'Pending'     => ['dot'=>'bg-yellow-400', 'text'=>'Pending'],
                            'Proses'      => ['dot'=>'bg-blue-400',   'text'=>'Diproses'],
                            'Packing'     => ['dot'=>'bg-indigo-400', 'text'=>'Packing'],
                            'Pengantaran' => ['dot'=>'bg-orange-400', 'text'=>'Dikirim'],
                            'Selesai'     => ['dot'=>'bg-green-400',  'text'=>'Selesai'],
                        ];
                    @endphp
                    @foreach($donutColors as $key => $dc)
                    @php $count = $statusBreakdown[$key] ?? 0; @endphp
                    @if($count > 0)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full {{ $dc['dot'] }}"></span>
                            <span class="text-xs text-gray-400">{{ $dc['text'] }}</span>
                        </div>
                        <span class="text-xs font-semibold text-gray-300">{{ $count }}</span>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ── Bottom Row ── --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

            {{-- Produk Terlaris --}}
            <div class="bg-gray-800/60 border border-gray-700/60 rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-700/60 flex items-center justify-between">
                    <p class="text-sm font-semibold text-gray-200">Produk Terlaris</p>
                    <a href="{{ route('admin.products.index') }}"
                       class="text-xs text-blue-400 hover:text-blue-300 transition-colors">Lihat semua →</a>
                </div>
                <div class="divide-y divide-gray-700/40">
                    @forelse($produkTerlaris as $i => $item)
                    <div class="flex items-center gap-3 px-5 py-3.5 hover:bg-white/[0.02] transition-colors">
                        {{-- Rank --}}
                        <span class="text-xs font-bold w-5 text-center
                                      {{ $i === 0 ? 'text-yellow-400' : ($i === 1 ? 'text-gray-400' : ($i === 2 ? 'text-orange-600' : 'text-gray-600')) }}">
                            {{ $i + 1 }}
                        </span>
                        {{-- Gambar --}}
                        @if($item->product->gambar ?? null)
                            <img src="{{ asset('storage/'.$item->product->gambar) }}"
                                 class="w-9 h-9 rounded-lg object-cover border border-gray-700 flex-shrink-0">
                        @else
                            <div class="w-9 h-9 rounded-lg bg-gray-700 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                     stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                                </svg>
                            </div>
                        @endif
                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-200 truncate">
                                {{ $item->product->nama_barang ?? 'Produk dihapus' }}
                            </p>
                            <p class="text-xs text-gray-500">{{ $item->total_terjual }} terjual</p>
                        </div>
                        {{-- Revenue --}}
                        <p class="text-sm font-semibold text-blue-400 flex-shrink-0">
                            Rp {{ number_format($item->total_revenue, 0, ',', '.') }}
                        </p>
                    </div>
                    @empty
                    <div class="px-5 py-10 text-center text-sm text-gray-600">
                        Belum ada data penjualan
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Pesanan Terbaru --}}
            <div class="bg-gray-800/60 border border-gray-700/60 rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-700/60 flex items-center justify-between">
                    <p class="text-sm font-semibold text-gray-200">Pesanan Terbaru</p>
                    <a href="{{ route('admin.orders.index') }}"
                       class="text-xs text-blue-400 hover:text-blue-300 transition-colors">Lihat semua →</a>
                </div>
                <div class="divide-y divide-gray-700/40">
                    @forelse($pesananTerbaru as $order)
                    @php
                        $currentStatus = optional($order->orderUpdates->last())->status ?? $order->status_pembayaran;
                        $sc = [
                            'Pending'     => ['bg'=>'bg-yellow-500/15', 'text'=>'text-yellow-400'],
                            'Proses'      => ['bg'=>'bg-blue-500/15',   'text'=>'text-blue-400'],
                            'Packing'     => ['bg'=>'bg-indigo-500/15', 'text'=>'text-indigo-400'],
                            'Pengantaran' => ['bg'=>'bg-orange-500/15', 'text'=>'text-orange-400'],
                            'Selesai'     => ['bg'=>'bg-green-500/15',  'text'=>'text-green-400'],
                        ][$currentStatus] ?? ['bg'=>'bg-gray-500/15', 'text'=>'text-gray-400'];
                    @endphp
                    <a href="{{ route('admin.orders.show', $order->id) }}"
                       class="flex items-center gap-3 px-5 py-3.5 hover:bg-white/[0.02] transition-colors group">
                        {{-- Avatar --}}
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-blue-600
                                    flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                            {{ strtoupper(substr($order->user->name ?? '?', 0, 2)) }}
                        </div>
                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-200 truncate">
                                {{ $order->user->name ?? '-' }}
                            </p>
                            <p class="text-xs text-gray-500 truncate">
                                {{ $order->product->nama_barang ?? '-' }} · {{ $order->jumlah }}x
                            </p>
                        </div>
                        {{-- Right --}}
                        <div class="flex flex-col items-end gap-1.5 flex-shrink-0">
                            <span class="text-xs font-semibold text-gray-200">
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </span>
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full
                                          {{ $sc['bg'] }} {{ $sc['text'] }}">
                                {{ $currentStatus === 'Pengantaran' ? 'Dikirim' : $currentStatus }}
                            </span>
                        </div>
                    </a>
                    @empty
                    <div class="px-5 py-10 text-center text-sm text-gray-600">
                        Belum ada pesanan masuk
                    </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script>
        // Data dari Laravel
        const labels       = @json($labels);
        const dataOrder    = @json($dataOrder);
        const dataPendapatan = @json($dataPendapatan);
        const statusBreakdown = @json($statusBreakdown);

        // ── Line Chart ──
        const ctxLine = document.getElementById('salesChart').getContext('2d');

        const gradientBlue = ctxLine.createLinearGradient(0, 0, 0, 220);
        gradientBlue.addColorStop(0, 'rgba(59,130,246,0.25)');
        gradientBlue.addColorStop(1, 'rgba(59,130,246,0)');

        const gradientGreen = ctxLine.createLinearGradient(0, 0, 0, 220);
        gradientGreen.addColorStop(0, 'rgba(34,197,94,0.25)');
        gradientGreen.addColorStop(1, 'rgba(34,197,94,0)');

        const salesChart = new Chart(ctxLine, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        id: 'order',
                        label: 'Jumlah Order',
                        data: dataOrder,
                        borderColor: '#3b82f6',
                        backgroundColor: gradientBlue,
                        borderWidth: 2.5,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: '#3b82f6',
                        pointBorderColor: '#1a2540',
                        pointBorderWidth: 2,
                        pointHoverRadius: 6,
                    },
                    {
                        id: 'revenue',
                        label: 'Pendapatan',
                        data: dataPendapatan,
                        borderColor: '#22c55e',
                        backgroundColor: gradientGreen,
                        borderWidth: 2.5,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: '#22c55e',
                        pointBorderColor: '#1a2540',
                        pointBorderWidth: 2,
                        pointHoverRadius: 6,
                        hidden: true,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        borderColor: 'rgba(255,255,255,0.08)',
                        borderWidth: 1,
                        titleColor: '#94a3b8',
                        bodyColor: '#f1f5f9',
                        padding: 10,
                        callbacks: {
                            label: ctx => {
                                if (ctx.datasetIndex === 1) {
                                    return ' Rp ' + ctx.raw.toLocaleString('id-ID');
                                }
                                return ' ' + ctx.raw + ' order';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255,255,255,0.04)' },
                        ticks: { color: '#64748b', font: { size: 11 } },
                        border: { color: 'transparent' }
                    },
                    y: {
                        grid: { color: 'rgba(255,255,255,0.04)' },
                        ticks: { color: '#64748b', font: { size: 11 }, maxTicksLimit: 5 },
                        border: { color: 'transparent' },
                        beginAtZero: true,
                    }
                }
            }
        });

        // Toggle order vs pendapatan
        let activeMode = 'order';
        function toggleChart(mode) {
            if (activeMode === mode) return;
            activeMode = mode;
            salesChart.data.datasets[0].hidden = (mode !== 'order');
            salesChart.data.datasets[1].hidden = (mode !== 'revenue');
            salesChart.update();

            const btnOrder   = document.getElementById('btn-order');
            const btnRevenue = document.getElementById('btn-revenue');
            if (mode === 'order') {
                btnOrder.className   = btnOrder.className.replace('bg-gray-700/60 text-gray-400 border-gray-700', 'bg-blue-500/20 text-blue-400 border-blue-500/30');
                btnRevenue.className = btnRevenue.className.replace('bg-blue-500/20 text-blue-400 border-blue-500/30', 'bg-gray-700/60 text-gray-400 border-gray-700');
            } else {
                btnRevenue.className = btnRevenue.className.replace('bg-gray-700/60 text-gray-400 border-gray-700', 'bg-blue-500/20 text-blue-400 border-blue-500/30');
                btnOrder.className   = btnOrder.className.replace('bg-blue-500/20 text-blue-400 border-blue-500/30', 'bg-gray-700/60 text-gray-400 border-gray-700');
            }
        }

        // ── Donut Chart ──
        const statusLabels = ['Pending','Proses','Packing','Pengantaran','Selesai'];
        const statusColors  = ['#facc15','#60a5fa','#818cf8','#fb923c','#4ade80'];
        const statusData    = statusLabels.map(s => statusBreakdown[s] ?? 0);

        new Chart(document.getElementById('donutChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusData,
                    backgroundColor: statusColors.map(c => c + '33'),
                    borderColor: statusColors,
                    borderWidth: 2,
                    hoverOffset: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        borderColor: 'rgba(255,255,255,0.08)',
                        borderWidth: 1,
                        titleColor: '#94a3b8',
                        bodyColor: '#f1f5f9',
                        padding: 10,
                    }
                }
            }
        });
    </script>
</x-app-layout>