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
| Mengubah nama kategori database menjadi Necklace / Bracelet / Earrings / Rings
| agar serasi dengan breadcrumb & halaman Katalog Produk.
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
| 2. DAFTAR FOTO GALERI (FOTO UTAMA + 3 THUMBNAIL PENDAMPING)
|--------------------------------------------------------------------------
| Foto pertama memakai foto asli produk dari database (jika ada),
| diikuti foto cadangan agar 4 kotak thumbnail tetap tampil rapi seperti desain.
*/
$mainPhoto = $product->image
? asset('storage/' . $product->image)
: 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=800&q=80';

$galleryPhotos = [
$mainPhoto,
'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80',
'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=800&q=80',
'https://images.unsplash.com/photo-1630019852942-f89202989a59?auto=format&fit=crop&w=800&q=80',
];

/*
|--------------------------------------------------------------------------
| 3. PILIHAN UKURAN / DIAMETER (UI INTERAKTIF)
|--------------------------------------------------------------------------
*/
$sizeOptions = ['38 cm', '42 cm', '45 cm'];

/*
|--------------------------------------------------------------------------
| 4. DATA TAMBAHAN UNTUK BANNER TOKO & REKOMENDASI SERUPA
|--------------------------------------------------------------------------
| Mengambil jumlah produk toko & 4 produk serupa langsung dari model Product
| tanpa perlu mengubah Controller teman backend-mu.
*/
$storeProductsCount = \App\Models\Product::where('store_id', $product->store_id)->count();

$relatedProducts = \App\Models\Product::where('id', '!=', $product->id)
->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$product->category_id])
->take(4)
->get();

$relFallbacks = [
'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=600&q=80',
'https://images.unsplash.com/photo-1630019852942-f89202989a59?auto=format&fit=crop&w=600&q=80',
'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=600&q=80',
'https://images.unsplash.com/photo-1603561591411-07134e71a2a9?auto=format&fit=crop&w=600&q=80',
];
@endphp

