<x-app-layout>
    <x-slot name="header">Daftar Produk</x-slot>

    <div class="max-w-7xl mx-auto">

        {{-- Toolbar --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-100">Semua Produk</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ $products->count() }} produk terdaftar</p>
            </div>
            <a href="{{ route('admin.products.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold rounded-xl
                      bg-blue-600 text-white hover:bg-blue-500 active:scale-95
                      transition-all duration-150 shadow-lg shadow-blue-600/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Produk
            </a>
        </div>

        {{-- Flash message --}}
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

        {{-- Grid --}}
        @if($products->isEmpty())
            <div class="flex flex-col items-center justify-center py-24 text-center">
                <div class="w-16 h-16 rounded-2xl bg-gray-800 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-gray-600" fill="none" stroke="currentColor"
                         stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 01-8 0"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-400">Belum ada produk</p>
                <p class="text-xs text-gray-600 mt-1">Mulai tambah produk pertama kamu</p>
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                @foreach($products as $p)
                    <a href="{{ route('admin.products.show', $p->id) }}"
                       class="group flex flex-col bg-gray-800/60 border border-gray-700/60
                              rounded-2xl overflow-hidden
                              hover:border-gray-600 hover:bg-gray-800
                              hover:-translate-y-0.5 hover:shadow-xl hover:shadow-black/30
                              transition-all duration-200 cursor-pointer">

                        {{-- Gambar --}}
                        <div class="relative w-full aspect-square overflow-hidden bg-gray-800">
                            @if($p->gambar)
                                <img src="{{ asset('storage/'.$p->gambar) }}"
                                     class="w-full h-full object-cover
                                            group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-10 h-10 text-gray-600" fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" stroke-width="1.2">
                                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M21 15l-5-5L5 21"/>
                                    </svg>
                                </div>
                            @endif

                            {{-- Badge jenis pembayaran --}}
                            <span class="absolute top-2 left-2 text-[10px] font-semibold px-2 py-0.5
                                         rounded-full backdrop-blur-sm
                                         {{ $p->jenis_pembayaran === 'COD'
                                            ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30'
                                            : 'bg-blue-500/20 text-blue-400 border border-blue-500/30' }}">
                                {{ $p->jenis_pembayaran }}
                            </span>
                        </div>

                        {{-- Info --}}
                        <div class="flex flex-col flex-1 p-3">
                            <p class="text-sm font-semibold text-gray-100 leading-tight mb-1
                                       line-clamp-2 group-hover:text-white transition-colors">
                                {{ $p->nama_barang }}
                            </p>
                            <p class="text-sm font-bold text-blue-400 mt-auto">
                                Rp {{ number_format($p->harga, 0, ',', '.') }}
                            </p>

                            {{-- Footer: stok --}}
                            <div class="flex items-center justify-between mt-2 pt-2
                                         border-t border-gray-700/60">
                                <span class="text-xs text-gray-500">Stok</span>
                                <span class="text-xs font-semibold
                                              {{ $p->stok < 5 ? 'text-red-400' : 'text-gray-300' }}">
                                    {{ $p->stok }}
                                    @if($p->stok < 5)
                                        <span class="text-red-500">!</span>
                                    @endif
                                </span>
                            </div>
                        </div>

                    </a>
                @endforeach
            </div>
        @endif

    </div>
</x-app-layout>