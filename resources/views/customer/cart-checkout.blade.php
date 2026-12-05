{{-- Menggunakan kerangka Navbar & Footer dari resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Judul tab browser --}}
@section('title', 'Keranjang & Checkout — PEARLYS')

@section('content')

@php
/*
|--------------------------------------------------------------------------
| 1. PERHITUNGAN SUBTOTAL, JUMLAH ITEM, ALAMAT UTAMA, & FOTO CADANGAN
|--------------------------------------------------------------------------
*/
$subtotal = 0;
$totalQty = 0;
foreach ($carts as $item) {
$subtotal += $item->product->price * $item->quantity;
$totalQty += $item->quantity;
}

// Ambil alamat utama (is_default), atau alamat pertama jika belum ada yang ditandai utama
$defaultAddr = $addresses->firstWhere('is_default', true) ?? $addresses->first();

$cartFallbacks = [
'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=400&q=80',
'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=400&q=80',
'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=400&q=80',
'https://images.unsplash.com/photo-1630019852942-f89202989a59?auto=format&fit=crop&w=400&q=80',
];

// Menyiapkan daftar voucher diklaim untuk perhitungan live di frontend
$voucherItems = $claimedVouchers->map(function ($uv) {
$v = $uv->voucher;
$discount = (int) ($v->discount_amount ?? $v->discount_value ?? $v->value ?? 0);
return [
'id' => $uv->id,
'is_store' => !is_null($v->store_id),
'code' => $v->code,
'name' => $v->name,
'min_purchase' => (int) ($v->min_purchase ?? 0),
'discount' => $discount,
];
})->values();
@endphp

<!--
    WADAH UTAMA KERANJANG & CHECKOUT (2 LANGKAH HALAMAN PENUH, TANPA POP-UP)
    x-data (Alpine.js) mengelola:
    - step           : 'cart' (Keranjang) atau 'checkout' (Halaman Checkout 6 kartu)
    - deliveryType   : 'reguler' (memunculkan JNE, Reguler, JNT) atau 'ekspres'
    - regulerCourier : 'jne' | 'reguler' | 'jnt'
    - paymentMethod  : 'Cash (COD)' atau 'QRIS / E-Wallet (GoPay, OVO, DANA)'
