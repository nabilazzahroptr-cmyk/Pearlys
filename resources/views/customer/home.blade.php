{{-- Menghubungkan halaman Beranda ini dengan Navbar & Footer di resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Semua isi di dalam @section('content') akan ditampilkan di area tengah halaman --}}
@section('content')

@php
/*
|--------------------------------------------------------------------------
| 1. FOTO SISTEM & 4 KATEGORI (LANGSUNG DARI FOLDER public/images/)
|--------------------------------------------------------------------------
| asset('images/...') memanggil file gambar lokal yang ada di folder public/images/.
*/
$heroImage = asset('images/kalung untuk dashboard.jpg');

$categoryImages = [
    'Necklace' => asset('images/kalung untuk dashboard.jpg'),
    'Bracelet' => asset('images/Bracelet.jpg'),
    'Earrings' => asset('images/Earrings.jpg'),
    'Rings'    => asset('images/Ring.jpg'),
];

/*
|--------------------------------------------------------------------------
| 2. PEMETAAN LABEL 4 KATEGORI UTAMA (NECKLACE, BRACELET, EARRINGS, RINGS)
|--------------------------------------------------------------------------
| Mengubah nama kategori dari database ke label desain (tanpa mengubah database),
| lalu mengurutkannya sesuai urutan: Necklace -> Bracelet -> Earrings -> Rings.
*/
$categoryLabel = function ($name) {
    $lower = strtolower($name ?? '');
    if (str_contains($lower, 'kalung') || str_contains($lower, 'necklace')) return 'Necklace';
    if (str_contains($lower, 'gelang') || str_contains($lower, 'bracelet')) return 'Bracelet';
    if (str_contains($lower, 'anting') || str_contains($lower, 'earring')) return 'Earrings';
    if (str_contains($lower, 'cincin') || str_contains($lower, 'ring')) return 'Rings';
    return null;
};

$categoryOrder = ['Necklace' => 1, 'Bracelet' => 2, 'Earrings' => 3, 'Rings' => 4];

$displayCategories = $categories
    ->map(function ($cat) use ($categoryLabel) {
        $cat->display_name = $categoryLabel($cat->name);
        return $cat;
    })
    ->filter(fn ($cat) => !is_null($cat->display_name))
    ->sortBy(fn ($cat) => $categoryOrder[$cat->display_name] ?? 99)
    ->values();

/*
|--------------------------------------------------------------------------
| 3. PRODUK TERBARU: HANYA PRODUK YANG SUDAH DI-UPLOAD FOTONYA OLEH SELLER
|--------------------------------------------------------------------------
| Menyaring $products agar hanya menampilkan produk yang punya foto asli.
*/
$uploadedProducts = $products->getCollection()->filter(fn ($p) => !empty($p->image));

/*
|--------------------------------------------------------------------------
| 4. PRODUK TERLARIS DINAMIS (BERDASARKAN JUMLAH PESANAN NYATA / sold_count)
|--------------------------------------------------------------------------
| Mengambil maksimal 4 produk yang sudah punya foto DAN sudah pernah dipesan
| (sold_count > 0), diurutkan dari jumlah pesanan paling banyak.
| Jika belum ada produk yang dipesan, variabel ini kosong sehingga section
| "Produk Terlaris" otomatis tidak ditampilkan.
*/
$bestSellerProducts = \App\Models\Product::with(['category', 'store'])
    ->whereNotNull('image')
    ->where('image', '!=', '')
    ->where('sold_count', '>', 0)
    ->orderByDesc('sold_count')
    ->take(4)
    ->get();
@endphp

<!--
    WADAH UTAMA HALAMAN
    max-w-7xl mx-auto : Lebar halaman sejajar lurus dengan Navbar atas
    px-4 md:px-6      : Jarak kiri-kanan layar agar tidak mepet tepi
    py-6 pb-16        : Jarak atas dan bawah sebelum footer
    space-y-12        : Jarak vertikal otomatis antar setiap section
