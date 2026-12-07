<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pearlys — Super Admin Console')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAF6F1;
            color: #2B0A0F;
        }

        [x-cloak] {
            display: none !important;
        }

        @keyframes fadeOnly {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .anim-enter {
            animation: fadeOnly 0.3s ease;
        }

        .card-hover {
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px -10px rgba(100, 13, 25, 0.14);
        }
    </style>
</head>

<body class="min-h-screen flex">

<<<<<<< Updated upstream
    @php
    $badgePending = \App\Models\Store::where('status', 'pending')->count();
    $badgeComplaints = \App\Models\Complaint::where('status', '!=', 'resolved')->count();
    $badgeNotif = \App\Models\AppNotification::where('user_id', auth()->id())->where('is_read', false)->count();
    $initials = collect(explode(' ', auth()->user()->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
    @endphp
=======
@php
    $badgePending      = \App\Models\Store::where('status', 'pending')->count();
    $badgeStoreChanges = \App\Models\StoreChangeRequest::where('status', 'pending')->count();
    $badgeComplaints   = \App\Models\Complaint::where('status', '!=', 'resolved')->count();
    $badgeNotif        = \App\Models\AppNotification::where('user_id', auth()->id())->where('is_read', false)->count();
    $initials          = collect(explode(' ', auth()->user()->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
@endphp
>>>>>>> Stashed changes

    {{-- ================= SIDEBAR MAROON PERSIS DESAIN ================= --}}
    <aside class="w-64 bg-[#640D19] text-rose-100/85 flex flex-col shrink-0 min-h-screen sticky top-0 h-screen">
        {{-- Header Brand --}}
        <div class="px-5 py-5 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-[#842934] border border-white/15 flex items-center justify-center font-bold text-[#F3D19C] text-sm">SA</div>
            <div>
                <div class="text-white font-extrabold tracking-widest text-sm leading-none">PEARLYS</div>
                <div class="text-[11px] text-[#E6B8BE] mt-1">Super Admin Console</div>
            </div>
        </div>

        {{-- Menu Navigasi Super Admin --}}
        <nav class="flex-1 px-3 py-2 space-y-1 text-[13px] overflow-y-auto">
            <a href="{{ route('superadmin.dashboard') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('superadmin.dashboard') ? 'bg-[#4A0811] text-white font-semibold shadow-inner' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-table-cells-large w-4 text-center opacity-85"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('superadmin.verifikasi') }}"
                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('superadmin.verifikasi') ? 'bg-[#4A0811] text-white font-semibold shadow-inner' : 'hover:bg-white/10' }}">
                <span class="flex items-center gap-3"><i class="fa-solid fa-shield-check w-4 text-center opacity-85"></i>Verifikasi Seller</span>
                @if($badgePending > 0)
                <span class="bg-[#D4B46A] text-[#3A050C] text-[10px] font-extrabold px-2 py-0.5 rounded-full">{{ $badgePending }}</span>
                @endif
            </a>

<<<<<<< Updated upstream
            <a href="{{ route('superadmin.stores') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('superadmin.stores') ? 'bg-[#4A0811] text-white font-semibold shadow-inner' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-store w-4 text-center opacity-85"></i>
                <span>Kelola Seller & Toko</span>
            </a>
=======
        <a href="{{ route('superadmin.store_changes') }}"
           class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('superadmin.store_changes*') ? 'bg-[#4A0811] text-white font-semibold shadow-inner' : 'hover:bg-white/10' }}">
            <span class="flex items-center gap-3"><i class="fa-solid fa-pen-to-square w-4 text-center opacity-85"></i>Perbarui Data Seller</span>
            @if($badgeStoreChanges > 0)
                <span class="bg-[#D4B46A] text-[#3A050C] text-[10px] font-extrabold px-2 py-0.5 rounded-full">{{ $badgeStoreChanges }}</span>
            @endif
        </a>

        <a href="{{ route('superadmin.stores') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('superadmin.stores') ? 'bg-[#4A0811] text-white font-semibold shadow-inner' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-store w-4 text-center opacity-85"></i>
            <span>Kelola Seller & Toko</span>
        </a>
