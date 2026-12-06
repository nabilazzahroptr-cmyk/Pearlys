{{-- Menggunakan kerangka Sidebar & Header Seller dari resources/views/layouts/reseller.blade.php --}}
@extends('layouts.reseller')

{{-- Judul & subjudul header halaman (persis sesuai desain Figma) --}}
@section('page_title', 'Etalase Toko Saya')
@section('page_subtitle', 'Tampilan katalog produk yang dijual oleh toko Anda di marketplace PEARLYS')

@section('content')

@php
/*
|--------------------------------------------------------------------------
| 1. FILTER PRODUK REAL (MENGHAPUS / MENYEMBUNYIKAN SEMUA DATA DUMMY)
|--------------------------------------------------------------------------
| Hanya menampilkan produk yang benar-benar sudah diunggah fotonya oleh
| Seller (!empty($p->image)). Data dummy bawaan tanpa foto otomatis disembunyikan.
*/
$realProducts = collect($products ?? [])->filter(fn ($p) => !empty($p->image))->values();

// Hitung ulang statistik real khusus produk yang sudah di-upload seller
$realActiveCount = $realProducts->where('is_active', true)->count();
$realTotalSold = $realProducts->sum('sold_count');
$allRealReviews = $realProducts->flatMap(fn ($p) => $p->reviews ?? collect());
$realAvgRating = $allRealReviews->isNotEmpty()
? round($allRealReviews->avg('rating'), 1)
: 0.0;

/*
|--------------------------------------------------------------------------
| 2. PEMETAAN LABEL KATEGORI SINGKAT SESUAI DESAIN (Necklace, Rings, dll)
|--------------------------------------------------------------------------
*/
$categoryDisplayName = function (?string $name) {
$lower = strtolower($name ?? '');
if (str_contains($lower, 'kalung') || str_contains($lower, 'necklace')) return 'Necklace';
if (str_contains($lower, 'cincin') || str_contains($lower, 'ring')) return 'Rings';
if (str_contains($lower, 'anting') || str_contains($lower, 'earring')) return 'Earrings';
if (str_contains($lower, 'gelang') || str_contains($lower, 'bracelet')) return 'Bracelet';
return $name ?: 'Perhiasan';
};

/*
|--------------------------------------------------------------------------
| 3. PAYLOAD JSON PRODUK & ULASAN REAL UNTUK POP-UP MODAL ULASAN
|--------------------------------------------------------------------------
*/
$productsPayload = $realProducts->map(fn ($p) => [
'id' => $p->id,
'name' => $p->name,
'category' => $categoryDisplayName($p->category->name ?? null),
'price' => 'Rp ' . number_format($p->price, 0, ',', '.'),
'stock' => $p->stock,
'sold' => $p->sold_count,
'rating' => $p->avgRating(),
'image' => asset('storage/' . $p->image),
'reviews' => ($p->reviews ?? collect())->map(fn ($r) => [
'id' => $r->id,
'customer' => $r->user->name ?? 'Pembeli',
'rating' => $r->rating,
'comment' => $r->comment,
'media_url' => $r->media_path ? asset('storage/' . $r->media_path) : null,
'media_type' => $r->media_type,
'date' => $r->created_at ? $r->created_at->format('d M Y') : '',
'seller_reply' => $r->seller_reply,
'reply_url' => route('reseller.reviews.reply', $r->id),
])->values(),
])->keyBy('id');
@endphp

<!-- Data JSON produk real untuk modal ulasan (aman dari auto-formatter editor) -->
<script id="store-products-json" type="application/json">
    @json($productsPayload)
</script>