-->
<div class="max-w-7xl mx-auto px-4 md:px-6 py-6 pb-16 space-y-12">

    {{-- =====================================================================
         1. HERO BANNER UTAMA MARKETPLACE PERHIASAN UMKM
         grid-cols-1 md:grid-cols-12 : 1 kolom di HP, 12 kolom di laptop
    ===================================================================== --}}
    <section class="rounded-[28px] overflow-hidden shadow-xl grid grid-cols-1 md:grid-cols-12 bg-gradient-to-br from-[#4D0710] via-[#5E0B16] to-[#3B050C] text-white">

        <!-- SISI KIRI HERO (7 kolom): Badge, Judul, Deskripsi, Tombol Aksi, & Jaminan -->
        <div class="md:col-span-7 p-8 sm:p-10 md:p-14 flex flex-col justify-center">
            <!-- Badge emas identitas marketplace -->
            <div>
                <span class="inline-block bg-[#C9A24B] text-[#3A050C] text-[11px] font-bold px-3.5 py-1 rounded-full tracking-wide">
                    Marketplace Perhiasan UMKM Terverifikasi
                </span>
            </div>

            <!-- Judul utama halaman (H1) -->
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mt-5 leading-[1.12] tracking-tight">
                Kilau Feminin<br>
                dalam<br>
                Setiap Detail
            </h1>

            <!-- Deskripsi singkat platform -->
            <p class="text-xs sm:text-sm text-[#EBDAD0]/85 mt-4 max-w-md leading-relaxed">
                Temukan perhiasan mutiara air tawar dan lapisan emas 18K langsung dari pengrajin UMKM pilihan Indonesia — aman, bersertifikat, dan dikurasi untuk setiap momenmu.
            </p>

            <!-- Tombol CTA: Shop Now (ke Katalog Produk) & Buka Toko UMKM (ke Daftar Reseller) -->
            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a href="{{ route('products.index') }}"
                    class="inline-flex items-center gap-2 bg-[#C9A24B] hover:bg-[#b8913d] text-[#35050B] px-6 py-2.5 rounded-full text-xs font-bold shadow-md transition">
                    <span>Shop Now</span>
                    <i class="fa-solid fa-arrow-right text-[11px]"></i>
                </a>
                <a href="{{ route('reseller.register') }}"
                    class="inline-flex items-center gap-2 border border-[#C9A24B]/60 hover:bg-white/10 text-white px-6 py-2.5 rounded-full text-xs font-semibold transition">
                    <i class="fa-solid fa-store text-[11px] text-[#DFBC72]"></i>
                    <span>Buka Toko UMKM</span>
                </a>
            </div>

            <!-- 3 Jaminan Kepercayaan Marketplace -->
            <div class="mt-9 pt-6 border-t border-white/15 grid grid-cols-3 gap-4 max-w-md">
                <div>
                    <div class="font-extrabold text-sm text-[#DFBC72]">100% Asli</div>
                    <div class="text-[11px] text-[#EBDAD0]/75 mt-0.5">Sertifikat Keaslian</div>
                </div>
                <div>
                    <div class="font-extrabold text-sm text-white">UMKM Kurasi</div>
                    <div class="text-[11px] text-[#EBDAD0]/75 mt-0.5">Seller Terverifikasi</div>
                </div>
                <div>
                    <div class="font-extrabold text-sm text-white">Transaksi Aman</div>
                    <div class="text-[11px] text-[#EBDAD0]/75 mt-0.5">Asuransi Pengiriman</div>
                </div>
            </div>
        </div>

        <!-- SISI KANAN HERO (5 kolom): Foto dari public/images/kalung untuk dashboard.jpg -->
        <div class="md:col-span-5 relative min-h-[280px] md:min-h-full bg-[#3B0610]">
            <img src="{{ $heroImage }}"
                alt="Koleksi Perhiasan Pearlys"
                class="w-full h-full object-cover opacity-95">
            <!-- Gradasi halus di tepi kiri foto agar menyatu mulus dengan warna marun -->
            <div class="hidden md:block absolute inset-y-0 left-0 w-24 bg-gradient-to-r from-[#4E0812] to-transparent"></div>
        </div>
    </section>


    {{-- =====================================================================
         2. SEARCH BAR PILL (KOLOM PENCARIAN LANGSUNG KE HALAMAN /produk)
    ===================================================================== --}}
    <form action="{{ route('products.index') }}" method="GET"
        class="bg-white rounded-full border border-[#EAE0D5] shadow-sm p-1.5 pl-5 flex items-center gap-3 focus-within:border-[#640D14] transition">
        <!-- Ikon kaca pembesar -->
        <i class="fa-solid fa-magnifying-glass text-[#8C7A75] text-sm"></i>
        <!-- Input kata kunci pencarian -->
        <input type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="Cari kalung, gelang, anting, cincin, atau nama toko..."
            class="flex-1 text-sm bg-transparent focus:outline-none text-[#2A1517] placeholder:text-[#9A8B86]">
        <!-- Tombol submit Cari -->
        <button type="submit"
            class="bg-[#640D14] hover:bg-[#4A0810] text-white px-6 py-2 rounded-full text-xs font-semibold transition cursor-pointer">
            Cari
        </button>
    </form>


    {{-- =====================================================================
         3. EMPAT KATEGORI PILIHAN
         - Foto 100% dari folder public/images/
         - Teks "X Model" sudah dihapus agar bersih
         - "Lihat Semua Produk" dibuat menjadi tombol (button) pill yang jelas
    ===================================================================== --}}
    <section id="kategori">
        <!-- Header section: Judul kiri & Tombol "Lihat Semua Produk" kanan -->
        <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
            <div>
                <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">KURASI KATEGORI</div>
                <h2 class="text-xl md:text-2xl font-extrabold text-[#2A1517] mt-0.5">Empat Kategori Pilihan</h2>
            </div>

            <!-- Tombol Button "Lihat Semua Produk" (bukan teks biasa) -->
            <a href="{{ route('products.index') }}"
                class="inline-flex items-center gap-2 bg-white hover:bg-[#680B16] text-[#680B16] hover:text-white border border-[#680B16] px-5 py-2 rounded-full text-xs font-bold shadow-sm transition whitespace-nowrap">
                <span>Lihat Semua Produk</span>
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
            </a>
        </div>

        <!-- Grid 4 kartu kategori: 2 kolom di HP, 4 kolom di laptop -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($displayCategories->take(4) as $cat)
            <!-- Klik kartu langsung menuju /produk sesuai kategori ini -->
            <a href="{{ route('products.index', ['category' => $cat->id]) }}"
                class="group bg-white rounded-[20px] overflow-hidden border border-[#EFE5DC] shadow-[0_8px_24px_rgba(58,5,12,0.06)] hover:shadow-md transition">
                <!-- Kotak foto kategori dari public/images/ -->
                <div class="aspect-[4/3] overflow-hidden bg-[#520914]">
                    <img src="{{ $categoryImages[$cat->display_name] ?? $heroImage }}"
                        alt="{{ $cat->display_name }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>

                <!-- Bar bawah kartu: hanya nama kategori & panah kanan (tanpa jumlah model) -->
                <div class="p-4 flex items-center justify-between">
                    <div class="font-bold text-sm text-[#2A1517]">{{ $cat->display_name }}</div>
                    <span class="text-[#640D14] group-hover:translate-x-1 transition">
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </span>
                </div>
            </a>
            @endforeach
        </div>
    </section>


    {{-- =====================================================================
         4. PRODUK TERBARU DARI SELLER UMKM
         Hanya muncul ketika Seller sudah meng-upload produk beserta fotonya!
    ===================================================================== --}}
    <section id="katalog">
        <!-- Header section: Judul kiri & Tombol "Jelajahi Katalog" kanan -->
        <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
            <div>
                <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">ETALASE SELLER UMKM</div>
                <h2 class="text-xl md:text-2xl font-extrabold text-[#2A1517] mt-0.5">Produk Terbaru</h2>
            </div>

            <!-- Tombol Button "Jelajahi Katalog" -->
            <a href="{{ route('products.index') }}"
                class="inline-flex items-center gap-2 bg-white hover:bg-[#680B16] text-[#680B16] hover:text-white border border-[#680B16] px-5 py-2 rounded-full text-xs font-bold shadow-sm transition whitespace-nowrap">
                <span>Jelajahi Katalog</span>
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
            </a>
        </div>

        @if($uploadedProducts->isNotEmpty())
        <!-- Grid 4 kolom produk hasil upload Seller -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($uploadedProducts as $p)
            <div class="group bg-white rounded-[20px] p-3.5 border border-[#EFE5DC] shadow-[0_8px_24px_rgba(58,5,12,0.07)] hover:shadow-[0_12px_30px_rgba(58,5,12,0.12)] transition-all duration-300 flex flex-col">

                <!-- Foto Produk Asli dari Upload Seller (storage/) -->
                <div class="relative aspect-[4/5] rounded-[14px] overflow-hidden bg-[#FAF6F1]">
                    <a href="{{ route('product.detail', $p->slug) }}" class="block w-full h-full">
                        <img src="{{ asset('storage/' . $p->image) }}"
                            alt="{{ $p->name }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </a>

                    <!-- Badge Status Produk (Bahasa Indonesia) -->
                    <span class="absolute top-2.5 left-2.5 bg-[#C9A24B] text-[#35050B] text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-sm">
                        {{ $p->stock > 0 ? 'Produk Baru' : 'Stok Habis' }}
                    </span>

                    <!-- Tombol Wishlist Hati (khusus user yang login) -->
                    @auth
                    <form action="{{ route('customer.wishlist.toggle', $p->id) }}" method="POST" class="absolute top-2.5 right-2.5">
                        @csrf
                        <button type="submit" aria-label="Simpan ke Wishlist"
                            class="w-7 h-7 rounded-full bg-white/90 hover:bg-white shadow flex items-center justify-center transition cursor-pointer {{ in_array($p->id, $wishlistIds) ? 'text-[#640D14]' : 'text-stone-400' }}">
                            <i class="fa-solid fa-heart text-xs"></i>
                        </button>
                    </form>
                    @endauth
                </div>

                <!-- Detail Kartu Produk -->
                <div class="pt-3.5 flex-1 flex flex-col">
                    <!-- Nama Toko Seller UMKM -->
                    @if($p->store)
                    <a href="{{ route('store.profile', $p->store->id) }}"
                        class="text-[11px] font-semibold text-[#7A1320] hover:underline flex items-center gap-1 truncate mb-1">
                        <i class="fa-solid fa-circle-check text-[10px] text-[#C9A24B]"></i>
                        <span>{{ $p->store->store_name }}</span>
                    </a>
                    @endif

                    <!-- Nama Produk -->
                    <a href="{{ route('product.detail', $p->slug) }}"
                        class="font-bold text-sm text-[#2A1517] hover:text-[#640D14] line-clamp-2 leading-snug transition">
                        {{ $p->name }}
                    </a>

                    <!-- Kategori & Material -->
                    <div class="text-[11px] text-[#8C7A75] mt-1 truncate">
                        {{ $categoryLabel($p->category->name) ?? $p->category->name }} • {{ $p->material }}
                    </div>

                    <!-- Harga, Rating, & Jumlah Terjual -->
                    <div class="flex items-center justify-between mt-3 mb-4">
                        <div class="font-extrabold text-sm text-[#640D14]">
                            Rp {{ number_format($p->price, 0, ',', '.') }}
                        </div>
                        <div class="text-[11px] font-semibold text-[#5C4E4A] flex items-center gap-1">
                            <span class="text-[#640D14]">★</span> {{ $p->avgRating() }}
                            <span class="text-[#C8B8AF]">|</span>
                            <span class="text-[#8C7A75] font-normal">{{ $p->sold_count ?? 0 }} terjual</span>
                        </div>
                    </div>

                    <!-- Tombol Tambah ke Keranjang -->
                    @auth
                    <form action="{{ route('customer.cart.add', $p->id) }}" method="POST" class="mt-auto">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" @disabled($p->stock < 1)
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
            @endforeach
        </div>
        @else
        <!-- Tampilan rapi jika belum ada Seller yang meng-upload foto produk -->
        <div class="bg-white rounded-[24px] border border-[#EFE5DC] shadow-[0_8px_24px_rgba(58,5,12,0.05)] py-14 px-6 text-center">
            <div class="w-16 h-16 mx-auto rounded-full bg-[#F4E9E3] text-[#680B16] flex items-center justify-center text-2xl mb-4">
                <i class="fa-solid fa-store"></i>
            </div>
            <h3 class="text-base sm:text-lg font-extrabold text-[#231012]">
                Belum Ada Produk yang Diunggah Seller
            </h3>
            <p class="text-xs sm:text-sm text-[#6E5C57] mt-1.5 max-w-md mx-auto leading-relaxed">
                Produk perhiasan akan tampil otomatis di sini begitu mitra UMKM mendaftarkan produk beserta fotonya di Dashboard Reseller.
            </p>
            <div class="mt-6">
                <a href="{{ route('reseller.register') }}"
                    class="inline-flex items-center gap-2 bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold px-6 py-2.5 rounded-full shadow-md transition">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>Daftar &amp; Upload Produk UMKM</span>
                </a>
            </div>
        </div>
        @endif
    </section>


    {{-- =====================================================================
         5. PRODUK TERLARIS DINAMIS (OTOMATIS MUNCUL BERDASARKAN JUMLAH PESANAN)
         Logika e-commerce nyata: hanya muncul jika sudah ada produk dengan
         sold_count > 0. Jika belum ada yang memesan, section ini tidak tampil.
    ===================================================================== --}}
    @if($bestSellerProducts->isNotEmpty())
    <section id="terlaris">
        <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
            <div>
                <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">PALING BANYAK DIPESAN</div>
                <h2 class="text-xl md:text-2xl font-extrabold text-[#2A1517] mt-0.5">Produk Terlaris</h2>
            </div>
            <a href="{{ route('products.index', ['sort' => 'popular']) }}"
                class="inline-flex items-center gap-2 bg-white hover:bg-[#680B16] text-[#680B16] hover:text-white border border-[#680B16] px-5 py-2 rounded-full text-xs font-bold shadow-sm transition whitespace-nowrap">
                <span>Lihat Semua Terlaris</span>
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($bestSellerProducts as $rank => $bp)
            <a href="{{ route('product.detail', $bp->slug) }}"
                class="group bg-white rounded-[20px] p-3.5 border border-[#EFE5DC] shadow-[0_8px_24px_rgba(58,5,12,0.07)] hover:shadow-md transition flex flex-col">
                <div class="relative aspect-[4/5] rounded-[14px] overflow-hidden bg-[#FAF6F1]">
                    <img src="{{ asset('storage/' . $bp->image) }}"
                        alt="{{ $bp->name }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <!-- Badge peringkat & jumlah pesanan nyata -->
                    <span class="absolute top-2.5 left-2.5 bg-[#680B16] text-white text-[10px] font-bold px-3 py-1 rounded-full shadow-sm">
                        #{{ $rank + 1 }} Terlaris • {{ $bp->sold_count }} terjual
                    </span>
                </div>

                <div class="pt-3.5">
                    @if($bp->store)
                    <p class="text-[11px] font-semibold text-[#7A1320] truncate">{{ $bp->store->store_name }}</p>
                    @endif
                    <h3 class="font-bold text-sm text-[#2A1517] group-hover:text-[#640D14] line-clamp-1 mt-0.5 transition">
                        {{ $bp->name }}
                    </h3>
                    <div class="flex items-center justify-between mt-2">
                        <span class="font-extrabold text-sm text-[#640D14]">
                            Rp {{ number_format($bp->price, 0, ',', '.') }}
                        </span>
                        <span class="text-[11px] font-semibold text-[#5C4E4A]">
                            <span class="text-[#640D14]">★</span> {{ $bp->avgRating() }}
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif


    {{-- =====================================================================
         6. BANNER PROMO KHUSUS ATELIER (TANPA TOMBOL "BELANJA SEKARANG")
         Tombol dihapus karena tombol "Shop Now" sudah ada di Hero atas
    ===================================================================== --}}
    <section class="bg-gradient-to-r from-[#5A0913] to-[#740F1C] text-white rounded-[28px] p-8 sm:p-12 shadow-lg">
        <span class="inline-block bg-[#C9A24B] text-[#35050B] text-[11px] font-bold px-3.5 py-1 rounded-full">
            Penawaran Khusus Marketplace
        </span>
        <h2 class="text-2xl sm:text-4xl font-extrabold mt-4 max-w-xl leading-tight">
            Kemasan Hadiah Eksklusif<br>
            &amp; Potongan Rp 50.000
        </h2>
        <p class="text-xs sm:text-sm text-[#EBDAD0]/90 mt-3 max-w-lg leading-relaxed">
            Gunakan kode voucher <strong class="text-white font-extrabold">PEARLYSLOVE</strong> saat checkout untuk pembelian
            perhiasan UMKM terverifikasi minimal Rp 400.000. Termasuk kotak beludru &amp; kartu ucapan.
        </p>
    </section>


    {{-- =====================================================================
         7. CERITA PELANGGAN — 100% KOMENTAR REAL-TIME DARI CUSTOMER ASLI
         Tidak ada lagi testimoni palsu/hardcoded! Begitu ada customer mengirim
         ulasan pada pesanan mereka, komentarnya langsung tampil di sini.
    ===================================================================== --}}
    <section id="testimoni">
        <div class="mb-6">
            <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">ULASAN REAL-TIME PELANGGAN</div>
            <h2 class="text-xl md:text-2xl font-extrabold text-[#2A1517] mt-0.5">Dipercaya Pecinta Perhiasan</h2>
        </div>

        @if($latestReviews->isNotEmpty())
        <!-- Menampilkan ulasan nyata dari database ($latestReviews) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach($latestReviews as $rev)
            <div class="bg-white rounded-[20px] border border-[#EFE5DC] p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <!-- Bintang sesuai rating asli pembeli + tanggal ulasan -->
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[#7A121D] text-sm tracking-wider">{{ str_repeat('★', $rev->rating) }}</span>
                        <span class="text-[11px] text-[#8C7A75]">{{ $rev->created_at->diffForHumans() }}</span>
                    </div>
                    <!-- Isi komentar asli customer -->
                    <p class="text-xs sm:text-sm text-[#4A3B38] leading-relaxed">
                        "{{ $rev->comment }}"
                    </p>
                </div>

                <!-- Nama pembeli & nama produk yang diulas -->
                <div class="mt-5 pt-4 border-t border-[#F4EAE1]">
                    <div class="font-bold text-sm text-[#2A1517]">{{ $rev->user->name }}</div>
                    <div class="text-[11px] text-[#8C7A75] mt-0.5">{{ $rev->product->name }}</div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <!-- Tampilan jujur & rapi saat belum ada customer yang memberikan ulasan -->
        <div class="bg-white rounded-[20px] border border-[#EFE5DC] p-10 text-center shadow-sm">
            <div class="w-12 h-12 mx-auto rounded-full bg-[#F4E9E3] text-[#680B16] flex items-center justify-center text-lg mb-3">
                <i class="fa-regular fa-comment-dots"></i>
            </div>
            <p class="font-bold text-sm text-[#231012]">Belum ada ulasan dari pelanggan</p>
            <p class="text-xs text-[#8C7A75] mt-1">
                Komentar dan penilaian nyata dari pembeli akan muncul otomatis di sini setelah mereka menyelesaikan pesanan.
            </p>
        </div>
        @endif
    </section>

</div>
@endsection
