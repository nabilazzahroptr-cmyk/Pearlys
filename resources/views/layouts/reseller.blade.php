<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Seller Center — Pearlys')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FAF6F1; color: #2B0A0F; }
        [x-cloak] { display: none !important; }
        @keyframes fadeOnly {
            from { opacity: 0; }
            to   { opacity: 1; }
        }
        @keyframes bellRing {
            0%, 100% { transform: rotate(0deg); }
            20% { transform: rotate(16deg); }
            40% { transform: rotate(-14deg); }
            60% { transform: rotate(10deg); }
            80% { transform: rotate(-8deg); }
        }
        .anim-enter { animation: fadeOnly 0.3s ease; }
        .anim-enter { animation: fadeUp 0.42s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
        .card-hover { transition: transform 0.25s ease, box-shadow 0.25s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 24px -10px rgba(100, 13, 25, 0.14); }
        .bell-btn:hover i { animation: bellRing 0.65s ease-in-out; display: inline-block; transform-origin: top center; }
    </style>
</head>
<body class="min-h-screen flex">

@php
    $myStore       = \App\Models\Store::where('user_id', auth()->id())->first();
    $badgeOrders   = $myStore ? \App\Models\Order::where('store_id', $myStore->id)->whereIn('status', ['pending_payment', 'processing', 'ready_to_ship'])->count() : 0;
    $badgeChats    = $myStore ? \App\Models\Message::whereHas('conversation', fn($q) => $q->where('store_id', $myStore->id))->where('sender_id', '!=', auth()->id())->where('is_read', false)->count() : 0;
    $badgeWarnings = $myStore ? \App\Models\Warning::where('store_id', $myStore->id)->where('status', '!=', 'resolved')->count() : 0;
    $badgeReviews  = $myStore ? \App\Models\Review::whereHas('product', fn($p) => $p->where('store_id', $myStore->id))->whereNull('seller_reply')->count() : 0;
    $bellNotifs    = \App\Models\AppNotification::where('user_id', auth()->id())->where('type', '!=', 'order')->latest()->take(20)->get();
@endphp

{{-- ================= SIDEBAR MAROON SELLER CENTER ================= --}}
<aside class="w-64 bg-[#640D19] text-rose-100/85 flex flex-col shrink-0 min-h-screen sticky top-0 h-screen">
    <div class="px-5 py-5 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-[#842934] border border-white/15 flex items-center justify-center font-extrabold text-[#F3D19C] text-sm">
            {{ strtoupper(substr($myStore->store_name ?? 'P', 0, 1)) }}
        </div>
        <div class="min-w-0">
            <div class="text-white font-extrabold text-sm leading-tight truncate">{{ $myStore->store_name ?? 'Toko Saya' }}</div>
            <div class="text-[11px] text-[#E6B8BE] mt-0.5">Seller Center</div>
        </div>
    </div>

    <nav class="flex-1 px-3 py-2 space-y-1 text-[13px] overflow-y-auto">
        <a href="{{ route('reseller.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reseller.dashboard') ? 'bg-[#4A0811] text-white font-semibold' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-table-cells-large w-4 text-center opacity-85"></i> Dashboard
        </a>
        <a href="{{ route('reseller.store') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reseller.store') ? 'bg-[#4A0811] text-white font-semibold' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-store w-4 text-center opacity-85"></i> Toko Saya
        </a>
        <a href="{{ route('reseller.products') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reseller.products') ? 'bg-[#4A0811] text-white font-semibold' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-box-open w-4 text-center opacity-85"></i> Kelola Produk
        </a>
        <a href="{{ route('reseller.orders') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reseller.orders') ? 'bg-[#4A0811] text-white font-semibold' : 'hover:bg-white/10' }}">
            <span class="flex items-center gap-3"><i class="fa-solid fa-bag-shopping w-4 text-center opacity-85"></i> Kelola Pesanan</span>
            @if($badgeOrders > 0)<span class="bg-[#D4B46A] text-[#3A050C] text-[10px] font-extrabold px-2 py-0.5 rounded-full">{{ $badgeOrders }}</span>@endif
        </a>
        <a href="{{ route('reseller.transactions') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reseller.transactions') ? 'bg-[#4A0811] text-white font-semibold' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-receipt w-4 text-center opacity-85"></i> Transaksi
        </a>
        <a href="{{ route('reseller.reports') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reseller.reports') ? 'bg-[#4A0811] text-white font-semibold' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-chart-column w-4 text-center opacity-85"></i> Laporan Penjualan
        </a>
        <a href="{{ route('chat.index', ['mode' => 'reseller']) }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('chat.index') ? 'bg-[#4A0811] text-white font-semibold' : 'hover:bg-white/10' }}">
            <span class="flex items-center gap-3"><i class="fa-regular fa-comments w-4 text-center opacity-85"></i> Chat Customer</span>
            <span id="reseller-chat-badge" class="{{ $badgeChats > 0 ? '' : 'hidden' }} bg-[#D4B46A] text-[#3A050C] text-[10px] font-extrabold px-2 py-0.5 rounded-full">{{ $badgeChats > 99 ? '99+' : $badgeChats }}</span>
        </a>
        <a href="{{ route('reseller.reviews') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reseller.reviews') ? 'bg-[#4A0811] text-white font-semibold' : 'hover:bg-white/10' }}">
            <span class="flex items-center gap-3"><i class="fa-regular fa-star-half-stroke w-4 text-center opacity-85"></i> Respon Komentar</span>
            @if($badgeReviews > 0)<span class="bg-[#D4B46A] text-[#3A050C] text-[10px] font-extrabold px-2 py-0.5 rounded-full">{{ $badgeReviews }}</span>@endif
        </a>
        <a href="{{ route('reseller.warnings') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reseller.warnings') ? 'bg-[#4A0811] text-white font-semibold' : 'hover:bg-white/10' }}">
            <span class="flex items-center gap-3"><i class="fa-solid fa-triangle-exclamation w-4 text-center opacity-85"></i> Peringatan Admin</span>
            @if($badgeWarnings > 0)<span class="bg-[#D92D20] text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full">{{ $badgeWarnings }}</span>@endif
        </a>
        <a href="{{ route('reseller.settings') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reseller.settings') ? 'bg-[#4A0811] text-white font-semibold' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-gear w-4 text-center opacity-85"></i> Pengaturan
        </a>

        <hr class="border-white/15 my-3">
        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl hover:bg-white/10 text-[#E6B86A] font-semibold transition">
            <i class="fa-solid fa-globe w-4 text-center"></i> Lihat Beranda Pearlys
        </a>
    </nav>

    <div class="p-4 border-t border-white/10">
        <a href="{{ route('reseller.settings') }}" class="flex items-center gap-2.5 bg-[#4A0811]/70 hover:bg-[#4A0811] rounded-2xl p-3 transition">
            <div class="w-9 h-9 rounded-full bg-[#842934] border border-[#D4B46A]/40 text-[#F3D19C] font-bold text-xs flex items-center justify-center shrink-0 overflow-hidden">
                @if($myStore?->logo)<img src="{{ asset('storage/'.$myStore->logo) }}" class="w-full h-full object-cover">@else{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}@endif
            </div>
            <div class="min-w-0">
                <div class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</div>
                <div class="text-[10px] text-[#E6B8BE]">Reseller Terverifikasi</div>
            </div>
        </a>
    </div>
</aside>

{{-- ================= MAIN AREA ================= --}}
<div class="flex-1 flex flex-col min-w-0">
    <header x-data="{ openBell: false }" class="bg-white border-b border-[#EFE5DC] px-7 py-4 flex flex-wrap justify-between items-center gap-3 sticky top-0 z-30">
        <div class="flex items-center gap-3">
            @yield('header_left')
            <div>
                <h1 class="text-xl font-extrabold text-[#2B0A0F] flex items-center gap-2">
                    <span>@yield('page_title', $myStore->store_name ?? 'Dashboard Seller')</span>
                    @yield('title_badge')
                </h1>
                <p class="text-xs text-stone-500 mt-0.5">@yield('page_subtitle', 'Dashboard ringkasan toko, pesanan masuk, dan performa penjualan')</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            @yield('header_actions')

            {{-- IKON BEL NOTIFIKASI NON-ORDERAN (RATING < 3★, TEGURAN ADMIN, PERUBAHAN TOKO) --}}
            <div class="relative">
                <button type="button" @click="openBell = !openBell"
                        class="bell-btn relative w-10 h-10 rounded-full bg-[#FAF6F1] hover:bg-[#F4EAE1] border border-[#EAE0D5] text-[#640D19] flex items-center justify-center transition"
                        title="Notifikasi Sistem, Ulasan & Peringatan Admin">
                    <i class="fa-regular fa-bell text-base"></i>
                    @if($bellNotifs->count() > 0)
                        <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#B91C1C] text-white text-[10px] font-bold flex items-center justify-center">
                            {{ $bellNotifs->count() }}
                        </span>
                    @endif
                </button>

                <div x-show="openBell" x-cloak @click.away="openBell = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     class="absolute right-0 mt-2 w-96 max-w-[90vw] bg-white rounded-2xl shadow-2xl border border-[#EFE5DC] overflow-hidden z-50">

                    <div class="bg-[#640D19] text-white px-4 py-3 flex items-center justify-between">
                        <div>
                            <div class="text-xs font-extrabold">Notifikasi Toko &amp; Moderasi</div>
                            <div class="text-[10px] text-rose-200/80">Stok menipis, ulasan rating rendah (&lt;3★), teguran admin, &amp; status toko</div>
                        </div>
                        @if($bellNotifs->count() > 0)
                            <form action="{{ route('reseller.notif.clear', 'system') }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="text-[10px] bg-white/15 hover:bg-white/25 px-2.5 py-1 rounded-full font-semibold">Hapus Notifikasi</button>
                            </form>
                        @endif
                    </div>

                    <div class="max-h-80 overflow-y-auto divide-y divide-[#F4EAE1] text-xs">
                        @forelse($bellNotifs as $bn)
                            <div class="p-3.5 hover:bg-[#FAF6F1] flex items-start justify-between gap-2.5">
                                <a href="{{ $bn->link ?? '#' }}" class="flex-1 min-w-0">
                                    <div class="font-bold text-[#2B0A0F] flex items-center gap-1.5">
                                        @if($bn->type === 'review_alert')
                                            <i class="fa-solid fa-star-half-stroke text-[#B48422]"></i>
                                        @elseif($bn->type === 'stock_alert')
                                            <i class="fa-solid fa-boxes-stacked text-[#B48422]"></i>
                                        @elseif($bn->type === 'warning')
                                            <i class="fa-solid fa-triangle-exclamation text-[#B91C1C]"></i>
                                        @else
                                            <i class="fa-solid fa-store text-[#640D19]"></i>
                                        @endif
                                        <span class="truncate">{{ $bn->title }}</span>
                                    </div>
                                    <p class="text-[11px] text-stone-500 mt-0.5 leading-relaxed">{{ $bn->message }}</p>
                                    <div class="text-[10px] text-stone-400 mt-1">{{ $bn->created_at->diffForHumans() }}</div>
                                </a>
                                <form action="{{ route('reseller.notif.delete', $bn->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="text-stone-400 hover:text-red-600 p-1" title="Hapus"><i class="fa-solid fa-xmark"></i></button>
                                </form>
                            </div>
                        @empty
                            <div class="p-6 text-center text-stone-400 text-xs">Tidak ada notifikasi ulasan buruk atau teguran admin.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="p-6 md:p-7 flex-1 anim-enter">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-xs mb-5 flex items-center gap-2">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl text-xs mb-5 flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl text-xs mb-5">
                <ul class="list-disc pl-5">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
window.refreshResellerChatBadge = async function () {
    try {
        const res = await fetch("{{ route('chat.unread', ['mode' => 'reseller']) }}", {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) return;
        const data = await res.json();
        const badge = document.getElementById('reseller-chat-badge');
        if (badge) {
            if (data.total > 0) {
                badge.textContent = data.total > 99 ? '99+' : data.total;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }
        window.dispatchEvent(new CustomEvent('reseller-chat-unread', { detail: data }));
    } catch (e) {}
};
setInterval(window.refreshResellerChatBadge, 5000);
</script>
</body>
</html>