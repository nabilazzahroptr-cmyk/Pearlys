@extends('layouts.customer')
@section('title', $product->name . ' — AuraGold')
@section('content')
<div class="max-w-7xl mx-auto px-4 my-8 space-y-8">
    <div class="bg-white rounded-2xl border border-stone-200 p-6 grid md:grid-cols-2 gap-8">
        <div class="bg-stone-100 rounded-xl h-96 flex items-center justify-center overflow-hidden">
            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" class="w-full h-full object-cover">
            @else
                <i class="fa-solid fa-gem text-7xl text-amber-500/40"></i>
            @endif
        </div>

        <div class="space-y-4">
            <div class="flex items-center gap-2 text-xs">
                <span class="bg-amber-100 text-amber-800 px-2.5 py-1 rounded-full font-semibold">{{ $product->category->name }}</span>
                <span class="text-stone-500">Terjual {{ $product->sold_count }} • ★ {{ $product->avgRating() }}</span>
            </div>
            <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
            <div class="text-3xl font-bold text-amber-700">Rp {{ number_format($product->price, 0, ',', '.') }}</div>

            {{-- Spesifikasi Khusus Perhiasan --}}
            <div class="grid grid-cols-2 gap-3 bg-stone-50 p-4 rounded-xl border text-sm">
                <div><span class="text-stone-500 block text-xs">Material</span><strong>{{ $product->material }}</strong></div>
                <div><span class="text-stone-500 block text-xs">Kadar / Karat</span><strong>{{ $product->purity_karat ?? '-' }}</strong></div>
                <div><span class="text-stone-500 block text-xs">Berat Perhiasan</span><strong>{{ $product->weight_gram }} gram</strong></div>
                <div><span class="text-stone-500 block text-xs">Ukuran / Spesifikasi</span><strong>{{ $product->size_spec ?? '-' }}</strong></div>
                <div class="col-span-2"><span class="text-stone-500 block text-xs">Nomor Sertifikat Keaslian</span><strong class="text-emerald-700"><i class="fa-solid fa-certificate mr-1"></i>{{ $product->certificate_code ?? 'Sertifikat Toko Resmi' }}</strong></div>
            </div>

            <p class="text-sm text-stone-600 leading-relaxed">{{ $product->description }}</p>

            {{-- Info Toko --}}
            <a href="{{ route('store.profile', $product->store->id) }}" class="flex items-center justify-between p-3 border rounded-xl hover:bg-stone-50">
                <div>
                    <div class="font-bold text-sm"><i class="fa-solid fa-store text-amber-600 mr-1"></i>{{ $product->store->store_name }}</div>
                    <div class="text-xs text-stone-500">{{ $product->store->city }} • Rating ★ {{ $product->store->rating_avg }}</div>
                </div>
                <span class="text-xs text-amber-700 font-semibold">Kunjungi Toko →</span>
            </a>

            {{-- Aksi Tambah Keranjang --}}
            @auth
                <form action="{{ route('customer.cart.add', $product->id) }}" method="POST" class="flex gap-3 pt-2">
                    @csrf
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-20 border rounded-lg px-3 py-2 text-center font-semibold">
                    <button class="flex-1 btn-gold text-white py-3 rounded-lg font-semibold" @disabled($product->stock < 1)>
                        <i class="fa-solid fa-cart-plus mr-2"></i>{{ $product->stock > 0 ? 'Tambah ke Keranjang (Stok: '.$product->stock.')' : 'Stok Habis' }}
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block text-center btn-gold text-white py-3 rounded-lg font-semibold">Login untuk Membeli</a>
            @endauth
        </div>
    </div>

    {{-- Ulasan Pembeli --}}
    <div class="bg-white rounded-2xl border border-stone-200 p-6">
        <h2 class="text-lg font-bold mb-4">Ulasan Pembeli ({{ $product->reviews->count() }})</h2>
        @forelse($product->reviews as $rev)
            <div class="border-b py-4 last:border-0">
                <div class="flex items-center justify-between">
                    <strong class="text-sm">{{ $rev->user->name }}</strong>
                    <span class="text-amber-500 text-xs">{{ str_repeat('★', $rev->rating) }}</span>
                </div>
                <p class="text-sm text-stone-700 mt-1">{{ $rev->comment }}</p>
                @if($rev->media_path)
                    <div class="mt-2">
                        @if($rev->media_type === 'video')
                            <video controls class="h-32 rounded-lg"><source src="{{ asset('storage/'.$rev->media_path) }}"></video>
                        @else
                            <img src="{{ asset('storage/'.$rev->media_path) }}" class="h-24 rounded-lg border">
                        @endif
                    </div>
                @endif
            </div>
        @empty
            <p class="text-sm text-stone-500">Belum ada ulasan untuk perhiasan ini.</p>
        @endforelse
    </div>
</div>
@endsection
