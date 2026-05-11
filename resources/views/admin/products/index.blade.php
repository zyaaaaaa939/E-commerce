<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl ml-4 font-black tracking-tight text-white">
                    Daftar <span class="text-blue-400">Produk</span>
                </h1>
                <p class="text-sm ml-4 text-slate-500 mt-1">
                    Kelola semua produk toko Vendora
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto">

        {{-- TOP TOOLBAR --}}
        <div class="mb-8 flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

            {{-- LEFT --}}
            <div>
                <h2 class="text-[30px] ml-4 font-black tracking-tight text-white">
                    Semua Produk
                </h2>

                <p class="text-slate-500 mt-1 ml-4">
                    {{ $products->count() }} produk terdaftar
                </p>
            </div>

            {{-- RIGHT --}}
            <a href="{{ route('admin.products.create') }}"
               class="group inline-flex items-center justify-center gap-3
                      px-6 py-4 rounded-2xl
                      bg-gradient-to-r from-blue-600 to-indigo-600
                      hover:from-blue-500 hover:to-indigo-500
                      text-white font-bold text-sm
                      shadow-[0_10px_35px_rgba(37,99,235,0.35)]
                      hover:shadow-[0_16px_40px_rgba(37,99,235,0.45)]
                      hover:-translate-y-0.5
                      transition-all duration-300">

                <svg class="w-5 h-5 transition-transform duration-300 group-hover:rotate-90"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2.5"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     viewBox="0 0 24 24">

                    <path d="M12 4v16m8-8H4"/>
                </svg>

                Tambah Produk
            </a>
        </div>

        {{-- FLASH MESSAGE --}}
        @if(session('success'))
            <div class="mb-7 relative overflow-hidden
                        rounded-2xl border border-emerald-500/20
                        bg-emerald-500/10 backdrop-blur-xl p-4">

                <div class="absolute inset-y-0 left-0 w-1 bg-emerald-400"></div>

                <div class="flex items-start gap-3">

                    <div class="w-10 h-10 rounded-xl
                                bg-emerald-500/15
                                flex items-center justify-center
                                text-emerald-400 flex-shrink-0">

                        <svg class="w-5 h-5"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             viewBox="0 0 24 24">

                            <path d="M9 12l2 2 4-4"/>
                            <circle cx="12" cy="12" r="10"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-emerald-300">
                            Berhasil
                        </p>

                        <p class="text-sm text-emerald-400/80 mt-0.5">
                            {{ session('success') }}
                        </p>
                    </div>

                </div>
            </div>
        @endif

        {{-- EMPTY --}}
        @if($products->isEmpty())

            <div class="relative overflow-hidden
                        rounded-[32px]
                        border border-white/10
                        bg-[#0B1220]/90
                        backdrop-blur-xl">

                {{-- Glow --}}
                <div class="absolute -top-24 right-0 w-72 h-72 bg-blue-600/10 blur-3xl rounded-full"></div>
                <div class="absolute bottom-0 left-0 w-72 h-72 bg-purple-600/10 blur-3xl rounded-full"></div>

                <div class="relative z-10 flex flex-col items-center justify-center py-28 px-6 text-center">

                    <div class="w-24 h-24 rounded-[28px]
                                bg-gradient-to-br from-blue-500/10 to-purple-500/10
                                border border-white/10
                                flex items-center justify-center
                                shadow-2xl shadow-blue-500/10 mb-6">

                        <svg class="w-10 h-10 text-slate-500"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.5"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             viewBox="0 0 24 24">

                            <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <path d="M16 10a4 4 0 01-8 0"/>
                        </svg>
                    </div>

                    <h3 class="text-2xl font-bold text-white">
                        Belum ada produk
                    </h3>

                    <p class="text-slate-500 mt-2 max-w-sm">
                        Mulai tambahkan produk pertama untuk mulai menjual di platform Vendora.
                    </p>

                    <a href="{{ route('admin.products.create') }}"
                       class="mt-8 inline-flex items-center gap-3
                              px-6 py-3 rounded-2xl
                              bg-gradient-to-r from-blue-600 to-indigo-600
                              hover:from-blue-500 hover:to-indigo-500
                              text-white font-semibold
                              transition-all duration-300
                              hover:-translate-y-0.5">

                        <svg class="w-5 h-5"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2.5"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             viewBox="0 0 24 24">

                            <path d="M12 4v16m8-8H4"/>
                        </svg>

                        Tambah Produk
                    </a>
                </div>
            </div>

        @else

            {{-- PRODUCT GRID --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 gap-6">

                @foreach($products as $p)

                    <a href="{{ route('admin.products.show', $p->id) }}"
                       class="group relative overflow-hidden
                              rounded-[28px]
                              border border-white/10
                              bg-[#0B1220]/90
                              backdrop-blur-xl
                              hover:border-blue-500/30
                              transition-all duration-300
                              hover:-translate-y-1
                              hover:shadow-[0_20px_50px_rgba(37,99,235,0.18)]">

                        {{-- BACKGROUND GLOW --}}
                        <div class="absolute -top-16 -right-16 w-48 h-48
                                    bg-blue-600/10 blur-3xl rounded-full
                                    opacity-0 group-hover:opacity-100
                                    transition duration-500"></div>

                        {{-- IMAGE --}}
                        <div class="relative aspect-square overflow-hidden">

                            @if($p->gambar)

                                <img src="{{ asset('storage/'.$p->gambar) }}"
                                     class="w-full h-full object-cover
                                            transition-transform duration-500
                                            group-hover:scale-110">

                            @else

                                <div class="w-full h-full
                                            bg-gradient-to-br from-slate-800 to-slate-900
                                            flex items-center justify-center">

                                    <svg class="w-14 h-14 text-slate-600"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.3"
                                         viewBox="0 0 24 24">

                                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M21 15l-5-5L5 21"/>
                                    </svg>
                                </div>

                            @endif

                            {{-- OVERLAY --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-[#050816] via-transparent to-transparent"></div>

                            {{-- BADGE --}}
                            <div class="absolute top-4 left-4">

                                <span class="inline-flex items-center gap-2
                                             px-3 py-1.5 rounded-full
                                             text-[11px] font-bold
                                             backdrop-blur-xl border

                                             {{ $p->jenis_pembayaran === 'COD'
                                                ? 'bg-emerald-500/10 text-emerald-300 border-emerald-500/20'
                                                : 'bg-blue-500/10 text-blue-300 border-blue-500/20' }}">

                                    <span class="w-1.5 h-1.5 rounded-full
                                                 {{ $p->jenis_pembayaran === 'COD'
                                                    ? 'bg-emerald-400'
                                                    : 'bg-blue-400' }}">
                                    </span>

                                    {{ $p->jenis_pembayaran }}
                                </span>

                            </div>

                            {{-- STOCK --}}
                            <div class="absolute top-4 right-4">

                                <div class="px-3 py-1.5 rounded-full
                                            bg-black/40 backdrop-blur-xl
                                            border border-white/10">

                                    <p class="text-[11px] font-bold
                                              {{ $p->stok < 5
                                                    ? 'text-red-400'
                                                    : 'text-white' }}">

                                        Stok: {{ $p->stok }}

                                    </p>
                                </div>
                            </div>

                        </div>

                        {{-- CONTENT --}}
                        <div class="relative z-10 p-5">

                            {{-- PRODUCT NAME --}}
                            <h3 class="text-lg font-bold text-white leading-snug
                                       line-clamp-2
                                       group-hover:text-blue-300
                                       transition-colors duration-300">

                                {{ $p->nama_barang }}

                            </h3>

                            {{-- PRICE --}}
                            <div class="mt-4 flex items-end justify-between">

                                <div>
                                    <p class="text-xs uppercase tracking-widest text-slate-500 font-semibold">
                                        Harga
                                    </p>

                                    <p class="mt-1 text-2xl font-black text-blue-400 tracking-tight">
                                        Rp {{ number_format($p->harga, 0, ',', '.') }}
                                    </p>
                                </div>

                                {{-- Arrow --}}
                                <div class="w-12 h-12 rounded-2xl
                                            bg-white/[0.04]
                                            border border-white/10
                                            flex items-center justify-center
                                            text-slate-400
                                            group-hover:bg-blue-500
                                            group-hover:text-white
                                            group-hover:border-blue-500
                                            transition-all duration-300">

                                    <svg class="w-5 h-5"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2.2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         viewBox="0 0 24 24">

                                        <line x1="7" y1="17" x2="17" y2="7"/>
                                        <polyline points="7 7 17 7 17 17"/>
                                    </svg>
                                </div>

                            </div>

                        </div>
                    </a>

                @endforeach

            </div>

        @endif

    </div>
</x-app-layout>