<div x-data="storeShowcaseModal()" class="space-y-5">

    {{-- =====================================================================
         1. KARTU RINGKASAN PROFIL TOKO (KARTU PUTIH MELAYANG ATAS)
         Menampilkan logo toko, nama toko + lencana UMKM Terverifikasi,
         deskripsi singkat, kota, rating & terjual real, serta Kategori Utama.
    ===================================================================== --}}
    <section class="bg-white rounded-[22px] border border-[#EFE5DC] p-6 sm:p-7 shadow-[0_12px_32px_rgba(58,5,12,0.07)] flex flex-wrap items-center justify-between gap-5">

        <!-- Kiri: Kotak Logo Toko + Detail Profil -->
        <div class="flex items-center gap-5 min-w-0">
            <!-- Kotak Logo Toko -->
            <div class="w-20 h-20 rounded-[18px] bg-[#FAF6F1] border border-[#E5D7CE] flex items-center justify-center font-extrabold text-2xl text-[#680B16] overflow-hidden shrink-0">
                @if(!empty($store->logo))
                <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->store_name }}" class="w-full h-full object-cover">
                @elseif(!empty($store->store_photo))
                <img src="{{ asset('storage/' . $store->store_photo) }}" alt="{{ $store->store_name }}" class="w-full h-full object-cover">
                @else
                <span>{{ strtoupper(substr($store->store_name, 0, 1)) }}</span>
                @endif
            </div>

            <!-- Info Nama Toko, Deskripsi, & Statistik Real -->
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-lg sm:text-xl font-extrabold text-[#231012] tracking-tight">
                        {{ $store->store_name }}
                    </h2>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#216E4E] text-white text-[10px] font-bold tracking-wide">
                        <i class="fa-solid fa-circle-check text-[10px]"></i>
                        <span>UMKM Terverifikasi</span>
                    </span>
                </div>

                @if($store->description)
                <p class="text-xs text-[#6E5C57] mt-1.5 max-w-xl leading-relaxed">
                    {{ $store->description }}
                </p>
                @endif

                <div class="flex flex-wrap items-center gap-x-5 gap-y-1.5 text-xs text-[#5C4A3E] mt-2.5 font-medium">
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-location-dot text-[#680B16] text-[11px]"></i>
                        <span>{{ $store->city }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-star text-[#C9A24B] text-[11px]"></i>
                        <span>{{ number_format($realAvgRating, 1) }} ({{ $realTotalSold }} Terjual)</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-box-archive text-[#680B16] text-[11px]"></i>
                        <span>{{ $realActiveCount }} Produk Aktif</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Kanan: Kotak Blush Kategori Utama -->
        <div class="bg-[#F4EAE4] border border-[#EBDCD4] rounded-[18px] px-5 py-3.5 text-right shrink-0">
            <div class="text-[11px] text-[#7A6A65] font-medium">Kategori Utama</div>
            <div class="font-extrabold text-xs sm:text-sm text-[#680B16] mt-0.5">
                {{ $store->category_name }}
            </div>
        </div>

    </section>


    {{-- =====================================================================
         2. BAR FILTER KATEGORI PILL & KOLOM PENCARIAN ETALASE
    ===================================================================== --}}
    <section class="bg-white rounded-[20px] border border-[#EFE5DC] px-5 py-3.5 shadow-[0_10px_28px_rgba(58,5,12,0.06)] flex flex-wrap items-center justify-between gap-3">

        <!-- Kiri: Tombol Pill Filter Kategori -->
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <a href="{{ route('reseller.store', ['category' => 'all', 'q' => $q]) }}"
                class="px-4 py-2 rounded-full transition {{ $catId === 'all' ? 'bg-[#680B16] text-white font-bold shadow-sm' : 'bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#5C4A3E] font-semibold' }}">
                Semua ({{ $realProducts->count() }})
            </a>
            @foreach($categories as $c)
            <a href="{{ route('reseller.store', ['category' => $c->id, 'q' => $q]) }}"
                class="px-4 py-2 rounded-full transition {{ (string) $catId === (string) $c->id ? 'bg-[#680B16] text-white font-bold shadow-sm' : 'bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#5C4A3E] font-semibold' }}">
                {{ $categoryDisplayName($c->name) }}
            </a>
            @endforeach
        </div>

        <!-- Kanan: Input Pencarian Produk di Etalase -->
        <form method="GET" action="{{ route('reseller.store') }}" class="relative w-full sm:w-64">
            <input type="hidden" name="category" value="{{ $catId }}">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-[#8E7D78] text-xs"></i>
            <input type="text"
                name="q"
                value="{{ $q }}"
                placeholder="Cari produk di etalase..."
                class="w-full bg-[#FAF6F1] border border-[#E6DACF] focus:border-[#680B16] rounded-full pl-9 pr-4 py-2 text-xs text-[#231012] placeholder:text-[#9A8B86] focus:outline-none transition">
        </form>

    </section>


    {{-- =====================================================================
         3. GRID 3 KOLOM KARTU PRODUK REAL (TANPA DATA DUMMY)
         Klik kartu produk untuk melihat & membalas ulasan pembeli real.
    ===================================================================== --}}
    @if($realProducts->isNotEmpty())
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($realProducts as $p)
        @php
        $catLabel = $categoryDisplayName($p->category->name ?? null);
        $statusLabel = $p->stock <= 0 ? 'Habis' : ($p->is_active ? 'Aktif' : 'Nonaktif');
            $statusClass = $p->stock <= 0
                ? 'bg-[#EFE4D3] text-[#7A5912]'
                : ($p->is_active ? 'bg-[#216E4E] text-white' : 'bg-[#F5EBD6] text-[#8A6213]');
                @endphp

                <article @click="openProduct({{ $p->id }})"
                    class="bg-white rounded-[22px] border border-[#EFE5DC] shadow-[0_12px_28px_rgba(58,5,12,0.07)] hover:shadow-[0_16px_34px_rgba(58,5,12,0.12)] overflow-hidden transition-all duration-300 flex flex-col cursor-pointer group">

                    <!-- Area Foto Produk Asli Upload Seller + Badge Kategori & Status -->
                    <div class="relative h-52 bg-[#F4EBE5] overflow-hidden">
                        <img src="{{ asset('storage/' . $p->image) }}"
                            alt="{{ $p->name }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                        <!-- Badge Kategori Kiri Atas -->
                        <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-white/95 text-[#680B16] text-[10px] font-bold shadow-sm">
                            {{ $catLabel }}
                        </span>

                        <!-- Badge Status Kanan Atas (Aktif / Habis / Nonaktif) -->
                        <span class="absolute top-3.5 right-3.5 px-3 py-1 rounded-full text-[10px] font-bold shadow-sm {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <!-- Detail Produk -->
                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="font-extrabold text-[15px] text-[#231012] group-hover:text-[#680B16] leading-snug transition">
                            {{ $p->name }}
                        </h3>
                        <p class="text-xs text-[#7A6A65] mt-1.5 line-clamp-2 leading-relaxed flex-1">
                            {{ $p->description }}
                        </p>

                        <!-- Footer Kartu: Harga, Stok, Terjual, & Rating -->
                        <div class="mt-4 pt-3.5 border-t border-[#F3EAE2] flex items-end justify-between gap-2">
                            <div>
                                <div class="font-extrabold text-base text-[#680B16]">
                                    Rp {{ number_format($p->price, 0, ',', '.') }}
                                </div>
                                <div class="text-[11px] mt-0.5 {{ $p->stock <= 0 ? 'text-[#B91C1C] font-bold' : 'text-[#8E7D78]' }}">
                                    Stok: {{ $p->stock }} pcs • {{ $p->sold_count }} terjual
                                </div>
                            </div>

                            <div class="text-right shrink-0">
                                <div class="text-xs font-extrabold text-[#231012] inline-flex items-center gap-1">
                                    <i class="fa-solid fa-star text-[#C9A24B] text-[11px]"></i>
                                    <span>{{ $p->avgRating() }}</span>
                                </div>
                                <div class="text-[10px] text-[#680B16] font-semibold mt-0.5">
                                    {{ $p->reviews->count() }} ulasan →
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
                @endforeach
    </section>
    @else
    <!-- Tampilan Kosong Bersih Jika Seller Belum Mengunggah Foto Produk -->
    <section class="bg-white rounded-[22px] border border-[#EFE5DC] shadow-[0_10px_28px_rgba(58,5,12,0.06)] py-14 px-6 text-center">
        <div class="w-16 h-16 mx-auto rounded-full bg-[#F4EAE4] text-[#680B16] flex items-center justify-center text-2xl mb-4">
            <i class="fa-solid fa-store"></i>
        </div>
        <h3 class="text-base sm:text-lg font-extrabold text-[#231012]">
            Belum Ada Produk di Etalase Toko Anda
        </h3>
        <p class="text-xs sm:text-sm text-[#7A6A65] mt-1.5 max-w-md mx-auto leading-relaxed">
            Produk yang Anda unggah lengkap dengan fotonya di menu Kelola Produk akan tampil otomatis di etalase ini.
        </p>
        <div class="mt-6">
            <a href="{{ route('reseller.products') }}"
                class="inline-flex items-center gap-2 bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold px-6 py-2.5 rounded-full shadow-md transition">
                <i class="fa-solid fa-plus text-[11px]"></i>
                <span>Tambah Produk di Kelola Produk</span>
            </a>
        </div>
    </section>
    @endif


    {{-- =====================================================================
         4. POP-UP MODAL ULASAN PEMBELI (SAAT KARTU PRODUK DIKLIK)
    ===================================================================== --}}
    <div x-show="selected"
        x-cloak
        x-transition.opacity.duration.200ms
        @keydown.escape.window="selected = null"
        @click.self="selected = null"
        class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">

        <div class="bg-white w-full max-w-2xl rounded-[24px] shadow-2xl border border-[#EFE5DC] overflow-hidden max-h-[88vh] flex flex-col">
            <template x-if="selected">
                <div class="flex flex-col max-h-[88vh]">
                    <!-- Header Modal Marun -->
                    <div class="bg-[#680B16] text-white px-6 py-5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="w-12 h-12 rounded-xl bg-white/15 overflow-hidden flex items-center justify-center shrink-0">
                                <img :src="selected.image" :alt="selected.name" class="w-full h-full object-cover">
                            </div>
                            <div class="min-w-0">
                                <div class="text-[10px] text-[#F3D19C] font-bold uppercase tracking-wider" x-text="selected.category"></div>
                                <h3 class="font-extrabold text-base truncate" x-text="selected.name"></h3>
                                <div class="text-xs text-rose-100/85 mt-0.5"
                                    x-text="selected.price + ' • ★ ' + selected.rating + ' • ' + selected.reviews.length + ' Ulasan'"></div>
                            </div>
                        </div>
                        <button type="button" @click="selected = null"
                            class="w-8 h-8 rounded-full hover:bg-white/15 text-rose-200 hover:text-white flex items-center justify-center transition cursor-pointer">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <!-- Daftar Ulasan Real Pembeli -->
                    <div class="p-6 overflow-y-auto space-y-3.5 text-xs flex-1">
                        <template x-if="selected.reviews.length === 0">
                            <div class="text-center py-10 text-[#8E7D78]">
                                Belum ada ulasan dari pembeli untuk produk ini.
                            </div>
                        </template>

                        <template x-for="r in selected.reviews" :key="r.id">
                            <div class="bg-[#FAF5F0] border border-[#EAE0D5] rounded-[16px] p-4 space-y-2.5">
                                <div class="flex justify-between items-center gap-2">
                                    <div class="font-extrabold text-[#231012]" x-text="r.customer"></div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-[#C9A24B]" x-text="'★'.repeat(r.rating)"></span>
                                        <span class="text-[10px] text-[#8E7D78]" x-text="r.date"></span>
                                    </div>
                                </div>
                                <p class="text-[#4A3B38] leading-relaxed" x-text="r.comment"></p>

                                <template x-if="r.media_url">
                                    <div>
                                        <a :href="r.media_url" target="_blank">
                                            <img :src="r.media_url" alt="Foto ulasan pembeli" class="h-24 rounded-xl border border-[#EAE0D5]">
                                        </a>
                                    </div>
                                </template>

                                <template x-if="r.seller_reply">
                                    <div class="bg-white border-l-4 border-[#680B16] rounded-xl p-3 text-[11px]">
                                        <strong class="text-[#680B16]">Balasan Toko:</strong>
                                        <span x-text="r.seller_reply"></span>
                                    </div>
                                </template>

                                <template x-if="!r.seller_reply">
                                    <form :action="r.reply_url" method="POST" class="flex gap-2 pt-1">
                                        @csrf
                                        <input type="text" name="seller_reply" required placeholder="Balas ulasan pembeli..."
                                            class="flex-1 bg-white border border-[#EAE0D5] focus:border-[#680B16] rounded-full px-3.5 py-1.5 focus:outline-none">
                                        <button type="submit"
                                            class="px-4 py-1.5 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white font-bold cursor-pointer transition">
                                            Balas
                                        </button>
                                    </form>
                                </template>
                            </div>
                        </template>
                    </div>

                    <!-- Footer Modal -->
                    <div class="px-6 py-4 border-t border-[#F2E9E1] flex justify-between items-center text-xs bg-white">
                        <a href="{{ route('reseller.reviews') }}" class="text-[#680B16] font-bold hover:underline">
                            Buka Halaman Respon Komentar →
                        </a>
                        <button type="button" @click="selected = null"
                            class="px-5 py-2 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white font-bold cursor-pointer transition">
                            Tutup
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

</div>

<!-- Script Alpine.js untuk membuka detail ulasan produk dari data JSON real -->
<script>
    function storeShowcaseModal() {
        const el = document.getElementById('store-products-json');
        let parsed = {};
        try {
            parsed = el ? JSON.parse(el.textContent || '{}') : {};
        } catch (e) {
            parsed = {};
        }

        return {
            products: parsed,
            selected: null,
            openProduct(id) {
                this.selected = this.products[id] || null;
            }
        };
    }
</script>
@endsection