-->
<div
    x-data="{
        step: 'cart',
        selectAll: true,
        subtotal: {{ (int) $subtotal }},
        taxRate: {{ (float) ($taxRate ?? 11) }},
        deliveryType: 'reguler',
        regulerCourier: 'jne',
        paymentMethod: 'QRIS / E-Wallet (GoPay, OVO, DANA)',
        selectedMarketplaceId: '',
        selectedStoreId: '',
        vouchers: @js($voucherItems),

        // Nama kurir yang dikirim ke backend saat tombol Bayar diklik
        get courier() {
            if (this.deliveryType === 'ekspres') return 'JNE YES (Asuransi Emas)';
            if (this.regulerCourier === 'jne') return 'JNE (6-7 Hari)';
            if (this.regulerCourier === 'reguler') return 'Reguler (8-10 Hari)';
            return 'J&T Express Reguler';
        },
        // Ongkos kirim otomatis berubah sesuai kurir yang dipilih
        get shippingFee() {
            if (this.deliveryType === 'ekspres') return 35000;
            if (this.regulerCourier === 'jne') return 4000;
            if (this.regulerCourier === 'reguler') return 2000;
            return 7000;
        },
        // Label ongkos kirim di Ringkasan Pembayaran
        get shippingLabel() {
            if (this.deliveryType === 'ekspres') return 'Ekspres 2 jam';
            if (this.regulerCourier === 'jne') return 'JNE 6–7 Hari';
            if (this.regulerCourier === 'reguler') return 'Reguler 8–10 Hari';
            return 'JNT 6–10 Hari';
        },
        get platformFee() {
            return Math.round(this.subtotal * 0.05);
        },
        get taxAmount() {
            return Math.round(this.subtotal * (this.taxRate / 100));
        },
        get voucherDiscount() {
            let disc = 0;
            const mv = this.vouchers.find(v => !v.is_store && String(v.id) === String(this.selectedMarketplaceId));
            const sv = this.vouchers.find(v => v.is_store && String(v.id) === String(this.selectedStoreId));
            if (mv) disc += mv.discount;
            if (sv) disc += sv.discount;
            return disc;
        },
        get totalPay() {
            return Math.max(0, this.subtotal + this.shippingFee + this.platformFee + this.taxAmount - this.voucherDiscount);
        },
        toggleVoucher(v) {
            if (v.is_store) {
                this.selectedStoreId = (String(this.selectedStoreId) === String(v.id)) ? '' : v.id;
            } else {
                this.selectedMarketplaceId = (String(this.selectedMarketplaceId) === String(v.id)) ? '' : v.id;
            }
        },
        isVoucherSelected(v) {
            return v.is_store
                ? String(this.selectedStoreId) === String(v.id)
                : String(this.selectedMarketplaceId) === String(v.id);
        },
        rupiah(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        },
        goCheckout() {
            this.step = 'checkout';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        goCart() {
            this.step = 'cart';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }"
    class="max-w-5xl mx-auto px-4 md:px-6 pt-5 pb-16">


    {{-- =====================================================================
         KONDISI JIKA KERANJANG KOSONG
    ===================================================================== --}}
    @if($carts->isEmpty())
    <div class="mb-6">
        <a href="{{ route('products.index') }}"
            class="inline-flex items-center gap-2 bg-[#EFE0D8] hover:bg-[#E5CFC3] text-[#680B16] text-xs font-semibold px-4 py-1.5 rounded-full transition">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali</span>
        </a>
    </div>
    <div class="bg-white rounded-[20px] border border-[#F0E7DF] shadow-[0_8px_24px_rgba(58,5,12,0.07)] py-16 px-6 text-center">
        <div class="w-16 h-16 mx-auto rounded-full bg-[#F4E9E3] text-[#680B16] flex items-center justify-center text-2xl mb-4">
            <i class="fa-solid fa-bag-shopping"></i>
        </div>
        <h2 class="text-base font-bold text-[#231012]">Keranjang belanja masih kosong</h2>
        <p class="text-xs text-[#8E7D78] mt-1 mb-6">Yuk jelajahi koleksi perhiasan mutiara &amp; emas 18K dari PEARLYS.</p>
        <a href="{{ route('products.index') }}"
            class="inline-flex items-center gap-2 bg-[#680B16] hover:bg-[#4F0811] text-white px-6 py-2.5 rounded-full text-xs font-semibold shadow-md transition">
            <span>Mulai Belanja</span>
            <i class="fa-solid fa-arrow-right text-[11px]"></i>
        </a>
    </div>
    @else


    {{-- =================================================================
             TAMPILAN 1: KERANJANG BELANJA (TAMPIL SAAT step === 'cart')
        ================================================================= --}}
    <div x-show="step === 'cart'" x-transition.opacity>

        <!-- Tombol Kembali & Header -->
        <div class="mb-6">
            <a href="{{ route('products.index') }}"
                class="inline-flex items-center gap-2 bg-[#EFE0D8] hover:bg-[#E5CFC3] text-[#680B16] text-xs font-semibold px-4 py-1.5 rounded-full transition">
                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                <span>Kembali</span>
            </a>

            <div class="mt-4 pb-5 border-b border-[#E8DED4]">
                <p class="text-[10px] font-bold tracking-[0.08em] text-[#7A1320] uppercase">
                    SIMULASI • 1 JENIS PRODUK PER CHECKOUT
                </p>
                <h1 class="text-2xl sm:text-[32px] font-extrabold text-[#231012] mt-1 tracking-tight leading-tight">
                    Keranjang Belanja
                </h1>
            </div>
        </div>

        <!-- Bar Atas Blush: Pilih Semua Produk -->
        <div class="bg-[#F4E9E3] border border-[#E9D9D0] rounded-2xl px-5 py-3 flex items-center justify-between shadow-[0_4px_14px_rgba(58,5,12,0.05)] mb-4">
            <button type="button" @click="selectAll = !selectAll"
                class="flex items-center gap-3 text-xs font-bold text-[#231012] cursor-pointer">
                <span :class="selectAll ? 'bg-[#680B16] border-[#680B16] text-white' : 'bg-white border-[#C8B8AF] text-transparent'"
                    class="w-5 h-5 rounded-full border flex items-center justify-center text-[10px] transition">
                    <i class="fa-solid fa-check"></i>
                </span>
                <span>Pilih Semua Produk</span>
            </button>
            <span class="text-[11px] font-bold text-[#7A1320]">{{ $carts->count() }} Jenis Produk</span>
        </div>

        <!-- Daftar Kartu Item Keranjang -->
        <div class="space-y-4">
            @foreach($carts as $idx => $c)
            <div class="bg-white rounded-[20px] p-4 sm:p-5 border border-[#F0E7DF] shadow-[0_8px_24px_rgba(58,5,12,0.07)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span :class="selectAll ? 'bg-[#680B16] border-[#680B16] text-white' : 'bg-white border-[#C8B8AF] text-transparent'"
                        class="w-5 h-5 rounded-full border flex items-center justify-center text-[10px] shrink-0 transition">
                        <i class="fa-solid fa-check"></i>
                    </span>

                    <a href="{{ route('product.detail', $c->product->slug) }}"
                        class="w-20 h-20 rounded-2xl overflow-hidden bg-[#EFE2DA] border border-[#EFE5DC] shrink-0">
                        <img src="{{ $c->product->image ? asset('storage/' . $c->product->image) : $cartFallbacks[$idx % count($cartFallbacks)] }}"
                            alt="{{ $c->product->name }}" class="w-full h-full object-cover">
                    </a>

                    <div class="min-w-0">
                        <a href="{{ route('product.detail', $c->product->slug) }}"
                            class="font-bold text-sm sm:text-base text-[#231012] hover:text-[#680B16] block truncate transition">
                            {{ $c->product->name }}
                        </a>
                        <p class="text-xs text-[#8E7D78] mt-0.5">
                            {{ $c->product->size_spec ?? $c->product->material }} • {{ $c->product->weight_gram }}g
                        </p>
                        <p class="text-xs font-bold text-[#680B16] mt-1">
                            Rp {{ number_format($c->product->price, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center justify-end sm:justify-between gap-5 pl-9 sm:pl-0">
                    <!-- Stepper (- 1 +) langsung update jumlah di database -->
                    <div class="inline-flex items-center bg-[#FAF6F1] border border-[#E8D8CE] rounded-full px-1.5 py-1">
                        <form action="{{ route('customer.cart.update', $c->id) }}" method="POST">
                            @csrf @method('PUT')
                            <input type="hidden" name="quantity" value="{{ max(1, $c->quantity - 1) }}">
                            <button type="submit" @disabled($c->quantity <= 1)
                                    class="w-7 h-7 rounded-full hover:bg-white disabled:opacity-40 text-[#231012] font-bold text-sm flex items-center justify-center transition cursor-pointer">−</button>
                        </form>
                        <span class="w-8 text-center text-xs font-bold text-[#231012]">{{ $c->quantity }}</span>
                        <form action="{{ route('customer.cart.update', $c->id) }}" method="POST">
                            @csrf @method('PUT')
                            <input type="hidden" name="quantity" value="{{ min($c->product->stock, $c->quantity + 1) }}">
                            <button type="submit" @disabled($c->quantity >= $c->product->stock)
                                class="w-7 h-7 rounded-full hover:bg-white disabled:opacity-40 text-[#231012] font-bold text-sm flex items-center justify-center transition cursor-pointer">+</button>
                        </form>
                    </div>

                    <div class="font-extrabold text-sm text-[#231012] min-w-[100px] text-right">
                        Rp {{ number_format($c->product->price * $c->quantity, 0, ',', '.') }}
                    </div>

                    <form action="{{ route('customer.cart.remove', $c->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" title="Hapus produk"
                            class="text-[#8E7D78] hover:text-red-600 p-1.5 transition cursor-pointer">
                            <i class="fa-regular fa-trash-can text-sm"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Kartu Ringkasan Belanja + Tombol pindah ke Tampilan 2 (Checkout) -->
        <section class="mt-10 bg-white rounded-[20px] p-6 sm:p-8 border border-[#F0E7DF] shadow-[0_10px_28px_rgba(58,5,12,0.08)]">
            <h2 class="text-base font-extrabold text-[#680B16] pb-4 border-b border-[#EFE5DC]">
                Ringkasan Belanja
            </h2>
            <div class="py-4 space-y-2.5 text-xs sm:text-sm">
                <div class="flex items-center justify-between text-[#5C4E4A]">
                    <span>{{ $totalQty }} item</span>
                    <span class="font-bold text-[#231012]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between text-[#5C4E4A]">
                    <span>Kemasan Hadiah</span>
                    <span class="font-bold text-emerald-700">Gratis</span>
                </div>
            </div>
            <div class="pt-4 border-t border-[#EFE5DC] flex items-center justify-between">
                <span class="text-base font-extrabold text-[#231012]">Total</span>
                <span class="text-xl sm:text-2xl font-extrabold text-[#680B16]">
                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                </span>
            </div>

            <!-- Klik untuk berpindah ke Tampilan Checkout Penuh (6 Kartu sesuai desain) -->
            <button type="button"
                @click="goCheckout()"
                class="mt-6 w-full bg-[#680B16] hover:bg-[#4F0811] text-white py-3.5 rounded-full text-xs sm:text-sm font-bold shadow-[0_6px_18px_rgba(104,11,22,0.25)] transition flex items-center justify-center gap-2 cursor-pointer">
                <span>Lanjut ke Checkout</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
        </section>
    </div>


    {{-- =================================================================
             TAMPILAN 2: HALAMAN CHECKOUT PENUH — PERSIS DESAIN 6 KARTU FIGMA
             (Tampil saat step === 'checkout', tanpa pop-up!)
        ================================================================= --}}
    <div x-show="step === 'checkout'" x-cloak x-transition.opacity>

        <!-- Tombol pill Kembali ke Keranjang -->
        <div class="mb-5">
            <button type="button"
                @click="goCart()"
                class="inline-flex items-center gap-2 bg-[#EFE0D8] hover:bg-[#E5CFC3] text-[#680B16] text-xs font-semibold px-4 py-1.5 rounded-full transition cursor-pointer">
                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                <span>Kembali</span>
            </button>
        </div>

        <!-- Form Checkout Utama (mengirim data asli ke route customer.checkout) -->
        <form action="{{ route('customer.checkout') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Input tersembunyi yang nilainya otomatis terisi dari pilihan kartu interaktif -->
            <input type="hidden" name="courier" :value="courier">
            <input type="hidden" name="payment_method" :value="paymentMethod">
            <input type="hidden" name="marketplace_voucher_id" :value="selectedMarketplaceId">
            <input type="hidden" name="store_voucher_id" :value="selectedStoreId">


            {{-- =========================================================
                     KARTU 1: ALAMAT PENGIRIMAN (KIRI PIN + ALAMAT, KANAN "UBAH")
                ========================================================= --}}
            <section class="bg-white rounded-[22px] p-6 border border-[#F0E7DF] shadow-[0_8px_24px_rgba(58,5,12,0.07)]">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <h2 class="text-sm sm:text-base font-extrabold text-[#680B16] flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-sm"></i>
                        <span>Alamat Pengiriman</span>
                    </h2>
                    <!-- Link Ubah menuju halaman Kelola Alamat (/customer/alamat) -->
                    <a href="{{ route('customer.addresses') }}"
                        class="text-xs font-bold text-[#680B16] hover:underline">
                        Ubah
                    </a>
                </div>

                @if($defaultAddr)
                @if($addresses->count() === 1)
                <input type="hidden" name="address_id" value="{{ $defaultAddr->id }}">
                @endif

                <div class="pl-5 space-y-1">
                    <div class="text-xs sm:text-sm text-[#231012]">
                        <strong class="font-bold">{{ $defaultAddr->recipient_name }}</strong>
                        <span class="text-[#8E7D78] mx-1">•</span>
                        <span class="text-[#5C4E4A]">{{ $defaultAddr->phone }}</span>
                    </div>
                    <p class="text-xs text-[#5C4E4A] leading-relaxed">
                        {{ $defaultAddr->house_number ? $defaultAddr->house_number . ', ' : '' }}Desa {{ $defaultAddr->village }}, Kec. {{ $defaultAddr->district }}, {{ $defaultAddr->city }}, {{ $defaultAddr->province }} {{ $defaultAddr->postal_code }}
                    </p>
                    @if($defaultAddr->landmark)
                    <p class="text-[11px] font-medium text-[#7A1320] pt-0.5">
                        Patokan: {{ $defaultAddr->landmark }}
                    </p>
                    @endif

                    @if($addresses->count() > 1)
                    <div class="pt-2">
                        <select name="address_id" required
                            class="bg-[#F7F1EB] border border-[#E2D6CC] rounded-full px-3.5 py-1.5 text-[11px] font-semibold text-[#231012] focus:outline-none focus:border-[#680B16]">
                            @foreach($addresses as $addr)
                            <option value="{{ $addr->id }}" @selected($addr->id === $defaultAddr->id)>
                                {{ $addr->recipient_name }} — {{ $addr->city }} ({{ $addr->postal_code }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                </div>
                @else
                <div class="bg-[#FDF5F6] border border-[#EED3D7] rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <p class="text-xs text-[#680B16]">Anda belum memiliki alamat pengiriman tersimpan.</p>
                    <a href="{{ route('customer.addresses') }}"
                        class="inline-flex items-center justify-center gap-1.5 bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold px-4 py-2 rounded-full transition shrink-0">
                        + Tambah Alamat
                    </a>
                </div>
                @endif
            </section>


            {{-- =========================================================
                     KARTU 2: PRODUK DIPESAN + PESAN UNTUK PENJUAL
                ========================================================= --}}
            <section class="bg-white rounded-[22px] p-6 border border-[#F0E7DF] shadow-[0_8px_24px_rgba(58,5,12,0.07)]">
                <h2 class="text-sm sm:text-base font-extrabold text-[#680B16] mb-4">
                    Produk Dipesan
                </h2>

                <div class="space-y-3.5 pb-5 border-b border-[#EFE5DC]">
                    @foreach($carts as $idx => $c)
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="w-14 h-14 rounded-2xl overflow-hidden bg-[#EFE2DA] border border-[#EFE5DC] shrink-0">
                                <img src="{{ $c->product->image ? asset('storage/' . $c->product->image) : $cartFallbacks[$idx % count($cartFallbacks)] }}"
                                    alt="{{ $c->product->name }}" class="w-full h-full object-cover">
                            </div>
                            <div class="min-w-0">
                                <div class="font-bold text-xs sm:text-sm text-[#231012] truncate">
                                    {{ $c->product->name }}
                                </div>
                                <div class="text-[11px] text-[#8E7D78] mt-0.5">
                                    {{ $c->quantity }}x • {{ $c->product->size_spec ?? $c->product->material }}
                                </div>
                            </div>
                        </div>
                        <div class="font-bold text-xs sm:text-sm text-[#680B16] shrink-0">
                            Rp {{ number_format($c->product->price * $c->quantity, 0, ',', '.') }}
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="pt-4">
                    <label class="block text-[11px] font-bold text-[#231012] mb-2">Pesan untuk Penjual</label>
                    <input type="text"
                        name="notes"
                        placeholder="Tulis catatan (misal: bungkus kado, kartu ucapan...)"
                        class="w-full bg-[#F7F1EB] border border-[#E5DBD1] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] placeholder:text-[#9A8B86] focus:outline-none transition">
                </div>
            </section>


            {{-- =========================================================
                     KARTU 3: GUNAKAN VOUCHER (KARTU RADIO INTERAKTIF)
                ========================================================= --}}
            <section class="bg-white rounded-[22px] p-6 border border-[#F0E7DF] shadow-[0_8px_24px_rgba(58,5,12,0.07)]">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <h2 class="text-sm sm:text-base font-extrabold text-[#680B16]">Gunakan Voucher</h2>
                    <span class="text-[11px] text-[#8E7D78] font-medium">
                        {{ $claimedVouchers->count() }} voucher diklaim
                    </span>
                </div>

                @if($voucherItems->isNotEmpty())
                <div class="space-y-3">
                    @foreach($voucherItems as $v)
                    <button type="button"
                        @click="toggleVoucher(@js($v))"
                        :class="isVoucherSelected(@js($v))
                                            ? 'bg-[#F6E6E8] border-2 border-[#680B16]'
                                            : 'bg-[#FAF5F0] border border-[#E8DED4] hover:border-[#C8B2A6]'"
                        class="w-full text-left rounded-2xl px-4 py-3.5 flex items-center justify-between gap-4 transition cursor-pointer">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <span class="text-[#680B16] text-base shrink-0">
                                <i class="fa-solid {{ $v['is_store'] ? 'fa-store' : 'fa-ticket' }}"></i>
                            </span>
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-[#231012] truncate">
                                    {{ $v['code'] }} • {{ $v['name'] }}
                                </div>
                                <div class="text-[11px] text-[#6E5C57] mt-0.5">
                                    @if($v['discount'] > 0)
                                    Potongan Rp {{ number_format($v['discount'], 0, ',', '.') }} •
                                    @endif
                                    Min. belanja Rp {{ number_format($v['min_purchase'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                        <span :class="isVoucherSelected(@js($v)) ? 'border-[#680B16] bg-[#680B16]' : 'border-[#B8A8A0] bg-white'"
                            class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0 transition">
                            <span x-show="isVoucherSelected(@js($v))" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                        </span>
                    </button>
                    @endforeach
                </div>
                @else
                <div class="bg-[#FAF5F0] border border-[#E8DED4] rounded-2xl px-4 py-3.5 flex items-center justify-between gap-3 text-xs">
                    <span class="text-[#6E5C57]">Belum ada voucher yang diklaim.</span>
                    <a href="{{ route('customer.vouchers.info') }}" class="font-bold text-[#680B16] hover:underline shrink-0">
                        Klaim Voucher →
                    </a>
                </div>
                @endif
            </section>


            {{-- =========================================================
                     KARTU 4: OPSI PENGANTARAN (REGULER + 3 SUB-PILIHAN & EKSPRES)
                     Saat "Reguler" dipilih, 3 kartu blush (JNE, Reguler, JNT)
                     otomatis tampil di bawahnya persis seperti gambar desainmu
                ========================================================= --}}
            <section class="bg-white rounded-[22px] p-6 border border-[#F0E7DF] shadow-[0_8px_24px_rgba(58,5,12,0.07)]">
                <h2 class="text-sm sm:text-base font-extrabold text-[#680B16] mb-4">
                    Opsi Pengantaran
                </h2>

                <!-- Pilihan Utama: Reguler vs Ekspres -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <!-- Opsi Utama 1: Reguler -->
                    <button type="button"
                        @click="deliveryType = 'reguler'"
                        :class="deliveryType === 'reguler'
                                    ? 'bg-[#F6E6E8] border-2 border-[#680B16]'
                                    : 'bg-[#FAF5F0] border border-[#E8DED4] hover:border-[#C8B2A6]'"
                        class="text-left rounded-2xl px-4 py-3.5 flex items-center justify-between gap-3 transition cursor-pointer">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-truck text-[#680B16] text-base"></i>
                            <div>
                                <div class="text-xs font-bold text-[#231012]">Reguler</div>
                                <div class="text-[11px] text-[#6E5C57] mt-0.5">6–10 hari • Mulai Rp 2.000</div>
                            </div>
                        </div>
                        <span :class="deliveryType === 'reguler' ? 'border-[#680B16] bg-[#680B16]' : 'border-[#B8A8A0] bg-white'"
                            class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0">
                            <span x-show="deliveryType === 'reguler'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                        </span>
                    </button>

                    <!-- Opsi Utama 2: Ekspres -->
                    <button type="button"
                        @click="deliveryType = 'ekspres'"
                        :class="deliveryType === 'ekspres'
                                    ? 'bg-[#F6E6E8] border-2 border-[#680B16]'
                                    : 'bg-[#FAF5F0] border border-[#E8DED4] hover:border-[#C8B2A6]'"
                        class="text-left rounded-2xl px-4 py-3.5 flex items-center justify-between gap-3 transition cursor-pointer">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-bolt text-[#680B16] text-base"></i>
                            <div>
                                <div class="text-xs font-bold text-[#231012]">Ekspres</div>
                                <div class="text-[11px] text-[#6E5C57] mt-0.5">2 jam • Rp 35.000</div>
                            </div>
                        </div>
                        <span :class="deliveryType === 'ekspres' ? 'border-[#680B16] bg-[#680B16]' : 'border-[#B8A8A0] bg-white'"
                            class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0">
                            <span x-show="deliveryType === 'ekspres'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                        </span>
                    </button>
                </div>

                <!-- 3 Sub-Pilihan Pengiriman Reguler (Persis Desain Blush: JNE, Reguler, JNT) -->
                <div x-show="deliveryType === 'reguler'"
                    x-transition
                    class="mt-4 pt-4 border-t border-[#EFE5DC] space-y-3">

                    <!-- Pilihan 1: JNE (6-7 Hari Rp 4.000) -->
                    <button type="button"
                        @click="regulerCourier = 'jne'"
                        :class="regulerCourier === 'jne'
                                    ? 'bg-[#F3DDE2] border-2 border-[#680B16]'
                                    : 'bg-[#F6E9EC] border border-transparent hover:border-[#D9B6BE]'"
                        class="w-full text-left rounded-[22px] px-6 py-4 flex items-center justify-between gap-4 transition cursor-pointer">
                        <div>
                            <div class="text-sm font-bold text-[#680B16]">JNE</div>
                            <div class="text-xs sm:text-sm font-semibold text-[#680B16] mt-1">6–7 Hari Rp 4.000</div>
                        </div>
                        <span :class="regulerCourier === 'jne' ? 'border-2 border-[#680B16] bg-[#680B16]' : 'border border-[#B99A9F] bg-transparent'"
                            class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 transition">
                            <span x-show="regulerCourier === 'jne'" class="w-2 h-2 rounded-full bg-white"></span>
                        </span>
                    </button>

                    <!-- Pilihan 2: Reguler (8-10 Hari Rp 2.000) -->
                    <button type="button"
                        @click="regulerCourier = 'reguler'"
                        :class="regulerCourier === 'reguler'
                                    ? 'bg-[#F3DDE2] border-2 border-[#680B16]'
                                    : 'bg-[#F6E9EC] border border-transparent hover:border-[#D9B6BE]'"
                        class="w-full text-left rounded-[22px] px-6 py-4 flex items-center justify-between gap-4 transition cursor-pointer">
                        <div>
                            <div class="text-sm font-bold text-[#680B16]">Reguler</div>
                            <div class="text-xs sm:text-sm font-semibold text-[#680B16] mt-1">8–10 Hari Rp 2.000</div>
                        </div>
                        <span :class="regulerCourier === 'reguler' ? 'border-2 border-[#680B16] bg-[#680B16]' : 'border border-[#B99A9F] bg-transparent'"
                            class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 transition">
                            <span x-show="regulerCourier === 'reguler'" class="w-2 h-2 rounded-full bg-white"></span>
                        </span>
                    </button>

                    <!-- Pilihan 3: JNT (6-10 Hari Rp 7.000) -->
                    <button type="button"
                        @click="regulerCourier = 'jnt'"
                        :class="regulerCourier === 'jnt'
                                    ? 'bg-[#F3DDE2] border-2 border-[#680B16]'
                                    : 'bg-[#F6E9EC] border border-transparent hover:border-[#D9B6BE]'"
                        class="w-full text-left rounded-[22px] px-6 py-4 flex items-center justify-between gap-4 transition cursor-pointer">
                        <div>
                            <div class="text-sm font-bold text-[#680B16]">JNT</div>
                            <div class="text-xs sm:text-sm font-semibold text-[#680B16] mt-1">6–10 Hari Rp 7.000</div>
                        </div>
                        <span :class="regulerCourier === 'jnt' ? 'border-2 border-[#680B16] bg-[#680B16]' : 'border border-[#B99A9F] bg-transparent'"
                            class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 transition">
                            <span x-show="regulerCourier === 'jnt'" class="w-2 h-2 rounded-full bg-white"></span>
                        </span>
                    </button>

                </div>
            </section>


            {{-- =========================================================
                     KARTU 5: METODE PEMBAYARAN (2 KARTU RADIO SEJAJAR: CASH & QRIS)
                ========================================================= --}}
            <section class="bg-white rounded-[22px] p-6 border border-[#F0E7DF] shadow-[0_8px_24px_rgba(58,5,12,0.07)]">
                <h2 class="text-sm sm:text-base font-extrabold text-[#680B16] mb-4">
                    Metode Pembayaran
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <button type="button"
                        @click="paymentMethod = 'Cash (COD)'"
                        :class="paymentMethod === 'Cash (COD)'
                                    ? 'bg-[#F6E6E8] border-2 border-[#680B16]'
                                    : 'bg-[#FAF5F0] border border-[#E8DED4] hover:border-[#C8B2A6]'"
                        class="text-left rounded-2xl px-4 py-3.5 flex items-center justify-between gap-3 transition cursor-pointer">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-money-bill-wave text-[#680B16] text-base"></i>
                            <span class="text-xs font-bold text-[#231012]">Cash (COD)</span>
                        </div>
                        <span :class="paymentMethod === 'Cash (COD)' ? 'border-[#680B16] bg-[#680B16]' : 'border-[#B8A8A0] bg-white'"
                            class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0">
                            <span x-show="paymentMethod === 'Cash (COD)'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                        </span>
                    </button>

                    <button type="button"
                        @click="paymentMethod = 'QRIS / E-Wallet (GoPay, OVO, DANA)'"
                        :class="paymentMethod === 'QRIS / E-Wallet (GoPay, OVO, DANA)'
                                    ? 'bg-[#F6E6E8] border-2 border-[#680B16]'
                                    : 'bg-[#FAF5F0] border border-[#E8DED4] hover:border-[#C8B2A6]'"
                        class="text-left rounded-2xl px-4 py-3.5 flex items-center justify-between gap-3 transition cursor-pointer">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-qrcode text-[#680B16] text-base"></i>
                            <span class="text-xs font-bold text-[#231012]">QRIS</span>
                        </div>
                        <span :class="paymentMethod === 'QRIS / E-Wallet (GoPay, OVO, DANA)' ? 'border-[#680B16] bg-[#680B16]' : 'border-[#B8A8A0] bg-white'"
                            class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0">
                            <span x-show="paymentMethod === 'QRIS / E-Wallet (GoPay, OVO, DANA)'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                        </span>
                    </button>
                </div>
            </section>


            {{-- =========================================================
                     KARTU 6: RINGKASAN PEMBAYARAN + TOMBOL BAYAR SEKARANG
                ========================================================= --}}
            <section class="bg-white rounded-[22px] p-6 sm:p-7 border border-[#F0E7DF] shadow-[0_10px_28px_rgba(58,5,12,0.08)]">
                <div class="flex items-center justify-between pb-4 border-b border-[#EFE5DC]">
                    <h2 class="text-sm sm:text-base font-extrabold text-[#680B16]">Ringkasan Pembayaran</h2>
                    <span class="text-xs text-[#8E7D78] font-medium">{{ $totalQty }} item</span>
                </div>

                <div class="py-4 space-y-2.5 text-xs text-[#5C4E4A] border-b border-[#EFE5DC]">
                    <div class="flex justify-between">
                        <span>Subtotal Produk</span>
                        <span class="font-semibold text-[#231012]" x-text="rupiah(subtotal)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Ongkos Kirim (<span x-text="shippingLabel"></span>)</span>
                        <span class="font-semibold text-[#231012]" x-text="rupiah(shippingFee)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Komisi Platform (5%)</span>
                        <span class="font-semibold text-[#231012]" x-text="rupiah(platformFee)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Pajak ({{ $taxRate }}%)</span>
                        <span class="font-semibold text-[#231012]" x-text="rupiah(taxAmount)"></span>
                    </div>
                    <div x-show="voucherDiscount > 0" class="flex justify-between text-emerald-700 font-semibold">
                        <span>Potongan Voucher</span>
                        <span x-text="'-' + rupiah(voucherDiscount)"></span>
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-between">
                    <span class="text-sm sm:text-base font-extrabold text-[#231012]">Total Bayar</span>
                    <span class="text-xl sm:text-2xl font-extrabold text-[#680B16]" x-text="rupiah(totalPay)"></span>
                </div>

                <button type="submit"
                    @disabled($addresses->isEmpty())
                    class="mt-6 w-full bg-[#680B16] hover:bg-[#4F0811] disabled:bg-stone-300 text-white py-3.5 rounded-full text-xs sm:text-sm font-bold shadow-[0_6px_18px_rgba(104,11,22,0.25)] transition flex items-center justify-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-money-bill-wave text-xs"></i>
                    <span>{{ $addresses->isEmpty() ? 'Tambahkan Alamat Terlebih Dahulu' : 'Bayar Sekarang — Simulasi' }}</span>
                </button>
            </section>

        </form>
    </div>

    @endif
</div>
@endsection