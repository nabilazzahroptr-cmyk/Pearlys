{{-- Menghubungkan halaman ini dengan kerangka utama (Navbar & Footer) di resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Semua isi di dalam @section('content') akan dimasukkan ke bagian tengah halaman --}}
@section('content')

{{-- Membuat perpindahan saat klik link #katalog / #kategori bergeser secara halus (smooth scroll) --}}
<style>
    html {
        scroll-behavior: smooth;
    }
</style>

@php
/*
|--------------------------------------------------------------------------
| FOTO FALLBACK (GAMBAR CADANGAN)
|--------------------------------------------------------------------------
| Gambar di bawah otomatis dipakai jika data kategori/produk di database
| belum memiliki foto yang di-upload.
*/
$catFallbacks = [
'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=600&q=80',
'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=600&q=80',
'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=600&q=80',
'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=600&q=80',
];

$prodFallbacks = [
'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=600&q=80',
'https://images.unsplash.com/photo-1630019852942-f89202989a59?auto=format&fit=crop&w=600&q=80',
'https://images.unsplash.com/photo-1603561591411-07134e71a2a9?auto=format&fit=crop&w=600&q=80',
'https://images.unsplash.com/photo-1599643477877-530eb83abc8e?auto=format&fit=crop&w=600&q=80',
];
@endphp

<!--
    WADAH UTAMA HALAMAN (WRAPPER)
    max-w-6xl mx-auto : Lebar maksimal konten di tengah layar agar proporsional seperti desain
    px-4 md:px-6      : Jarak kiri-kanan agar konten tidak mepet tepi layar
    py-6 pb-16        : Jarak atas dan bawah sebelum footer
    space-y-12        : Memberi jarak vertikal otomatis antar setiap section
-->
<div class="max-w-6xl mx-auto px-4 md:px-6 py-6 pb-16 space-y-12">

    {{-- =====================================================================
         1. HERO BANNER EDITORIAL MAROON
         grid-cols-1 md:grid-cols-12 : 1 kolom di HP, 12 kolom di layar tablet/laptop
         rounded-[28px]              : Sudut melengkung besar
    ===================================================================== --}}
    <section class="rounded-[28px] overflow-hidden shadow-xl grid grid-cols-1 md:grid-cols-12 bg-gradient-to-br from-[#4D0710] via-[#5E0B16] to-[#3B050C] text-white">

        <!-- SISI KIRI HERO: Badge, Judul, Deskripsi, Tombol, dan Statistik (7 kolom) -->
        <div class="md:col-span-7 p-8 sm:p-10 md:p-14 flex flex-col justify-center">

            <!-- Badge warna emas di atas judul -->
            <div>
                <span class="inline-block bg-[#C9A24B] text-[#3A050C] text-[11px] font-bold px-3.5 py-1 rounded-full tracking-wide">
                    Koleksi Musim Terbaru
                </span>
            </div>

            <!-- Judul utama (H1) -->
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mt-5 leading-[1.12] tracking-tight">
                Kilau Feminin<br>
                dalam<br>
                Setiap Detail
            </h1>

            <!-- Deskripsi singkat hero -->
            <p class="text-xs sm:text-sm text-[#EBDAD0]/85 mt-4 max-w-md leading-relaxed">
                Aksesoris wanita berkarakter dengan sentuhan mutiara air tawar dan lapisan emas 18K.
                Dirancang untuk menemani gaya harian hingga momen istimewa.
            </p>

            <!-- Dua tombol aksi (Shop Now & Produk Terbaru) -->
            <div class="mt-7 flex flex-wrap items-center gap-3">
                <!-- Tombol utama emas (langsung scroll ke bagian #katalog) -->
                <a href="#katalog"
                    class="inline-flex items-center gap-2 bg-[#C9A24B] hover:bg-[#b8913d] text-[#35050B] px-6 py-2.5 rounded-full text-xs font-bold shadow-md transition">
                    Shop Now
                    <i class="fa-solid fa-arrow-right text-[11px]"></i>
                </a>

                <!-- Tombol sekunder model garis tipis (outline emas/putih) -->
                <a href="#katalog"
                    class="inline-flex items-center border border-[#C9A24B]/60 hover:bg-white/10 text-white px-6 py-2.5 rounded-full text-xs font-semibold transition">
                    Produk Terbaru
                </a>
            </div>

            <!-- Garis pemisah & 3 keunggulan toko -->
            <div class="mt-9 pt-6 border-t border-white/15 grid grid-cols-3 gap-4 max-w-md">
                <div>
                    <div class="font-extrabold text-sm text-[#DFBC72]">4,9 / 5</div>
                    <div class="text-[11px] text-[#EBDAD0]/75 mt-0.5">12.400+ Ulasan</div>
                </div>
                <div>
                    <div class="font-extrabold text-sm text-white">18K Gold</div>
                    <div class="text-[11px] text-[#EBDAD0]/75 mt-0.5">Anti Karat &amp; Alergi</div>
                </div>
                <div>
                    <div class="font-extrabold text-sm text-white">Gratis Ongkir</div>
                    <div class="text-[11px] text-[#EBDAD0]/75 mt-0.5">Min. Rp 250.000</div>
                </div>
            </div>
        </div>

        <!-- SISI KANAN HERO: Foto perhiasan utama (5 kolom) -->
        <div class="md:col-span-5 relative min-h-[280px] md:min-h-full bg-[#3B0610]">
            <!-- object-cover : Membuat foto penuh rapi tanpa gepeng -->
            <img src="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?auto=format&fit=crop&w=900&q=80"
                alt="Koleksi Perhiasan Pearlys"
                class="w-full h-full object-cover opacity-95">

            <!-- Gradasi halus di tepi kiri foto agar menyatu dengan background marun -->
            <div class="hidden md:block absolute inset-y-0 left-0 w-24 bg-gradient-to-r from-[#4E0812] to-transparent"></div>
        </div>
    </section>


    {{-- =====================================================================
         2. SEARCH BAR PILL (KOLOM PENCARIAN)
         Tetap memakai route('home') & name="q" milik backend temanmu
    ===================================================================== --}}
    <form action="{{ route('home') }}#katalog" method="GET"
        class="bg-white rounded-full border border-[#EAE0D5] shadow-sm p-1.5 pl-5 flex items-center gap-3 focus-within:border-[#640D14] transition">

        <!-- Ikon kaca pembesar -->
        <i class="fa-solid fa-magnifying-glass text-[#8C7A75] text-sm"></i>

        <!-- Input kata kunci pencarian (value="{{ request('q') }}" menjaga teks yang dicari tetap muncul) -->
        <input type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="Cari kalung, gelang, anting, cincin..."
            class="flex-1 text-sm bg-transparent focus:outline-none text-[#2A1517] placeholder:text-[#9A8B86]">

        <!-- Tombol Cari warna marun -->
        <button type="submit"
            class="bg-[#640D14] hover:bg-[#4A0810] text-white px-6 py-2 rounded-full text-xs font-semibold transition cursor-pointer">
            Cari
        </button>
    </form>


    {{-- =====================================================================
         3. KURASI KATEGORI — EMPAT KATEGORI PILIHAN
         id="kategori" memudahkan navigasi dari menu
    ===================================================================== --}}
    <section id="kategori">
        <!-- Judul section & link kanan -->
        <div class="flex items-end justify-between mb-6">
            <div>
                <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">KURASI KATEGORI</div>
                <h2 class="text-xl md:text-2xl font-extrabold text-[#2A1517] mt-0.5">Empat Kategori Pilihan</h2>
            </div>
            <a href="{{ route('home') }}#katalog" class="text-xs font-bold text-[#640D14] hover:underline whitespace-nowrap">
                Lihat Semua Produk →
            </a>
        </div>

        <!-- Grid 4 kartu kategori: 2 kolom di HP, 4 kolom di laptop -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            {{-- Mengambil maksimal 4 kategori dari database --}}
            @foreach($categories->take(4) as $idx => $cat)
            <!-- Saat diklik, langsung memfilter katalog berdasarkan kategori ini -->
            <a href="{{ route('home', ['category' => $cat->id]) }}#katalog"
                class="group bg-white rounded-2xl overflow-hidden border border-[#EFE5DC] shadow-sm hover:shadow-md transition">

                <!-- Kotak gambar kategori -->
                <div class="aspect-[4/3] overflow-hidden bg-[#520914]">
                    <img src="{{ $cat->image ? asset('storage/'.$cat->image) : $catFallbacks[$idx % 4] }}"
                        alt="{{ $cat->name }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>

                <!-- Nama kategori, jumlah model, dan ikon panah -->
                <div class="p-4 flex items-center justify-between">
                    <div>
                        <div class="font-bold text-sm text-[#2A1517]">{{ $cat->name }}</div>
                        <div class="text-[11px] text-[#8C7A75] mt-0.5">{{ $cat->products_count }} Model</div>
                    </div>
                    <span class="text-[#640D14] group-hover:translate-x-1 transition">
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </span>
                </div>
            </a>
            @endforeach
        </div>
    </section>


    {{-- =====================================================================
         4. BARU TIBA — PRODUK TERBARU
         id="katalog" menjadi target scroll saat tombol "Shop Now" atau "Cari" diklik
    ===================================================================== --}}
    <section id="katalog">
        <!-- Header section: Judul di kiri, Filter & link Jelajahi Katalog di kanan -->
        <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
            <div>
                <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">BARU TIBA</div>
                <h2 class="text-xl md:text-2xl font-extrabold text-[#2A1517] mt-0.5">Produk Terbaru</h2>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Form filter material & urutan harga (terhubung langsung ke backend) -->
                <form method="GET" action="{{ route('home') }}#katalog" class="flex flex-wrap items-center gap-2 text-xs">
                    <input type="hidden" name="q" value="{{ request('q') }}">
                    <input type="hidden" name="category" value="{{ request('category') }}">

                    <select name="material" onchange="this.form.submit()"
                        class="border border-[#EAE0D5] rounded-full px-3.5 py-1.5 bg-white text-[#2A1517] focus:outline-none focus:border-[#640D14]">
                        <option value="">Semua Material</option>
                        <option value="Emas" @selected(request('material')=='Emas' )>Emas 18K–24K</option>
                        <option value="Mutiara" @selected(request('material')=='Mutiara' )>Mutiara</option>
                        <option value="Berlian" @selected(request('material')=='Berlian' )>Berlian</option>
                        <option value="Perak" @selected(request('material')=='Perak' )>Perak 925</option>
                    </select>

                    <select name="sort" onchange="this.form.submit()"
                        class="border border-[#EAE0D5] rounded-full px-3.5 py-1.5 bg-white text-[#2A1517] focus:outline-none focus:border-[#640D14]">
                        <option value="">Terbaru</option>
                        <option value="popular" @selected(request('sort')=='popular' )>Terlaris</option>
                        <option value="price_asc" @selected(request('sort')=='price_asc' )>Harga Terendah</option>
                        <option value="price_desc" @selected(request('sort')=='price_desc' )>Harga Tertinggi</option>
                    </select>
                </form>

                <!-- Link reset filter / jelajahi seluruh katalog seperti di desain -->
                <a href="{{ route('home') }}#katalog" class="text-xs font-bold text-[#640D14] hover:underline whitespace-nowrap">
                    Jelajahi Katalog →
                </a>
            </div>
        </div>

        <!-- Grid 4 kartu produk -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            {{-- @forelse menampilkan daftar produk; jika kosong akan menampilkan blok @empty --}}
            @forelse($products as $i => $p)
            <!-- flex flex-col : Membuat tinggi kartu seragam dan tombol tetap sejajar di bawah -->
            <div class="group bg-white rounded-2xl p-3.5 border border-[#EFE5DC] shadow-sm hover:shadow-md transition flex flex-col">

                <!-- Kotak foto produk (aspect-[4/5] agar foto tegak proporsional seperti desain) -->
                <div class="relative aspect-[4/5] rounded-xl overflow-hidden bg-[#FAF6F1]">
                    <a href="{{ route('product.detail', $p->slug) }}" class="block w-full h-full">
                        <img src="{{ $p->image ? asset('storage/'.$p->image) : $prodFallbacks[$i % 4] }}"
                            alt="{{ $p->name }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </a>

                    <!-- Badge New Arrival warna emas di pojok kiri atas -->
                    <span class="absolute top-2.5 left-2.5 bg-[#C9A24B] text-[#35050B] text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-sm">
                        New Arrival
                    </span>

                    <!-- Tombol Wishlist (hati) di pojok kanan atas — hanya tampil jika user sudah login -->
                    @auth
                    <form action="{{ route('customer.wishlist.toggle', $p->id) }}" method="POST" class="absolute top-2.5 right-2.5">
                        @csrf
                        <button type="submit"
                            aria-label="Simpan ke Wishlist"
                            class="w-7 h-7 rounded-full bg-white/90 hover:bg-white shadow flex items-center justify-center transition cursor-pointer {{ in_array($p->id, $wishlistIds) ? 'text-[#640D14]' : 'text-stone-400' }}">
                            <i class="fa-solid fa-heart text-xs"></i>
                        </button>
                    </form>
                    @endauth
                </div>

                <!-- Detail teks produk -->
                <div class="pt-3.5 flex-1 flex flex-col">
                    <!-- Nama produk (klik untuk ke halaman detail produk) -->
                    <a href="{{ route('product.detail', $p->slug) }}"
                        class="font-bold text-sm text-[#2A1517] hover:text-[#640D14] line-clamp-1 transition">
                        {{ $p->name }}
                    </a>

                    <!-- Kategori & bahan material -->
                    <div class="text-[11px] text-[#8C7A75] mt-0.5 truncate">
                        {{ $p->category->name }} • {{ $p->material }}
                    </div>

                    <!-- Harga di kiri & rating bintang di kanan -->
                    <div class="flex items-center justify-between mt-3 mb-3.5">
                        <div class="font-extrabold text-sm text-[#640D14]">
                            Rp {{ number_format($p->price, 0, ',', '.') }}
                        </div>
                        <div class="text-[11px] font-semibold text-[#5C4E4A] flex items-center gap-1">
                            <span class="text-[#640D14]">★</span> {{ $p->avgRating() }}
                        </div>
                    </div>

                    <!-- Tombol Tambah ke Keranjang (otomatis cek apakah user sudah login & stok tersedia) -->
                    @auth
                    <form action="{{ route('customer.cart.add', $p->id) }}" method="POST" class="mt-auto">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit"
                            @disabled($p->stock < 1)
                                class="w-full bg-[#640D14] hover:bg-[#4A0810] disabled:bg-stone-300 text-white py-2.5 rounded-full text-xs font-semibold transition cursor-pointer">
                                {{ $p->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}"
                        class="mt-auto block text-center bg-[#640D14] hover:bg-[#4A0810] text-white py-2.5 rounded-full text-xs font-semibold transition">
                        Tambah ke Keranjang
                    </a>
                    @endauth
                </div>
            </div>
            @empty
            <!-- Tampil jika pencarian/database belum memiliki produk -->
            <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-[#EFE5DC] text-[#8C7A75] text-sm">
                Produk perhiasan tidak ditemukan.
            </div>
            @endforelse
        </div>

        <!-- Navigasi halaman (pagination) jika produk lebih dari 1 halaman -->
        <div class="mt-6">
            {{ $products->links() }}
        </div>
    </section>


    {{-- =====================================================================
         5. EDITORIAL LOOKBOOK — KOLEKSI PILIHAN & PRODUK TERLARIS
         id="lookbook" dapat dipakai untuk link menu Tentang Kami / Lookbook
    ===================================================================== --}}
    <section id="lookbook">
        <div class="mb-6">
            <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">EDITORIAL LOOKBOOK</div>
            <h2 class="text-xl md:text-2xl font-extrabold text-[#2A1517] mt-0.5">Koleksi Pilihan &amp; Produk Terlaris</h2>
        </div>

        <!-- Grid 2 kartu editorial warna krem kemerahan (#F2E4DC) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Kartu 1: Golden Layering (Best Seller) -->
            <div class="bg-[#F2E4DC] rounded-2xl overflow-hidden grid grid-cols-12 min-h-[210px] shadow-sm">
                <div class="col-span-7 p-6 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-bold tracking-widest text-[#9E424F] uppercase">BEST SELLER</span>
                        <h3 class="text-lg sm:text-xl font-extrabold text-[#2A1517] mt-1">Golden Layering</h3>
                        <p class="text-xs text-[#6B5B57] mt-2 leading-relaxed">
                            Paduan kalung rantai tipis dan liontin mutiara untuk tampilan leher yang jenjang.
                        </p>
                    </div>
                    <a href="{{ route('home', ['sort' => 'popular']) }}#katalog"
                        class="text-xs font-bold text-[#640D14] mt-4 inline-flex items-center gap-1 hover:underline">
                        Lihat Koleksi <span>→</span>
                    </a>
                </div>
                <div class="col-span-5">
                    <img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=500&q=80"
                        alt="Golden Layering"
                        class="w-full h-full object-cover">
                </div>
            </div>

            <!-- Kartu 2: Baroque Drops (Signature) -->
            <div class="bg-[#F2E4DC] rounded-2xl overflow-hidden grid grid-cols-12 min-h-[210px] shadow-sm">
                <div class="col-span-7 p-6 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-bold tracking-widest text-[#9E424F] uppercase">SIGNATURE</span>
                        <h3 class="text-lg sm:text-xl font-extrabold text-[#2A1517] mt-1">Baroque Drops</h3>
                        <p class="text-xs text-[#6B5B57] mt-2 leading-relaxed">
                            Anting hoop berlapis emas dengan mutiara barok organik yang ringan dipakai seharian.
                        </p>
                    </div>
                    <a href="{{ route('home', ['material' => 'Mutiara']) }}#katalog"
                        class="text-xs font-bold text-[#640D14] mt-4 inline-flex items-center gap-1 hover:underline">
                        Lihat Koleksi <span>→</span>
                    </a>
                </div>
                <div class="col-span-5">
                    <img src="https://images.unsplash.com/photo-1588444837495-c6cfeb53f32d?auto=format&fit=crop&w=500&q=80"
                        alt="Baroque Drops"
                        class="w-full h-full object-cover">
                </div>
            </div>

        </div>
    </section>


    {{-- =====================================================================
         6. BANNER PROMO KHUSUS ATELIER (KEMASAN HADIAH & VOUCHER)
         Teks disesuaikan dengan desain (Rp 50.000 & PEARLYSLOVE),
         tombol tetap terhubung ke route('customer.vouchers.info')
    ===================================================================== --}}
    <section class="bg-gradient-to-r from-[#5A0913] to-[#740F1C] text-white rounded-[28px] p-8 sm:p-12 shadow-lg">
        <span class="inline-block bg-[#C9A24B] text-[#35050B] text-[11px] font-bold px-3.5 py-1 rounded-full">
            Penawaran Khusus Atelier
        </span>

        <h2 class="text-2xl sm:text-4xl font-extrabold mt-4 max-w-xl leading-tight">
            Kemasan Hadiah Eksklusif<br>
            &amp; Potongan Rp 50.000
        </h2>

        <p class="text-xs sm:text-sm text-[#EBDAD0]/90 mt-3 max-w-lg leading-relaxed">
            Gunakan kode voucher <strong class="text-white font-extrabold">PEARLYSLOVE</strong> saat checkout untuk pembelian
            minimal Rp 400.000. Termasuk kartu ucapan tulisan tangan.
        </p>

        <div class="mt-6">
            <a href="{{ route('customer.vouchers.info') }}"
                class="inline-flex items-center gap-2 bg-[#C9A24B] hover:bg-[#b8913d] text-[#35050B] px-6 py-2.5 rounded-full text-xs font-bold shadow-md transition">
                Belanja Sekarang
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
            </a>
        </div>
    </section>


    {{-- =====================================================================
         7. CERITA PELANGGAN — DIPERCAYA PECINTA AKSESORIS (TESTIMONI)
         Jika ulasan dari database >= 3, tampilkan ulasan asli.
         Jika belum ada 3 ulasan, tampilkan 3 testimoni sesuai desain.
    ===================================================================== --}}
    <section id="testimoni">
        <div class="mb-6">
            <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">CERITA PELANGGAN</div>
            <h2 class="text-xl md:text-2xl font-extrabold text-[#2A1517] mt-0.5">Dipercaya Pecinta Aksesoris</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @if($latestReviews->count() >= 3)
            @foreach($latestReviews as $rev)
            <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <!-- Menampilkan jumlah bintang sesuai rating ulasan -->
                    <div class="text-[#7A121D] text-sm tracking-wider mb-3">
                        {{ str_repeat('★', $rev->rating) }}
                    </div>
                    <p class="text-xs sm:text-sm text-[#4A3B38] leading-relaxed">
                        "{{ $rev->comment }}"
                    </p>
                </div>
                <div class="mt-5 pt-4 border-t border-[#F4EAE1]">
                    <div class="font-bold text-sm text-[#2A1517]">{{ $rev->user->name }}</div>
                    <div class="text-[11px] text-[#8C7A75] mt-0.5">{{ $rev->product->name }}</div>
                </div>
            </div>
            @endforeach
            @else
            <!-- Testimoni 1 (Fallback sesuai desain) -->
            <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="text-[#7A121D] text-sm tracking-wider mb-3">★★★★★</div>
                    <p class="text-xs sm:text-sm text-[#4A3B38] leading-relaxed">
                        "Lumiere Pearl Choker-nya terlihat sangat mahal di leher. Sudah tiga kali dipakai ke acara malam dan warnanya tetap berkilau."
                    </p>
                </div>
                <div class="mt-5 pt-4 border-t border-[#F4EAE1]">
                    <div class="font-bold text-sm text-[#2A1517]">Nadia Putri</div>
                    <div class="text-[11px] text-[#8C7A75] mt-0.5">Jakarta Selatan • Lumiere Pearl Choker</div>
                </div>
            </div>

            <!-- Testimoni 2 (Fallback sesuai desain) -->
            <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="text-[#7A121D] text-sm tracking-wider mb-3">★★★★★</div>
                    <p class="text-xs sm:text-sm text-[#4A3B38] leading-relaxed">
                        "Pengiriman cepat dan kotak beludrunya rapi sekali. Cocok untuk kado sahabat tanpa perlu bungkus kado lagi."
                    </p>
                </div>
                <div class="mt-5 pt-4 border-t border-[#F4EAE1]">
                    <div class="font-bold text-sm text-[#2A1517]">Clarissa Wijaya</div>
                    <div class="text-[11px] text-[#8C7A75] mt-0.5">Bandung • Crimson Garnet Ring</div>
                </div>
            </div>

            <!-- Testimoni 3 (Fallback sesuai desain) -->
            <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="text-[#7A121D] text-sm tracking-wider mb-3">★★★★★</div>
                    <p class="text-xs sm:text-sm text-[#4A3B38] leading-relaxed">
                        "Jepit rambut Burgundy Pearl Claw-nya kokoh menahan rambut tebal tapi tetap ringan dan elegan dipakai ke kantor."
                    </p>
                </div>
                <div class="mt-5 pt-4 border-t border-[#F4EAE1]">
                    <div class="font-bold text-sm text-[#2A1517]">Amara Kusuma</div>
                    <div class="text-[11px] text-[#8C7A75] mt-0.5">Surabaya • Burgundy Pearl Claw</div>
                </div>
            </div>
            @endif
        </div>
    </section>

</div>
@endsection