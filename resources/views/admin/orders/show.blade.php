<x-app-layout>
    <x-slot name="header">Detail Pesanan</x-slot>

    <div class="max-w-3xl mx-auto">

        {{-- Back --}}
        <a href="{{ route('admin.orders.index') }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-300
                  transition-colors mb-6 group">
            <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"
                 fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M19 12H5M12 5l-7 7 7 7"/>
            </svg>
            Kembali ke Daftar Pesanan
        </a>

        {{-- Flash --}}
        @if(session('success'))
            <div class="flex items-center gap-3 mb-5 px-4 py-3 rounded-xl
                        bg-green-500/10 border border-green-500/20 text-green-400 text-sm">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @php
            $currentStatus = optional($order->orderUpdates->first())->status ?? $order->status_pembayaran;
            $steps = ['Pending', 'Proses', 'Packing', 'Pengantaran', 'Selesai'];
            $currentIdx = array_search($currentStatus, $steps);
            $statusConfig = [
                'Pending'     => ['bg'=>'bg-yellow-500/15',  'text'=>'text-yellow-400',  'dot'=>'bg-yellow-400',  'label'=>'Pending'],
                'Proses'      => ['bg'=>'bg-blue-500/15',    'text'=>'text-blue-400',    'dot'=>'bg-blue-400',    'label'=>'Diproses'],
                'Packing'     => ['bg'=>'bg-indigo-500/15',  'text'=>'text-indigo-400',  'dot'=>'bg-indigo-400',  'label'=>'Packing'],
                'Pengantaran' => ['bg'=>'bg-orange-500/15',  'text'=>'text-orange-400',  'dot'=>'bg-orange-400',  'label'=>'Dikirim'],
                'Selesai'     => ['bg'=>'bg-green-500/15',   'text'=>'text-green-400',   'dot'=>'bg-green-400',   'label'=>'Selesai'],
            ];
            $sc = $statusConfig[$currentStatus] ?? $statusConfig['Pending'];
        @endphp

        <div class="space-y-4">

            {{-- Header card: order ID + status --}}
            <div class="bg-gray-800/60 border border-gray-700/60 rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Order ID</p>
                        <p class="text-xl font-bold text-gray-100 font-mono">
                            #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                        </p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold
                                 {{ $sc['bg'] }} {{ $sc['text'] }}">
                        <span class="w-2 h-2 rounded-full {{ $sc['dot'] }}
                                     {{ $currentStatus !== 'Selesai' ? 'animate-pulse' : '' }}"></span>
                        {{ $sc['label'] }}
                    </span>
                </div>

                {{-- Progress stepper --}}
                <div class="mt-5">
                    <div class="flex items-center">
                        @foreach($steps as $i => $step)
                        @php
                            $done    = $i <= $currentIdx;
                            $current = $i === $currentIdx;
                        @endphp
                        <div class="flex items-center {{ $i < count($steps)-1 ? 'flex-1' : '' }}">
                            <div class="flex flex-col items-center gap-1">
                                <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold
                                             transition-all duration-300
                                             {{ $done
                                                ? ($current ? 'bg-blue-500 text-white ring-4 ring-blue-500/20' : 'bg-green-500 text-white')
                                                : 'bg-gray-700 text-gray-500' }}">
                                    @if($done && !$current)
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3"
                                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                            <path d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @else
                                        {{ $i+1 }}
                                    @endif
                                </div>
                                <p class="text-[10px] {{ $done ? 'text-gray-300' : 'text-gray-600' }} whitespace-nowrap">
                                    {{ $step === 'Pengantaran' ? 'Kirim' : $step }}
                                </p>
                            </div>
                            @if($i < count($steps)-1)
                                <div class="flex-1 h-0.5 mx-1 mb-4 rounded-full
                                             {{ $i < $currentIdx ? 'bg-green-500' : 'bg-gray-700' }}">
                                </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>

                <p class="text-xs text-gray-600 mt-4">
                    Dibuat {{ optional($order->created_at)->format('d M Y, H:i') }} WIB
                </p>
            </div>

            {{-- Grid: Pembeli + Produk --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                {{-- Pembeli --}}
                <div class="bg-gray-800/60 border border-gray-700/60 rounded-2xl p-5">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4">Pembeli</p>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-11 h-11 rounded-full bg-gradient-to-br from-indigo-500 to-blue-600
                                    flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                            {{ strtoupper(substr($order->user->name ?? '?', 0, 2)) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-100">{{ $order->user->name ?? '-' }}</p>
                            <p class="text-xs text-gray-500">{{ $order->user->email ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="space-y-2 pt-3 border-t border-gray-700/60">
                        <div class="flex justify-between">
                            <span class="text-xs text-gray-500">ID Pembeli</span>
                            <span class="text-xs text-gray-300 font-mono">#{{ $order->user_id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-xs text-gray-500">Member sejak</span>
                            <span class="text-xs text-gray-300">{{ optional($order->user?->created_at)->format('M Y') ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Produk --}}
                <div class="bg-gray-800/60 border border-gray-700/60 rounded-2xl p-5">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4">Produk</p>
                    <div class="flex items-center gap-3 mb-4">
                        @if($order->product->gambar ?? null)
                            <img src="{{ asset('storage/'.$order->product->gambar) }}"
                                 class="w-14 h-14 rounded-xl object-cover border border-gray-700 flex-shrink-0">
                        @else
                            <div class="w-14 h-14 rounded-xl bg-gray-700 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor"
                                     stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-semibold text-gray-100">{{ $order->product->nama_barang ?? '-' }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Rp {{ number_format($order->product->harga ?? 0, 0, ',', '.') }} / item
                            </p>
                        </div>
                    </div>
                    <div class="space-y-2 pt-3 border-t border-gray-700/60">
                        <div class="flex justify-between">
                            <span class="text-xs text-gray-500">Jumlah</span>
                            <span class="text-xs text-gray-300 font-semibold">{{ $order->jumlah }}x</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-xs text-gray-500">Metode Bayar</span>
                            <span class="text-xs text-gray-300">{{ $order->product->jenis_pembayaran ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between pt-1 border-t border-gray-700/40">
                            <span class="text-xs font-semibold text-gray-400">Total</span>
                            <span class="text-sm font-bold text-blue-400">
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Update Status --}}
            @if($currentStatus !== 'Selesai')
            <div class="bg-gray-800/60 border border-gray-700/60 rounded-2xl p-5">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4">Update Status Pesanan</p>

                <form action="{{ route('admin.orders.updateStatus', ['order' => $order->id]) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="flex items-center gap-3">
                        <select name="status"
                                class="flex-1 text-sm px-3.5 py-2.5 rounded-xl
                                       bg-gray-900/60 border border-gray-700
                                       text-gray-100
                                       focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500/60
                                       transition-all duration-150">
                            @foreach(['Proses','Packing','Pengantaran','Selesai'] as $s)
                                @php $sIdx = array_search($s, $steps); @endphp
                                <option value="{{ $s }}"
                                        {{ $sIdx <= $currentIdx ? 'disabled' : '' }}
                                        {{ optional($order->orderUpdates->first())->status === $s ? 'selected' : '' }}
                                        class="bg-gray-800">
                                    {{ $s === 'Pengantaran' ? 'Pengantaran (Dikirim)' : $s }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl
                                       text-sm font-semibold bg-blue-600 text-white
                                       hover:bg-blue-500 active:scale-95
                                       transition-all duration-150 shadow-lg shadow-blue-600/20 flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Update
                        </button>
                    </div>
                    @error('status')
                        <p class="text-xs text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </form>

                <p class="text-xs text-gray-600 mt-3">
                    Status hanya bisa maju — tidak bisa mundur ke status sebelumnya.
                </p>
            </div>
            @else
            <div class="flex items-center gap-3 px-5 py-4 rounded-2xl
                        bg-green-500/10 border border-green-500/20">
                <svg class="w-5 h-5 text-green-400 flex-shrink-0" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-green-400">Pesanan Selesai</p>
                    <p class="text-xs text-green-600 mt-0.5">Transaksi ini sudah berhasil diselesaikan.</p>
                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>