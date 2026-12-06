{{-- Memakai kerangka Navbar, Ticker Bar, & Footer dari resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Judul halaman pada tab browser --}}
@section('title', 'Koleksi Perhiasan Wanita — PEARLYS')

@section('content')

@php
/*
|--------------------------------------------------------------------------
| PEMETAAN NAMA KATEGORI (KHUSUS TAMPILAN FRONTEND)
|--------------------------------------------------------------------------
| Mengubah nama kategori dari database menjadi label desain:
| Necklace, Bracelet, Earrings, Rings — tanpa menyentuh database temanmu!
*/
$categoryLabel = function ($name) {
$lower = strtolower($name ?? '');
if (str_contains($lower, 'kalung') || str_contains($lower, 'necklace')) return 'Necklace';
if (str_contains($lower, 'gelang') || str_contains($lower, 'bracelet')) return 'Bracelet';
if (str_contains($lower, 'anting') || str_contains($lower, 'earring')) return 'Earrings';
if (str_contains($lower, 'cincin') || str_contains($lower, 'ring')) return 'Rings';
return null; // Kategori lain disembunyikan dari 4 pill utama
};

// Urutan pill kategori persis seperti gambar desain
$categoryOrder = [
'Necklace' => 1,
'Bracelet' => 2,
'Earrings' => 3,
'Rings' => 4,
];

// Menyaring dan mengurutkan kategori dari database untuk ditampilkan di tombol pill
$displayCategories = $categories
->map(function ($cat) use ($categoryLabel) {
$cat->display_name = $categoryLabel($cat->name);
return $cat;
})
->filter(fn ($cat) => !is_null($cat->display_name))
->sortBy(fn ($cat) => $categoryOrder[$cat->display_name] ?? 99);

/*
|--------------------------------------------------------------------------
| FILTER PRODUK REAL DARI SELLER
|--------------------------------------------------------------------------
| Hanya menampilkan produk yang benar-benar sudah diposting beserta fotonya
| oleh Seller/Reseller UMKM (kolom image tidak kosong).
| Jika customer memilih filter Warna (Silver / RoseGold / Gold), sistem juga
| mencocokkannya dengan nama, material, atau deskripsi produk secara otomatis.
*/
$uploadedProducts = $products->getCollection()->filter(function ($p) {
    if (empty($p->image)) {
        return false;
    }

    if (request()->filled('color')) {
        $needle = strtolower(str_replace(' ', '', request('color')));
        $haystack = strtolower(str_replace(' ', '', ($p->name ?? '') . ' ' . ($p->material ?? '') . ' ' . ($p->description ?? '')));
        return str_contains($haystack, $needle);
    }

    return true;
});

/*
|--------------------------------------------------------------------------
| DAFTAR OPSI DROPDOWN PILL (URUTAN, WARNA, MATERIAL)
|--------------------------------------------------------------------------
| Mengatur teks & nilai query untuk 3 tombol dropdown custom berbentuk kapsul
| putih bergaris marun sesuai desain.
*/
$sortOptions = [
    'newest'  => 'Produk Baru',
    'popular' => 'Bestseller',
];

$colorOptions = [
    'Silver'   => 'Silver',
    'RoseGold' => 'RoseGold',
    'Gold'     => 'Gold',
];

$materialOptions = [
    'Stainless Steel' => 'Stainless Steel',
    'Gold-Plated'     => 'Gold-Plated',
    'Titanium'        => 'Titanium',
];

// Helper membuat URL filter agar filter lain tetap terjaga saat salah satu opsi dipilih
$filterUrl = function (string $key, ?string $value) {
    $params = request()->except(['page', $key]);
    if (!is_null($value) && request($key) !== $value) {
        $params[$key] = $value;
    }
    return count($params) ? url()->current() . '?' . http_build_query($params) : url()->current();
};
@endphp

