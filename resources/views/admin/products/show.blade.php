<x-app-layout>
    <x-slot name="header">Detail Produk</x-slot>

    <div class="max-w-3xl mx-auto">

        {{-- Back button --}}
        <a href="{{ route('admin.products.index') }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-300
                  transition-colors mb-6 group">
            <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"
                 fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M19 12H5M12 5l-7 7 7 7"/>
            </svg>
            Kembali ke Daftar Produk
        </a>

        {{-- Main Card --}}
        <div class="bg-gray-800/60 border border-gray-700/60 rounded-2xl overflow-hidden">

            {{-- Gambar --}}
            <div class="relative w-full h-64 bg-gray-800">
                @if($product->gambar)
                    <img src="{{ asset('storage/'.$product->gambar) }}"
                         class="w-full h-full object-cover">
                    {{-- overlay gradient --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-transparent to-transparent"></div>
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <svg class="w-16 h-16 text-gray-700" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1">
                            <rect x="3" y="3" width="18" height="18" rx="3"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-5-5L5 21"/>
                        </svg>
                    </div>
                @endif

                {{-- Badge jenis pembayaran --}}
                <span class="absolute top-4 left-4 text-xs font-semibold px-3 py-1
                              rounded-full backdrop-blur-sm
                              {{ $product->jenis_pembayaran === 'COD'
                                 ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30'
                                 : 'bg-blue-500/20 text-blue-400 border border-blue-500/30' }}">
                    {{ $product->jenis_pembayaran }}
                </span>
            </div>

            {{-- Detail Info --}}
            <div class="p-6">

                {{-- Nama & Harga --}}
                <div class="flex items-start justify-between gap-4 mb-5">
                    <div>
                        <h1 class="text-xl font-bold text-gray-100 leading-tight">
                            {{ $product->nama_barang }}
                        </h1>
                        <p class="text-xs text-gray-500 mt-1">ID #{{ $product->id }}</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-2xl font-bold text-blue-400">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                {{-- Stats row --}}
                <div class="grid grid-cols-2 gap-3 mb-5">
                    <div class="bg-gray-900/60 rounded-xl p-4 border border-gray-700/40">
                        <p class="text-xs text-gray-500 mb-1">Stok Tersedia</p>
                        <p class="text-xl font-bold
                                   {{ $product->stok < 5 ? 'text-red-400' : 'text-gray-100' }}">
                            {{ $product->stok }}
                            @if($product->stok < 5)
                                <span class="text-xs font-normal text-red-500 ml-1">Stok menipis</span>
                            @endif
                        </p>
                    </div>
                    <div class="bg-gray-900/60 rounded-xl p-4 border border-gray-700/40">
                        <p class="text-xs text-gray-500 mb-1">Metode Pembayaran</p>
                        <p class="text-base font-semibold text-gray-100">{{ $product->jenis_pembayaran }}</p>
                    </div>
                </div>

                {{-- Deskripsi --}}
                @if($product->deskripsi)
                    <div class="mb-6">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                            Deskripsi
                        </p>
                        <p class="text-sm text-gray-300 leading-relaxed">
                            {{ $product->deskripsi }}
                        </p>
                    </div>
                @endif

                {{-- Divider --}}
                <div class="border-t border-gray-700/60 mb-5"></div>

                {{-- Action Buttons --}}
                <div class="flex items-center gap-3">

                    {{-- Edit --}}
                    <a href="{{ route('admin.products.edit', $product->id) }}"
                       class="flex-1 inline-flex items-center justify-center gap-2
                              px-4 py-2.5 rounded-xl text-sm font-semibold
                              bg-gray-700 text-gray-200
                              hover:bg-gray-600 active:scale-95
                              transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                        Edit Produk
                    </a>

                    {{-- Hapus --}}
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                          onsubmit="return confirmDelete(event)">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2
                                       px-4 py-2.5 rounded-xl text-sm font-semibold
                                       bg-red-500/10 text-red-400 border border-red-500/20
                                       hover:bg-red-500/20 hover:border-red-500/40
                                       active:scale-95 transition-all duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                                <path d="M10 11v6M14 11v6"/>
                                <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
                            </svg>
                            Hapus
                        </button>
                    </form>

                </div>

            </div>
        </div>

    </div>

    {{-- Custom delete confirm modal --}}
    <div id="deleteModal"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4"
         style="background:rgba(0,0,0,0.6);backdrop-filter:blur(4px);">
        <div class="bg-gray-800 border border-gray-700 rounded-2xl p-6 w-full max-w-sm shadow-2xl">
            <div class="flex items-center justify-center w-12 h-12 rounded-full
                         bg-red-500/10 border border-red-500/20 mx-auto mb-4">
                <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                    <path d="M10 11v6M14 11v6"/>
                    <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
                </svg>
            </div>
            <h3 class="text-base font-semibold text-gray-100 text-center mb-1">Hapus Produk?</h3>
            <p class="text-sm text-gray-400 text-center mb-6">
                Produk <span class="font-medium text-gray-200">{{ $product->nama_barang }}</span>
                akan dihapus permanen dan tidak bisa dikembalikan.
            </p>
            <div class="flex gap-3">
                <button onclick="closeModal()"
                        class="flex-1 py-2.5 rounded-xl text-sm font-semibold
                               bg-gray-700 text-gray-300 hover:bg-gray-600 transition">
                    Batal
                </button>
                <button id="confirmDeleteBtn"
                        class="flex-1 py-2.5 rounded-xl text-sm font-semibold
                               bg-red-600 text-white hover:bg-red-500 transition">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        let pendingForm = null;

        function confirmDelete(e) {
            e.preventDefault();
            pendingForm = e.target;
            const modal = document.getElementById('deleteModal');
            modal.style.display = 'flex';
            modal.classList.remove('hidden');
            return false;
        }

        function closeModal() {
            const modal = document.getElementById('deleteModal');
            modal.style.display = 'none';
            pendingForm = null;
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (pendingForm) pendingForm.submit();
        });

        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>

</x-app-layout>