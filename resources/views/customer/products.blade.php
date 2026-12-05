{{-- Memakai kerangka Navbar, Ticker Bar, & Footer dari resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Judul halaman pada tab browser --}}
@section('title', 'Koleksi Perhiasan Wanita — PEARLYS')

@section('content')

@php
    /*
     |--------------------------------------------------------------------------
     | 1. FOTO CADANGAN (FALLBACK)
     |--------------------------------------------------------------------------
     | Otomatis dipakai jika produk di database belum memiliki foto yang di-upload.
     */
    $prodFallbacks = [
        'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1599643477877-530eb83abc8e?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1630019852942-f89202989a59?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1603561591411-07134e71a2a9?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=600&q=80',
    ];

    /*
     |--------------------------------------------------------------------------
     | 2. PEMETAAN NAMA KATEGORI (KHUSUS TAMPILAN FRONTEND)
     |--------------------------------------------------------------------------
     | Mengubah nama kategori dari database (seperti "Cincin Emas & Berlian",
     | "Kalung & Liontin", dll.) menjadi nama sesuai desain:
     | Necklace, Bracelet, Earrings, Rings — tanpa menyentuh database temanmu!
     */
    $categoryLabel = function ($name) {
        $lower = strtolower($name);
        if (str_contains($lower, 'kalung') || str_contains($lower, 'necklace')) return 'Necklace';
        if (str_contains($lower, 'gelang') || str_contains($lower, 'bracelet')) return 'Bracelet';
        if (str_contains($lower, 'anting') || str_contains($lower, 'earring'))  return 'Earrings';
        if (str_contains($lower, 'cincin') || str_contains($lower, 'ring'))     return 'Rings';
        return null; // Kategori lain (seperti "Logam Mulia & Set") disembunyikan dari bar filter
    };

    // Menentukan urutan pill kategori persis seperti di gambar desain
    $categoryOrder = [
        'Necklace' => 1,
        'Bracelet' => 2,
        'Earrings' => 3,
        'Rings'    => 4,
    ];

    // Menyaring dan mengurutkan kategori dari database untuk ditampilkan di tombol pill
    $displayCategories = $categories
        ->map(function ($cat) use ($categoryLabel) {
            $cat->display_name = $categoryLabel($cat->name);
            return $cat;
        })
        ->filter(fn ($cat) => !is_null($cat->display_name))
        ->sortBy(fn ($cat) => $categoryOrder[$cat->display_name] ?? 99);
@endphp

<!--
    WADAH UTAMA HALAMAN
    max-w-7xl mx-auto : Lebar sama persis dengan Navbar agar sisi kiri-kanan lurus sejajar
    px-4 md:px-6      : Jarak kiri-kanan layar
    pt-5 pb-16        : Jarak atas dan bawah sebelum footer