>>>>>>> Stashed changes

            <a href="{{ route('superadmin.categories') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('superadmin.categories') ? 'bg-[#4A0811] text-white font-semibold shadow-inner' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-shapes w-4 text-center opacity-85"></i>
                <span>Kelola Kategori</span>
            </a>

            <a href="{{ route('superadmin.blogs') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('superadmin.blogs') ? 'bg-[#4A0811] text-white font-semibold shadow-inner' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-newspaper w-4 text-center opacity-85"></i>
                <span>Kelola Blog</span>
            </a>

            <a href="{{ route('superadmin.content') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('superadmin.content*') ? 'bg-[#4A0811] text-white font-semibold shadow-inner' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-palette w-4 text-center opacity-85"></i>
                <span>Beranda &amp; Tentang Kami</span>
            </a>

            <a href="{{ route('superadmin.reports') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('superadmin.reports') ? 'bg-[#4A0811] text-white font-semibold shadow-inner' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-chart-column w-4 text-center opacity-85"></i>
                <span>Laporan Marketplace</span>
            </a>

            <a href="{{ route('superadmin.notifications') }}"
                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('superadmin.notifications') ? 'bg-[#4A0811] text-white font-semibold shadow-inner' : 'hover:bg-white/10' }}">
                <span class="flex items-center gap-3"><i class="fa-regular fa-bell w-4 text-center opacity-85"></i>Notifikasi</span>
                @if($badgeNotif > 0)
                <span class="bg-[#D4B46A] text-[#3A050C] text-[10px] font-extrabold px-2 py-0.5 rounded-full">{{ $badgeNotif }}</span>
                @endif
            </a>

            <a href="{{ route('superadmin.settings') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('superadmin.settings') ? 'bg-[#4A0811] text-white font-semibold shadow-inner' : 'hover:bg-white/10' }}">
                <i class="fa-solid fa-gear w-4 text-center opacity-85"></i>
                <span>Pengaturan</span>
            </a>

            <a href="{{ route('superadmin.help') }}"
                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('superadmin.help') ? 'bg-[#4A0811] text-white font-semibold shadow-inner' : 'hover:bg-white/10' }}">
                <span class="flex items-center gap-3"><i class="fa-solid fa-headset w-4 text-center opacity-85"></i>Pusat Bantuan</span>
                @if($badgeComplaints > 0)
                <span class="bg-[#D4B46A] text-[#3A050C] text-[10px] font-extrabold px-2 py-0.5 rounded-full">{{ $badgeComplaints }}</span>
                @endif
            </a>
        </nav>

        {{-- Profil & Logout Bawah Sidebar --}}
        <div class="p-4 border-t border-white/10 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-full bg-[#842934] border border-[#D4B46A]/40 text-[#F3D19C] font-bold text-xs flex items-center justify-center shrink-0">
                    {{ $initials }}
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</div>
                    <div class="text-[10px] text-rose-200/70">Super Admin</div>
                </div>
            </div>
            <form action="{{ route('superadmin.logout') }}" method="POST" onsubmit="return confirm('Keluar dari Konsol Super Admin?')">
                @csrf
                <button class="w-8 h-8 rounded-lg hover:bg-white/10 flex items-center justify-center text-rose-200 hover:text-white transition" title="Keluar">
                    <i class="fa-solid fa-right-from-bracket text-sm"></i>
                </button>
            </form>
        </div>
    </aside>

    {{-- ================= MAIN AREA ================= --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Top Header --}}
        <header x-data class="bg-white border-b border-[#EFE5DC] px-7 py-4 flex flex-wrap justify-between items-center gap-3">
            <div>
                <h1 class="text-xl font-extrabold text-[#2B0A0F]">@yield('page_title', 'Dashboard Super Admin')</h1>
                <p class="text-xs text-stone-500 mt-0.5">@yield('page_subtitle', 'Ringkasan aktivitas marketplace, pertumbuhan seller, dan antrean moderasi platform')</p>
            </div>
            <div class="flex items-center gap-2.5">
                @yield('header_actions')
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

</body>

</html>