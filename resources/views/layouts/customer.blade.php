<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AuraGold — Marketplace Perhiasan UMKM Terpercaya')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .gold-gradient { background: linear-gradient(135deg, #1c1917 0%, #292524 60%, #78350f 100%); }
        .btn-gold { background: linear-gradient(135deg, #d97706, #b45309); }
        .btn-gold:hover { background: linear-gradient(135deg, #b45309, #92400e); }
    </style>
</head>
<body class="bg-stone-50 text-stone-800 min-h-screen flex flex-col">

{{-- Top Bar --}}
<div class="bg-stone-900 text-amber-200 text-xs py-1.5">
    <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
        <span><i class="fa-solid fa-shield-halved mr-1"></i> Jaminan Keaslian Kadar & Asuransi Pengiriman Perhiasan</span>
        <div class="flex gap-4">
            <a href="{{ route('customer.vouchers.info') }}" class="hover:text-white">Voucher & Blog</a>
            <a href="{{ route('reseller.register') }}" class="hover:text-white font-semibold"><i class="fa-solid fa-store mr-1"></i>Daftar Menjadi Reseller</a>
        </div>
    </div>
</div>

{{-- Navbar Utama Ala Marketplace --}}
<nav class="bg-white border-b border-stone-200 sticky top-0 z-40 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <span class="w-9 h-9 rounded-full gold-gradient flex items-center justify-center text-amber-400 font-bold text-lg">
                <i class="fa-solid fa-gem"></i>
            </span>
            <div>
                <div class="font-bold text-lg tracking-wide text-stone-900 leading-none">AURA<span class="text-amber-600">GOLD</span></div>
                <div class="text-[10px] text-stone-400 tracking-widest uppercase">Jewelry UMKM</div>
            </div>
        </a>

        {{-- Search Bar --}}
        <form action="{{ route('home') }}" method="GET" class="flex-1 max-w-xl flex">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari cincin berlian, kalung emas 18K, mutiara..."
                class="w-full border border-stone-300 rounded-l-lg px-4 py-2 text-sm focus:outline-none focus:border-amber-600">
            <button class="btn-gold text-white px-5 rounded-r-lg text-sm font-medium">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>

        {{-- Aksi User --}}
        <div class="flex items-center gap-4 text-sm">
            @auth
                @php
                    $cartCount = auth()->user()->carts()->sum('quantity');
                    $unreadNotif = auth()->user()->appNotifications()->where('is_read', false)->count();
                @endphp
                <a href="{{ route('customer.cart') }}" class="relative text-stone-700 hover:text-amber-600" title="Keranjang">
                    <i class="fa-solid fa-cart-shopping text-lg"></i>
                    @if($cartCount > 0)
                        <span class="absolute -top-2 -right-2 bg-amber-600 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>
                <a href="{{ route('customer.help') }}" class="relative text-stone-700 hover:text-amber-600" title="Notifikasi & Bantuan">
                    <i class="fa-solid fa-bell text-lg"></i>
                    @if($unreadNotif > 0)
                        <span class="absolute -top-2 -right-2 bg-red-600 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center">{{ $unreadNotif }}</span>
                    @endif
                </a>

                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center gap-2 bg-stone-100 hover:bg-stone-200 px-3 py-1.5 rounded-full">
                        <i class="fa-solid fa-user-circle text-amber-700 text-base"></i>
                        <span class="font-medium max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </button>
                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-stone-200 py-2 z-50">
                        @if(auth()->user()->role === 'superadmin')
                            <a href="{{ route('superadmin.dashboard') }}" class="block px-4 py-2 hover:bg-amber-50 text-amber-700 font-semibold"><i class="fa-solid fa-gauge mr-2"></i>Dashboard SuperAdmin</a>
                        @elseif(auth()->user()->role === 'reseller')
                            <a href="{{ route('reseller.dashboard') }}" class="block px-4 py-2 hover:bg-amber-50 text-amber-700 font-semibold"><i class="fa-solid fa-store mr-2"></i>Dashboard Reseller</a>
                        @endif
                        <a href="{{ route('customer.orders') }}" class="block px-4 py-2 hover:bg-stone-50"><i class="fa-solid fa-box mr-2"></i>Pesanan Saya</a>
                        <a href="{{ route('customer.addresses') }}" class="block px-4 py-2 hover:bg-stone-50"><i class="fa-solid fa-location-dot mr-2"></i>Alamat Pengiriman</a>
                        <a href="{{ route('customer.vouchers.info') }}" class="block px-4 py-2 hover:bg-stone-50"><i class="fa-solid fa-ticket mr-2"></i>Voucher & Blog</a>
                        <a href="{{ route('customer.help') }}" class="block px-4 py-2 hover:bg-stone-50"><i class="fa-solid fa-headset mr-2"></i>Bantuan & Pengaduan</a>
                        <hr class="my-1">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50"><i class="fa-solid fa-right-from-bracket mr-2"></i>Keluar</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 border border-amber-600 text-amber-700 rounded-lg font-medium hover:bg-amber-50">Masuk</a>
                <a href="{{ route('register') }}" class="px-4 py-2 btn-gold text-white rounded-lg font-medium">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

{{-- Flash Alert --}}
<div class="max-w-7xl mx-auto w-full px-4 mt-4">
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg text-sm mb-3">
            <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm mb-3">
            <i class="fa-solid fa-circle-exclamation mr-2"></i>{{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm mb-3">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
            </ul>
        </div>
    @endif
</div>

<main class="flex-1">
    @yield('content')
</main>

<footer class="bg-stone-900 text-stone-400 mt-16 py-10 text-sm">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-3 gap-8">
        <div>
            <div class="text-white font-bold text-lg mb-2"><i class="fa-solid fa-gem text-amber-400 mr-2"></i>AuraGold Marketplace</div>
            <p>Platform jual beli perhiasan UMKM bersertifikat di Indonesia. Aman, transparan, dan bergaransi keaslian.</p>
        </div>
        <div>
            <div class="text-white font-semibold mb-2">Layanan Customer</div>
            <ul class="space-y-1">
                <li><a href="{{ route('customer.vouchers.info') }}" class="hover:text-amber-400">Promo & Voucher</a></li>
                <li><a href="{{ route('customer.vouchers.info') }}#blog" class="hover:text-amber-400">Blog & Edukasi Emas</a></li>
                <li><a href="{{ route('customer.vouchers.info') }}#tentang" class="hover:text-amber-400">Tentang Kami</a></li>
            </ul>
        </div>
        <div>
            <div class="text-white font-semibold mb-2">Bergabung Sebagai Mitra</div>
            <p class="mb-3">Punya usaha pengrajin atau toko perhiasan UMKM? Daftarkan toko Anda sekarang.</p>
            <a href="{{ route('reseller.register') }}" class="inline-block btn-gold text-white px-4 py-2 rounded-lg text-xs font-semibold">Daftar Menjadi Reseller</a>
        </div>
    </div>
</footer>
</body>
</html>