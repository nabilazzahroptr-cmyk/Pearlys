{{-- Memakai kerangka Navbar & Footer dari resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Judul tab browser otomatis mengikuti nama produk --}}
@section('title', $product->name . ' — PEARLYS')

@section('content')

@php
/*
|--------------------------------------------------------------------------
| 1. PEMETAAN LABEL KATEGORI (KHUSUS FRONTEND)
|--------------------------------------------------------------------------
*/
$categoryLabel = function ($name) {
$lower = strtolower($name ?? '');
if (str_contains($lower, 'kalung') || str_contains($lower, 'necklace')) return 'Necklace';
if (str_contains($lower, 'gelang') || str_contains($lower, 'bracelet')) return 'Bracelet';
if (str_contains($lower, 'anting') || str_contains($lower, 'earring')) return 'Earrings';
if (str_contains($lower, 'cincin') || str_contains($lower, 'ring')) return 'Rings';
return $name;
};

/*
|--------------------------------------------------------------------------
| 2. FOTO ASLI PRODUK DARI UPLOAD RESELLER (TANPA FOTO PALSU UNSPLASH)
|--------------------------------------------------------------------------
*/
$mainPhoto = $product->image ? asset('storage/' . $product->image) : null;

/*
|--------------------------------------------------------------------------
| 3. PILIHAN UKURAN / DIAMETER (100% DARI INPUTAN RESELLER)
|--------------------------------------------------------------------------
*/
$sizeOptions = collect(preg_split('/[,\/|]+/', (string) ($product->size_spec ?? '')))
    ->map(fn($s) => trim($s))
    ->filter(fn($s) => $s !== '')
    ->values()
    ->all();

/*
|--------------------------------------------------------------------------
| 4. DATA TOKO & PRODUK REKOMENDASI REAL (HANYA YANG SUDAH DIPOSTING SELLER)
|--------------------------------------------------------------------------
| Menghitung jumlah produk & mengambil rekomendasi serupa hanya dari produk
| yang benar-benar sudah memiliki foto hasil upload Seller (image tidak kosong).
*/
$storeProductsCount = \App\Models\Product::where('store_id', $product->store_id)
->whereNotNull('image')
->where('image', '!=', '')
->count();

$relatedProducts = \App\Models\Product::with('store')
->where('id', '!=', $product->id)
->whereNotNull('image')
->where('image', '!=', '')
->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$product->category_id])
->take(4)
->get();
@endphp

