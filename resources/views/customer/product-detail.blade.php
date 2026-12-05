@extends('layouts.customer')
@section('title', $product->name . ' — Pearlys')
@section('content')
<div class="max-w-7xl mx-auto px-4 md:px-6 my-8 space-y-8">
    <div class="bg-white rounded-[26px] border border-[#EFE5DC] shadow-sm p-6 md:p-8 grid md:grid-cols-2 gap-8">
        <div class="bg-[#FAF6F1] rounded-2xl h-96 flex items-center justify-center overflow-hidden border border-[#EFE5DC]">
            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" class="w-full h-full object-cover">
            @else
                <i class="fa-solid fa-gem text-7xl text-[#6D0F1B]/25"></i>
            @endif
        </div>

        <div class="space-y-4">
            <div class="flex items-center gap-2 text-xs">
                <span class="bg-[#F4EAE1] text-[#6D0F1B] px-3 py-1 rounded-full font-bold">{{ $product->category->name }}</span>
                <span class="text-stone-500">Terjual {{ $product->sold_count }} · <span class="text-[#C9A24B]">★</span> {{ $product->avgRating() }}</span>
            </div>
            <h1 class="text-2xl font-extrabold text-[#3A050C]">{{ $product->name }}</h1>
            <div class="text-3xl font-extrabold text-[#6D0F1B]">Rp {{ number_format($product->price, 0, ',', '.') }}</div>

            {{-- Spesifikasi Khusus Perhiasan --}}
            <div class="grid grid-cols-2 gap-3 bg-[#FAF6F1] p-4 rounded-2xl border border-[#EFE5DC] text-sm">
                <div><span class="text-stone-400 block text-xs">Material</span><strong>{{ $product->material }}</strong></div>
                <div><span class="text-stone-400 block text-xs">Kadar / Karat</span><strong>{{ $product->purity_karat ?? '-' }}</strong></div>
                <div><span class="text-stone-400 block text-xs">Berat Perhiasan</span><strong>{{ $product->weight_gram }} gram</strong></div>
                <div><span class="text-stone-400 block text-xs">Ukuran / Spesifikasi</span><strong>{{ $product->size_spec ?? '-' }}</strong></div>
                <div class="col-span-2"><span class="text-stone-400 block text-xs">Nomor Sertifikat Keaslian</span><strong class="text-emerald-700"><i class="fa-solid fa-certificate mr-1"></i>{{ $product->certificate_code ?? 'Sertifikat Toko Resmi' }}</strong></div>
            </div>

            <p class="text-sm text-stone-600 leading-relaxed">{{ $product->description }}</p>

            {{-- Info Toko --}}
            <a href="{{ route('store.profile', $product->store->id) }}" class="flex items-center justify-between p-3.5 border border-[#EFE5DC] bg-[#FAF6F1]/50 rounded-2xl hover:bg-[#FAF6F1] transition">
                <div>
                    <div class="font-bold text-sm text-[#3A050C]"><i class="fa-solid fa-store text-[#6D0F1B] mr-1.5"></i>{{ $product->store->store_name }}</div>
                    <div class="text-xs text-stone-500">{{ $product->store->city }} · Rating ★ {{ $product->store->rating_avg }}</div>
                </div>
                <span class="text-xs text-[#6D0F1B] font-bold">Kunjungi Toko →</span>
            </a>

            {{-- Aksi Chat Penjual & Tambah Keranjang --}}
            @auth
                <a href="{{ route('chat.start', ['storeId' => $product->store_id, 'product_id' => $product->id]) }}"
                   class="block text-center border border-[#6D0F1B] text-[#6D0F1B] hover:bg-[#FDF5F6] py-2.5 rounded-full text-xs font-bold transition">
                    <i class="fa-regular fa-comments mr-1.5"></i> Chat Penjual Mengenai Perhiasan Ini
                </a>

                <form action="{{ route('customer.cart.add', $product->id) }}" method="POST" class="flex gap-3 pt-1">
                    @csrf
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-20 bg-[#FAF6F1] border border-[#EAE0D5] rounded-full px-3 py-2 text-center font-bold">
                    <button class="flex-1 btn-maroon py-3 rounded-full font-bold text-xs shadow transition" @disabled($product->stock < 1)>
                        <i class="fa-solid fa-bag-shopping mr-2"></i>{{ $product->stock > 0 ? 'Tambah ke Keranjang (Stok: '.$product->stock.')' : 'Stok Habis' }}
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block text-center btn-maroon py-3 rounded-full font-bold text-xs">Login untuk Membeli / Chat Penjual</a>
            @endauth
        </div>
    </div>

    {{-- Ulasan Pembeli + Balasan Penjual --}}
    <div class="bg-white rounded-[26px] border border-[#EFE5DC] shadow-sm p-6 md:p-8">
        <h2 class="text-lg font-extrabold text-[#3A050C] mb-4">Ulasan Pembeli ({{ $product->reviews->count() }})</h2>
        @forelse($product->reviews as $rev)
            <div class="border-b border-[#F4EAE1] py-4 last:border-0">
                <div class="flex items-center justify-between">
                    <div>
                        <strong class="text-sm text-[#3A050C]">{{ $rev->user->name }}</strong>
                        <span class="text-[11px] text-stone-400 ml-2">{{ $rev->created_at->format('d M Y') }}</span>
                    </div>
                    <span class="text-[#C9A24B] text-xs">{{ str_repeat('★', $rev->rating) }}</span>
                </div>
                <p class="text-sm text-stone-700 mt-1.5">{{ $rev->comment }}</p>
                @if($rev->media_path)
                    <div class="mt-2.5">
                        @if($rev->media_type === 'video')
                            <video controls class="h-32 rounded-xl border border-[#EAE0D5]"><source src="{{ asset('storage/'.$rev->media_path) }}"></video>
                        @else
                            <a href="{{ asset('storage/'.$rev->media_path) }}" target="_blank">
                                <img src="{{ asset('storage/'.$rev->media_path) }}" class="h-24 rounded-xl border border-[#EAE0D5]">
                            </a>
                        @endif
                    </div>
                @endif
                @if($rev->seller_reply)
                    <div class="mt-3 bg-[#FAF6F1] border-l-4 border-[#6D0F1B] rounded-xl p-3.5 text-xs">
                        <strong class="text-[#6D0F1B]">Balasan {{ $product->store->store_name }}:</strong>
                        <p class="text-stone-600 mt-0.5">{{ $rev->seller_reply }}</p>
                    </div>
                @endif
            </div>
        @empty
            <p class="text-sm text-stone-400">Belum ada ulasan untuk perhiasan ini.</p>
        @endforelse
    </div>
</div>
@endsection