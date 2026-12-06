<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard — Pearlys')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FAF6F1; color: #3A050C; }
        .font-brand { font-family: 'Playfair Display', serif; }
        .btn-maroon { background-color: #6D0F1B; color: #fff; }
        .btn-maroon:hover { background-color: #520914; }
    </style>
</head>
<body class="min-h-screen flex">

{{-- Sidebar Deep Maroon Atelier --}}
<aside class="w-64 bg-[#4B0811] text-[#EBDAD0] flex flex-col shrink-0 min-h-screen">
    <div class="p-6 border-b border-white/10">
        <div class="font-brand text-2xl font-bold tracking-[0.18em] text-[#C9A24B]">PEARLYS</div>
        <div class="text-[11px] uppercase tracking-widest text-rose-200/70 mt-1">{{ auth()->user()->role === 'reseller' ? 'Seller' : auth()->user()->role }} Panel</div>
    </div>

    <nav class="flex-1 p-4 space-y-1.5 text-xs font-medium">
        @if(auth()->user()->role === 'superadmin')
            <a href="{{ route('superadmin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('superadmin.dashboard') ? 'bg-[#6D0F1B] text-white font-semibold shadow' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-chart-line w-4 text-[#C9A24B]"></i> Dashboard & Notifikasi
            </a>
            <a href="{{ route('superadmin.umkm') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('superadmin.umkm') ? 'bg-[#6D0F1B] text-white font-semibold shadow' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-store w-4 text-[#C9A24B]"></i> Verifikasi & Kelola Seller
            </a>
            <a href="{{ route('superadmin.catalog') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('superadmin.catalog') ? 'bg-[#6D0F1B] text-white font-semibold shadow' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-layer-group w-4 text-[#C9A24B]"></i> Kategori & Blog
            </a>
            <a href="{{ route('superadmin.complaints') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('superadmin.complaints') ? 'bg-[#6D0F1B] text-white font-semibold shadow' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-triangle-exclamation w-4 text-[#C9A24B]"></i> Pengaduan & Bantuan
            </a>
            <a href="{{ route('superadmin.reports') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('superadmin.reports') ? 'bg-[#6D0F1B] text-white font-semibold shadow' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-file-invoice-dollar w-4 text-[#C9A24B]"></i> Laporan, Voucher & Pengaturan
            </a>
        @else
            <a href="{{ route('reseller.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('reseller.dashboard') ? 'bg-[#6D0F1B] text-white font-semibold shadow' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-gauge w-4 text-[#C9A24B]"></i> Dashboard & Toko Saya
            </a>
            <a href="{{ route('reseller.products') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('reseller.products') ? 'bg-[#6D0F1B] text-white font-semibold shadow' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-ring w-4 text-[#C9A24B]"></i> Kelola Produk
            </a>
            <a href="{{ route('reseller.orders') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('reseller.orders') ? 'bg-[#6D0F1B] text-white font-semibold shadow' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-truck-fast w-4 text-[#C9A24B]"></i> Pesanan, Transaksi & Laporan
            </a>
            <a href="{{ route('chat.index', ['mode' => 'reseller']) }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('chat.index') ? 'bg-[#6D0F1B] text-white font-semibold shadow' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-comments w-4 text-[#C9A24B]"></i> Chat Customer
            </a>
            <a href="{{ route('reseller.warnings') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('reseller.warnings') ? 'bg-[#6D0F1B] text-white font-semibold shadow' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-circle-exclamation w-4 text-[#C9A24B]"></i> Halaman Peringatan
            </a>
            <a href="{{ route('reseller.settings') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('reseller.settings') ? 'bg-[#6D0F1B] text-white font-semibold shadow' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-ticket w-4 text-[#C9A24B]"></i> Voucher & Pengaturan Toko
            </a>
        @endif

        <hr class="border-white/10 my-3">
        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl hover:bg-white/10 text-[#C9A24B]">
            <i class="fa-solid fa-globe w-4"></i> Lihat Beranda Pearlys
        </a>
    </nav>

    <div class="p-4 border-t border-white/10">
        <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin keluar dari akun?')">
            @csrf
            <button class="w-full py-2.5 bg-white/10 hover:bg-red-700 text-rose-100 hover:text-white rounded-full text-xs font-semibold transition">
                <i class="fa-solid fa-right-from-bracket mr-2"></i>Keluar
            </button>
        </form>
    </div>
</aside>

{{-- Konten Utama --}}
<div class="flex-1 flex flex-col min-w-0">
    <header class="bg-white border-b border-[#EFE5DC] px-6 py-4 flex justify-between items-center">
        <h1 class="text-base font-bold text-[#6D0F1B]">@yield('page_title', 'Dashboard Pearlys')</h1>
        <div class="text-xs text-stone-500">Halo, <strong class="text-[#6D0F1B]">{{ auth()->user()->name }}</strong></div>
    </header>

    <main class="p-6 flex-1">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-xs mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl text-xs mb-4">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl text-xs mb-4">
                <ul class="list-disc pl-5">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
