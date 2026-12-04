<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard — AuraGold')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen flex">

{{-- Sidebar --}}
<aside class="w-64 bg-stone-900 text-stone-300 flex flex-col shrink-0 min-h-screen">
    <div class="p-5 border-b border-stone-800 flex items-center gap-3">
        <span class="w-9 h-9 rounded-full bg-amber-600 text-white flex items-center justify-center font-bold"><i class="fa-solid fa-gem"></i></span>
        <div>
            <div class="text-white font-bold tracking-wide">AURA<span class="text-amber-400">GOLD</span></div>
            <div class="text-[11px] uppercase text-amber-400">{{ auth()->user()->role }} Panel</div>
        </div>
    </div>

    <nav class="flex-1 p-4 space-y-1 text-sm">
        @if(auth()->user()->role === 'superadmin')
            <a href="{{ route('superadmin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('superadmin.dashboard') ? 'bg-amber-600 text-white' : 'hover:bg-stone-800' }}">
                <i class="fa-solid fa-chart-line w-5"></i> Dashboard & Notifikasi
            </a>
            <a href="{{ route('superadmin.umkm') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('superadmin.umkm') ? 'bg-amber-600 text-white' : 'hover:bg-stone-800' }}">
                <i class="fa-solid fa-store w-5"></i> Verifikasi & Kelola UMKM
            </a>
            <a href="{{ route('superadmin.catalog') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('superadmin.catalog') ? 'bg-amber-600 text-white' : 'hover:bg-stone-800' }}">
                <i class="fa-solid fa-layer-group w-5"></i> Kategori & Blog
            </a>
            <a href="{{ route('superadmin.complaints') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('superadmin.complaints') ? 'bg-amber-600 text-white' : 'hover:bg-stone-800' }}">
                <i class="fa-solid fa-triangle-exclamation w-5"></i> Pengaduan, Peringatan & Bantuan
            </a>
            <a href="{{ route('superadmin.reports') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('superadmin.reports') ? 'bg-amber-600 text-white' : 'hover:bg-stone-800' }}">
                <i class="fa-solid fa-file-invoice-dollar w-5"></i> Laporan, Voucher & Pengaturan
            </a>
        @else
            <a href="{{ route('reseller.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('reseller.dashboard') ? 'bg-amber-600 text-white' : 'hover:bg-stone-800' }}">
                <i class="fa-solid fa-gauge w-5"></i> Dashboard & Toko Saya
            </a>
            <a href="{{ route('reseller.products') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('reseller.products') ? 'bg-amber-600 text-white' : 'hover:bg-stone-800' }}">
                <i class="fa-solid fa-ring w-5"></i> Kelola Produk
            </a>
            <a href="{{ route('reseller.orders') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('reseller.orders') ? 'bg-amber-600 text-white' : 'hover:bg-stone-800' }}">
                <i class="fa-solid fa-truck-fast w-5"></i> Pesanan, Transaksi & Laporan
            </a>
            <a href="{{ route('reseller.warnings') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('reseller.warnings') ? 'bg-amber-600 text-white' : 'hover:bg-stone-800' }}">
                <i class="fa-solid fa-circle-exclamation w-5"></i> Halaman Peringatan
            </a>
            <a href="{{ route('reseller.settings') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('reseller.settings') ? 'bg-amber-600 text-white' : 'hover:bg-stone-800' }}">
                <i class="fa-solid fa-ticket w-5"></i> Voucher & Pengaturan Toko
            </a>
        @endif

        <hr class="border-stone-800 my-3">
        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-stone-800 text-amber-300">
            <i class="fa-solid fa-globe w-5"></i> Lihat Marketplace
        </a>
    </nav>

    <div class="p-4 border-t border-stone-800">
        <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin keluar dari akun?')">
            @csrf
            <button class="w-full py-2 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white rounded-lg text-sm font-medium transition">
                <i class="fa-solid fa-right-from-bracket mr-2"></i>Keluar
            </button>
        </form>
    </div>
</aside>

{{-- Main Content --}}
<div class="flex-1 flex flex-col min-w-0">
    <header class="bg-white border-b border-stone-200 px-6 py-4 flex justify-between items-center">
        <h1 class="text-lg font-bold text-stone-800">@yield('page_title', 'Dashboard')</h1>
        <div class="text-sm text-stone-600">Halo, <strong class="text-stone-900">{{ auth()->user()->name }}</strong></div>
    </header>

    <main class="p-6 flex-1">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg text-sm mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm mb-4">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm mb-4">
                <ul class="list-disc pl-5">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>