{{-- =========================================================================
     BAGIAN ATAS: TOMBOL KEMBALI, BREADCRUMB, DETAIL PRODUK, & ULASAN
========================================================================= --}}
<div class="max-w-7xl mx-auto px-4 md:px-6 pt-5 pb-12">

    {{-- 1. TOMBOL KEMBALI & BREADCRUMB --}}
    <div class="space-y-2.5 mb-6">
        <a href="{{ route('products.index') }}"
            class="inline-flex items-center gap-2 bg-[#EFE0D8] hover:bg-[#E5CFC3] text-[#680B16] text-xs font-semibold px-4 py-1.5 rounded-full transition">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali</span>
        </a>

        <nav class="text-[11px] text-[#8E7D78] flex flex-wrap items-center gap-1.5">
            <a href="{{ route('home') }}" class="hover:text-[#680B16] transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('products.index', ['category' => $product->category_id]) }}" class="hover:text-[#680B16] transition">
                {{ $product->display_category_name }}
            </a>
            <span>/</span>
            <span class="text-[#231012] font-bold">{{ $product->name }}</span>
        </nav>
    </div>


    {{-- =====================================================================
         2. AREA UTAMA DETAIL PRODUK (2 KOLOM: KIRI FOTO RESELLER, KANAN INFO)
    ===================================================================== --}}
    <section
        x-data="{
            selectedSize: @js($sizeOptions[0] ?? ''),
            qty: 1,
            maxStock: {{ max((int) $product->stock, 1) }}
        }"
        class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

        <!-- SISI KIRI (6 KOLOM): FOTO ASLI UPLOAD SELLER (TANPA KOTAK THUMBNAIL KOSONG/PALSU) -->
        <div class="lg:col-span-6">
            <!-- Foto Utama Besar (100% murni dari $product->image hasil upload Seller) -->
            <div class="aspect-[4/4.5] rounded-[20px] overflow-hidden bg-[#EFE2DA] border border-[#EAE0D6] shadow-sm flex items-center justify-center">
                @if($mainPhoto)
                <img src="{{ $mainPhoto }}"
                    alt="{{ $product->name }}"
                    class="w-full h-full object-cover">
                @else
                <!-- Informasi jika URL produk dummy dibuka langsung sebelum seller upload foto -->
                <div class="text-center text-[#8E7D78] p-6">
                    <i class="fa-regular fa-gem text-5xl text-[#C8A14B] mb-3"></i>
                    <p class="text-xs font-medium">Produk ini belum memiliki foto dari penjual</p>
                </div>
                @endif
            </div>
        </div>


        <!-- SISI KANAN (6 KOLOM): INFO PRODUK, SPESIFIKASI, VARIAN, JUMLAH, & TOMBOL -->
        <div class="lg:col-span-6 flex flex-col lg:min-h-[620px]">

            <!-- Baris Badge Status Real (berdasarkan stok & jumlah pesanan) & Rating Bintang -->
            <div class="flex items-center justify-between gap-2">
                @if($product->stock < 1)
                    <span class="inline-block bg-stone-700 text-white text-[10px] font-bold px-3 py-1 rounded-full">
                    Stok Habis
                    </span>
                    @elseif(($product->sold_count ?? 0) >= 5)
                    <span class="inline-block bg-[#680B16] text-white text-[10px] font-bold px-3 py-1 rounded-full">
                        Best Seller
                    </span>
                    @else
                    <span class="inline-block bg-[#C8A14B] text-[#2A1517] text-[10px] font-bold px-3 py-1 rounded-full">
                        Produk Seller
                    </span>
                    @endif

                    <div class="text-xs font-semibold text-[#3A2628] flex items-center gap-1.5">
                        <span class="text-[#680B16]">★</span>
                        <span>{{ $product->avgRating() }}</span>
                        <span class="text-[#8E7D78] font-normal">({{ $product->reviews->count() }} Ulasan • {{ $product->sold_count ?? 0 }} Terjual)</span>
                    </div>
            </div>

            <!-- Nama Produk -->
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#231012] mt-3 tracking-tight leading-tight">
                {{ $product->name }}
            </h1>

            <!-- Harga Produk (+ Harga Coret jika diatur reseller) -->
            <div class="mt-1.5 flex flex-wrap items-baseline gap-2.5">
                <span class="text-xl sm:text-2xl font-extrabold text-[#680B16]">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </span>
                @if($product->compare_price && $product->compare_price > $product->price)
                    @php $discPct = round((($product->compare_price - $product->price) / $product->compare_price) * 100); @endphp
                    <span class="text-sm sm:text-base text-[#9A8B86] line-through font-semibold">
                        Rp {{ number_format($product->compare_price, 0, ',', '.') }}
                    </span>
                    @if($discPct > 0)
                        <span class="px-2 py-0.5 rounded-full bg-[#FDECEF] text-[#B91C1C] text-[10px] font-extrabold">
                            Hemat {{ $discPct }}%
                        </span>
                    @endif
                @endif
            </div>

            <!-- Deskripsi Produk -->
            <p class="text-xs sm:text-sm text-[#5C4E4A] mt-3.5 leading-relaxed">
                {{ $product->description }}
            </p>

            <!-- Kotak Spesifikasi Warna Blush Lembut (#F1E3DB — 100% dari Reseller) -->
            <div class="mt-5 bg-[#F1E3DB] rounded-2xl p-4 sm:p-5 grid grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="block text-[11px] text-[#8E7D78]">Material</span>
                    <strong class="block text-[#231012] font-bold mt-0.5">
                        {{ $product->material ?: '-' }}{{ $product->purity_karat ? ' & ' . $product->purity_karat : '' }}
                    </strong>
                </div>
                <div>
                    <span class="block text-[11px] text-[#8E7D78]">Kemasan</span>
                    <strong class="block text-[#231012] font-bold mt-0.5">
                        {{ $product->packaging ?: 'Kotak Beludru & Sertifikat Resmi' }}
                    </strong>
                </div>
                <div>
                    <span class="block text-[11px] text-[#8E7D78]">Berat Perhiasan</span>
                    <strong class="block text-[#231012] font-bold mt-0.5">{{ $product->weight_gram }} gram</strong>
                </div>
                <div>
                    <span class="block text-[11px] text-[#8E7D78]">Kode Keaslian</span>
                    <strong class="block text-[#680B16] font-bold mt-0.5">
                        <i class="fa-solid fa-certificate text-[10px] mr-1"></i>{{ $product->certificate_code ?: 'Resmi Pearlys' }}
                    </strong>
                </div>
            </div>

            <!-- Pilihan Diameter / Ukuran (muncul sesuai inputan Reseller) -->
            @if(count($sizeOptions) > 0)
            <div class="mt-5">
                <div class="text-xs font-bold text-[#231012]">
                    Pilih Diameter / Ukuran: <span class="text-[#680B16]" x-text="selectedSize"></span>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 mt-2.5">
                    @foreach($sizeOptions as $size)
                    <button type="button"
                        @click="selectedSize = @js($size)"
                        :class="selectedSize === @js($size)
                                    ? 'border-2 border-[#680B16] bg-white text-[#680B16] font-bold shadow-sm'
                                    : 'border border-[#E5DBD1] bg-white text-[#4A3B38] hover:border-[#680B16]'"
                        class="px-4 py-1.5 rounded-full text-xs transition cursor-pointer">
                        {{ $size }}
                    </button>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Baris Jumlah (- 1 +) & Status Stok -->
            <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="text-xs font-bold text-[#231012]">Jumlah</span>
                    <div class="inline-flex items-center bg-white border border-[#E5DBD1] rounded-full px-2 py-1 shadow-sm">
                        <button type="button"
                            @click="if (qty > 1) qty--"
                            class="w-6 h-6 rounded-full hover:bg-[#FAF6F1] text-[#231012] font-bold text-sm flex items-center justify-center cursor-pointer">
                            −
                        </button>
                        <span x-text="qty" class="w-8 text-center text-xs font-bold text-[#231012]"></span>
                        <button type="button"
                            @click="if (qty < maxStock) qty++"
                            class="w-6 h-6 rounded-full hover:bg-[#FAF6F1] text-[#231012] font-bold text-sm flex items-center justify-center cursor-pointer">
                            +
                        </button>
                    </div>
                </div>

                @if($product->stock > 0)
                <div class="text-xs font-semibold text-emerald-700 flex items-center gap-1.5">
                    <i class="fa-regular fa-circle-check"></i>
                    <span>Stok tersedia ({{ $product->stock }} buah)</span>
                </div>
                @else
                <div class="text-xs font-semibold text-red-600 flex items-center gap-1.5">
                    <i class="fa-regular fa-circle-xmark"></i>
                    <span>Stok habis</span>
                </div>
                @endif
            </div>

            <!-- Area Tombol Aksi Bawah (Keranjang & Beli Sekarang) -->
            <div class="mt-auto pt-8 space-y-3">
                @auth
                <form action="{{ route('customer.cart.add', $product->id) }}" method="POST"
                    class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @csrf
                    <input type="hidden" name="quantity" :value="qty">

                    <button type="submit"
                        @disabled($product->stock < 1)
                            class="w-full bg-white hover:bg-[#FDF5F6] disabled:opacity-50 border border-[#680B16] text-[#680B16] py-3 rounded-full text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-bag-shopping text-xs"></i>
                            <span>Keranjang</span>
                    </button>

                    <button type="submit"
                        @disabled($product->stock < 1)
                            class="w-full bg-[#680B16] hover:bg-[#4F0811] disabled:bg-stone-300 text-white py-3 rounded-full text-xs font-bold shadow-md transition cursor-pointer">
                            {{ $product->stock > 0 ? 'Beli Sekarang' : 'Stok Habis' }}
                    </button>
                </form>

                <div class="text-center">
                    <a href="{{ route('chat.start', ['storeId' => $product->store_id, 'product_id' => $product->id]) }}"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#7A1320] hover:underline">
                        <i class="fa-regular fa-comments"></i>
                        <span>Chat Penjual Mengenai Perhiasan Ini</span>
                    </a>
                </div>
                @else
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <a href="{{ route('login') }}"
                        class="w-full bg-white hover:bg-[#FDF5F6] border border-[#680B16] text-[#680B16] py-3 rounded-full text-xs font-bold transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-bag-shopping text-xs"></i>
                        <span>Keranjang</span>
                    </a>
                    <a href="{{ route('login') }}"
                        class="w-full text-center bg-[#680B16] hover:bg-[#4F0811] text-white py-3 rounded-full text-xs font-bold shadow-md transition">
                        Beli Sekarang
                    </a>
                </div>
                @endauth
            </div>
        </div>
    </section>


    {{-- =====================================================================
         3. ULASAN PEMBELI (2 KOLOM KARTU PUTIH)
    ===================================================================== --}}
    <section class="mt-14">
        <div class="mb-5">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#231012]">
                Ulasan Pembeli ({{ $product->reviews->count() }})
            </h2>
            <p class="text-xs text-[#8E7D78] mt-0.5">
                Rata-rata penilaian {{ $product->avgRating() }} dari 5.0 bintang
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @forelse($product->reviews as $rev)
            <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 sm:p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <strong class="text-sm font-bold text-[#231012]">{{ $rev->user->name }}</strong>
                        <span class="text-[11px] text-[#8E7D78]">{{ $rev->created_at->format('d M Y') }}</span>
                    </div>

                    <div class="text-[#7A1320] text-xs tracking-wider mt-1.5">
                        {{ str_repeat('★', $rev->rating) }}
                    </div>

                    <p class="text-xs sm:text-sm text-[#4A3B38] leading-relaxed mt-2.5">
                        {{ $rev->comment }}
                    </p>

                    @if($rev->media_path)
                    <div class="mt-3">
                        @if($rev->media_type === 'video')
                        <video controls class="h-32 rounded-xl border border-[#EAE0D5]">
                            <source src="{{ asset('storage/'.$rev->media_path) }}">
                        </video>
                        @else
                        <a href="{{ asset('storage/'.$rev->media_path) }}" target="_blank">
                            <img src="{{ asset('storage/'.$rev->media_path) }}" class="h-24 rounded-xl border border-[#EAE0D5]">
                        </a>
                        @endif
                    </div>
                    @endif
                </div>

                @if($rev->seller_reply)
                <div class="mt-4 bg-[#FAF6F1] border-l-4 border-[#680B16] rounded-xl p-3.5 text-xs">
                    <strong class="text-[#680B16]">Balasan {{ $product->store->store_name }}:</strong>
                    <p class="text-[#5C4E4A] mt-0.5">{{ $rev->seller_reply }}</p>
                </div>
                @endif
            </div>
            @empty
            <div class="md:col-span-2 bg-white rounded-2xl border border-[#EFE5DC] p-6 text-center text-xs text-[#8E7D78]">
                Belum ada ulasan untuk perhiasan ini. Jadilah yang pertama memberikan ulasan!
            </div>
            @endforelse
        </div>
    </section>

</div>


{{-- =========================================================================
     4. BANNER TOKO PENJUAL FULL-WIDTH MAROON
========================================================================= --}}
<section class="w-full bg-[#680B16] text-white py-9">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="w-20 h-20 rounded-full border-2 border-[#C8A14B] bg-[#520811] flex items-center justify-center text-2xl font-extrabold text-[#DFBC72] shrink-0">
                {{ strtoupper(substr($product->store->store_name, 0, 1)) }}
            </div>

            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-white">
                        {{ $product->store->store_name }}
                    </h2>
                    <span class="inline-flex items-center gap-1 bg-[#C8A14B] text-[#2A1517] text-[10px] font-bold px-3 py-0.5 rounded-full">
                        <i class="fa-solid fa-circle-check text-[9px]"></i>
                        Seller Terverifikasi
                    </span>
                </div>

                <p class="text-xs text-[#EBDAD0]/85 mt-2 max-w-2xl leading-relaxed">
                    {{ $product->store->description ?? 'Pengrajin perhiasan mutiara air tawar dan aksesoris wanita buatan tangan dari seller terverifikasi. Setiap koleksi dirangkai dengan sentuhan klasik modern dan berlapis emas 18K.' }}
                </p>

                <div class="flex flex-wrap items-center gap-5 mt-3 text-[11px] text-[#EBDAD0]/90">
                    <span class="flex items-center gap-1.5">
                        <i class="fa-solid fa-location-dot text-[#DFBC72]"></i>
                        {{ $product->store->city }}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <i class="fa-solid fa-star text-[#DFBC72]"></i>
                        {{ $product->store->rating_avg }}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <i class="fa-solid fa-box-open text-[#DFBC72]"></i>
                        {{ $storeProductsCount }} Produk
                    </span>
                </div>
            </div>
        </div>

        <div class="shrink-0">
            <a href="{{ route('store.profile', $product->store->id) }}"
                class="inline-flex items-center gap-2 border border-[#C8A14B] text-[#DFBC72] hover:bg-[#C8A14B] hover:text-[#2A1517] text-xs font-bold px-5 py-2.5 rounded-full transition">
                <span>Kunjungi Toko</span>
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
            </a>
        </div>
    </div>
</section>


{{-- =========================================================================
     5. SECTION REKOMENDASI SERUPA (HANYA MUNCUL JIKA ADA PRODUK REAL SELLER)
     Seluruh section & kartu rekomendasi otomatis disembunyikan apabila belum
     ada produk lain yang diposting beserta fotonya oleh Seller.
========================================================================= --}}
@if($relatedProducts->isNotEmpty())
<div class="max-w-7xl mx-auto px-4 md:px-6 pt-12 pb-16">
    <div class="border-t border-[#E8DED4] pt-10">
        <h2 class="text-xl sm:text-2xl font-extrabold text-[#231012] mb-6">
            Rekomendasi Serupa
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $rel)
            <!-- Kartu Rekomendasi Produk Real dari Postingan Seller -->
            <a href="{{ route('product.detail', $rel->slug) }}"
                class="group bg-white rounded-[20px] p-3.5 border border-[#F0E7DF] shadow-[0_8px_24px_rgba(58,5,12,0.07)] hover:shadow-[0_12px_30px_rgba(58,5,12,0.12)] transition-all duration-300 flex flex-col">

                <!-- Kotak Foto Rekomendasi (100% murni dari upload Seller) -->
                <div class="aspect-[4/4.5] rounded-[14px] overflow-hidden bg-[#EFE2DA] flex items-center justify-center">
                    <img src="{{ asset('storage/' . $rel->image) }}"
                        alt="{{ $rel->name }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>

                <!-- Nama Produk, Nama Toko Seller, & Harga Real -->
                <div class="pt-3.5">
                    <h3 class="font-bold text-sm text-[#231012] group-hover:text-[#680B16] line-clamp-1 transition">
                        {{ $rel->name }}
                    </h3>
                    @if($rel->store)
                    <p class="text-[11px] text-[#8E7D78] mt-0.5 truncate">
                        {{ $rel->store->store_name }}
                    </p>
                    @endif
                    <p class="font-extrabold text-xs sm:text-sm text-[#680B16] mt-1">
                        Rp {{ number_format($rel->price, 0, ',', '.') }}
                    </p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endif

@endsection