<x-app-layout>
    <x-slot name="header">Edit Produk</x-slot>

    <div class="max-w-2xl mx-auto">

        {{-- Back --}}
        <a href="{{ route('admin.products.show', $product->id) }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-300
                  transition-colors mb-6 group">
            <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"
                 fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M19 12H5M12 5l-7 7 7 7"/>
            </svg>
            Kembali ke Detail Produk
        </a>

        <div class="bg-gray-800/60 border border-gray-700/60 rounded-2xl overflow-hidden">

            {{-- Header card --}}
            <div class="px-6 py-5 border-b border-gray-700/60 flex items-center gap-3">
                <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-blue-600/15 border border-blue-500/20">
                    <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-sm font-semibold text-gray-100">Edit Produk</h1>
                    <p class="text-xs text-gray-500">{{ $product->nama_barang }}</p>
                </div>
            </div>

            <form action="{{ route('admin.products.update', $product->id) }}" method="POST"
                  enctype="multipart/form-data" class="p-6 flex flex-col gap-5">
                @csrf
                @method('PUT')

                {{-- Error list --}}
                @if($errors->any())
                    <div class="flex flex-col gap-1 bg-red-500/10 border border-red-500/20 rounded-xl p-4">
                        @foreach($errors->all() as $error)
                            <p class="text-xs text-red-400 flex items-center gap-2">
                                <svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $error }}
                            </p>
                        @endforeach
                    </div>
                @endif

                {{-- Upload Gambar --}}
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-2">Gambar Produk</label>
                    <label for="gambar"
                           class="flex items-center gap-4 p-4 rounded-xl cursor-pointer
                                  border border-dashed border-gray-600
                                  bg-gray-900/40 hover:bg-gray-900/60 hover:border-gray-500
                                  transition-all duration-150 group">

                        {{-- Thumbnail --}}
                        <div class="relative w-20 h-20 rounded-xl overflow-hidden flex-shrink-0 bg-gray-800">
                            @if($product->gambar)
                                <img id="preview"
                                     src="{{ asset('storage/' . $product->gambar) }}"
                                     class="w-full h-full object-cover">
                            @else
                                <img id="preview" src="" class="hidden w-full h-full object-cover">
                                <div id="preview-placeholder"
                                     class="w-full h-full flex items-center justify-center">
                                    <svg class="w-7 h-7 text-gray-600" fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" stroke-width="1.2">
                                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-5-5L5 21"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        {{-- Text --}}
                        <div class="flex flex-col gap-0.5">
                            <p class="text-sm font-medium text-gray-300 group-hover:text-gray-100 transition-colors">
                                Klik untuk ganti gambar
                            </p>
                            <p class="text-xs text-gray-500">PNG, JPG — maks 2MB</p>
                            <p class="text-xs text-gray-600 mt-1">Kosongkan jika tidak ingin mengubah</p>
                        </div>

                        <div class="ml-auto flex-shrink-0">
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium
                                          text-gray-400 border border-gray-600 rounded-lg px-3 py-1.5
                                          group-hover:border-gray-500 group-hover:text-gray-300 transition-all">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                                Upload
                            </span>
                        </div>

                        <input id="gambar" name="gambar" type="file" accept="image/*" class="hidden">
                    </label>
                    @error('gambar')<p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>@enderror
                </div>

                {{-- Nama Barang --}}
                <div>
                    <label for="nama_barang" class="block text-xs font-medium text-gray-400 mb-2">
                        Nama Barang <span class="text-red-500">*</span>
                    </label>
                    <input id="nama_barang" name="nama_barang" type="text"
                           value="{{ old('nama_barang', $product->nama_barang) }}"
                           placeholder="Contoh: Kaos Polos Hitam"
                           class="w-full text-sm px-3.5 py-2.5 rounded-xl
                                  bg-gray-900/60 border border-gray-700
                                  text-gray-100 placeholder-gray-600
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500/60
                                  transition-all duration-150">
                    @error('nama_barang')<p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>@enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="deskripsi" class="block text-xs font-medium text-gray-400 mb-2">
                        Deskripsi
                        <span class="text-gray-600 font-normal ml-1">— opsional</span>
                    </label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                              placeholder="Deskripsi singkat produk..."
                              class="w-full text-sm px-3.5 py-2.5 rounded-xl resize-y
                                     bg-gray-900/60 border border-gray-700
                                     text-gray-100 placeholder-gray-600
                                     focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500/60
                                     transition-all duration-150">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                </div>

                {{-- Harga & Stok --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="harga" class="block text-xs font-medium text-gray-400 mb-2">
                            Harga (Rp) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-gray-500 font-medium">Rp</span>
                            <input id="harga" name="harga" type="number" min="0"
                                   value="{{ old('harga', $product->harga) }}"
                                   placeholder="0"
                                   class="w-full text-sm pl-9 pr-3.5 py-2.5 rounded-xl
                                          bg-gray-900/60 border border-gray-700
                                          text-gray-100 placeholder-gray-600
                                          focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500/60
                                          transition-all duration-150">
                        </div>
                        @error('harga')<p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="stok" class="block text-xs font-medium text-gray-400 mb-2">
                            Stok <span class="text-red-500">*</span>
                        </label>
                        <input id="stok" name="stok" type="number" min="0"
                               value="{{ old('stok', $product->stok) }}"
                               placeholder="0"
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl
                                      bg-gray-900/60 border border-gray-700
                                      text-gray-100 placeholder-gray-600
                                      focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500/60
                                      transition-all duration-150">
                        @error('stok')<p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Jenis Pembayaran --}}
                <div>
                    <label for="jenis_pembayaran" class="block text-xs font-medium text-gray-400 mb-2">
                        Jenis Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <select id="jenis_pembayaran" name="jenis_pembayaran"
                            class="w-full text-sm px-3.5 py-2.5 rounded-xl
                                   bg-gray-900/60 border border-gray-700
                                   text-gray-100
                                   focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500/60
                                   transition-all duration-150">
                        <option value="" class="bg-gray-800">Pilih metode...</option>
                        <option value="COD" class="bg-gray-800"
                            {{ old('jenis_pembayaran', $product->jenis_pembayaran) == 'COD' ? 'selected' : '' }}>
                            COD
                        </option>
                        <option value="Transfer Bank" class="bg-gray-800"
                            {{ old('jenis_pembayaran', $product->jenis_pembayaran) == 'Transfer Bank' ? 'selected' : '' }}>
                            Transfer Bank
                        </option>
                    </select>
                    @error('jenis_pembayaran')<p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>@enderror
                </div>

                {{-- Divider --}}
                <div class="border-t border-gray-700/60 pt-5 flex items-center gap-3">
                    <a href="{{ route('admin.products.show', $product->id) }}"
                       class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold
                              bg-gray-700/60 text-gray-300
                              hover:bg-gray-700 hover:text-gray-100
                              active:scale-[0.98] transition-all duration-150">
                        Batal
                    </a>
                    <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-2
                                   py-2.5 rounded-xl text-sm font-semibold
                                   bg-blue-600 text-white
                                   hover:bg-blue-500 active:scale-[0.98]
                                   transition-all duration-150 shadow-lg shadow-blue-600/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v14a2 2 0 01-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        document.getElementById('gambar').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            const preview = document.getElementById('preview');
            const placeholder = document.getElementById('preview-placeholder');
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    </script>

</x-app-layout>