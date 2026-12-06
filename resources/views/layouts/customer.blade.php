<!DOCTYPE html>
<!-- scroll-smooth : Membuat perpindahan anchor (#tentang, #blog, #katalog) bergeser dengan halus -->
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- @yield('title') : Judul tab browser yang bisa diganti-ganti di tiap halaman -->
    <title>@yield('title', 'PEARLYS — Aksesoris & Perhiasan Mutiara')</title>

    <!-- Tailwind CSS (CDN), Alpine.js (untuk dropdown, galeri, & checkout), Font Awesome (ikon), & Google Fonts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Gaya dasar, class helper PEARLYS, & animasi teks iklan berjalan (marquee) -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAF6F1;
            color: #3A050C;
        }

        .font-brand {
            font-family: 'Playfair Display', serif;
        }

        .maroon-gradient {
            background: linear-gradient(135deg, #4B0811 0%, #6D0F1B 100%);
        }

        .btn-maroon {
            background-color: #6D0F1B;
            color: #fff;
        }

        .btn-maroon:hover {
            background-color: #520914;
        }

        .btn-gold {
            background-color: #C9A24B;
            color: #3A050C;
        }

        .btn-gold:hover {
            background-color: #b8913d;
        }

        /* Mencegah dropdown/modal Alpine berkedip sekilas saat halaman baru dimuat */
        [x-cloak] {
            display: none !important;
        }

        /* Animasi teks berjalan (marquee) untuk bar iklan di bawah navbar */
        @keyframes ticker-scroll {
            0% {
                transform: translateX(0%);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        /* Wadah teks iklan yang berjalan terus tanpa putus */
        .ticker-track {
            display: flex;
            width: max-content;
            animation: ticker-scroll 26s linear infinite;
        }

        /* Animasi otomatis berhenti sejenak saat kursor diarahkan ke teks iklan */
        .ticker-track:hover {
            animation-play-state: paused;
        }

        /* Animasi goyang lonceng notifikasi saat kursor diarahkan */
        @keyframes bellRing {
            0%, 100% { transform: rotate(0deg); }
            20% { transform: rotate(16deg); }
            40% { transform: rotate(-14deg); }
            60% { transform: rotate(10deg); }
            80% { transform: rotate(-8deg); }
        }
        .bell-btn:hover i {
            animation: bellRing 0.65s ease-in-out;
            display: inline-block;
            transform-origin: top center;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">
    @php
        $siteCms = \App\Models\MarketplaceSetting::getAllMap();
        $tickerItems = collect(json_decode($siteCms['ticker_items'] ?? '[]', true) ?: [])
            ->map(fn($t) => trim((string) $t))
            ->filter(fn($t) => $t !== '')
            ->values();
        $tickerIcons = ['fa-gem', 'fa-wand-magic-sparkles', 'fa-star', 'fa-ring'];
    @endphp

    {{-- =========================================================================
         NAVBAR UTAMA (STICKY DI ATAS LAYAR)
         x-data="{ mobileMenu: false }" dipakai untuk tombol menu garis 3 di layar HP
    ========================================================================= --}}
    <header x-data="{ mobileMenu: false }" class="bg-white border-b border-[#EFE5DC] sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 md:px-6 h-16 flex items-center justify-between gap-4">

            {{-- Logo Kiri (klik untuk kembali ke Beranda) --}}
            <a href="{{ route('home') }}" class="font-brand text-2xl font-bold tracking-[0.18em] text-[#6D0F1B]">
                PEARLYS
            </a>

            {{-- Menu Tengah (Desktop) — menu yang sedang aktif diberi warna marun & garis bawah emas --}}
            <nav class="hidden md:flex items-center gap-7 text-xs font-medium text-stone-600">
                <a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'text-[#6D0F1B] font-bold border-b-2 border-[#C9A24B] pb-1' : 'hover:text-[#6D0F1B]' }} transition">
                    Beranda
                </a>

                <!-- Mengarah ke halaman Katalog Produk (/produk) -->
                <a href="{{ route('products.index') }}"
                    class="{{ request()->routeIs('products.index', 'product.detail') ? 'text-[#6D0F1B] font-bold border-b-2 border-[#C9A24B] pb-1' : 'hover:text-[#6D0F1B]' }} transition">
                    Produk
                </a>

                <!-- Mengarah ke halaman Tentang Kami (/tentang-kami) -->
                <a href="{{ route('about') }}"
                    class="{{ request()->routeIs('about') ? 'text-[#6D0F1B] font-bold border-b-2 border-[#C9A24B] pb-1' : 'hover:text-[#6D0F1B]' }} transition">
                    Tentang Kami
                </a>

                <!-- Mengarah ke halaman Blog terpisah (/blog) -->
                <a href="{{ route('blog') }}"
                    class="{{ request()->routeIs('blog') ? 'text-[#6D0F1B] font-bold border-b-2 border-[#C9A24B] pb-1' : 'hover:text-[#6D0F1B]' }} transition">
                    Blog
                </a>

                <!-- Pesanan Saya langsung menuju /customer/pesanan (jika belum login otomatis diarahkan ke Login oleh Laravel) -->
                <a href="{{ route('customer.orders') }}"
                    class="{{ request()->routeIs('customer.orders', 'customer.orders.review.page', 'customer.orders.claim.page') ? 'text-[#6D0F1B] font-bold border-b-2 border-[#C9A24B] pb-1' : 'hover:text-[#6D0F1B]' }} transition">
                    Pesanan Saya
                </a>
            </nav>

            {{-- Aksi Kanan: Chat, Keranjang, Profil / Login & Register --}}
            <div class="flex items-center gap-3 text-xs">
                @auth
                {{-- Hitung jumlah barang real di keranjang & notifikasi belum dibaca untuk user yang login --}}
                @php
                $cartCount = \App\Models\Cart::where('user_id', auth()->id())
                ->whereHas('product', fn ($q) => $q->whereNotNull('image')->where('image', '!=', ''))
                ->sum('quantity');
                $customerNotifs = \App\Models\AppNotification::where('user_id', auth()->id())->latest()->take(20)->get();
                $unreadNotif = \App\Models\AppNotification::where('user_id', auth()->id())->where('is_read', false)->count();
                $userStore = \App\Models\Store::where('user_id', auth()->id())->first();
                $isActiveReseller = auth()->user()->role === 'reseller' || ($userStore && $userStore->status === 'approved');
                @endphp

                <!-- Ikon Chat Penjual -->
                <a href="{{ route('chat.index') }}" class="w-9 h-9 rounded-full border border-[#EAE0D5] flex items-center justify-center text-[#6D0F1B] hover:bg-[#FAF6F1] transition" title="Chat Penjual">
                    <i class="fa-regular fa-comment-dots"></i>
                </a>

                <!-- Ikon Lonceng Notifikasi Customer (sebelah Chat, dengan animasi goyang saat hover) -->
                <div x-data="{ openBell: false }" class="relative">
                    <button type="button" @click="openBell = !openBell"
                        class="bell-btn relative w-9 h-9 rounded-full border border-[#EAE0D5] bg-white hover:bg-[#FAF6F1] hover:border-[#6D0F1B]/40 flex items-center justify-center text-[#6D0F1B] transition cursor-pointer"
                        title="Notifikasi Anda">
                        <i class="fa-regular fa-bell text-sm"></i>
                        @if($unreadNotif > 0)
                        <span class="absolute -top-1 -right-1 min-w-[17px] h-[17px] px-1 rounded-full bg-[#B91C1C] text-white text-[10px] font-bold flex items-center justify-center shadow-sm">
                            {{ $unreadNotif > 99 ? '99+' : $unreadNotif }}
                        </span>
                        @endif
                    </button>

                    <!-- Dropdown Daftar Notifikasi Customer -->
                    <div x-show="openBell" x-cloak @click.away="openBell = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        class="absolute right-0 mt-2 w-80 sm:w-96 max-w-[90vw] bg-white rounded-2xl shadow-2xl border border-[#EFE5DC] overflow-hidden z-50">

                        <div class="bg-[#6D0F1B] text-white px-4 py-3 flex items-center justify-between gap-2">
                            <div>
                                <div class="text-xs font-extrabold">Notifikasi Anda</div>
                                <div class="text-[10px] text-rose-200/85">Update pesanan, pembayaran, &amp; balasan admin</div>
                            </div>
                            @if($unreadNotif > 0)
                            <form action="{{ route('customer.notif.read') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-[10px] bg-white/15 hover:bg-white/25 px-2.5 py-1 rounded-full font-semibold transition cursor-pointer">
                                    Tandai Dibaca
                                </button>
                            </form>
                            @endif
                        </div>

                        <div class="max-h-80 overflow-y-auto divide-y divide-[#F4EAE1] text-xs">
                            @forelse($customerNotifs as $n)
                            <div class="p-3.5 transition flex items-start justify-between gap-2.5 {{ $n->is_read ? 'bg-white hover:bg-[#FAF6F1]' : 'bg-[#FDF6EC] hover:bg-[#F8EFE2]' }}">
                                <a href="{{ $n->link ?: route('customer.orders') }}" class="flex items-start gap-3 flex-1 min-w-0">
                                    <div class="w-8 h-8 rounded-full {{ $n->type === 'warning' ? 'bg-[#9A5208]' : 'bg-[#6D0F1B]' }} text-white flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                                        <i class="fa-solid {{ $n->type === 'warning' ? 'fa-triangle-exclamation' : 'fa-bell' }} text-[11px]"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="font-extrabold text-[#2B1D14] flex items-center gap-1.5">
                                            <span class="truncate">{{ $n->title }}</span>
                                            @if(!$n->is_read)
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#B91C1C] shrink-0"></span>
                                            @endif
                                        </div>
                                        <p class="text-[11px] text-[#5C4A3E] mt-0.5 leading-relaxed">{{ $n->message }}</p>
                                        <div class="text-[10px] text-[#8E7D78] mt-1">{{ $n->created_at->diffForHumans() }}</div>
                                    </div>
                                </a>
                                <form action="{{ route('customer.notif.delete', $n->id) }}" method="POST" class="shrink-0">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-stone-400 hover:text-red-600 p-1 transition cursor-pointer" title="Hapus Notifikasi">
                                        <i class="fa-solid fa-xmark text-[11px]"></i>
                                    </button>
                                </form>
                            </div>
                            @empty
                            <div class="p-7 text-center text-stone-400 text-xs">
                                <i class="fa-regular fa-bell-slash text-lg mb-2 block opacity-50"></i>
                                Belum ada notifikasi terbaru.
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Ikon Keranjang Belanja + angka jumlah barang -->
                <a href="{{ route('customer.cart') }}" class="relative w-9 h-9 rounded-full bg-[#6D0F1B] text-white flex items-center justify-center hover:bg-[#520914] shadow-sm transition" title="Keranjang">
                    <i class="fa-solid fa-bag-shopping text-xs"></i>
                    @if($cartCount > 0)
                    <span class="absolute -top-1 -right-1 bg-[#C9A24B] text-[#3A050C] font-bold text-[10px] w-4 h-4 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>

                {{-- Ikon Profil Customer: klik langsung menuju Halaman Profil Customer (/customer/profil) --}}
                <a href="{{ route('customer.profile') }}"
                    class="relative w-9 h-9 rounded-full border {{ request()->routeIs('customer.profile') ? 'border-[#6D0F1B] bg-[#F4E9E3]' : 'border-[#EAE0D5] bg-[#FAF6F1] hover:border-[#6D0F1B]' }} flex items-center justify-center text-[#6D0F1B] transition overflow-hidden"
                    title="Profil Saya">
                    @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                    @else
                    <i class="fa-regular fa-user"></i>
                    @endif
                </a>
                @else
                {{-- Tampilan kanan jika pengunjung belum login --}}
                <div class="hidden sm:flex items-center gap-2 text-stone-600 font-medium mr-1">
                    <a href="{{ route('login') }}" class="hover:text-[#6D0F1B] transition">Login</a>
                    <span class="text-stone-300">/</span>
                    <a href="{{ route('register') }}" class="hover:text-[#6D0F1B] transition">Register</a>
                </div>
                <a href="{{ route('login') }}" class="w-9 h-9 rounded-full bg-[#6D0F1B] text-white flex items-center justify-center hover:bg-[#520914] transition" title="Keranjang">
                    <i class="fa-solid fa-bag-shopping text-xs"></i>
                </a>

                {{-- Dropdown Menu Profil untuk Pengunjung (Guest) --}}
                <div x-data="{ open: false }" class="relative">
                    <button type="button" @click="open = !open"
                        class="w-9 h-9 rounded-full border border-[#EAE0D5] hover:border-[#6D0F1B] flex items-center justify-center text-[#6D0F1B] transition"
                        title="Menu Akun">
                        <i class="fa-regular fa-user text-xs"></i>
                    </button>
                    <div x-show="open" x-cloak x-transition @click.away="open = false"
                        class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-[#EFE5DC] py-2 z-50 text-xs">
                        <a href="{{ route('login') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-[#FAF6F1] font-semibold">
                            <i class="fa-solid fa-right-to-bracket w-4 text-center text-[#6D0F1B]"></i>
                            <span>Masuk Akun</span>
                        </a>
                        <a href="{{ route('register') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-[#FAF6F1]">
                            <i class="fa-solid fa-user-plus w-4 text-center text-stone-500"></i>
                            <span>Daftar Akun</span>
                        </a>
                        <hr class="my-1 border-[#F4EAE1]">
                        <a href="{{ route('reseller.register') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-[#FAF6F1] text-[#6D0F1B] font-bold">
                            <i class="fa-solid fa-store w-4 text-center"></i>
                            <span>Daftar Seller</span>
                        </a>
                    </div>
                </div>
                @endauth

                {{-- Tombol Menu Mobile (hanya muncul di layar kecil / HP) --}}
                <button type="button" @click="mobileMenu = !mobileMenu"
                    class="md:hidden w-9 h-9 rounded-full border border-[#EAE0D5] flex items-center justify-center text-[#6D0F1B]"
                    aria-label="Buka Menu">
                    <i class="fa-solid fa-bars text-xs"></i>
                </button>
            </div>
        </div>

        {{-- Daftar Menu Mobile (muncul saat tombol garis 3 di HP diklik) --}}
        <div x-show="mobileMenu" x-cloak x-transition class="md:hidden bg-white border-t border-[#EFE5DC] px-4 py-3 space-y-2 text-xs font-medium text-stone-600">
            <a href="{{ route('home') }}" class="block py-1.5 {{ request()->routeIs('home') ? 'text-[#6D0F1B] font-bold' : '' }}">Beranda</a>
            <a href="{{ route('products.index') }}" class="block py-1.5 {{ request()->routeIs('products.index', 'product.detail') ? 'text-[#6D0F1B] font-bold' : '' }}">Produk</a>
            <a href="{{ route('about') }}" class="block py-1.5 {{ request()->routeIs('about') ? 'text-[#6D0F1B] font-bold' : '' }}">Tentang Kami</a>
            <a href="{{ route('blog') }}" class="block py-1.5 {{ request()->routeIs('blog') ? 'text-[#6D0F1B] font-bold' : '' }}">Blog</a>
            <a href="{{ route('customer.orders') }}" class="block py-1.5 {{ request()->routeIs('customer.orders', 'customer.orders.review.page', 'customer.orders.claim.page') ? 'text-[#6D0F1B] font-bold' : '' }}">Pesanan Saya</a>
        </div>

        {{-- =====================================================================
             TICKER BAR MAROON GELAP BERJALAN (100% DARI INPUTAN SUPER ADMIN)
             Hanya tampil jika Super Admin menambahkan minimal 1 teks berjalan.
        ===================================================================== --}}
        @if($tickerItems->isNotEmpty())
        <div class="bg-[#4B0811] text-[#F6E8D5] text-[11px] py-2 overflow-hidden">
            <div class="ticker-track">
                @for ($i = 0; $i < 2; $i++)
                    <div class="flex items-center gap-12 pr-12 whitespace-nowrap tracking-wide">
                        @foreach($tickerItems as $tIdx => $tText)
                            <span>
                                <i class="fa-solid {{ $tickerIcons[$tIdx % count($tickerIcons)] }} text-[#C9A24B] mr-1.5"></i>{{ $tText }}
                            </span>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
        @endif
    </header>

    {{-- =========================================================================
         NOTIFIKASI FLASH ALERT (DESAIN KARTU KREM-EMAS + IKON BULAT PEARLYS)
         Otomatis muncul saat backend mengirim pesan sukses, peringatan, atau error.
    ========================================================================= --}}
    @if(session('success') || session('error') || $errors->any())
    <div class="max-w-5xl mx-auto w-full px-4 md:px-6 mt-5 space-y-3">

        <!-- Notifikasi Sukses -->
        @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition
            class="bg-[#EFE8DC] border border-[#CEB696] rounded-[20px] px-5 py-4 flex items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-full bg-[#217852] text-white flex items-center justify-center shrink-0 shadow-sm">
                    <i class="fa-solid fa-check text-base"></i>
                </div>
                <div>
                    <div class="font-extrabold text-sm text-[#2B1D14]">Berhasil</div>
                    <p class="text-xs sm:text-[13px] text-[#5C4A3E] mt-0.5 leading-relaxed">{{ session('success') }}</p>
                </div>
            </div>
            <button type="button" @click="show = false" aria-label="Tutup notifikasi"
                class="text-[#7A6A65] hover:text-[#2B1D14] text-sm px-2 cursor-pointer transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        @endif

        <!-- Notifikasi Peringatan / Aksi Ditolak (Persis Desain Kartu Krem-Emas + Ikon Gembok Cokelat) -->
        @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-transition
            class="bg-[#EFE8DC] border border-[#CEB696] rounded-[20px] px-5 py-4 flex items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-full bg-[#9A5208] text-white flex items-center justify-center shrink-0 shadow-sm">
                    <i class="fa-solid fa-lock text-base"></i>
                </div>
                <div>
                    <div class="font-extrabold text-sm text-[#2B1D14]">Pemberitahuan Pesanan</div>
                    <p class="text-xs sm:text-[13px] text-[#5C4A3E] mt-0.5 leading-relaxed">{{ session('error') }}</p>
                </div>
            </div>
            <button type="button" @click="show = false" aria-label="Tutup notifikasi"
                class="text-[#7A6A65] hover:text-[#2B1D14] text-sm px-2 cursor-pointer transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        @endif

        <!-- Notifikasi Error Validasi Form -->
        @if($errors->any())
        <div x-data="{ show: true }" x-show="show" x-transition
            class="bg-[#EFE8DC] border border-[#CEB696] rounded-[20px] px-5 py-4 flex items-start justify-between gap-4 shadow-sm">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-full bg-[#680B16] text-white flex items-center justify-center shrink-0 shadow-sm mt-0.5">
                    <i class="fa-solid fa-circle-exclamation text-base"></i>
                </div>
                <div>
                    <div class="font-extrabold text-sm text-[#2B1D14]">Periksa Kembali Isian Formulir</div>
                    <ul class="list-disc pl-4 text-xs sm:text-[13px] text-[#5C4A3E] mt-1 space-y-0.5">
                        @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" @click="show = false" aria-label="Tutup notifikasi"
                class="text-[#7A6A65] hover:text-[#2B1D14] text-sm px-2 cursor-pointer transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        @endif

    </div>
    @endif

    {{-- =========================================================================
         AREA KONTEN UTAMA (Diisi otomatis oleh @section('content') tiap halaman)
    ========================================================================= --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- =========================================================================
         FOOTER MAROON GELAP 4 KOLOM (Diselaraskan dengan desain PEARLYS)
    ========================================================================= --}}
    <footer class="bg-[#4B0811] text-[#EBDAD0] mt-16 py-12 text-xs">
        <div class="max-w-7xl mx-auto px-4 md:px-6 grid sm:grid-cols-2 md:grid-cols-4 gap-8">

            <!-- Kolom 1: Brand & Deskripsi Singkat (dari Super Admin) -->
            <div>
                <div class="font-brand text-xl font-bold tracking-[0.15em] text-[#C9A24B] mb-2">PEARLYS</div>
                @if(!empty($siteCms['footer_since']))
                    <div class="text-[11px] font-semibold text-white mb-1">{{ $siteCms['footer_since'] }}</div>
                @endif
                @if(!empty($siteCms['footer_description']))
                    <p class="text-[11px] text-[#D8BEB1] leading-relaxed">{{ $siteCms['footer_description'] }}</p>
                @endif
            </div>

            <!-- Kolom 2: Menu Navigasi -->
            <div>
                <div class="font-bold text-white mb-3">Menu</div>
                <ul class="space-y-2 text-[#D8BEB1]">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-white transition">Produk</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white transition">Tentang Kami</a></li>
                    <li><a href="{{ route('blog') }}" class="hover:text-white transition">Blog</a></li>
                    <li><a href="{{ route('customer.orders') }}" class="hover:text-white transition">Pesanan Saya</a></li>
                    @if(auth()->check() && auth()->user()->role === 'reseller')
                    <li><a href="{{ route('reseller.dashboard') }}" class="hover:text-white transition">Dashboard Seller</a></li>
                    @else
                    <li><a href="{{ route('reseller.register') }}" class="hover:text-white transition">Daftar Seller</a></li>
                    @endif
                </ul>
            </div>

            <!-- Kolom 3: Kontak Usaha (dari Super Admin) -->
            <div>
                <div class="font-bold text-white mb-3">Kontak Usaha</div>
                <ul class="space-y-2 text-[#D8BEB1]">
                    @if(!empty($siteCms['footer_email']))
                        <li>Email: {{ $siteCms['footer_email'] }}</li>
                    @endif
                    @if(!empty($siteCms['footer_whatsapp']))
                        <li>WhatsApp: {{ $siteCms['footer_whatsapp'] }}</li>
                    @endif
                    @if(empty($siteCms['footer_email']) && empty($siteCms['footer_whatsapp']))
                        <li class="text-[#D8BEB1]/60 italic">Belum diatur oleh admin</li>
                    @endif
                </ul>
            </div>

            <!-- Kolom 4: Alamat (dari Super Admin) -->
            <div>
                <div class="font-bold text-white mb-3">Alamat</div>
                @if(!empty($siteCms['footer_address']))
                    <p class="text-[#D8BEB1] leading-relaxed whitespace-pre-line">{{ $siteCms['footer_address'] }}</p>
                @else
                    <p class="text-[#D8BEB1]/60 italic">Belum diatur oleh admin</p>
                @endif
            </div>
        </div>
    </footer>
</body>

</html>