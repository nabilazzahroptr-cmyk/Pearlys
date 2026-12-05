@extends('layouts.reseller')
@section('page_title', 'Etalase Toko Saya')
@section('page_subtitle', 'Klik salah satu produk untuk melihat ulasan & rating yang diberikan customer')

@section('content')
@php
    $productsPayload = $products->map(fn($p) => [
        'id'       => $p->id,
        'name'     => $p->name,
        'category' => $p->category->name,
        'price'    => 'Rp ' . number_format($p->price, 0, ',', '.'),
        'stock'    => $p->stock,
        'sold'     => $p->sold_count,
        'rating'   => $p->avgRating(),
        'image'    => $p->image ? asset('storage/'.$p->image) : null,
        'reviews'  => $p->reviews->map(fn($r) => [
            'id'           => $r->id,
            'customer'     => $r->user->name,
            'rating'       => $r->rating,
            'comment'      => $r->comment,
            'media_url'    => $r->media_path ? asset('storage/'.$r->media_path) : null,
            'media_type'   => $r->media_type,
            'date'         => $r->created_at->format('d M Y'),
            'seller_reply' => $r->seller_reply,
            'reply_url'    => route('reseller.reviews.reply', $r->id),
        ])->values(),
    ])->keyBy('id');
@endphp