-->
<div class="max-w-7xl mx-auto px-4 md:px-6 pt-5 pb-16">

    {{-- =====================================================================
         1. HEADER KATALOG (KIRI: LABEL & JUDUL, KANAN: JUMLAH PRODUK)
    ===================================================================== --}}
    <section class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 pb-5 border-b border-[#E8DED4]">
        <div>
            <p class="text-[11px] font-bold tracking-[0.08em] text-[#7A1320] uppercase">
                KATALOG RESMI PEARLYS
            </p>
            <h1 class="text-2xl sm:text-[34px] font-extrabold text-[#231012] mt-1 tracking-tight leading-tight">
                Koleksi Perhiasan Wanita
            </h1>
        </div>

        <p class="text-xs text-[#6E5C57] font-medium">
            Menampilkan {{ $products->total() }} produk
        </p>
    </section>


    {{-- =====================================================================
         2. TOOLBAR FILTER & PENCARIAN
         Baris 1 : Kolom cari (kiri) + 3 dropdown Urutan, Warna, Material (kanan)
         Baris 2 : Tombol pill kategori: Semua, Necklace, Bracelet, Earrings, Rings
    ===================================================================== --}}
    <section class="mt-6 space-y-4">

        <!-- FORM PENCARIAN & 3 DROPDOWN -->
        <form method="GET" action="{{ url()->current() }}"
              class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3.5">

            <!-- Menjaga kategori aktif agar tidak hilang saat mengganti dropdown/pencarian -->
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif

            <!-- Kolom Pencarian kapsul putih (tekan Enter untuk mencari) -->
            <div class="relative flex items-center w-full lg:w-[420px]">
                <i class="fa-solid fa-magnifying-glass text-[#8C7A75] text-xs absolute left-4 pointer-events-none"></i>
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Cari kalung, gelang, anting, cincin..."
                       class="w-full h-10 bg-white border border-[#E5DBD1] focus:border-[#680B16] rounded-full pl-10 pr-4 text-xs text-[#231012] placeholder:text-[#9A8B86] shadow-[0_2px_8px_rgba(58,5,12,0.04)] focus:outline-none transition">
            </div>

            <!-- 3 Dropdown Pill di kanan: Urutan, Warna, Material -->
            <div class="flex flex-wrap items-center gap-2.5">

                <!-- Dropdown 1: Urutan -->
                <div class="relative">
                    <select name="sort" onchange="this.form.submit()"
                            class="appearance-none h-10 min-w-[155px] bg-white border border-[#E5DBD1] hover:border-[#680B16] focus:border-[#680B16] rounded-full pl-4 pr-9 text-xs font-semibold text-[#231012] shadow-[0_2px_8px_rgba(58,5,12,0.04)] focus:outline-none cursor-pointer transition">
                        <option value="">Urutan</option>
                        <option value="popular" @selected(request('sort') == 'popular')>Terlaris</option>
                        <option value="price_asc" @selected(request('sort') == 'price_asc')>Harga Terendah</option>
                        <option value="price_desc" @selected(request('sort') == 'price_desc')>Harga Tertinggi</option>
                    </select>
                    <i class="fa-solid fa-chevron-down text-[9px] text-[#7A6A65] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

                <!-- Dropdown 2: Warna -->
                <div class="relative">
                    <select name="color" onchange="this.form.submit()"
                            class="appearance-none h-10 min-w-[155px] bg-white border border-[#E5DBD1] hover:border-[#680B16] focus:border-[#680B16] rounded-full pl-4 pr-9 text-xs font-semibold text-[#231012] shadow-[0_2px_8px_rgba(58,5,12,0.04)] focus:outline-none cursor-pointer transition">
                        <option value="">Warna</option>
                        <option value="Gold" @selected(request('color') == 'Gold')>Gold</option>
                        <option value="Rose Gold" @selected(request('color') == 'Rose Gold')>Rose Gold</option>
                        <option value="Silver" @selected(request('color') == 'Silver')>Silver</option>
                        <option value="Pearl White" @selected(request('color') == 'Pearl White')>Pearl White</option>
                    </select>
                    <i class="fa-solid fa-chevron-down text-[9px] text-[#7A6A65] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

                <!-- Dropdown 3: Material -->
                <div class="relative">
                    <select name="material" onchange="this.form.submit()"
                            class="appearance-none h-10 min-w-[140px] bg-white border border-[#E5DBD1] hover:border-[#680B16] focus:border-[#680B16] rounded-full pl-4 pr-9 text-xs font-semibold text-[#231012] shadow-[0_2px_8px_rgba(58,5,12,0.04)] focus:outline-none cursor-pointer transition">
                        <option value="">Material</option>
                        <option value="Emas" @selected(request('material') == 'Emas')>Emas 18K–24K</option>
                        <option value="Mutiara" @selected(request('material') == 'Mutiara')>Mutiara</option>
                        <option value="Berlian" @selected(request('material') == 'Berlian')>Berlian</option>
                        <option value="Perak" @selected(request('material') == 'Perak')>Perak 925</option>
                    </select>
                    <i class="fa-solid fa-chevron-down text-[9px] text-[#7A6A65] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

            </div>
        </form>

        <!-- BARIS PILL KATEGORI (Hanya tampil: Semua, Necklace, Bracelet, Earrings, Rings) -->
        <div class="flex flex-wrap items-center gap-2.5 pt-0.5">

            <!-- Tombol "Semua" -->
            <a href="{{ url()->current() }}"
               class="px-5 py-1.5 rounded-full text-xs font-semibold transition {{ !request('category') ? 'bg-[#680B16] text-white shadow-[0_3px_10px_rgba(104,11,22,0.22)]' : 'bg-white text-[#3A2628] border border-[#EAE0D6] shadow-[0_3px_10px_rgba(58,5,12,0.07)] hover:border-[#680B16]' }}">
                Semua
            </a>

            <!-- Looping 4 kategori desain (tetap pakai $cat->id dari database agar filter bekerja!) -->
            @foreach($displayCategories as $cat)
                <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->except('page'), ['category' => $cat->id])) }}"
                   class="px-5 py-1.5 rounded-full text-xs font-semibold transition {{ request('category') == $cat->id ? 'bg-[#680B16] text-white shadow-[0_3px_10px_rgba(104,11,22,0.22)]' : 'bg-white text-[#3A2628] border border-[#EAE0D6] shadow-[0_3px_10px_rgba(58,5,12,0.07)] hover:border-[#680B16]' }}">
                    {{ $cat->display_name }}
                </a>
            @endforeach

            <!-- Link Reset Filter (muncul hanya jika ada filter aktif) -->
            @if(request()->hasAny(['q', 'category', 'material', 'sort', 'color']))
                <a href="{{ url()->current() }}"
                   class="ml-auto text-xs font-semibold text-[#7A1320] hover:underline">
                    × Reset Filter
                </a>
            @endif
        </div>
    </section>


    {{-- =====================================================================
         3. GRID 4 KOLOM KARTU PRODUK
    ===================================================================== --}}
    <section class="mt-7">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($products as $i => $p)
                <!-- Kartu Produk Putih Melayang -->
                <div class="group bg-white rounded-[20px] p-4 border border-[#F0E7DF] shadow-[0_8px_24px_rgba(58,5,12,0.07)] hover:shadow-[0_12px_30px_rgba(58,5,12,0.12)] transition-all duration-300 flex flex-col">

                    <!-- Kotak Foto Produk -->
                    <div class="relative aspect-[1/1.18] rounded-[14px] overflow-hidden bg-[#F5ECE5]">
                        <a href="{{ route('product.detail', $p->slug) }}" class="block w-full h-full">
                            <img src="{{ $p->image ? asset('storage/'.$p->image) : $prodFallbacks[$i % count($prodFallbacks)] }}"
                                 alt="{{ $p->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </a>

                        <!-- Badge Pojok Kiri Atas -->
                        @if($p->stock < 1)
                            <span class="absolute top-3 left-3 bg-stone-700/90 text-white text-[10px] font-semibold px-3 py-1 rounded-full shadow-sm">
                                Stok Habis
                            </span>
                        @elseif(in_array($i % 8, [1, 5, 6]))
                            <span class="absolute top-3 left-3 bg-[#680B16] text-white text-[10px] font-semibold px-3 py-1 rounded-full shadow-sm">
                                Best Seller
                            </span>
                        @elseif(in_array($i % 8, [2, 4]))
                            <span class="absolute top-3 left-3 bg-[#C8A14B] text-[#2A1517] text-[10px] font-semibold px-3 py-1 rounded-full shadow-sm">
                                New Arrival
                            </span>
                        @endif

                        <!-- Tombol Wishlist Hati (khusus user yang login) -->
                        @auth
                            <form action="{{ route('customer.wishlist.toggle', $p->id) }}" method="POST" class="absolute top-3 right-3">
                                @csrf
                                <button type="submit"
                                        aria-label="Simpan ke Wishlist"
                                        class="w-7 h-7 rounded-full bg-white/90 hover:bg-white shadow flex items-center justify-center transition cursor-pointer {{ in_array($p->id, $wishlistIds ?? []) ? 'text-[#680B16]' : 'text-stone-400' }}">
                                    <i class="fa-solid fa-heart text-xs"></i>
                                </button>
                            </form>
                        @endauth
                    </div>

                    <!-- Detail Teks & Tombol di Bawah Foto -->
                    <div class="pt-4 flex-1 flex flex-col">
                        <!-- Nama Produk -->
                        <a href="{{ route('product.detail', $p->slug) }}"
                           class="font-bold text-[15px] text-[#231012] hover:text-[#680B16] leading-snug line-clamp-2 transition">
                            {{ $p->name }}
                        </a>

                        <!-- Label Kategori (otomatis berubah jadi Necklace / Bracelet / Earrings / Rings) -->
                        <p class="text-[11px] text-[#8E7D78] mt-1">
                            {{ $categoryLabel($p->category->name) ?? $p->category->name }}
                        </p>

                        <!-- Baris Harga & Rating Bintang -->
                        <div class="flex items-center justify-between mt-3">
                            <span class="font-extrabold text-sm text-[#680B16]">
                                Rp {{ number_format($p->price, 0, ',', '.') }}
                            </span>
                            <span class="text-xs font-semibold text-[#3A2628] flex items-center gap-1">
                                <span class="text-[#680B16]">★</span> {{ $p->avgRating() }}
                            </span>
                        </div>

                        <!-- Tombol Tambah ke Keranjang -->
                        <div class="pt-5 mt-auto">
                            @auth
                                <form action="{{ route('customer.cart.add', $p->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit"
                                            @disabled($p->stock < 1)
                                            class="w-full bg-[#680B16] hover:bg-[#4F0811] disabled:bg-stone-300 text-white py-2.5 rounded-full text-xs font-semibold transition shadow-[0_3px_10px_rgba(104,11,22,0.18)] cursor-pointer">
                                        {{ $p->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}"
                                   class="block text-center w-full bg-[#680B16] hover:bg-[#4F0811] text-white py-2.5 rounded-full text-xs font-semibold transition shadow-[0_3px_10px_rgba(104,11,22,0.18)]">
                                    Tambah ke Keranjang
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-white rounded-[20px] border border-[#F0E7DF] shadow-sm">
                    <div class="text-3xl text-[#C8A14B] mb-2">
                        <i class="fa-regular fa-gem"></i>
                    </div>
                    <p class="font-bold text-sm text-[#231012]">Produk tidak ditemukan</p>
                    <p class="text-xs text-[#8E7D78] mt-1">Coba kata kunci lain atau pilih kategori "Semua".</p>
                    <a href="{{ url()->current() }}"
                       class="mt-4 inline-block bg-[#680B16] text-white text-xs font-semibold px-5 py-2 rounded-full hover:bg-[#4F0811] transition">
                        Lihat Semua Produk
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $products->withQueryString()->links() }}
        </div>
    </section>

</div>
@endsection