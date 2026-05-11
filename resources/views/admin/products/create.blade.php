<x-app-layout>
    <div class="min-h-screen flex items-start justify-center">
        <div
            class="w-full max-w-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4">
            {{-- Back + Judul --}}
            <div class="flex items-center gap-3 mb-6">
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border
                          border-gray-300 dark:border-gray-600
                          text-gray-500 dark:text-gray-400
                          hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <h1 class="text-base font-semibold text-gray-900 dark:text-gray-100">Tambah Produk</h1>
            </div>

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
                class="flex flex-col gap-4">
                @csrf

                {{-- Upload Gambar --}}
                <div>
                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1.5">Gambar Produk</label>

                    <label for="gambar" class="flex flex-col items-center justify-center gap-2 h-32 cursor-pointer
                  border border-dashed border-gray-300 dark:border-gray-600
                  rounded-lg bg-gray-50 dark:bg-gray-700
                  hover:bg-gray-100 dark:hover:bg-gray-600 transition" id="upload-area">
                        {{-- Preview --}}
                        <img id="preview" src="" alt="" class="hidden h-24 w-24 object-cover rounded-lg">

                        {{-- Placeholder --}}
                        <div id="placeholder" class="flex flex-col items-center gap-2">
                            <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V8m0 0l-3 3m3-3l3 3" />
                                <rect x="3" y="3" width="18" height="18" rx="4" />
                            </svg>
                            <span class="text-xs text-gray-400">Klik untuk upload</span>
                            <span class="text-xs text-gray-400">PNG, JPG maks 2MB</span>
                        </div>

                        <input id="gambar" name="gambar" type="file" accept="image/*" class="hidden">
                    </label>
                    @error('gambar')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>


                {{-- Nama Barang --}}
                <div>
                    <label for="nama_barang" class="block text-xs text-gray-500 dark:text-gray-400 mb-1.5">Nama
                        Barang</label>
                    <input id="nama_barang" name="nama_barang" type="text" value="{{ old('nama_barang') }}"
                        placeholder="Contoh: Kaos Polos Hitam" class="w-full text-sm px-3 py-2 rounded-lg border
                                  border-gray-300 dark:border-gray-600
                                  bg-white dark:bg-gray-700
                                  text-gray-900 dark:text-gray-100
                                  placeholder-gray-400 dark:placeholder-gray-500
                                  focus:outline-none focus:ring-1 focus:ring-gray-400 dark:focus:ring-gray-500">
                    @error('nama_barang')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="deskripsi" class="block text-xs text-gray-500 dark:text-gray-400 mb-1.5">
                        Deskripsi <span class="text-gray-400 dark:text-gray-500">(opsional)</span>
                    </label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi singkat produk..."
                        class="w-full text-sm px-3 py-2 rounded-lg border resize-y
                                     border-gray-300 dark:border-gray-600
                                     bg-white dark:bg-gray-700
                                     text-gray-900 dark:text-gray-100
                                     placeholder-gray-400 dark:placeholder-gray-500
                                     focus:outline-none focus:ring-1 focus:ring-gray-400 dark:focus:ring-gray-500">{{ old('deskripsi') }}</textarea>
                </div>

                {{-- Harga & Stok --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="harga" class="block text-xs text-gray-500 dark:text-gray-400 mb-1.5">Harga
                            (Rp)</label>
                        <input id="harga" name="harga" type="number" min="0" value="{{ old('harga') }}" placeholder="0"
                            class="w-full text-sm px-3 py-2 rounded-lg border
                                      border-gray-300 dark:border-gray-600
                                      bg-white dark:bg-gray-700
                                      text-gray-900 dark:text-gray-100
                                      placeholder-gray-400
                                      focus:outline-none focus:ring-1 focus:ring-gray-400 dark:focus:ring-gray-500">
                        @error('harga')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="stok" class="block text-xs text-gray-500 dark:text-gray-400 mb-1.5">Stok</label>
                        <input id="stok" name="stok" type="number" min="0" value="{{ old('stok') }}" placeholder="0"
                            class="w-full text-sm px-3 py-2 rounded-lg border
                                      border-gray-300 dark:border-gray-600
                                      bg-white dark:bg-gray-700
                                      text-gray-900 dark:text-gray-100
                                      placeholder-gray-400
                                      focus:outline-none focus:ring-1 focus:ring-gray-400 dark:focus:ring-gray-500">
                        @error('stok')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Jenis Pembayaran --}}
                <div class="flex flex-col gap-1.5">
                    <label for="jenis_pembayaran" class="text-xs text-gray-500 dark:text-gray-400">Jenis
                        Pembayaran</label>
                    <select id="jenis_pembayaran" name="jenis_pembayaran" class="w-full text-sm px-3 py-2 rounded-lg border
                   border-gray-300 dark:border-gray-600
                   bg-white dark:bg-gray-700
                   text-gray-900 dark:text-gray-100
                   focus:outline-none focus:ring-1 focus:ring-gray-400 dark:focus:ring-gray-500">
                        <option value="">Pilih metode...</option>
                        <option value="COD" {{ old('jenis_pembayaran') == 'COD' ? 'selected' : '' }}>COD</option>
                        <option value="Transfer Bank" {{ old('jenis_pembayaran') == 'Transfer Bank' ? 'selected' : '' }}>
                            Transfer Bank</option>
                    </select>
                    @error('jenis_pembayaran')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3 pt-6 mt-2 border-t border-gray-100 dark:border-gray-700">
                    <div class="flex-1">
                        <a href="{{ route('admin.products.index') }}"
                            class="block w-full px-4 py-2 md:px-6 md:py-3 text-sm font-semibold text-center text-gray-700 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 rounded-xl transition-all">
                            Batal
                        </a>
                    </div>
                    <div class="flex-1">
                        <button type="submit"
                            class="block w-full px-4 py-2 md:px-6 md:py-3 text-sm font-bold text-center text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm shadow-emerald-500/10 transition-all active:scale-[0.98]">
                            Simpan Produk
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <script>
        document.getElementById('gambar').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            const preview = document.getElementById('preview');
            const placeholder = document.getElementById('placeholder');

            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        });
    </script>

</x-app-layout>