{{-- =========================================================================
     BAGIAN ATAS: TOMBOL KEMBALI, BREADCRUMB, DETAIL PRODUK, & ULASAN
========================================================================= --}}
<div class="max-w-7xl mx-auto px-4 md:px-6 pt-5 pb-12">

    {{-- 1. TOMBOL KEMBALI & BREADCRUMB --}}
    <div class="space-y-2.5 mb-6">
        <!-- Tombol pill Kembali (warna blush lembut seperti desain) -->
        <a href="{{ route('products.index') }}"
            class="inline-flex items-center gap-2 bg-[#EFE0D8] hover:bg-[#E5CFC3] text-[#680B16] text-xs font-semibold px-4 py-1.5 rounded-full transition">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali</span>
        </a>

        <!-- Jejak navigasi: Beranda / Kategori / Nama Produk -->
        <nav class="text-[11px] text-[#8E7D78] flex flex-wrap items-center gap-1.5">
            <a href="{{ route('home') }}" class="hover:text-[#680B16] transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('products.index', ['category' => $product->category_id]) }}" class="hover:text-[#680B16] transition">
                {{ $categoryLabel($product->category->name) }}
            </a>
            <span>/</span>
            <span class="text-[#231012] font-bold">{{ $product->name }}</span>
        </nav>
    </div>


    {{-- =====================================================================
         2. AREA UTAMA DETAIL PRODUK (2 KOLOM: KIRI GALERI, KANAN INFO PRODUK)
         x-data (Alpine.js) mengelola:
         - activeImg    : foto utama yang sedang tampil (berubah saat thumbnail diklik)
         - selectedSize : ukuran diameter yang sedang dipilih
         - qty          : jumlah pembelian (tombol minus & plus)
    ===================================================================== --}}
    <section
        x-data="{
            activeImg: @js($galleryPhotos[0]),
            selectedSize: @js($sizeOptions[0]),
            qty: 1,
            maxStock: {{ max((int) $product->stock, 1) }}
        }"
        class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

        <!-- SISI KIRI (6 KOLOM): FOTO UTAMA + 4 KOTAK THUMBNAIL -->
        <div class="lg:col-span-6 space-y-3.5">
            <!-- Foto Utama Besar -->
            <div class="aspect-[4/4.5] rounded-[20px] overflow-hidden bg-[#EFE2DA] border border-[#EAE0D6] shadow-sm">
                <img :src="activeImg"
                    alt="{{ $product->name }}"
                    class="w-full h-full object-cover transition duration-300">
            </div>

            <!-- 4 Kotak Thumbnail di Bawah Foto Utama -->
            <div class="grid grid-cols-4 gap-3">
                @foreach($galleryPhotos as $thumb)
                <!-- Saat diklik, activeImg berubah ke foto thumbnail ini -->
                <button type="button"
                    @click="activeImg = @js($thumb)"
                    :class="activeImg === @js($thumb)
                                ? 'border-2 border-[#680B16] ring-1 ring-[#680B16]/20'
                                : 'border border-[#E8D8CE] opacity-80 hover:opacity-100'"
                    class="aspect-square rounded-xl overflow-hidden bg-[#EFE2DA] transition cursor-pointer">
                    <img src="{{ $thumb }}" alt="Preview {{ $product->name }}" class="w-full h-full object-cover">
                </button>
                @endforeach
            </div>
        </div>


        <!-- SISI KANAN (6 KOLOM): INFO PRODUK, SPESIFIKASI, VARIAN, JUMLAH, & TOMBOL -->
        <div class="lg:col-span-6 flex flex-col lg:min-h-[620px]">

            <!-- Baris Badge "New Arrival" (kiri) & Rating Bintang (kanan) -->
            <div class="flex items-center justify-between gap-2">
                <span class="inline-block bg-[#C8A14B] text-[#2A1517] text-[10px] font-bold px-3 py-1 rounded-full">
                    New Arrival
                </span>
                <div class="text-xs font-semibold text-[#3A2628] flex items-center gap-1">
                    <span class="text-[#680B16]">★</span>
                    <span>{{ $product->avgRating() }}</span>
                    <span class="text-[#8E7D78] font-normal">({{ $product->reviews->count() }} Ulasan)</span>
                </div>
            </div>

            <!-- Nama Produk -->
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#231012] mt-3 tracking-tight leading-tight">
                {{ $product->name }}
            </h1>

            <!-- Harga Produk -->
            <div class="text-xl sm:text-2xl font-extrabold text-[#680B16] mt-1.5">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </div>

            <!-- Deskripsi Singkat Produk -->
            <p class="text-xs sm:text-sm text-[#5C4E4A] mt-3.5 leading-relaxed">
                {{ $product->description }}
            </p>

            <!-- Kotak Spesifikasi Warna Blush Lembut (#F1E3DB) sesuai desain -->
            <div class="mt-5 bg-[#F1E3DB] rounded-2xl p-4 sm:p-5 grid grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="block text-[11px] text-[#8E7D78]">Material</span>
                    <strong class="block text-[#231012] font-bold mt-0.5">
                        {{ $product->material }}{{ $product->purity_karat ? ' & ' . $product->purity_karat : '' }}
                    </strong>
                </div>
                <div>
                    <span class="block text-[11px] text-[#8E7D78]">Kemasan</span>
                    <strong class="block text-[#231012] font-bold mt-0.5">
                        Kotak Beludru &amp; {{ $product->certificate_code ? 'Sertifikat' : 'Sertifikat Resmi' }}
                    </strong>
                </div>
                <div>
                    <span class="block text-[11px] text-[#8E7D78]">Berat Perhiasan</span>
                    <strong class="block text-[#231012] font-bold mt-0.5">{{ $product->weight_gram }} gram</strong>
                </div>
                <div>
                    <span class="block text-[11px] text-[#8E7D78]">Kode Keaslian</span>
                    <strong class="block text-[#680B16] font-bold mt-0.5">
                        <i class="fa-solid fa-certificate text-[10px] mr-1"></i>{{ $product->certificate_code ?? 'Resmi Pearlys' }}
                    </strong>
                </div>
            </div>

            <!-- Pilihan Diameter / Ukuran (Interaktif pakai Alpine.js) -->
            <div class="mt-5">
                <div class="text-xs font-bold text-[#231012]">
                    Pilih Diameter: <span class="text-[#680B16]" x-text="selectedSize"></span>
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

            <!-- Baris Jumlah Pembelian (Tombol - 1 +) & Status Stok Hijau di Kanan -->
            <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="text-xs font-bold text-[#231012]">Jumlah</span>

                    <!-- Stepper Jumlah Kapsul Putih -->
                    <div class="inline-flex items-center bg-white border border-[#E5DBD1] rounded-full px-2 py-1 shadow-xs">
                        <!-- Tombol Kurangi (-) minimal 1 -->
                        <button type="button"
                            @click="if (qty > 1) qty--"
                            class="w-6 h-6 rounded-full hover:bg-[#FAF6F1] text-[#231012] font-bold text-sm flex items-center justify-center cursor-pointer">
                            −
                        </button>
                        <!-- Menampilkan angka jumlah saat ini -->
                        <span x-text="qty" class="w-8 text-center text-xs font-bold text-[#231012]"></span>
                        <!-- Tombol Tambah (+) maksimal sesuai stok -->
                        <button type="button"
                            @click="if (qty < maxStock) qty++"
                            class="w-6 h-6 rounded-full hover:bg-[#FAF6F1] text-[#231012] font-bold text-sm flex items-center justify-center cursor-pointer">
                            +
                        </button>
                    </div>
                </div>

                <!-- Indikator Ketersediaan Stok -->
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
                <!-- Form terhubung ke backend customer.cart.add dengan input quantity dinamis dari Alpine.js -->
                <form action="{{ route('customer.cart.add', $product->id) }}" method="POST"
                    class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @csrf
                    <!-- Nilai jumlah otomatis mengikuti tombol (- 1 +) di atas -->
                    <input type="hidden" name="quantity" :value="qty">

                    <!-- Tombol Kiri: Outline Putih "Keranjang" -->
                    <button type="submit"
                        @disabled($product->stock < 1)
                            class="w-full bg-white hover:bg-[#FDF5F6] disabled:opacity-50 border border-[#680B16] text-[#680B16] py-3 rounded-full text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-bag-shopping text-xs"></i>
                            <span>Keranjang</span>
                    </button>

                    <!-- Tombol Kanan: Solid Marun "Beli Sekarang" -->
                    <button type="submit"
                        @disabled($product->stock < 1)
                            class="w-full bg-[#680B16] hover:bg-[#4F0811] disabled:bg-stone-300 text-white py-3 rounded-full text-xs font-bold shadow-md transition cursor-pointer">
                            {{ $product->stock > 0 ? 'Beli Sekarang' : 'Stok Habis' }}
                    </button>
                </form>

                <!-- Link opsional Chat Penjual (menjaga fitur chat backend temanmu tetap bisa dipakai) -->
                <div class="text-center">
                    <a href="{{ route('chat.start', ['storeId' => $product->store_id, 'product_id' => $product->id]) }}"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#7A1320] hover:underline">
                        <i class="fa-regular fa-comments"></i>
                        <span>Chat Penjual Mengenai Perhiasan Ini</span>
                    </a>
                </div>
                @else
                <!-- Jika belum login, kedua tombol mengarahkan user ke halaman Login -->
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
         3. ULASAN PEMBELI (2 KOLOM KARTU PUTIH SESUAI DESAIN)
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
                    <!-- Baris Nama Pembeli (kiri) & Tanggal Ulasan (kanan) -->
                    <div class="flex items-center justify-between gap-2">
                        <strong class="text-sm font-bold text-[#231012]">{{ $rev->user->name }}</strong>
                        <span class="text-[11px] text-[#8E7D78]">{{ $rev->created_at->format('d M Y') }}</span>
                    </div>

                    <!-- Bintang Rating Warna Marun -->
                    <div class="text-[#7A1320] text-xs tracking-wider mt-1.5">
                        {{ str_repeat('★', $rev->rating) }}
                    </div>

                    <!-- Isi Komentar Pembeli -->
                    <p class="text-xs sm:text-sm text-[#4A3B38] leading-relaxed mt-2.5">
                        {{ $rev->comment }}
                    </p>

                    <!-- Media Foto/Video Ulasan (jika pembeli mengunggahnya) -->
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

                <!-- Balasan Penjual (jika penjual sudah membalas ulasan ini) -->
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
     4. BANNER TOKO PENJUAL FULL-WIDTH MAROON (SESUAI DESAIN "ATELIER NUSA")
     Berada di luar max-w-7xl agar warna marun memanjang penuh ujung ke ujung layar
========================================================================= --}}
<section class="w-full bg-[#680B16] text-white py-9">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col md:flex-row md:items-center justify-between gap-6">

        <!-- Kiri: Avatar Bulat Garis Emas + Nama Toko + Badge + Statistik -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            <!-- Avatar Bulat dengan Garis Emas (#C8A14B) -->
            <div class="w-20 h-20 rounded-full border-2 border-[#C8A14B] bg-[#520811] flex items-center justify-center text-2xl font-extrabold text-[#DFBC72] shrink-0">
                {{ strtoupper(substr($product->store->store_name, 0, 1)) }}
            </div>

            <div>
                <!-- Nama Toko + Badge Emas "UMKM Terverifikasi" -->
                <div class="flex flex-wrap items-center gap-3">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-white">
                        {{ $product->store->store_name }}
                    </h2>
                    <span class="inline-flex items-center gap-1 bg-[#C8A14B] text-[#2A1517] text-[10px] font-bold px-3 py-0.5 rounded-full">
                        <i class="fa-solid fa-circle-check text-[9px]"></i>
                        UMKM Terverifikasi
                    </span>
                </div>

                <!-- Deskripsi Toko -->
                <p class="text-xs text-[#EBDAD0]/85 mt-2 max-w-2xl leading-relaxed">
                    {{ $product->store->description ?? 'Pengrajin perhiasan mutiara air tawar dan aksesoris wanita buatan tangan dari UMKM terverifikasi. Setiap koleksi dirangkai dengan sentuhan klasik modern dan berlapis emas 18K.' }}
                </p>

                <!-- Info Lokasi, Rating, & Jumlah Produk -->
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

        <!-- Kanan: Tombol Kunjungi Toko -->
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
     5. SECTION REKOMENDASI SERUPA (4 KARTU PRODUK DI BAWAH GARIS PEMISAH)
========================================================================= --}}
<div class="max-w-7xl mx-auto px-4 md:px-6 pt-12 pb-16">
    <!-- Garis tipis pemisah sebelum judul Rekomendasi Serupa -->
    <div class="border-t border-[#E8DED4] pt-10">
        <h2 class="text-xl sm:text-2xl font-extrabold text-[#231012] mb-6">
            Rekomendasi Serupa
        </h2>

        <!-- Grid 4 Kartu Produk Rekomendasi -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $idx => $rel)
            <a href="{{ route('product.detail', $rel->slug) }}"
                class="group bg-white rounded-[20px] p-3.5 border border-[#F0E7DF] shadow-[0_8px_24px_rgba(58,5,12,0.07)] hover:shadow-[0_12px_30px_rgba(58,5,12,0.12)] transition-all duration-300 flex flex-col">

                <!-- Kotak Foto Rekomendasi -->
                <div class="aspect-[4/4.5] rounded-[14px] overflow-hidden bg-[#EFE2DA]">
                    <img src="{{ $rel->image ? asset('storage/'.$rel->image) : $relFallbacks[$idx % count($relFallbacks)] }}"
                        alt="{{ $rel->name }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>

                <!-- Nama & Harga Produk -->
                <div class="pt-3.5">
                    <h3 class="font-bold text-sm text-[#231012] group-hover:text-[#680B16] line-clamp-1 transition">
                        {{ $rel->name }}
                    </h3>
                    <p class="font-extrabold text-xs sm:text-sm text-[#680B16] mt-1">
                        Rp {{ number_format($rel->price, 0, ',', '.') }}
                    </p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>

@endsection