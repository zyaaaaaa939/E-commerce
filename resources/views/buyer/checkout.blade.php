<x-buyer-layout>
    <x-slot name="title">Checkout — {{ $product->nama_barang }}</x-slot>

    @push('styles')
    <style>
        .back-link {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 13px; color: #64748b; text-decoration: none;
            margin-bottom: 24px; transition: color 0.15s;
        }
        .back-link:hover { color: #F97316; }
        .back-link svg { width: 15px; height: 15px; transition: transform 0.15s; }
        .back-link:hover svg { transform: translateX(-2px); }

        .checkout-wrap {
            display: grid; grid-template-columns: 1fr 380px; gap: 24px; align-items: start;
        }
        @media(max-width: 860px) { .checkout-wrap { grid-template-columns: 1fr; } }

        /* ── Left: form ── */
        .form-card {
            background: #161f30;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 20px; overflow: hidden;
        }
        .form-card-header {
            padding: 20px 24px; border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex; align-items: center; gap: 10px;
        }
        .form-card-header-icon {
            width: 36px; height: 36px; border-radius: 10px;
            background: rgba(249,115,22,0.12); border: 1px solid rgba(249,115,22,0.2);
            display: flex; align-items: center; justify-content: center;
        }
        .form-card-header h2 {
            font-family: 'Sora', sans-serif; font-size: 15px; font-weight: 700; color: #f1f5f9;
        }
        .form-card-header p { font-size: 12px; color: #475569; }
        .form-body { padding: 24px; display: flex; flex-direction: column; gap: 20px; }

        .field-label {
            display: block; font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.06em;
            color: #64748b; margin-bottom: 10px;
        }
        .field-required { color: #F97316; margin-left: 2px; }

        /* Qty stepper */
        .qty-stepper {
            display: flex; align-items: center; gap: 0;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px; overflow: hidden;
            width: fit-content;
        }
        .qty-stepper button {
            width: 44px; height: 44px;
            background: none; border: none;
            color: #94a3b8; font-size: 20px;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            transition: background 0.15s, color 0.15s;
        }
        .qty-stepper button:hover { background: rgba(249,115,22,0.1); color: #F97316; }
        .qty-stepper input {
            width: 56px; height: 44px;
            background: none; border: none; border-left: 1px solid rgba(255,255,255,0.08); border-right: 1px solid rgba(255,255,255,0.08);
            color: #f1f5f9; font-family: 'Sora', sans-serif;
            font-size: 16px; font-weight: 700; text-align: center; outline: none;
        }
        .qty-max { font-size: 12px; color: #475569; margin-left: 12px; }

        /* Payment method */
        .payment-options { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .payment-option { position: relative; }
        .payment-option input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
        .payment-option label {
            display: flex; flex-direction: column; gap: 4px;
            padding: 14px 16px; border-radius: 12px; cursor: pointer;
            border: 1.5px solid rgba(255,255,255,0.07);
            background: rgba(255,255,255,0.02);
            transition: border-color 0.15s, background 0.15s;
        }
        .payment-option input:checked + label {
            border-color: #F97316;
            background: rgba(249,115,22,0.08);
        }
        .payment-option label .pay-icon {
            width: 28px; height: 28px; border-radius: 8px; margin-bottom: 6px;
            display: flex; align-items: center; justify-content: center;
            background: rgba(255,255,255,0.05);
        }
        .payment-option input:checked + label .pay-icon { background: rgba(249,115,22,0.15); }
        .payment-option label .pay-icon svg { width: 15px; height: 15px; color: #94a3b8; }
        .payment-option input:checked + label .pay-icon svg { color: #F97316; }
        .payment-option label .pay-name { font-size: 13px; font-weight: 600; color: #cbd5e1; }
        .payment-option label .pay-desc { font-size: 11px; color: #475569; }

        /* Error */
        .field-error { font-size: 11px; color: #f87171; margin-top: 6px; }

        /* ── Right: order summary ── */
        .summary-card {
            background: #161f30;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 20px; overflow: hidden;
            position: sticky; top: 76px;
        }
        .summary-header {
            padding: 18px 20px; border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .summary-header h3 {
            font-family: 'Sora', sans-serif; font-size: 13px; font-weight: 700; color: #f1f5f9;
        }
        .summary-product {
            padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex; gap: 12px; align-items: center;
        }
        .summary-img {
            width: 56px; height: 56px; border-radius: 10px; overflow: hidden;
            background: #1a2540; flex-shrink: 0; border: 1px solid rgba(255,255,255,0.07);
        }
        .summary-img img { width: 100%; height: 100%; object-fit: cover; }
        .summary-product-name { font-size: 13px; font-weight: 600; color: #e2e8f0; line-height: 1.4; }
        .summary-product-price { font-size: 12px; color: #64748b; margin-top: 2px; }
        .summary-rows { padding: 16px 20px; display: flex; flex-direction: column; gap: 10px; }
        .summary-row { display: flex; align-items: center; justify-content: space-between; }
        .summary-row-label { font-size: 13px; color: #64748b; }
        .summary-row-value { font-size: 13px; font-weight: 600; color: #cbd5e1; }
        .summary-divider { height: 1px; background: rgba(255,255,255,0.06); margin: 4px 0; }
        .summary-total-label { font-size: 14px; font-weight: 700; color: #f1f5f9; }
        .summary-total-value {
            font-family: 'Sora', sans-serif;
            font-size: 20px; font-weight: 800; color: #F97316;
        }
        .summary-footer { padding: 16px 20px; }
        .btn-submit {
            width: 100%; height: 48px;
            background: #F97316; color: white;
            font-family: 'Sora', sans-serif; font-size: 15px; font-weight: 700;
            border: none; border-radius: 13px; cursor: pointer;
            transition: background 0.15s, transform 0.1s, box-shadow 0.15s;
            box-shadow: 0 6px 20px rgba(249,115,22,0.3);
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-submit:hover { background: #ea6c0a; transform: translateY(-1px); box-shadow: 0 8px 24px rgba(249,115,22,0.4); }
        .btn-submit:active { transform: scale(0.98); }
        .summary-note { font-size: 11px; color: #334155; text-align: center; margin-top: 10px; line-height: 1.5; }
    </style>
    @endpush

    <a href="{{ route('buyer.product.show', $product->id) }}" class="back-link">
        <svg fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <path d="M19 12H5M12 5l-7 7 7 7"/>
        </svg>
        Kembali ke Detail Produk
    </a>

    <form action="{{ route('buyer.checkout.store', $product->id) }}" method="POST" id="checkoutForm">
        @csrf
        <div class="checkout-wrap">

            {{-- Left: Form --}}
            <div class="form-card">
                <div class="form-card-header">
                    <div class="form-card-header-icon">
                        <svg width="17" height="17" fill="none" stroke="#F97316" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 001.99 1.61h9.72a2 2 0 001.99-1.61L23 6H6"/>
                        </svg>
                    </div>
                    <div>
                        <h2>Detail Pesanan</h2>
                        <p>Lengkapi informasi di bawah ini</p>
                    </div>
                </div>
                <div class="form-body">

                    @if($errors->any())
                        <div class="flash flash-error">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            <div>
                                @foreach($errors->all() as $error)
                                    <p style="font-size:12px;">{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Jumlah --}}
                    <div>
                        <label class="field-label">Jumlah <span class="field-required">*</span></label>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div class="qty-stepper">
                                <button type="button" onclick="changeQty(-1)">−</button>
                                <input type="number" name="jumlah" id="jumlah"
                                       value="{{ old('jumlah', 1) }}"
                                       min="1" max="{{ $product->stok }}" readonly>
                                <button type="button" onclick="changeQty(1)">+</button>
                            </div>
                            <span class="qty-max">Maks. {{ $product->stok }} unit</span>
                        </div>
                        @error('jumlah')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    {{-- Metode Pembayaran --}}
                    <div>
                        <label class="field-label">Metode Pembayaran <span class="field-required">*</span></label>
                        <div class="payment-options">
                            <div class="payment-option">
                                <input type="radio" name="jenis_pembayaran" id="pay-cod"
                                       value="COD" {{ old('jenis_pembayaran', $product->jenis_pembayaran) === 'COD' ? 'checked' : '' }}>
                                <label for="pay-cod">
                                    <div class="pay-icon">
                                        <svg fill="none" stroke="currentColor" stroke-width="2"
                                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                            <rect x="1" y="3" width="15" height="13" rx="2"/>
                                            <path d="M16 8h4a2 2 0 012 2v6a2 2 0 01-2 2h-1"/>
                                            <circle cx="6.5" cy="18.5" r="2.5"/>
                                            <circle cx="18.5" cy="18.5" r="2.5"/>
                                        </svg>
                                    </div>
                                    <span class="pay-name">COD</span>
                                    <span class="pay-desc">Bayar saat diterima</span>
                                </label>
                            </div>
                            <div class="payment-option">
                                <input type="radio" name="jenis_pembayaran" id="pay-transfer"
                                       value="Transfer" {{ old('jenis_pembayaran', $product->jenis_pembayaran) === 'Transfer Bank' ? 'checked' : '' }}>
                                <label for="pay-transfer">
                                    <div class="pay-icon">
                                        <svg fill="none" stroke="currentColor" stroke-width="2"
                                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                                            <line x1="2" y1="10" x2="22" y2="10"/>
                                        </svg>
                                    </div>
                                    <span class="pay-name">Transfer Bank</span>
                                    <span class="pay-desc">Transfer ke rekening</span>
                                </label>
                            </div>
                        </div>
                        @error('jenis_pembayaran')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                </div>
            </div>

            {{-- Right: Summary --}}
            <div class="summary-card">
                <div class="summary-header">
                    <h3>Ringkasan Pesanan</h3>
                </div>
                <div class="summary-product">
                    <div class="summary-img">
                        @if($product->gambar)
                            <img src="{{ asset('storage/'.$product->gambar) }}" alt="{{ $product->nama_barang }}">
                        @else
                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                                <svg width="22" height="22" fill="none" stroke="#334155" stroke-width="1.2"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                                    <path d="M21 15l-5-5L5 21"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div>
                        <p class="summary-product-name">{{ $product->nama_barang }}</p>
                        <p class="summary-product-price">Rp {{ number_format($product->harga, 0, ',', '.') }} / unit</p>
                    </div>
                </div>
                <div class="summary-rows">
                    <div class="summary-row">
                        <span class="summary-row-label">Harga satuan</span>
                        <span class="summary-row-value">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-row-label">Jumlah</span>
                        <span class="summary-row-value" id="summaryQty">1x</span>
                    </div>
                    <div class="summary-divider"></div>
                    <div class="summary-row">
                        <span class="summary-total-label">Total</span>
                        <span class="summary-total-value" id="summaryTotal">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                <div class="summary-footer">
                    <button type="submit" class="btn-submit">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        Konfirmasi Pesanan
                    </button>
                    <p class="summary-note">
                        Dengan menekan tombol di atas, kamu setuju dengan syarat & ketentuan yang berlaku.
                    </p>
                </div>
            </div>

        </div>
    </form>

    @push('scripts')
    <script>
        const harga   = {{ $product->harga }};
        const maxStok = {{ $product->stok }};
        const qtyInput = document.getElementById('jumlah');

        function changeQty(delta) {
            let val = parseInt(qtyInput.value) + delta;
            val = Math.max(1, Math.min(maxStok, val));
            qtyInput.value = val;
            updateSummary(val);
        }

        function updateSummary(qty) {
            const total = harga * qty;
            document.getElementById('summaryQty').textContent = qty + 'x';
            document.getElementById('summaryTotal').textContent =
                'Rp ' + total.toLocaleString('id-ID');
        }
    </script>
    @endpush

</x-buyer-layout>