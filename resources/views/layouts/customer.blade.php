<!DOCTYPE html>
<!-- scroll-smooth : Membuat perpindahan anchor (#tentang, #blog, #katalog) bergeser dengan halus -->
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- @yield('title') : Judul tab browser yang bisa diganti-ganti di tiap halaman -->
    <title>@yield('title', 'PEARLYS — Aksesoris & Perhiasan Mutiara 18K')</title>

    <!-- Tailwind CSS (CDN), Alpine.js (untuk dropdown, galeri, & modal blog), Font Awesome (ikon), & Google Fonts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Gaya dasar & class helper bawaan tema PEARLYS -->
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
    </style>
</head>

<body class="min-h-screen flex flex-col">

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

                <!-- Pesanan Saya tetap tampil di navbar (kalau belum login diarahkan ke halaman Login) -->
                <a href="{{ auth()->check() ? route('customer.orders') : route('login') }}"
                    class="{{ request()->routeIs('customer.orders') ? 'text-[#6D0F1B] font-bold border-b-2 border-[#C9A24B] pb-1' : 'hover:text-[#6D0F1B]' }} transition">
                    Pesanan Saya
                </a>
            </nav>

            {{-- Aksi Kanan: Chat, Keranjang, Profil / Login & Register --}}
            <div class="flex items-center gap-3 text-xs">
                @auth
                {{-- Hitung jumlah barang di keranjang & notifikasi belum dibaca untuk user yang login --}}
                @php
                $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
                $unreadNotif = \App\Models\AppNotification::where('user_id', auth()->id())->where('is_read', false)->count();
                $userStore = \App\Models\Store::where('user_id', auth()->id())->first();
                $isActiveReseller = auth()->user()->role === 'reseller' || ($userStore && $userStore->status === 'approved');
                @endphp

                <!-- Ikon Chat Penjual -->
                <a href="{{ route('chat.index') }}" class="w-9 h-9 rounded-full border border-[#EAE0D5] flex items-center justify-center text-[#6D0F1B] hover:bg-[#FAF6F1] transition" title="Chat Penjual">
                    <i class="fa-regular fa-comment-dots"></i>
                </a>

                <!-- Ikon Keranjang Belanja + angka jumlah barang -->
                <a href="{{ route('customer.cart') }}" class="relative w-9 h-9 rounded-full bg-[#6D0F1B] text-white flex items-center justify-center hover:bg-[#520914] shadow-sm transition" title="Keranjang">
                    <i class="fa-solid fa-bag-shopping text-xs"></i>
                    @if($cartCount > 0)
                    <span class="absolute -top-1 -right-1 bg-[#C9A24B] text-[#3A050C] font-bold text-[10px] w-4 h-4 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>

                {{-- Dropdown Menu Profil (Alpine.js) --}}
                <div x-data="{ open: false }" class="relative">
                    <button type="button" @click="open = !open"
                        class="relative w-9 h-9 rounded-full border border-[#EAE0D5] bg-[#FAF6F1] hover:border-[#6D0F1B] flex items-center justify-center text-[#6D0F1B] transition"
                        title="Menu Profil">
                        <i class="fa-regular fa-user"></i>
                        @if($unreadNotif > 0)
                        <span class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 bg-red-600 rounded-full border border-white"></span>
                        @endif
                    </button>

                    <div x-show="open" x-cloak x-transition @click.away="open = false"
                        class="absolute right-0 mt-2 w-60 bg-white rounded-2xl shadow-xl border border-[#EFE5DC] py-2 z-50 text-xs">
                        <div class="px-4 py-2.5 border-b border-[#F4EAE1]">
                            <div class="font-bold text-[#6D0F1B] truncate">{{ auth()->user()->name }}</div>
                            <div class="text-[10px] text-stone-400 uppercase mt-0.5">{{ auth()->user()->role }}</div>
                        </div>

                        {{-- Menu Khusus Role / Reseller --}}
                        @if(auth()->user()->role === 'superadmin')
                        <a href="{{ route('superadmin.dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 hover:bg-[#FAF6F1] text-[#6D0F1B] font-bold">
                            <i class="fa-solid fa-gauge w-4 text-center"></i>
                            <span>Dashboard SuperAdmin</span>
                        </a>
                        @elseif($isActiveReseller)
                        <a href="{{ route('reseller.dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 hover:bg-[#FAF6F1] text-[#6D0F1B] font-bold">
                            <i class="fa-solid fa-store w-4 text-center"></i>
                            <span>Dashboard Reseller</span>
                        </a>
                        @else
                        <a href="{{ route('reseller.register') }}" class="flex items-center justify-between px-4 py-2.5 hover:bg-[#FAF6F1] text-[#6D0F1B] font-bold">
                            <span class="flex items-center gap-2">
                                <i class="fa-solid fa-store w-4 text-center"></i>
                                <span>Daftar Reseller</span>
                            </span>
                            @if($userStore && $userStore->status === 'pending')
                            <span class="px-2 py-0.5 rounded-full bg-[#F5EDD6] text-[#8A6213] text-[10px] font-bold">Pending</span>
                            @elseif($userStore && in_array($userStore->status, ['revision', 'rejected']))
                            <span class="px-2 py-0.5 rounded-full bg-[#F9DDE1] text-[#9B1C31] text-[10px] font-bold">Revisi</span>
                            @endif
                        </a>
                        @endif

                        <hr class="my-1 border-[#F4EAE1]">

                        <a href="{{ route('customer.orders') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-[#FAF6F1]">
                            <i class="fa-solid fa-box w-4 text-center text-stone-500"></i>
                            <span>Pesanan Saya</span>
                        </a>
                        <a href="{{ route('customer.addresses') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-[#FAF6F1]">
                            <i class="fa-solid fa-location-dot w-4 text-center text-stone-500"></i>
                            <span>Alamat Pengiriman</span>
                        </a>
                        <a href="{{ route('customer.vouchers.info') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-[#FAF6F1]">
                            <i class="fa-solid fa-ticket w-4 text-center text-stone-500"></i>
                            <span>Voucher &amp; Promo</span>
                        </a>
                        <a href="{{ route('customer.help') }}" class="flex items-center justify-between px-4 py-2 hover:bg-[#FAF6F1]">
                            <span class="flex items-center gap-2">
                                <i class="fa-solid fa-bell w-4 text-center text-stone-500"></i>
                                <span>Bantuan &amp; Notifikasi</span>
                            </span>
                            @if($unreadNotif > 0)
                            <span class="bg-[#6D0F1B] text-white px-1.5 py-0.5 rounded-full text-[10px] font-bold">{{ $unreadNotif }}</span>
                            @endif
                        </a>

                        <hr class="my-1 border-[#F4EAE1]">

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="w-full text-left flex items-center gap-2 px-4 py-2 text-red-600 hover:bg-red-50 font-semibold">
                                <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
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
                            <span>Daftar Reseller</span>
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
            <a href="{{ auth()->check() ? route('customer.orders') : route('login') }}" class="block py-1.5 {{ request()->routeIs('customer.orders') ? 'text-[#6D0F1B] font-bold' : '' }}">Pesanan Saya</a>
        </div>

        {{-- Ticker Bar Maroon Gelap di bawah Navbar --}}
        <div class="bg-[#4B0811] text-[#F6E8D5] text-[11px] py-2 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 flex flex-wrap justify-center md:justify-between items-center gap-4 tracking-wide">
                <span><i class="fa-solid fa-gem text-[#C9A24B] mr-1.5"></i>Necklace • Kalung Mutiara 18K — Diskon 15%</span>
                <span class="hidden sm:inline"><i class="fa-solid fa-wand-magic-sparkles text-[#C9A24B] mr-1.5"></i>Bracelet • Gelang Rantai Mutiara Air Tawar</span>
                <span class="hidden md:inline"><i class="fa-solid fa-star text-[#C9A24B] mr-1.5"></i>Earrings • Anting Pita &amp; Baroque Drops Baru</span>
                <span class="hidden lg:inline"><i class="fa-solid fa-ring text-[#C9A24B] mr-1.5"></i>Rings • Cincin Crimson Garnet Best Seller</span>
            </div>
        </div>
    </header>

    {{-- =========================================================================
         NOTIFIKASI FLASH ALERT (Pesan sukses / error dari backend setelah aksi)
    ========================================================================= --}}
    <div class="max-w-7xl mx-auto w-full px-4 md:px-6 mt-4">
        @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-xs mb-2">
            <i class="fa-solid fa-circle-check mr-1.5"></i>{{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl text-xs mb-2">
            <i class="fa-solid fa-circle-exclamation mr-1.5"></i>{{ session('error') }}
        </div>
        @endif
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl text-xs mb-2">
            <ul class="list-disc pl-5">@foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach</ul>
        </div>
        @endif
    </div>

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

            <!-- Kolom 1: Brand -->
            <div>
                <div class="font-brand text-xl font-bold tracking-[0.15em] text-[#C9A24B] mb-2">PEARLYS</div>
                <p class="text-[11px] text-[#D8BEB1] leading-relaxed">
                    Since 2024.<br>
                    Mutiara air tawar &amp; perhiasan berlapis emas 18K.
                </p>
            </div>

            <!-- Kolom 2: Menu Navigasi -->
            <div>
                <div class="font-bold text-white mb-3">Menu</div>
                <ul class="space-y-2 text-[#D8BEB1]">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-white transition">Produk</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white transition">Tentang Kami</a></li>
                    <li><a href="{{ route('blog') }}" class="hover:text-white transition">Blog</a></li>
                    <li><a href="{{ auth()->check() ? route('customer.orders') : route('login') }}" class="hover:text-white transition">Pesanan Saya</a></li>
                    @if(auth()->check() && auth()->user()->role === 'reseller')
                    <li><a href="{{ route('reseller.dashboard') }}" class="hover:text-white transition">Dashboard Reseller</a></li>
                    @else
                    <li><a href="{{ route('reseller.register') }}" class="hover:text-white transition">Daftar Reseller UMKM</a></li>
                    @endif
                </ul>
            </div>

            <!-- Kolom 3: Kontak Usaha -->
            <div>
                <div class="font-bold text-white mb-3">Kontak Usaha</div>
                <ul class="space-y-2 text-[#D8BEB1]">
                    <li>Instagram: @pearlys.atelier</li>
                    <li>Email: hello@pearlys.id</li>
                    <li>WhatsApp: +62 812-3456-7890</li>
                </ul>
            </div>

            <!-- Kolom 4: Alamat sesuai desain -->
            <div>
                <div class="font-bold text-white mb-3">Alamat</div>
                <p class="text-[#D8BEB1] leading-relaxed">
                    GVWQ+2X3, Sumbul, Kec. Sinembah Tj. Muda Hilir,
                    Kabupaten Deli Serdang, Sumatera Utara 20363
                </p>
            </div>
        </div>
    </footer>
</body>

</html>