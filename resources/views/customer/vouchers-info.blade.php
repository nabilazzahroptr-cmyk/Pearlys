@extends('layouts.customer')
@section('title', 'Voucher, Blog & Tentang Kami — AuraGold')
@section('content')
<div class="max-w-7xl mx-auto px-4 my-8 space-y-12">
    {{-- Voucher --}}
    <section>
        <h1 class="text-2xl font-bold mb-4">Voucher Promo Tersedia</h1>
        <div class="grid md:grid-cols-3 gap-4">
            @foreach($vouchers as $v)
                <div class="bg-white border border-amber-300 rounded-xl p-5 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded {{ is_null($v->store_id) ? 'bg-stone-900 text-amber-300' : 'bg-amber-100 text-amber-800' }}">
                            {{ is_null($v->store_id) ? 'Voucher Marketplace' : 'Voucher Toko: '.$v->store->store_name }}
                        </span>
                        <div class="text-lg font-bold mt-2">{{ $v->code }}</div>
                        <div class="text-sm text-stone-700">{{ $v->name }}</div>
                        <div class="text-xs text-stone-500 mt-1">Min. Belanja Rp {{ number_format($v->min_purchase,0,',','.') }} • Berlaku s/d {{ $v->end_date->format('d M Y') }}</div>
                    </div>
                    <div class="mt-4">
                        @auth
                            @if(in_array($v->id, $claimedIds))
                                <button disabled class="w-full bg-stone-200 text-stone-600 py-2 rounded-lg text-xs font-semibold">Sudah Diklaim</button>
                            @else
                                <form action="{{ route('customer.voucher.claim', $v->id) }}" method="POST">@csrf
                                    <button class="w-full btn-gold text-white py-2 rounded-lg text-xs font-semibold">Klaim Voucher</button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="block text-center bg-stone-900 text-white py-2 rounded-lg text-xs">Login untuk Klaim</a>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Blog --}}
    <section id="blog">
        <h2 class="text-2xl font-bold mb-4">Blog, Tips & Edukasi Perhiasan</h2>
        <div class="grid md:grid-cols-2 gap-6">
            @foreach($blogs as $b)
                <article class="bg-white border rounded-2xl overflow-hidden">
                    @if($b->image)<img src="{{ asset('storage/'.$b->image) }}" class="w-full h-48 object-cover">@endif
                    <div class="p-5">
                        <div class="text-xs text-stone-400">{{ $b->created_at->format('d M Y') }}</div>
                        <h3 class="font-bold text-lg mt-1">{{ $b->title }}</h3>
                        <p class="text-sm text-stone-600 mt-2">{{ $b->excerpt }}</p>
                        <div class="mt-3 text-sm text-stone-700 whitespace-pre-line border-t pt-3">{{ $b->content }}</div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Tentang Kami --}}
    <section id="tentang" class="gold-gradient text-white p-8 rounded-2xl">
        <h2 class="text-2xl font-bold mb-2">Tentang AuraGold Marketplace</h2>
        <p class="text-stone-200 text-sm leading-relaxed">{{ $aboutUs }}</p>
    </section>
</div>
@endsection