<!-- Wadah utama halaman (lebar sama persis dengan Navbar) -->
<div class="max-w-7xl mx-auto px-4 md:px-6 pt-5 pb-16">

    {{-- =====================================================================
         1. HEADER KATALOG (KIRI: LABEL & JUDUL, KANAN: JUMLAH PRODUK REAL)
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

        <!-- Menampilkan jumlah produk real yang sudah diposting seller -->
        <p class="text-xs text-[#6E5C57] font-medium">
            Menampilkan {{ $uploadedProducts->count() }} produk
        </p>
    </section>


    {{-- =====================================================================
         2. TOOLBAR FILTER & PENCARIAN
    ===================================================================== --}}
    <section class="mt-6 space-y-4">

        <!-- FORM PENCARIAN & 3 DROPDOWN CUSTOM PILL (URUTAN, WARNA, MATERIAL) -->
        <div x-data="{ openDropdown: null }" @click.outside="openDropdown = null"
            class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3.5">

            <!-- Kolom Pencarian kapsul putih -->
            <form method="GET" action="{{ url()->current() }}" class="relative flex items-center w-full lg:w-[420px]">
                @foreach(['category', 'sort', 'color', 'material'] as $keepKey)
                    @if(request($keepKey))
                    <input type="hidden" name="{{ $keepKey }}" value="{{ request($keepKey) }}">
                    @endif
                @endforeach

                <i class="fa-solid fa-magnifying-glass text-[#8C7A75] text-xs absolute left-4 pointer-events-none"></i>
                <input type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari kalung, gelang, anting, cincin..."
                    class="w-full h-10 bg-white border border-[#E5DBD1] focus:border-[#680B16] rounded-full pl-10 pr-4 text-xs text-[#231012] placeholder:text-[#9A8B86] shadow-[0_2px_8px_rgba(58,5,12,0.04)] focus:outline-none transition">
            </form>

            <!-- 3 Dropdown Pill di kanan: Urutan, Warna, Material (desain kapsul putih border marun) -->
            <div class="flex flex-wrap items-center gap-3">

                <!-- =========================================================
                     DROPDOWN 1: URUTAN (Produk Baru, Bestseller)
                ========================================================= -->
                <div class="relative">
                    <!-- Tombol pemicu dropdown Urutan -->
                    <button type="button"
                        @click="openDropdown = (openDropdown === 'sort' ? null : 'sort')"
                        class="h-10 min-w-[155px] bg-white border rounded-full px-4 text-xs font-semibold flex items-center justify-between gap-3 shadow-[0_3px_10px_rgba(58,5,12,0.08)] cursor-pointer transition {{ request('sort') ? 'border-[#680B16] text-[#680B16]' : 'border-[#E5DBD1] hover:border-[#680B16] text-[#231012]' }}">
                        <span>{{ $sortOptions[request('sort')] ?? 'Urutan' }}</span>
                        <i class="fa-solid fa-chevron-down text-[9px] text-[#7A6A65] transition-transform duration-200"
                            :class="openDropdown === 'sort' ? 'rotate-180 text-[#680B16]' : ''"></i>
                    </button>

                    <!-- Daftar pilihan pill melayang (putih, garis marun, bayangan halus) -->
                    <div x-show="openDropdown === 'sort'"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-1"
                        class="absolute left-0 top-full mt-2.5 z-30 flex flex-col gap-2.5 min-w-[165px]">
                        @foreach($sortOptions as $val => $label)
                        <a href="{{ $filterUrl('sort', $val) }}"
                            class="block w-full px-5 py-2.5 rounded-full text-xs font-semibold border border-[#680B16] shadow-[0_4px_10px_rgba(58,5,12,0.14)] transition {{ request('sort') === $val ? 'bg-[#680B16] text-white' : 'bg-white text-[#4A3B38] hover:bg-[#680B16] hover:text-white' }}">
                            {{ $label }}
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- =========================================================
                     DROPDOWN 2: WARNA (Silver, RoseGold, Gold)
                ========================================================= -->
                <div class="relative">
                    <!-- Tombol pemicu dropdown Warna -->
                    <button type="button"
                        @click="openDropdown = (openDropdown === 'color' ? null : 'color')"
                        class="h-10 min-w-[155px] bg-white border rounded-full px-4 text-xs font-semibold flex items-center justify-between gap-3 shadow-[0_3px_10px_rgba(58,5,12,0.08)] cursor-pointer transition {{ request('color') ? 'border-[#680B16] text-[#680B16]' : 'border-[#E5DBD1] hover:border-[#680B16] text-[#231012]' }}">
                        <span>{{ $colorOptions[request('color')] ?? 'Warna' }}</span>
                        <i class="fa-solid fa-chevron-down text-[9px] text-[#7A6A65] transition-transform duration-200"
                            :class="openDropdown === 'color' ? 'rotate-180 text-[#680B16]' : ''"></i>
                    </button>

                    <!-- Daftar pilihan pill melayang (putih, garis marun, bayangan halus) -->
                    <div x-show="openDropdown === 'color'"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-1"
                        class="absolute left-0 top-full mt-2.5 z-30 flex flex-col gap-2.5 min-w-[165px]">
                        @foreach($colorOptions as $val => $label)
                        <a href="{{ $filterUrl('color', $val) }}"
                            class="block w-full px-5 py-2.5 rounded-full text-xs font-semibold border border-[#680B16] shadow-[0_4px_10px_rgba(58,5,12,0.14)] transition {{ request('color') === $val ? 'bg-[#680B16] text-white' : 'bg-white text-[#4A3B38] hover:bg-[#680B16] hover:text-white' }}">
                            {{ $label }}
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- =========================================================
                     DROPDOWN 3: MATERIAL (Stainless Steel, Gold-Plated, Titanium)
                ========================================================= -->
                <div class="relative">
                    <!-- Tombol pemicu dropdown Material -->
                    <button type="button"
                        @click="openDropdown = (openDropdown === 'material' ? null : 'material')"
                        class="h-10 min-w-[155px] bg-white border rounded-full px-4 text-xs font-semibold flex items-center justify-between gap-3 shadow-[0_3px_10px_rgba(58,5,12,0.08)] cursor-pointer transition {{ request('material') ? 'border-[#680B16] text-[#680B16]' : 'border-[#E5DBD1] hover:border-[#680B16] text-[#231012]' }}">
                        <span>{{ $materialOptions[request('material')] ?? 'Material' }}</span>
                        <i class="fa-solid fa-chevron-down text-[9px] text-[#7A6A65] transition-transform duration-200"
                            :class="openDropdown === 'material' ? 'rotate-180 text-[#680B16]' : ''"></i>
                    </button>

                    <!-- Daftar pilihan pill melayang (putih, garis marun, bayangan halus) -->
                    <div x-show="openDropdown === 'material'"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-1"
                        class="absolute left-0 top-full mt-2.5 z-30 flex flex-col gap-2.5 min-w-[175px]">
                        @foreach($materialOptions as $val => $label)
                        <a href="{{ $filterUrl('material', $val) }}"
                            class="block w-full px-5 py-2.5 rounded-full text-xs font-semibold border border-[#680B16] shadow-[0_4px_10px_rgba(58,5,12,0.14)] transition {{ request('material') === $val ? 'bg-[#680B16] text-white' : 'bg-white text-[#4A3B38] hover:bg-[#680B16] hover:text-white' }}">
                            {{ $label }}
                        </a>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

        <!-- BARIS PILL KATEGORI (Semua, Necklace, Bracelet, Earrings, Rings) -->
        <div class="flex flex-wrap items-center gap-2.5 pt-0.5">
            <a href="{{ url()->current() }}"
                class="px-5 py-1.5 rounded-full text-xs font-semibold transition {{ !request('category') ? 'bg-[#680B16] text-white shadow-[0_3px_10px_rgba(104,11,22,0.22)]' : 'bg-white text-[#3A2628] border border-[#EAE0D6] shadow-[0_3px_10px_rgba(58,5,12,0.07)] hover:border-[#680B16]' }}">
                Semua
            </a>

            @foreach($displayCategories as $cat)
            <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->except('page'), ['category' => $cat->id])) }}"
                class="px-5 py-1.5 rounded-full text-xs font-semibold transition {{ request('category') == $cat->id ? 'bg-[#680B16] text-white shadow-[0_3px_10px_rgba(104,11,22,0.22)]' : 'bg-white text-[#3A2628] border border-[#EAE0D6] shadow-[0_3px_10px_rgba(58,5,12,0.07)] hover:border-[#680B16]' }}">
                {{ $cat->display_name }}
            </a>
            @endforeach

            @if(request()->hasAny(['q', 'category', 'material', 'sort', 'color']))
            <a href="{{ url()->current() }}"
                class="ml-auto text-xs font-semibold text-[#7A1320] hover:underline">
                × Reset Filter
            </a>
            @endif
        </div>
    </section>


    {{-- =====================================================================
         3. GRID 4 KOLOM KARTU PRODUK (100% DATA REAL DARI POSTINGAN SELLER)
         Card & foto produk hanya muncul jika Seller sudah posting produk
         beserta fotonya. Produk dummy tanpa foto disembunyikan otomatis.
    ===================================================================== --}}
    <section class="mt-7">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($uploadedProducts as $p)
            <!-- Kartu Produk Real Hasil Postingan Seller UMKM -->
            <div class="group bg-white rounded-[20px] p-4 border border-[#F0E7DF] shadow-[0_8px_24px_rgba(58,5,12,0.07)] hover:shadow-[0_12px_30px_rgba(58,5,12,0.12)] transition-all duration-300 flex flex-col">

                <!-- Kotak Foto Produk Asli dari Upload Seller (folder storage/) -->
                <div class="relative aspect-[1/1.18] rounded-[14px] overflow-hidden bg-[#F5ECE5] flex items-center justify-center">
                    <a href="{{ route('product.detail', $p->slug) }}" class="w-full h-full block">
                        <img src="{{ asset('storage/' . $p->image) }}"
                            alt="{{ $p->name }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </a>

                    <!-- Badge Status Real Berdasarkan Stok & Jumlah Pesanan (Bukan Palsu) -->
                    @if($p->stock < 1)
                        <span class="absolute top-3 left-3 bg-stone-700/90 text-white text-[10px] font-semibold px-3 py-1 rounded-full shadow-sm">
                        Stok Habis
                        </span>
                        @elseif(($p->sold_count ?? 0) >= 5)
                        <span class="absolute top-3 left-3 bg-[#680B16] text-white text-[10px] font-semibold px-3 py-1 rounded-full shadow-sm">
                            Best Seller
                        </span>
                        @else
                        <span class="absolute top-3 left-3 bg-[#C8A14B] text-[#2A1517] text-[10px] font-semibold px-3 py-1 rounded-full shadow-sm">
                            Produk UMKM
                        </span>
                        @endif

                        <!-- Tombol Wishlist Hati (khusus customer yang sudah login) -->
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

                <!-- Informasi Produk Real: Nama, Kategori, Toko Penjual, Harga, Rating, & Tombol Beli -->
                <div class="pt-4 flex-1 flex flex-col">
                    <!-- Nama Produk (klik menuju halaman detail produk) -->
                    <a href="{{ route('product.detail', $p->slug) }}"
                        class="font-bold text-[15px] text-[#231012] hover:text-[#680B16] leading-snug line-clamp-2 transition">
                        {{ $p->name }}
                    </a>

                    <!-- Label Kategori & Nama Toko Seller UMKM -->
                    <div class="flex items-center justify-between gap-2 text-[11px] text-[#8E7D78] mt-1">
                        <span>{{ $categoryLabel($p->category->name) ?? $p->category->name }}</span>
                        @if($p->store)
                        <a href="{{ route('store.profile', $p->store->id) }}"
                            class="inline-flex items-center gap-1 text-[#680B16] font-semibold hover:underline truncate max-w-[130px]"
                            title="{{ $p->store->store_name }}">
                            <i class="fa-solid fa-store text-[9px]"></i>
                            <span class="truncate">{{ $p->store->store_name }}</span>
                        </a>
                        @endif
                    </div>

                    <!-- Harga Produk, Rating Asli, & Jumlah Terjual -->
                    <div class="flex items-center justify-between mt-3">
                        <span class="font-extrabold text-sm text-[#680B16]">
                            Rp {{ number_format($p->price, 0, ',', '.') }}
                        </span>
                        <span class="text-xs font-semibold text-[#3A2628] flex items-center gap-1">
                            <span class="text-[#680B16]">★</span> {{ $p->avgRating() }}
                            <span class="text-[10px] font-normal text-[#8E7D78]">({{ $p->sold_count ?? 0 }} terjual)</span>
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
            <!-- Tampilan Kosong Otomatis Jika Belum Ada Produk Real yang Diposting Seller -->
            <div class="col-span-full text-center py-16 px-6 bg-white rounded-[20px] border border-[#F0E7DF] shadow-sm">
                <div class="w-14 h-14 mx-auto rounded-full bg-[#FAF6F1] border border-[#EAE0D6] flex items-center justify-center text-2xl text-[#C8A14B] mb-3">
                    <i class="fa-regular fa-gem"></i>
                </div>

                @if(request()->hasAny(['q', 'category', 'material', 'sort', 'color']))
                <!-- Pesan jika customer sedang memakai filter/pencarian tapi tidak ada hasil -->
                <p class="font-bold text-base text-[#231012]">Produk tidak ditemukan</p>
                <p class="text-xs text-[#8E7D78] mt-1 max-w-md mx-auto">
                    Belum ada produk perhiasan dari seller yang sesuai dengan pencarian atau filter yang kamu pilih.
                </p>
                <a href="{{ url()->current() }}"
                    class="mt-5 inline-flex items-center gap-2 bg-[#680B16] text-white text-xs font-semibold px-6 py-2.5 rounded-full hover:bg-[#4F0811] transition shadow-sm">
                    <span>Reset Filter</span>
                </a>
                @else
                <!-- Pesan standar e-commerce jika belum ada seller yang memposting produk -->
                <p class="font-bold text-base text-[#231012]">Belum Ada Produk yang Diposting Seller</p>
                <p class="text-xs text-[#8E7D78] mt-1.5 max-w-md mx-auto leading-relaxed">
                    Katalog perhiasan akan otomatis tampil di sini setelah Seller/UMKM memposting produk beserta fotonya.
                </p>
                <a href="{{ route('reseller.register') }}"
                    class="mt-5 inline-flex items-center gap-2 bg-[#680B16] text-white text-xs font-semibold px-6 py-2.5 rounded-full hover:bg-[#4F0811] transition shadow-sm">
                    <i class="fa-solid fa-store text-[11px]"></i>
                    <span>Daftar &amp; Upload Produk UMKM</span>
                </a>
                @endif
            </div>
            @endforelse
        </div>

        <!-- Pagination (hanya tampil jika ada produk real dari seller) -->
        @if($uploadedProducts->isNotEmpty())
        <div class="mt-10">
            {{ $products->withQueryString()->links() }}
        </div>
        @endif
    </section>

</div>
@endsection