@extends('layouts.customer')
@section('title', $store->store_name . ' — AuraGold')
@section('content')
<div class="max-w-7xl mx-auto px-4 my-8 space-y-6">
    <div class="gold-gradient text-white p-6 rounded-2xl flex flex-wrap justify-between items-center gap-4">
        <div>
            <span class="text-xs bg-emerald-500/20 text-emerald-300 px-2.5 py-0.5 rounded-full">✓ Reseller Terverifikasi</span>
            <h1 class="text-2xl font-bold mt-2">{{ $store->store_name }}</h1>
            <p class="text-sm text-stone-300">{{ $store->description }}</p>
            <div class="text-xs text-amber-300 mt-2"><i class="fa-solid fa-location-dot mr-1"></i>{{ $store->city }}, {{ $store->province }} • ★ {{ $store->rating_avg }}</div>
        </div>
    </div>

    @if($store->vouchers->count())
    <div>
        <h2 class="font-bold mb-3">Voucher Khusus Toko</h2>
        <div class="grid md:grid-cols-3 gap-4">
            @foreach($store->vouchers as $v)
                <div class="bg-amber-50 border border-amber-300 rounded-xl p-4 flex justify-between items-center">
                    <div>
                        <div class="font-bold text-amber-900">{{ $v->code }}</div>
                        <div class="text-xs text-stone-700">{{ $v->name }}</div>
                        <div class="text-[11px] text-stone-500">Min. belanja Rp {{ number_format($v->min_purchase,0,',','.') }}</div>
                    </div>
                    @auth
                    <form action="{{ route('customer.voucher.claim', $v->id) }}" method="POST">
                        @csrf
                        <button class="btn-gold text-white text-xs px-3 py-1.5 rounded-lg">Klaim</button>
                    </form>
                    @endauth
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <div>
        <h2 class="font-bold text-lg mb-4">Produk Toko ({{ $store->products->count() }})</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach($store->products as $p)
                <a href="{{ route('product.detail', $p->slug) }}" class="bg-white rounded-xl border p-3 hover:shadow-md transition">
                    <div class="h-40 bg-stone-100 rounded-lg mb-3 flex items-center justify-center overflow-hidden">
                        @if($p->image)<img src="{{ asset('storage/'.$p->image) }}" class="w-full h-full object-cover">@else<i class="fa-solid fa-gem text-4xl text-amber-500/40"></i>@endif
                    </div>
                    <div class="font-semibold text-sm line-clamp-2">{{ $p->name }}</div>
                    <div class="text-amber-700 font-bold mt-1">Rp {{ number_format($p->price,0,',','.') }}</div>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
