@extends('layouts.customer')
@section('content')
{{-- Hero Banner --}}
<section class="gold-gradient text-white py-12">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 items-center gap-8">
        <div>
            <span class="bg-amber-500/20 text-amber-300 border border-amber-400/30 px-3 py-1 rounded-full text-xs font-semibold">MARKETPLACE PERHIASAN UMKM #1</span>
            <h1 class="text-3xl md:text-4xl font-bold mt-4 leading-tight">Kemilau Perhiasan Asli Langsung dari Pengrajin UMKM Terverifikasi</h1>
            <p class="text-stone-300 mt-3 text-sm">Emas 18K–24K, Berlian, Mutiara Laut, dan Perak 925 lengkap dengan sertifikat keaslian & asuransi pengiriman.</p>
            <div class="mt-6 flex gap-3">
                <a href="#katalog" class="btn-gold text-white px-5 py-2.5 rounded-lg text-sm font-semibold">Jelajahi Koleksi</a>
                <a href="{{ route('customer.vouchers.info') }}" class="border border-amber-400 text-amber-300 px-5 py-2.5 rounded-lg text-sm font-semibold hover:bg-amber-400/10">Klaim Voucher</a>
            </div>
        </div>
        <div class="grid grid-cols-3 gap-3 text-center">
            <div class="bg-white/10 p-4 rounded-xl backdrop-blur"><i class="fa-solid fa-certificate text-amber-400 text-2xl mb-2"></i><div class="text-xs font-semibold">Sertifikat Resmi</div></div>
            <div class="bg-white/10 p-4 rounded-xl backdrop-blur"><i class="fa-solid fa-truck-fast text-amber-400 text-2xl mb-2"></i><div class="text-xs font-semibold">Asuransi Kirim</div></div>
            <div class="bg-white/10 p-4 rounded-xl backdrop-blur"><i class="fa-solid fa-store text-amber-400 text-2xl mb-2"></i><div class="text-xs font-semibold">UMKM Terverifikasi</div></div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 mt-8 space-y-10">
    {{-- Kategori --}}
    <div>
        <h2 class="text-lg font-bold mb-3">Kategori Perhiasan</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
            @foreach($categories as $cat)
                <a href="{{ route('home', ['category' => $cat->id]) }}#katalog"
                   class="bg-white p-4 rounded-xl border {{ request('category') == $cat->id ? 'border-amber-600 bg-amber-50' : 'border-stone-200' }} hover:border-amber-500 transition text-center">
                    <i class="fa-solid fa-gem text-amber-600 text-xl mb-2"></i>
                    <div class="font-semibold text-sm">{{ $cat->name }}</div>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Toko UMKM Terverifikasi --}}
    <div>
        <h2 class="text-lg font-bold mb-3">Toko UMKM Pilihan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($stores as $st)
                <a href="{{ route('store.profile', $st->id) }}" class="bg-white p-4 rounded-xl border border-stone-200 hover:shadow-md transition flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-lg shrink-0">
                        {{ strtoupper(substr($st->store_name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="font-bold text-sm truncate">{{ $st->store_name }}</div>
                        <div class="text-xs text-stone-500">{{ $st->city }} • ★ {{ $st->rating_avg }}</div>
                        <div class="text-xs text-amber-700">{{ $st->products_count }} Produk</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Katalog Produk --}}
    <div id="katalog">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h2 class="text-lg font-bold">Koleksi Perhiasan Terbaru</h2>
            <form method="GET" action="{{ route('home') }}#katalog" class="flex flex-wrap gap-2 text-sm">
                <input type="hidden" name="q" value="{{ request('q') }}">
                <input type="hidden" name="category" value="{{ request('category') }}">
                <select name="material" onchange="this.form.submit()" class="border rounded-lg px-3 py-1.5 bg-white">
                    <option value="">Semua Material</option>
                    <option value="Emas" @selected(request('material')=='Emas')>Emas</option>
                    <option value="Berlian" @selected(request('material')=='Berlian')>Berlian</option>
                    <option value="Mutiara" @selected(request('material')=='Mutiara')>Mutiara</option>
                    <option value="Perak" @selected(request('material')=='Perak')>Perak 925</option>
                </select>
                <select name="sort" onchange="this.form.submit()" class="border rounded-lg px-3 py-1.5 bg-white">
                    <option value="">Urutkan: Terbaru</option>
                    <option value="popular" @selected(request('sort')=='popular')>Terlaris</option>
                    <option value="price_asc" @selected(request('sort')=='price_asc')>Harga Terendah</option>
                    <option value="price_desc" @selected(request('sort')=='price_desc')>Harga Tertinggi</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @forelse($products as $p)
                <div class="bg-white rounded-xl border border-stone-200 overflow-hidden hover:shadow-md transition flex flex-col">
                    <div class="relative h-48 bg-stone-100 flex items-center justify-center overflow-hidden">
                        @if($p->image)
                            <img src="{{ asset('storage/'.$p->image) }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-center text-amber-600/40"><i class="fa-solid fa-ring text-5xl"></i></div>
                        @endif
                        <span class="absolute top-2 left-2 bg-stone-900/80 text-amber-300 text-[10px] px-2 py-0.5 rounded">{{ $p->purity_karat ?? $p->material }}</span>
                        @auth
                        <form action="{{ route('customer.wishlist.toggle', $p->id) }}" method="POST" class="absolute top-2 right-2">
                            @csrf
                            <button class="w-7 h-7 rounded-full bg-white/90 shadow flex items-center justify-center {{ in_array($p->id, $wishlistIds) ? 'text-red-500' : 'text-stone-400' }}">
                                <i class="fa-solid fa-heart text-xs"></i>
                            </button>
                        </form>
                        @endauth
                    </div>
                    <div class="p-3.5 flex-1 flex flex-col">
                        <div class="text-[11px] text-stone-500">{{ $p->store->store_name }} • {{ $p->weight_gram }}g</div>
                        <a href="{{ route('product.detail', $p->slug) }}" class="font-semibold text-sm mt-1 line-clamp-2 hover:text-amber-700">{{ $p->name }}</a>
                        <div class="text-amber-700 font-bold text-base mt-2">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                        <div class="text-[11px] text-stone-500 mt-auto pt-2 flex justify-between">
                            <span>★ {{ $p->avgRating() }}</span>
                            <span>Terjual {{ $p->sold_count }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-stone-500">Produk perhiasan tidak ditemukan.</div>
            @endforelse
        </div>
        <div class="mt-6">{{ $products->links() }}</div>
    </div>
</div>
@endsection