{{-- Menghubungkan halaman Beranda ini dengan Navbar & Footer di resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

@section('content')

@php
    // Ambil seluruh pengaturan konten Beranda 100% dari database (inputan Super Admin)
    $cms = \App\Models\MarketplaceSetting::getAllMap();

    $hasHeroContent = !empty($cms['hero_badge'])
        || !empty($cms['hero_title'])
        || !empty($cms['hero_description'])
        || !empty($cms['hero_image']);

    $heroStats = collect([1, 2, 3])
        ->map(fn($i) => [
            'title' => trim((string) ($cms["hero_stat{$i}_title"] ?? '')),
            'sub'   => trim((string) ($cms["hero_stat{$i}_sub"] ?? '')),
        ])
        ->filter(fn($s) => $s['title'] !== '' || $s['sub'] !== '')
        ->values();

    $showPromoBanner = ($cms['promo_active'] ?? '0') === '1'
        && (!empty($cms['promo_title']) || !empty($cms['promo_description']));

    // Produk Terbaru 100% dari database (hasil upload Seller UMKM terverifikasi)
    $latestProducts = $products->getCollection();

    // Produk Terlaris Dinamis (berdasarkan jumlah terjual nyata di database)
    $bestSellerProducts = \App\Models\Product::with(['category', 'store'])
        ->where('is_active', true)
        ->whereHas('store', fn($q) => $q->where('status', 'approved'))
        ->where('sold_count', '>', 0)
        ->orderByDesc('sold_count')
        ->take(4)
        ->get();
@endphp

<div class="max-w-7xl mx-auto px-4 md:px-6 py-6 pb-16 space-y-12">

    {{-- =====================================================================
         1. HERO BANNER UTAMA BERANDA (100% DARI INPUTAN SUPER ADMIN)
    ===================================================================== --}}
    @if($hasHeroContent)
    <section class="rounded-[28px] overflow-hidden shadow-xl grid grid-cols-1 {{ !empty($cms['hero_image']) ? 'md:grid-cols-12' : '' }} bg-gradient-to-br from-[#4D0710] via-[#5E0B16] to-[#3B050C] text-white">

        <!-- SISI KIRI HERO: Badge, Judul, Deskripsi, Tombol Aksi, & 3 Jaminan -->
        <div class="{{ !empty($cms['hero_image']) ? 'md:col-span-7' : '' }} p-8 sm:p-10 md:p-14 flex flex-col justify-center">
            @if(!empty($cms['hero_badge']))
            <div>
                <span class="inline-block bg-[#C9A24B] text-[#3A050C] text-[11px] font-bold px-3.5 py-1 rounded-full tracking-wide">
                    {{ $cms['hero_badge'] }}
                </span>
            </div>
            @endif

            @if(!empty($cms['hero_title']))
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mt-5 leading-[1.12] tracking-tight whitespace-pre-line">{{ $cms['hero_title'] }}</h1>
            @endif

            @if(!empty($cms['hero_description']))
            <p class="text-xs sm:text-sm text-[#EBDAD0]/85 mt-4 max-w-md leading-relaxed whitespace-pre-line">{{ $cms['hero_description'] }}</p>
            @endif

            <!-- Tombol CTA -->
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

            @if($heroStats->isNotEmpty())
            <div class="mt-9 pt-6 border-t border-white/15 grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-md">
                @foreach($heroStats as $idx => $st)
                <div>
                    <div class="font-extrabold text-sm {{ $idx === 0 ? 'text-[#DFBC72]' : 'text-white' }}">{{ $st['title'] }}</div>
                    @if($st['sub'])
                    <div class="text-[11px] text-[#EBDAD0]/75 mt-0.5">{{ $st['sub'] }}</div>
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- SISI KANAN HERO: Foto Unggahan Super Admin -->
        @if(!empty($cms['hero_image']))
        <div class="md:col-span-5 relative min-h-[280px] md:min-h-full bg-[#3B0610]">
            <img src="{{ asset('storage/' . $cms['hero_image']) }}"
                alt="{{ $cms['hero_title'] ?? 'PEARLYS' }}"
                class="w-full h-full object-cover opacity-95">
            <div class="hidden md:block absolute inset-y-0 left-0 w-24 bg-gradient-to-r from-[#4E0812] to-transparent"></div>
        </div>
        @endif
    </section>
    @else
    <section class="rounded-[28px] bg-gradient-to-br from-[#4D0710] via-[#5E0B16] to-[#3B050C] text-white p-10 md:p-14 text-center shadow-xl">
        <div class="w-14 h-14 mx-auto rounded-full bg-white/10 text-[#C9A24B] flex items-center justify-center text-2xl mb-4">
            <i class="fa-solid fa-gem"></i>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold">Selamat Datang di PEARLYS</h1>
        <p class="text-xs sm:text-sm text-[#EBDAD0]/80 mt-2 max-w-md mx-auto">
            Banner utama Beranda belum diatur oleh Super Admin.
        </p>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-[#C9A24B] hover:bg-[#b8913d] text-[#35050B] px-6 py-2.5 rounded-full text-xs font-bold shadow-md transition">
                <span>Lihat Produk</span>
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
            </a>
            <a href="{{ route('reseller.register') }}" class="inline-flex items-center gap-2 border border-[#C9A24B]/60 hover:bg-white/10 text-white px-6 py-2.5 rounded-full text-xs font-semibold transition">
                <i class="fa-solid fa-store text-[11px] text-[#DFBC72]"></i>
                <span>Buka Toko UMKM</span>
            </a>
        </div>
    </section>
    @endif


    {{-- =====================================================================
         2. SEARCH BAR PILL (LANGSUNG KE HALAMAN /produk)
    ===================================================================== --}}
    <form action="{{ route('products.index') }}" method="GET"
        class="bg-white rounded-full border border-[#EAE0D5] shadow-sm p-1.5 pl-5 flex items-center gap-3 focus-within:border-[#640D14] transition">
        <i class="fa-solid fa-magnifying-glass text-[#8C7A75] text-sm"></i>
        <input type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="Cari produk perhiasan atau nama toko..."
            class="flex-1 text-sm bg-transparent focus:outline-none text-[#2A1517] placeholder:text-[#9A8B86]">
        <button type="submit"
            class="bg-[#640D14] hover:bg-[#4A0810] text-white px-6 py-2 rounded-full text-xs font-semibold transition cursor-pointer">
            Cari
        </button>
    </form>


    {{-- =====================================================================
         3. KATEGORI PILIHAN (100% DARI KATEGORI YANG DIINPUT SUPER ADMIN)
    ===================================================================== --}}
    <section id="kategori">
        <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
            <div>
                <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">KURASI KATEGORI</div>
                <h2 class="text-xl md:text-2xl font-extrabold text-[#2A1517] mt-0.5">Kategori Pilihan</h2>
            </div>

            <a href="{{ route('products.index') }}"
                class="inline-flex items-center gap-2 bg-white hover:bg-[#680B16] text-[#680B16] hover:text-white border border-[#680B16] px-5 py-2 rounded-full text-xs font-bold shadow-sm transition whitespace-nowrap">
                <span>Lihat Semua Produk</span>
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
            </a>
        </div>

        @if($categories->isNotEmpty())
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($categories as $cat)
            <a href="{{ route('products.index', ['category' => $cat->id]) }}"
                class="group bg-white rounded-[20px] overflow-hidden border border-[#EFE5DC] shadow-[0_8px_24px_rgba(58,5,12,0.06)] hover:shadow-md transition">
                <div class="aspect-[4/3] overflow-hidden bg-gradient-to-br from-[#520914] to-[#741220] flex items-center justify-center">
                    @if($cat->image)
                        <img src="{{ asset('storage/' . $cat->image) }}"
                            alt="{{ $cat->name }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                        <i class="fa-solid fa-gem text-4xl text-[#C9A24B]/70 group-hover:scale-110 transition"></i>
                    @endif
                </div>

                <div class="p-4 flex items-center justify-between gap-2">
                    <div class="font-bold text-sm text-[#2A1517] truncate">{{ $cat->name }}</div>
                    <span class="text-[#640D14] group-hover:translate-x-1 transition shrink-0">
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </span>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div class="bg-white rounded-[24px] border border-[#EFE5DC] py-10 px-6 text-center shadow-sm">
            <div class="w-12 h-12 mx-auto rounded-full bg-[#F4E9E3] text-[#680B16] flex items-center justify-center text-lg mb-3">
                <i class="fa-solid fa-shapes"></i>
            </div>
            <p class="font-bold text-sm text-[#231012]">Belum Ada Kategori Produk</p>
            <p class="text-xs text-[#8C7A75] mt-1">Kategori akan tampil otomatis di sini setelah ditambahkan oleh Super Admin.</p>
        </div>
        @endif
    </section>


    {{-- =====================================================================
         4. PRODUK TERBARU DARI SELLER UMKM (100% DATABASE)
    ===================================================================== --}}
    <section id="katalog">
        <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
            <div>
                <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">ETALASE SELLER UMKM</div>
                <h2 class="text-xl md:text-2xl font-extrabold text-[#2A1517] mt-0.5">Produk Terbaru</h2>
            </div>

            <a href="{{ route('products.index') }}"
                class="inline-flex items-center gap-2 bg-white hover:bg-[#680B16] text-[#680B16] hover:text-white border border-[#680B16] px-5 py-2 rounded-full text-xs font-bold shadow-sm transition whitespace-nowrap">
                <span>Jelajahi Katalog</span>
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
            </a>
        </div>

        @if($latestProducts->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($latestProducts as $p)
            <div class="group bg-white rounded-[20px] p-3.5 border border-[#EFE5DC] shadow-[0_8px_24px_rgba(58,5,12,0.07)] hover:shadow-[0_12px_30px_rgba(58,5,12,0.12)] transition-all duration-300 flex flex-col">

                <div class="relative aspect-[4/5] rounded-[14px] overflow-hidden bg-[#FAF6F1] flex items-center justify-center">
                    <a href="{{ route('product.detail', $p->slug) }}" class="block w-full h-full flex items-center justify-center">
                        @if($p->image)
                            <img src="{{ asset('storage/' . $p->image) }}"
                                alt="{{ $p->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <i class="fa-solid fa-gem text-4xl text-[#C9A24B]/50"></i>
                        @endif
                    </a>

                    <span class="absolute top-2.5 left-2.5 bg-[#C9A24B] text-[#35050B] text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-sm">
                        {{ $p->stock > 0 ? 'Produk Baru' : 'Stok Habis' }}
                    </span>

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

                <div class="pt-3.5 flex-1 flex flex-col">
                    @if($p->store)
                    <a href="{{ route('store.profile', $p->store->id) }}"
                        class="text-[11px] font-semibold text-[#7A1320] hover:underline flex items-center gap-1 truncate mb-1">
                        <i class="fa-solid fa-circle-check text-[10px] text-[#C9A24B]"></i>
                        <span>{{ $p->store->store_name }}</span>
                    </a>
                    @endif

                    <a href="{{ route('product.detail', $p->slug) }}"
                        class="font-bold text-sm text-[#2A1517] hover:text-[#640D14] line-clamp-2 leading-snug transition">
                        {{ $p->name }}
                    </a>

                    <div class="text-[11px] text-[#8C7A75] mt-1 truncate">
                        {{ $p->category->name ?? '-' }} • {{ $p->material }}
                    </div>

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
        <div class="bg-white rounded-[24px] border border-[#EFE5DC] shadow-[0_8px_24px_rgba(58,5,12,0.05)] py-14 px-6 text-center">
            <div class="w-16 h-16 mx-auto rounded-full bg-[#F4E9E3] text-[#680B16] flex items-center justify-center text-2xl mb-4">
                <i class="fa-solid fa-store"></i>
            </div>
            <h3 class="text-base sm:text-lg font-extrabold text-[#231012]">
                Belum Ada Produk yang Diunggah Seller
            </h3>
            <p class="text-xs sm:text-sm text-[#6E5C57] mt-1.5 max-w-md mx-auto leading-relaxed">
                Produk perhiasan akan tampil otomatis di sini begitu mitra UMKM mendaftarkan produk di Dashboard Reseller.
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
         5. PRODUK TERLARIS DINAMIS (100% DATABASE)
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
                <div class="relative aspect-[4/5] rounded-[14px] overflow-hidden bg-[#FAF6F1] flex items-center justify-center">
                    @if($bp->image)
                        <img src="{{ asset('storage/' . $bp->image) }}"
                            alt="{{ $bp->name }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                        <i class="fa-solid fa-gem text-4xl text-[#C9A24B]/50"></i>
                    @endif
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
         6. BANNER PROMO KHUSUS (100% DARI INPUTAN SUPER ADMIN)
    ===================================================================== --}}
    @if($showPromoBanner)
    <section class="bg-gradient-to-r from-[#5A0913] to-[#740F1C] text-white rounded-[28px] p-8 sm:p-12 shadow-lg">
        @if(!empty($cms['promo_badge']))
        <span class="inline-block bg-[#C9A24B] text-[#35050B] text-[11px] font-bold px-3.5 py-1 rounded-full">
            {{ $cms['promo_badge'] }}
        </span>
        @endif

        @if(!empty($cms['promo_title']))
        <h2 class="text-2xl sm:text-4xl font-extrabold mt-4 max-w-xl leading-tight whitespace-pre-line">{{ $cms['promo_title'] }}</h2>
        @endif

        @if(!empty($cms['promo_description']))
        <p class="text-xs sm:text-sm text-[#EBDAD0]/90 mt-3 max-w-lg leading-relaxed whitespace-pre-line">{{ $cms['promo_description'] }}</p>
        @endif

        @if(!empty($cms['promo_voucher_code']))
        <div class="mt-5">
            <span class="inline-flex items-center gap-2 bg-white/15 border border-[#C9A24B]/60 px-4 py-1.5 rounded-full text-xs font-extrabold tracking-wider text-[#F3D89A]">
                <i class="fa-solid fa-ticket text-[#C9A24B]"></i>
                <span>Kode Voucher: {{ strtoupper($cms['promo_voucher_code']) }}</span>
            </span>
        </div>
        @endif
    </section>
    @endif


    {{-- =====================================================================
         7. ULASAN REAL-TIME PELANGGAN (100% DATABASE)
    ===================================================================== --}}
    <section id="testimoni">
        <div class="mb-6">
            <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">ULASAN REAL-TIME PELANGGAN</div>
            <h2 class="text-xl md:text-2xl font-extrabold text-[#2A1517] mt-0.5">Dipercaya Pecinta Perhiasan</h2>
        </div>

        @if($latestReviews->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach($latestReviews as $rev)
            <div class="bg-white rounded-[20px] border border-[#EFE5DC] p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[#7A121D] text-sm tracking-wider">{{ str_repeat('★', $rev->rating) }}</span>
                        <span class="text-[11px] text-[#8C7A75]">{{ $rev->created_at->diffForHumans() }}</span>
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
        </div>
        @else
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
