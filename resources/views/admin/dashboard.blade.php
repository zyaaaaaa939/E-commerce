<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl ml-4 font-extrabold text-white tracking-tight">
                    Dashboard <span class="bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">Vendora</span>
                </h1>
                <p class="ml-4 text-sm text-slate-400 mt-1">
                    Pantau performa toko dan aktivitas penjualan secara realtime.
                </p>
            </div>

            @if($pesananPending > 0)
                <a href="{{ route('admin.orders.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl
                          bg-orange-500/10 border border-orange-400/20
                          text-orange-300 text-sm font-semibold
                          hover:bg-orange-500/20 transition-all duration-200">
                    <span class="w-2 h-2 rounded-full bg-orange-400 animate-pulse"></span>
                    {{ $pesananPending }} Pesanan Pending
                </a>
            @endif
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#070B1D] relative overflow-hidden">

        {{-- BACKGROUND EFFECT --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-blue-600/20 blur-[140px] rounded-full"></div>
            <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-purple-600/20 blur-[140px] rounded-full"></div>
        </div>

        <div class="relative z-10 p-6 max-w-7xl mx-auto space-y-6">

            {{-- HERO --}}
            <div class="relative overflow-hidden rounded-[32px]
                        border border-white/10
                        bg-white/5 backdrop-blur-2xl
                        p-8">

                <div class="absolute top-0 right-0 w-72 h-72 bg-blue-500/10 blur-[120px] rounded-full"></div>
                <div class="absolute bottom-0 left-0 w-72 h-72 bg-purple-500/10 blur-[120px] rounded-full"></div>

                <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">

                    <div>
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full
                                    bg-white/5 border border-white/10
                                    text-xs uppercase tracking-[0.2em]
                                    text-slate-300 font-bold mb-5">
                            <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                            Dashboard Analytics
                        </div>

                        <h2 class="text-4xl lg:text-5xl font-black text-white leading-tight tracking-tight">
                            Kelola Toko<br>
                            Lebih <span class="bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">Modern</span>
                        </h2>

                        <p class="mt-5 text-slate-400 max-w-2xl leading-relaxed">
                            Pantau penjualan, produk terlaris, dan aktivitas pelanggan dalam satu dashboard premium Vendora.
                        </p>
                    </div>

                    <div class="grid grid-cols-3 gap-4">

                        <div class="bg-white/5 border border-white/10 rounded-2xl px-5 py-4 backdrop-blur-xl">
                            <p class="text-xs uppercase tracking-wider text-slate-500 font-bold">
                                Produk
                            </p>
                            <h3 class="text-2xl font-black text-white mt-2">
                                {{ number_format($totalProduk) }}
                            </h3>
                        </div>

                        <div class="bg-white/5 border border-white/10 rounded-2xl px-5 py-4 backdrop-blur-xl">
                            <p class="text-xs uppercase tracking-wider text-slate-500 font-bold">
                                Order
                            </p>
                            <h3 class="text-2xl font-black text-white mt-2">
                                {{ number_format($totalPesanan) }}
                            </h3>
                        </div>

                        <div class="bg-white/5 border border-white/10 rounded-2xl px-5 py-4 backdrop-blur-xl">
                            <p class="text-xs uppercase tracking-wider text-slate-500 font-bold">
                                Pembeli
                            </p>
                            <h3 class="text-2xl font-black text-white mt-2">
                                {{ number_format($totalPembeli) }}
                            </h3>
                        </div>

                    </div>
                </div>
            </div>

            {{-- STATS --}}
            @php
                $stats = [
                    [
                        'label' => 'Pendapatan',
                        'value' => 'Rp ' . number_format($totalPendapatan,0,',','.'),
                        'sub'   => 'Pendapatan toko',
                        'color' => 'from-blue-500 to-cyan-400'
                    ],
                    [
                        'label' => 'Pesanan',
                        'value' => number_format($totalPesanan),
                        'sub'   => 'Total order masuk',
                        'color' => 'from-orange-500 to-yellow-400'
                    ],
                    [
                        'label' => 'Produk',
                        'value' => number_format($totalProduk),
                        'sub'   => 'Produk aktif',
                        'color' => 'from-indigo-500 to-purple-500'
                    ],
                    [
                        'label' => 'Pembeli',
                        'value' => number_format($totalPembeli),
                        'sub'   => 'User aktif',
                        'color' => 'from-green-500 to-emerald-400'
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                @foreach($stats as $s)
                <div class="group relative overflow-hidden rounded-[28px]
                            border border-white/10
                            bg-white/5 backdrop-blur-2xl
                            p-6 hover:-translate-y-1
                            transition-all duration-300">

                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="absolute inset-0 bg-gradient-to-br {{ $s['color'] }} opacity-10"></div>
                    </div>

                    <div class="relative z-10">

                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br {{ $s['color'] }}
                                    flex items-center justify-center shadow-lg">
                            <div class="w-5 h-5 rounded-full bg-white/90"></div>
                        </div>

                        <h3 class="mt-6 text-3xl font-black text-white">
                            {{ $s['value'] }}
                        </h3>

                        <p class="mt-2 text-sm text-slate-300 font-semibold">
                            {{ $s['label'] }}
                        </p>

                        <p class="text-xs text-slate-500 mt-1">
                            {{ $s['sub'] }}
                        </p>

                    </div>
                </div>
                @endforeach

            </div>

            {{-- CHARTS --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- SALES CHART --}}
                <div class="lg:col-span-2 rounded-[30px]
                            border border-white/10
                            bg-white/5 backdrop-blur-2xl
                            p-6">

                    <div class="flex items-center justify-between mb-6">

                        <div>
                            <h3 class="text-lg font-bold text-white">
                                Tren Penjualan
                            </h3>
                            <p class="text-sm text-slate-500">
                                Statistik 7 hari terakhir
                            </p>
                        </div>

                        <div class="flex items-center gap-3">

                            <button onclick="toggleChart('order')" id="btn-order"
                                    class="px-4 py-2 rounded-xl
                                           bg-blue-500/20 border border-blue-400/20
                                           text-blue-300 text-sm font-semibold">
                                Order
                            </button>

                            <button onclick="toggleChart('revenue')" id="btn-revenue"
                                    class="px-4 py-2 rounded-xl
                                           bg-white/5 border border-white/10
                                           text-slate-400 text-sm font-semibold">
                                Revenue
                            </button>

                        </div>

                    </div>

                    <div style="height:320px">
                        <canvas id="salesChart"></canvas>
                    </div>

                </div>

                {{-- DONUT --}}
                <div class="rounded-[30px]
                            border border-white/10
                            bg-white/5 backdrop-blur-2xl
                            p-6">

                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-white">
                            Status Pesanan
                        </h3>
                        <p class="text-sm text-slate-500">
                            Distribusi pesanan
                        </p>
                    </div>

                    <div style="height:240px">
                        <canvas id="donutChart"></canvas>
                    </div>

                </div>

            </div>

            {{-- TABLES --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- PRODUK TERLARIS --}}
                <div class="rounded-[30px]
                            border border-white/10
                            bg-white/5 backdrop-blur-2xl overflow-hidden">

                    <div class="px-6 py-5 border-b border-white/5 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-white">
                                Produk Terlaris
                            </h3>
                            <p class="text-sm text-slate-500">
                                Penjualan tertinggi
                            </p>
                        </div>
                    </div>

                    <div class="divide-y divide-white/5">

                        @forelse($produkTerlaris as $item)

                        <div class="flex items-center gap-4 px-6 py-4 hover:bg-white/[0.03] transition-all">

                            @if($item->product->gambar ?? null)
                                <img src="{{ asset('storage/'.$item->product->gambar) }}"
                                     class="w-14 h-14 rounded-2xl object-cover border border-white/10">
                            @else
                                <div class="w-14 h-14 rounded-2xl bg-white/5 border border-white/10"></div>
                            @endif

                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-semibold text-white truncate">
                                    {{ $item->product->nama_barang ?? 'Produk Dihapus' }}
                                </h4>

                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $item->total_terjual }} terjual
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="text-sm font-bold text-blue-300">
                                    Rp {{ number_format($item->total_revenue,0,',','.') }}
                                </p>
                            </div>

                        </div>

                        @empty

                        <div class="px-6 py-10 text-center text-slate-500">
                            Belum ada data penjualan
                        </div>

                        @endforelse

                    </div>

                </div>

                {{-- PESANAN --}}
                <div class="rounded-[30px]
                            border border-white/10
                            bg-white/5 backdrop-blur-2xl overflow-hidden">

                    <div class="px-6 py-5 border-b border-white/5">
                        <h3 class="text-lg font-bold text-white">
                            Pesanan Terbaru
                        </h3>
                        <p class="text-sm text-slate-500">
                            Aktivitas order terbaru
                        </p>
                    </div>

                    <div class="divide-y divide-white/5">

                        @forelse($pesananTerbaru as $order)

                        <a href="{{ route('admin.orders.show', $order->id) }}"
                           class="flex items-center gap-4 px-6 py-4 hover:bg-white/[0.03] transition-all">

                            <div class="w-12 h-12 rounded-full
                                        bg-gradient-to-br from-blue-500 to-purple-600
                                        flex items-center justify-center
                                        text-white font-bold text-sm">
                                {{ strtoupper(substr($order->user->name ?? '?',0,2)) }}
                            </div>

                            <div class="flex-1 min-w-0">

                                <h4 class="text-sm font-semibold text-white truncate">
                                    {{ $order->user->name ?? '-' }}
                                </h4>

                                <p class="text-xs text-slate-500 truncate mt-1">
                                    {{ $order->product->nama_barang ?? '-' }}
                                </p>

                            </div>

                            <div class="text-right">
                                <p class="text-sm font-bold text-white">
                                    Rp {{ number_format($order->total_harga,0,',','.') }}
                                </p>
                            </div>

                        </a>

                        @empty

                        <div class="px-6 py-10 text-center text-slate-500">
                            Belum ada pesanan
                        </div>

                        @endforelse

                    </div>

                </div>

            </div>

        </div>
    </div>

    {{-- CHART JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>

    <script>
        const labels = @json($labels);
        const dataOrder = @json($dataOrder);
        const dataPendapatan = @json($dataPendapatan);
        const statusBreakdown = @json($statusBreakdown);

        const ctxLine = document.getElementById('salesChart').getContext('2d');

        const gradientBlue = ctxLine.createLinearGradient(0, 0, 0, 320);
        gradientBlue.addColorStop(0, 'rgba(59,130,246,0.35)');
        gradientBlue.addColorStop(1, 'rgba(59,130,246,0)');

        const gradientGreen = ctxLine.createLinearGradient(0, 0, 0, 320);
        gradientGreen.addColorStop(0, 'rgba(34,197,94,0.35)');
        gradientGreen.addColorStop(1, 'rgba(34,197,94,0)');

        const salesChart = new Chart(ctxLine, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Order',
                        data: dataOrder,
                        borderColor: '#60a5fa',
                        backgroundColor: gradientBlue,
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 4,
                    },
                    {
                        label: 'Revenue',
                        data: dataPendapatan,
                        borderColor: '#4ade80',
                        backgroundColor: gradientGreen,
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        hidden: true,
                        pointRadius: 4,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display:false }
                },
                scales: {
                    x: {
                        ticks: { color:'#64748b' },
                        grid: { color:'rgba(255,255,255,0.04)' }
                    },
                    y: {
                        ticks: { color:'#64748b' },
                        grid: { color:'rgba(255,255,255,0.04)' }
                    }
                }
            }
        });

        function toggleChart(mode) {
            salesChart.data.datasets[0].hidden = mode !== 'order';
            salesChart.data.datasets[1].hidden = mode !== 'revenue';
            salesChart.update();
        }

        new Chart(document.getElementById('donutChart'), {
            type: 'doughnut',
            data: {
                labels: ['Pending','Proses','Packing','Pengantaran','Selesai'],
                datasets: [{
                    data: [
                        statusBreakdown.Pending ?? 0,
                        statusBreakdown.Proses ?? 0,
                        statusBreakdown.Packing ?? 0,
                        statusBreakdown.Pengantaran ?? 0,
                        statusBreakdown.Selesai ?? 0
                    ],
                    backgroundColor: [
                        '#facc15',
                        '#60a5fa',
                        '#818cf8',
                        '#fb923c',
                        '#4ade80'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive:true,
                maintainAspectRatio:false,
                cutout:'75%',
                plugins:{
                    legend:{ display:false }
                }
            }
        });
    </script>
</x-app-layout>