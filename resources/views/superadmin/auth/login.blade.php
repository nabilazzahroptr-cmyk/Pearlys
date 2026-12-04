<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Super Admin — Pearlys Console</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .anim-up { animation: fadeSlideUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
        .anim-up-delay { opacity: 0; animation: fadeSlideUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) 0.12s forwards; }
        input:-webkit-autofill { -webkit-box-shadow: 0 0 0px 1000px #FAF6F1 inset; -webkit-text-fill-color: #3A050C; }
    </style>
</head>
<body class="min-h-screen grid lg:grid-cols-2 bg-[#FAF6F1]">

    {{-- ================= SISI KIRI: BRANDING MAROON ================= --}}
    <section class="relative bg-[#640D19] text-white p-8 md:p-14 flex flex-col justify-between overflow-hidden">
        {{-- Dekorasi Lingkaran Halus --}}
        <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-black/15 pointer-events-none"></div>
        <div class="absolute top-12 -right-20 w-64 h-64 rounded-full bg-white/5 pointer-events-none"></div>

        <div class="relative z-10 anim-up">
            <div class="flex items-center gap-3 mb-7">
                <div class="w-11 h-11 rounded-2xl bg-[#842934] border border-white/15 flex items-center justify-center font-bold text-[#F3D19C] text-lg shadow">P</div>
                <div>
                    <div class="font-extrabold tracking-widest text-base leading-none">PEARLYS</div>
                    <div class="text-xs text-rose-200/75 mt-1">Marketplace UMKM Platform</div>
                </div>
            </div>

            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#4A0811]/80 border border-white/15 text-xs text-[#F3D19C] font-medium mb-7">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Akses Khusus Pengelola Platform</span>
            </div>

            <h1 class="text-3xl md:text-[42px] font-extrabold leading-[1.18] tracking-tight max-w-lg">
                Pusat Kendali & Tata Kelola Marketplace UMKM
            </h1>

            <p class="text-sm text-rose-100/80 mt-5 max-w-md leading-relaxed">
                Kelola verifikasi mitra UMKM, moderasi produk lintas toko, pengawasan transaksi, penanganan pengaduan, hingga laporan pertumbuhan marketplace dalam satu konsol terpadu.
            </p>
        </div>

        <div class="relative z-10 mt-10 space-y-6 anim-up-delay">
            <div class="grid sm:grid-cols-2 gap-4 max-w-lg">
                <div class="bg-[#4D0912]/80 border border-white/10 rounded-2xl p-4 hover:bg-[#4D0912] transition">
                    <div class="text-xs font-bold text-[#F3D19C] mb-1">Role Guard</div>
                    <p class="text-xs text-rose-100/75 leading-relaxed">Hanya akun <strong class="text-white">Super Admin</strong> terotorisasi yang dapat masuk.</p>
                </div>
                <div class="bg-[#4D0912]/80 border border-white/10 rounded-2xl p-4 hover:bg-[#4D0912] transition">
                    <div class="text-xs font-bold text-[#F3D19C] mb-1">Audit Log Aktif</div>
                    <p class="text-xs text-rose-100/75 leading-relaxed">Setiap aksi verifikasi & moderasi tercatat otomatis.</p>
                </div>
            </div>

            <div class="text-[11px] text-rose-200/60">© 2026 PEARLYS Marketplace UMKM. Konsol Internal Super Admin.</div>
        </div>
    </section>

    {{-- ================= SISI KANAN: KARTU LOGIN ================= --}}
    <section class="flex items-center justify-center p-6 md:p-12">
        <div class="bg-white w-full max-w-[440px] rounded-[28px] shadow-xl border border-[#EFE5DC] p-8 md:p-9 anim-up"
             x-data="{ showPass: false }">

            <div class="flex items-start justify-between mb-6">
                <div>
                    <div class="text-[11px] font-bold tracking-[0.15em] text-[#9E424F] uppercase">AUTENTIKASI KONSOL</div>
                    <h2 class="text-2xl font-extrabold text-[#2B0A0F] mt-1">Masuk Super Admin</h2>
                </div>
                <div class="w-11 h-11 rounded-full bg-[#FAF0F1] text-[#6D0F1B] flex items-center justify-center">
                    <i class="fa-solid fa-user-shield text-lg"></i>
                </div>
            </div>

            {{-- Kotak Peringatan Role Guard --}}
            <div class="bg-[#FDF6E3] border border-[#EFE1BE] rounded-2xl p-3.5 text-xs text-[#6B4E16] flex gap-2.5 items-start mb-6 leading-relaxed">
                <i class="fa-solid fa-shield-halved mt-0.5 text-[#A57A25]"></i>
                <span>Portal ini dibatasi khusus untuk role <strong>Super Admin</strong>. Akun Seller UMKM dan Customer akan ditolak otomatis.</span>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-xl p-3 mb-4">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl p-3 mb-4">
                    <i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('superadmin.login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#3A050C] mb-1.5">Email Super Admin</label>
                    <div class="relative">
                        <i class="fa-regular fa-user absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 text-sm"></i>
                        <input type="email" name="email" value="{{ old('email', 'admin@pearlys.com') }}" required
                               placeholder="admin@pearlys.com"
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl pl-11 pr-4 py-3 text-sm text-stone-800 focus:outline-none focus:border-[#6D0F1B] transition">
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="text-xs font-bold text-[#3A050C]">Password</label>
                        <a href="{{ route('home') }}" class="text-[11px] font-semibold text-[#6D0F1B] hover:underline">Ke Beranda Publik</a>
                    </div>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 text-sm"></i>
                        <input :type="showPass ? 'text' : 'password'" name="password" required placeholder="••••••••••"
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl pl-11 pr-11 py-3 text-sm text-stone-800 focus:outline-none focus:border-[#6D0F1B] transition">
                        <button type="button" @click="showPass = !showPass" class="absolute right-4 top-1/2 -translate-y-1/2 text-stone-400 hover:text-[#6D0F1B]">
                            <i class="fa-regular" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <button class="w-full bg-[#640D19] hover:bg-[#4B0811] text-white py-3.5 rounded-full font-bold text-sm shadow-lg shadow-[#640D19]/20 transition transform hover:-translate-y-0.5 active:translate-y-0 mt-2">
                    Login ke Dashboard Super Admin <i class="fa-solid fa-arrow-right ml-1.5"></i>
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-[#F4EAE1] text-[11px] text-stone-400 flex justify-between">
                <span>Demo: <code class="text-[#6D0F1B]">admin@pearlys.com</code></span>
                <span>Pass: <code class="text-[#6D0F1B]">password</code></span>
            </div>
        </div>
    </section>

</body>
</html>