@extends('layouts.reseller')
@section('page_title', 'Respon Komentar & Ulasan')
@section('page_subtitle', 'Pantau ulasan customer per produk, saring berdasarkan bintang atau lampiran gambar, dan kirim balasan toko')

@section('header_actions')
    <span class="px-4 py-2 rounded-full bg-[#F5EDD6] text-[#8A6213] text-xs font-bold">
        {{ $counts['unreplied'] }} Belum Dibalas
    </span>
@endsection

@section('content')
<div class="space-y-5">

    {{-- Bar Filter Status, Dengan Gambar, Rating Bintang & Search --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-4 shadow-sm space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('reseller.reviews', ['filter'=>'all', 'rating'=>$rating, 'q'=>$q]) }}"
                   class="px-4 py-2 rounded-full font-bold {{ $filter==='all' ? 'bg-[#640D19] text-white' : 'bg-[#F7F1EB] text-stone-600' }}">Semua ({{ $counts['all'] }})</a>
                <a href="{{ route('reseller.reviews', ['filter'=>'unreplied', 'rating'=>$rating, 'q'=>$q]) }}"
                   class="px-4 py-2 rounded-full font-bold {{ $filter==='unreplied' ? 'bg-[#640D19] text-white' : 'bg-[#F7F1EB] text-stone-600' }}">Belum Dibalas ({{ $counts['unreplied'] }})</a>
                <a href="{{ route('reseller.reviews', ['filter'=>'with_media', 'rating'=>$rating, 'q'=>$q]) }}"
                   class="px-4 py-2 rounded-full font-bold {{ $filter==='with_media' ? 'bg-[#640D19] text-white' : 'bg-[#F7F1EB] text-stone-600' }}">
                    <i class="fa-regular fa-image mr-1"></i>Dengan Gambar/Video ({{ $counts['with_media'] }})
                </a>
            </div>

            <form method="GET" action="{{ route('reseller.reviews') }}" class="relative w-full sm:w-64">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <input type="hidden" name="rating" value="{{ $rating }}">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 text-xs"></i>
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari produk, reviewer, komentar..."
                       class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-full pl-9 pr-4 py-2 text-xs focus:outline-none focus:border-[#640D19]">
            </form>
        </div>

        {{-- Filter Bintang 1 - 5 --}}
        <div class="flex flex-wrap items-center gap-2 text-xs pt-2 border-t border-[#F4EAE1]">
            <span class="text-stone-400 font-semibold mr-1">Filter Bintang:</span>
            <a href="{{ route('reseller.reviews', ['filter'=>$filter, 'rating'=>'all', 'q'=>$q]) }}"
               class="px-3.5 py-1 rounded-full font-bold {{ $rating==='all' ? 'bg-[#C9A24B] text-[#2B0A0F]' : 'bg-[#FAF6F1] border border-[#EAE0D5] text-stone-600' }}">Semua</a>
            @for($s = 5; $s >= 1; $s--)
                <a href="{{ route('reseller.reviews', ['filter'=>$filter, 'rating'=>$s, 'q'=>$q]) }}"
                   class="px-3.5 py-1 rounded-full font-bold {{ (string)$rating===(string)$s ? 'bg-[#C9A24B] text-[#2B0A0F]' : 'bg-[#FAF6F1] border border-[#EAE0D5] text-stone-600' }}">
                    {{ $s }} ★
                </a>
            @endfor
        </div>
    </div>

    {{-- Daftar Komentar & Form Balas --}}
    <div class="space-y-4">
        @forelse($reviews as $rev)
            <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm card-hover space-y-4 text-xs">
                <div class="flex flex-wrap justify-between items-start gap-3 pb-3 border-b border-[#F4EAE1]">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-xl bg-[#FAF6F1] border border-[#EFE5DC] overflow-hidden flex items-center justify-center shrink-0">
                            @if($rev->product?->image)<img src="{{ asset('storage/'.$rev->product->image) }}" class="w-full h-full object-cover">@else<i class="fa-solid fa-gem text-[#640D19]/35"></i>@endif
                        </div>
                        <div>
                            <div class="font-extrabold text-sm text-[#2B0A0F]">{{ $rev->product->name ?? 'Produk Dihapus' }}</div>
                            <div class="text-stone-500 mt-0.5">
                                Akun Reviewer: <strong class="text-[#640D19]">{{ $rev->user->name }}</strong>
                                · {{ $rev->created_at->format('d M Y, H:i') }} WIB
                                @if($rev->order) · #{{ $rev->order->order_number }}@endif
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full font-bold {{ $rev->rating < 3 ? 'bg-red-100 text-red-700' : 'bg-[#FDF6E3] text-[#8A6213]' }}">
                            {{ str_repeat('★', $rev->rating) }} ({{ $rev->rating }}/5)
                        </span>
                        <span class="px-3 py-1 rounded-full font-bold {{ $rev->seller_reply ? 'bg-emerald-100 text-emerald-800' : 'bg-[#F9DDE1] text-[#9B1C31]' }}">
                            {{ $rev->seller_reply ? 'Sudah Dibalas' : 'Perlu Dibalas' }}
                        </span>
                    </div>
                </div>

                {{-- Isi Komentar & Media --}}
                <div class="space-y-2.5">
                    <p class="text-sm text-stone-700 leading-relaxed">{{ $rev->comment }}</p>
                    @if($rev->media_path)
                        <div>
                            @if($rev->media_type === 'video')
                                <video controls class="h-36 rounded-xl border border-[#EAE0D5]"><source src="{{ asset('storage/'.$rev->media_path) }}"></video>
                            @else
                                <a href="{{ asset('storage/'.$rev->media_path) }}" target="_blank">
                                    <img src="{{ asset('storage/'.$rev->media_path) }}" class="h-28 rounded-xl border border-[#EAE0D5] hover:opacity-90 transition">
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Balasan Penjual --}}
                @if($rev->seller_reply)
                    <div class="bg-[#FAF6F1] border-l-4 border-[#640D19] rounded-xl p-3.5">
                        <div class="flex justify-between text-[11px] font-bold text-[#640D19] mb-1">
                            <span>Balasan Toko Anda</span>
                            <span class="text-stone-400 font-normal">{{ $rev->replied_at?->format('d M Y H:i') }}</span>
                        </div>
                        <p class="text-stone-700">{{ $rev->seller_reply }}</p>
                    </div>
                @endif

                <form action="{{ route('reseller.reviews.reply', $rev->id) }}" method="POST" class="flex flex-wrap gap-2 pt-1">
                    @csrf
                    <input type="text" name="seller_reply" value="{{ $rev->seller_reply }}" required
                           placeholder="Tulis balasan ramah untuk {{ $rev->user->name }}..."
                           class="flex-1 min-w-[220px] bg-[#FAF6F1] border border-[#EAE0D5] rounded-full px-4 py-2.5 text-xs focus:outline-none focus:border-[#640D19]">
                    <button class="px-5 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow transition">
                        <i class="fa-regular fa-paper-plane mr-1"></i> {{ $rev->seller_reply ? 'Perbarui Balasan' : 'Kirim Balasan' }}
                    </button>
                </form>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-[#EFE5DC] p-10 text-center text-xs text-stone-400">
                Belum ada ulasan yang cocok dengan filter ini.
            </div>
        @endforelse
    </div>
</div>
@endsection