<div x-data="{ products: {{ Js::from($productsPayload) }}, selected: null }" class="space-y-5">
    {{-- Profil Ringkas Toko --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-20 h-20 rounded-2xl bg-[#FAF6F1] border border-[#EAE0D5] flex items-center justify-center font-extrabold text-2xl text-[#640D19] overflow-hidden shrink-0">
                @if($store->logo)<img src="{{ asset('storage/'.$store->logo) }}" class="w-full h-full object-cover">@else{{ strtoupper(substr($store->store_name, 0, 1)) }}@endif
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-xl font-extrabold text-[#2B0A0F]">{{ $store->store_name }}</h2>
                    <span class="px-3 py-0.5 rounded-full bg-[#2E7D57] text-white text-[11px] font-bold"><i class="fa-solid fa-circle-check mr-1"></i>UMKM Terverifikasi</span>
                </div>
                <p class="text-xs text-stone-500 mt-1 max-w-xl">{{ $store->description }}</p>
                <div class="flex flex-wrap gap-4 text-xs text-stone-600 mt-2.5 font-medium">
                    <span><i class="fa-solid fa-location-dot text-[#640D19] mr-1"></i>{{ $store->city }}</span>
                    <span><i class="fa-solid fa-star text-[#C9A24B] mr-1"></i>{{ number_format($store->rating_avg, 1) }} ({{ $totalSold }} Terjual)</span>
                    <span><i class="fa-solid fa-box text-[#640D19] mr-1"></i>{{ $activeProducts }} Produk Aktif</span>
                </div>
            </div>
        </div>
        <div class="bg-[#F7F1EB] border border-[#EFE5DC] rounded-2xl px-5 py-3 text-right">
            <div class="text-[11px] text-stone-400">Kategori Utama</div>
            <div class="font-extrabold text-sm text-[#640D19] mt-0.5">{{ $store->category_name }}</div>
        </div>
    </div>

    {{-- Filter Kategori + Search --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-3.5 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2 text-xs">
            <a href="{{ route('reseller.store', ['category' => 'all', 'q' => $q]) }}"
               class="px-4 py-2 rounded-full font-semibold {{ $catId === 'all' ? 'bg-[#640D19] text-white' : 'bg-[#F7F1EB] text-stone-600' }}">Semua ({{ $products->count() }})</a>
            @foreach($categories as $c)
                <a href="{{ route('reseller.store', ['category' => $c->id, 'q' => $q]) }}"
                   class="px-4 py-2 rounded-full font-semibold {{ (string)$catId === (string)$c->id ? 'bg-[#640D19] text-white' : 'bg-[#F7F1EB] text-stone-600' }}">{{ $c->name }}</a>
            @endforeach
        </div>
        <form method="GET" action="{{ route('reseller.store') }}" class="relative w-full sm:w-64">
            <input type="hidden" name="category" value="{{ $catId }}">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 text-xs"></i>
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari produk di etalase..."
                   class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-full pl-9 pr-4 py-2 text-xs focus:outline-none focus:border-[#640D19]">
        </form>
    </div>

    {{-- Grid Kartu Produk (Klik untuk Buka Pop-up Review Produk) --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($products as $p)
            <div @click="selected = products[{{ $p->id }}]"
                 class="bg-white rounded-2xl border border-[#EFE5DC] shadow-sm overflow-hidden card-hover flex flex-col cursor-pointer group">
                <div class="relative h-48 bg-[#F7F1EB] flex items-center justify-center overflow-hidden">
                    @if($p->image)<img src="{{ asset('storage/'.$p->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">@else<i class="fa-solid fa-gem text-4xl text-[#640D19]/25"></i>@endif
                    <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full bg-white/90 text-[#640D19] text-[10px] font-bold">{{ $p->category->name }}</span>
                    <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $p->stock <= 0 ? 'bg-[#F5EBD6] text-[#8A6213]' : ($p->is_active ? 'bg-[#2E7D57] text-white' : 'bg-stone-300 text-stone-700') }}">
                        {{ $p->stock <= 0 ? 'Habis' : ($p->is_active ? 'Aktif' : 'Nonaktif') }}
                    </span>
                </div>
                <div class="p-4 flex-1 flex flex-col">
                    <h3 class="font-extrabold text-sm text-[#2B0A0F] group-hover:text-[#640D19]">{{ $p->name }}</h3>
                    <p class="text-xs text-stone-500 mt-1 line-clamp-2 flex-1">{{ $p->description }}</p>
                    <div class="mt-3 pt-3 border-t border-[#F4EAE1] flex items-end justify-between">
                        <div>
                            <div class="font-extrabold text-base text-[#640D19]">Rp {{ number_format($p->price,0,',','.') }}</div>
                            <div class="text-[11px] {{ $p->stock <= 0 ? 'text-red-600 font-bold' : 'text-stone-400' }}">Stok: {{ $p->stock }} pcs · {{ $p->sold_count }} terjual</div>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-bold text-[#2B0A0F]"><i class="fa-solid fa-star text-[#C9A24B] mr-0.5"></i>{{ $p->avgRating() }}</span>
                            <div class="text-[10px] text-[#640D19] font-semibold">{{ $p->reviews->count() }} ulasan →</div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-[#EFE5DC] p-10 text-center text-xs text-stone-400">Belum ada produk pada etalase ini.</div>
        @endforelse
    </div>

    {{-- POP-UP MODAL REVIEW PRODUK SAAT KARTU DIKLIK --}}
    <div x-show="selected" x-cloak x-transition.opacity.duration.250ms
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="selected = null"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="bg-white w-full max-w-2xl rounded-[26px] shadow-2xl overflow-hidden max-h-[88vh] flex flex-col">

            <template x-if="selected">
                <div class="flex flex-col max-h-[88vh]">
                    <div class="bg-[#640D19] text-white px-6 py-5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-12 h-12 rounded-xl bg-white/15 overflow-hidden flex items-center justify-center shrink-0">
                                <template x-if="selected.image"><img :src="selected.image" class="w-full h-full object-cover"></template>
                                <template x-if="!selected.image"><i class="fa-solid fa-gem text-[#F3D19C]"></i></template>
                            </div>
                            <div class="min-w-0">
                                <div class="text-[10px] text-[#F3D19C] font-bold uppercase" x-text="selected.category"></div>
                                <h3 class="font-extrabold text-base truncate" x-text="selected.name"></h3>
                                <div class="text-xs text-rose-100/80" x-text="`${selected.price} · ★ ${selected.rating} · ${selected.reviews.length} Ulasan`"></div>
                            </div>
                        </div>
                        <button type="button" @click="selected = null" class="text-rose-200 hover:text-white text-lg"><i class="fa-solid fa-xmark"></i></button>
                    </div>

                    <div class="p-6 overflow-y-auto space-y-3.5 text-xs flex-1">
                        <template x-if="selected.reviews.length === 0">
                            <div class="text-center py-10 text-stone-400">Belum ada ulasan dari customer untuk produk ini.</div>
                        </template>

                        <template x-for="r in selected.reviews" :key="r.id">
                            <div class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl p-4 space-y-2">
                                <div class="flex justify-between items-center">
                                    <div class="font-extrabold text-[#2B0A0F]" x-text="r.customer"></div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-[#C9A24B]" x-text="'★'.repeat(r.rating)"></span>
                                        <span class="text-[10px] text-stone-400" x-text="r.date"></span>
                                    </div>
                                </div>
                                <p class="text-stone-700 leading-relaxed" x-text="r.comment"></p>
                                <template x-if="r.media_url">
                                    <div>
                                        <a :href="r.media_url" target="_blank">
                                            <img :src="r.media_url" class="h-24 rounded-xl border border-[#EAE0D5]">
                                        </a>
                                    </div>
                                </template>
                                <template x-if="r.seller_reply">
                                    <div class="bg-white border-l-4 border-[#640D19] rounded-xl p-3 text-[11px]">
                                        <strong class="text-[#640D19]">Balasan Toko:</strong> <span x-text="r.seller_reply"></span>
                                    </div>
                                </template>
                                <template x-if="!r.seller_reply">
                                    <form :action="r.reply_url" method="POST" class="flex gap-2 pt-1">
                                        @csrf
                                        <input type="text" name="seller_reply" required placeholder="Balas ulasan ini..."
                                               class="flex-1 bg-white border border-[#EAE0D5] rounded-full px-3.5 py-1.5">
                                        <button class="px-4 py-1.5 rounded-full bg-[#640D19] text-white font-bold">Balas</button>
                                    </form>
                                </template>
                            </div>
                        </template>
                    </div>

                    <div class="px-6 py-3.5 border-t border-[#F4EAE1] flex justify-between items-center text-xs bg-white">
                        <a href="{{ route('reseller.reviews') }}" class="text-[#640D19] font-bold hover:underline">Buka Halaman Respon Komentar →</a>
                        <button type="button" @click="selected = null" class="px-5 py-2 rounded-full bg-[#640D19] text-white font-bold">Tutup</button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
@endsection