<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Mitra Seller UMKM — PEARLYS Marketplace</title>

    <!-- Tailwind CSS (CDN), Alpine.js (interaksi stepper & preview dokumen), Font Awesome, & Plus Jakarta Sans -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Gaya dasar PEARLYS & animasi muncul halus -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAF5F0;
            color: #231012;
        }

        [x-cloak] {
            display: none !important;
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .anim-card {
            animation: fadeSlideUp 0.4s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* Menjaga warna input krem lembut tetap rapi saat browser melakukan autofill */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0px 1000px #FAF6F0 inset;
            -webkit-text-fill-color: #231012;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">

    {{-- =========================================================================
         1. HEADER ATAS BERSIH (LOGO PEARLYS MARKETPLACE & TOMBOL MASUK SELLER)
    ========================================================================= --}}
    <header class="bg-white border-b border-[#EFE5DC] sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">

            <!-- Kiri: Ikon Kotak Marun "P" + Judul PEARLYS Marketplace -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl bg-[#680B16] text-white font-extrabold text-sm flex items-center justify-center shadow-sm group-hover:bg-[#4F0811] transition shrink-0">
                    P
                </div>
                <div class="leading-tight">
                    <div class="font-extrabold text-sm sm:text-[15px] text-[#231012] tracking-tight">
                        PEARLYS Marketplace
                    </div>
                    <div class="text-[11px] text-[#8E7D78] font-medium">
                        @if($existingStore)
                        Status Verifikasi UMKM • #UMKM-{{ $existingStore->created_at ? $existingStore->created_at->format('Y') : date('Y') }}-{{ str_pad($existingStore->id, 3, '0', STR_PAD_LEFT) }}
                        @else
                        Pendaftaran Mitra Seller UMKM
                        @endif
                    </div>
                </div>
            </a>

            <!-- Kanan: Teks & Tombol Pill "Masuk Seller" / "Kembali ke Beranda" -->
            <div class="flex items-center gap-3 text-xs">
                @guest
                <span class="hidden sm:inline text-[#7A6A65] font-medium">Sudah punya akun toko?</span>
                <a href="{{ route('login') }}"
                    class="border border-[#DFD2C9] hover:border-[#680B16] bg-white hover:bg-[#FAF5F0] text-[#231012] hover:text-[#680B16] font-bold px-4 py-2 rounded-full transition">
                    Masuk Seller
                </a>
                @else
                <span class="hidden sm:inline text-[#7A6A65] font-medium">Masuk sebagai <strong class="text-[#680B16]">{{ auth()->user()->name }}</strong></span>
                <a href="{{ route('home') }}"
                    class="border border-[#DFD2C9] hover:border-[#680B16] bg-white hover:bg-[#FAF5F0] text-[#231012] hover:text-[#680B16] font-bold px-4 py-2 rounded-full transition">
                    Kembali ke Beranda
                </a>
                @endguest
            </div>
        </div>
    </header>

    {{-- =========================================================================
         2. AREA KONTEN UTAMA (NOTIFIKASI + KARTU STATUS + FORM 2 KOLOM)
    ========================================================================= --}}
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-6"
        x-data="{ showResubmitForm: {{ (!$existingStore || $errors->any()) ? 'true' : 'false' }} }">

        <!-- Notifikasi Sukses / Error Validasi dari Backend -->
        @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition
            class="bg-[#EFE8DC] border border-[#CEB696] rounded-[20px] px-5 py-4 flex items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-full bg-[#217852] text-white flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div>
                    <div class="font-extrabold text-sm text-[#2B1D14]">Pengajuan Berhasil Dikirim</div>
                    <p class="text-xs text-[#5C4A3E] mt-0.5">{{ session('success') }}</p>
                </div>
            </div>
            <button type="button" @click="show = false" class="text-[#7A6A65] hover:text-[#2B1D14] cursor-pointer px-1">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        @endif

        @if($errors->any())
        <div x-data="{ show: true }" x-show="show" x-transition
            class="bg-[#FDECEF] border border-[#E5B8BE] rounded-[20px] px-5 py-4 flex items-start justify-between gap-4 shadow-sm">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-full bg-[#680B16] text-white flex items-center justify-center shrink-0 mt-0.5">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div>
                    <div class="font-extrabold text-sm text-[#680B16]">Periksa Kembali Data Pendaftaran</div>
                    <ul class="list-disc pl-4 text-xs text-[#7A202D] mt-1 space-y-0.5">
                        @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" @click="show = false" class="text-[#8E1B2A] hover:text-[#680B16] cursor-pointer px-1">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        @endif

        {{-- =====================================================================
             3. KARTU STATUS VERIFIKASI UMKM (SESUAI DESAIN FIGMA)
             Menampilkan status Disetujui (approved), Menunggu (pending), atau
             Ditolak / Perlu Perbaikan (rejected / revision / inactive).
        ===================================================================== --}}
        @if($existingStore)

        {{-- Status 1: Disetujui / Toko Aktif (PERSIS DESAIN FIGMA) --}}
        @if($existingStore->status === 'approved')
        <div class="max-w-3xl mx-auto space-y-5 anim-card">
            <!-- Kartu 1: Kartu Putih Utama Status Disetujui & Toko Aktif -->
            <div class="bg-white rounded-[24px] border border-[#EFE5DC] shadow-[0_14px_34px_rgba(58,5,12,0.08)] p-6 sm:p-8">

                <!-- Baris Atas: Ikon Lencana Hijau + Badge + Judul + Tombol Masuk Dashboard Seller -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <!-- Lingkaran Hijau Tua + Ikon Lencana Centang Putih -->
                        <div class="w-14 h-14 rounded-full bg-[#216E4E] text-white flex items-center justify-center text-xl shadow-sm shrink-0">
                            <span class="relative inline-flex items-center justify-center">
                                <i class="fa-solid fa-certificate text-white text-2xl"></i>
                                <i class="fa-solid fa-check text-[#216E4E] text-[11px] absolute"></i>
                            </span>
                        </div>
                        <div>
                            <!-- Badge Pill Hijau Tua -->
                            <span class="inline-block px-3.5 py-1 rounded-full bg-[#216E4E] text-white text-[10px] font-bold tracking-wide">
                                Disetujui Super Admin • Toko Aktif
                            </span>
                            <!-- Judul Utama Status Disetujui -->
                            <h1 class="text-xl sm:text-[22px] font-extrabold text-[#231012] mt-1.5 leading-snug tracking-tight max-w-md">
                                Selamat! Toko UMKM Anda Sudah Aktif
                            </h1>
                        </div>
                    </div>

                    <!-- Tombol Pill Marun: Masuk Dashboard Seller -->
                    <a href="{{ route('reseller.dashboard') }}"
                        class="px-6 py-3 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold shadow-[0_8px_18px_rgba(104,11,22,0.28)] transition flex items-center gap-2 shrink-0">
                        <i class="fa-solid fa-table-cells-large text-xs"></i>
                        <span>Masuk Dashboard Seller</span>
                    </a>
                </div>

                <!-- Garis Pemisah Tipis -->
                <hr class="border-[#EFE5DC] my-6">

                <!-- 3 Tahap Progres Verifikasi (Semua Aktif & Terverifikasi) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Tahap 1: Data Terkirim -->
                    <div class="bg-[#F6EFEA] rounded-[16px] p-4 flex items-start gap-3">
                        <span class="w-5 h-5 rounded-full bg-[#216E4E] text-white flex items-center justify-center text-[10px] mt-0.5 shrink-0">
                            <i class="fa-solid fa-check"></i>
                        </span>
                        <div>
                            <div class="font-bold text-xs text-[#231012]">1. Data Terkirim</div>
                            <div class="text-[11px] text-[#7A6A65] mt-0.5">{{ $existingStore->created_at->format('d M Y, H:i') }} WIB</div>
                        </div>
                    </div>

                    <!-- Tahap 2: Review Super Admin -->
                    <div class="bg-[#F6EFEA] rounded-[16px] p-4 flex items-start gap-3">
                        <span class="w-5 h-5 rounded-full bg-[#216E4E] text-white flex items-center justify-center text-[10px] mt-0.5 shrink-0">
                            <i class="fa-solid fa-check"></i>
                        </span>
                        <div>
                            <div class="font-bold text-xs text-[#231012]">2. Review Super Admin</div>
                            <div class="text-[11px] text-[#7A6A65] mt-0.5">Dokumen KTP &amp; NIB valid</div>
                        </div>
                    </div>

                    <!-- Tahap 3: Toko Aktif (Hijau Lembut Berbingkai) -->
                    <div class="bg-[#EAF3EE] border border-[#A8CEBA] rounded-[16px] p-4 flex items-start gap-3">
                        <i class="fa-solid fa-store text-[#216E4E] text-sm mt-0.5 shrink-0"></i>
                        <div>
                            <div class="font-bold text-xs text-[#216E4E]">3. Toko Aktif</div>
                            <div class="text-[11px] text-[#4E6B5D] mt-0.5">Akses penuh dibuka</div>
                        </div>
                    </div>
                </div>

                <!-- Kotak Ringkasan Identitas Toko di Dalam Kartu Utama (Warna Blush Lembut) -->
                <div class="mt-5 bg-[#F4EAE4] rounded-[18px] px-5 py-4 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-[14px] bg-[#EFE3DC] border border-[#E2D2C9] flex items-center justify-center font-extrabold text-[#680B16] text-base overflow-hidden shrink-0">
                        @if($existingStore->logo)
                        <img src="{{ asset('storage/' . $existingStore->logo) }}" alt="{{ $existingStore->store_name }}" class="w-full h-full object-cover">
                        @else
                        {{ strtoupper(substr($existingStore->store_name, 0, 1)) }}
                        @endif
                    </div>
                    <div class="min-w-0">
                        <div class="font-extrabold text-sm sm:text-base text-[#231012] flex items-center gap-1.5">
                            <span class="truncate">{{ $existingStore->store_name }}</span>
                            <i class="fa-solid fa-circle-check text-[#216E4E] text-xs shrink-0"></i>
                        </div>
                        <div class="text-xs text-[#7A6A65] mt-0.5 truncate">
                            {{ $existingStore->category_name }} • {{ $existingStore->city }}, {{ $existingStore->province }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kartu 2: Strip Fitur Seller yang Kini Terbuka (3 Kolom) -->
            <div class="bg-white rounded-[20px] border border-[#EFE5DC] shadow-[0_10px_28px_rgba(58,5,12,0.07)] px-6 sm:px-8 py-5">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Fitur 1: Kelola Produk Terbuka -->
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-box-archive text-[#680B16] text-sm mt-0.5 shrink-0"></i>
                        <div>
                            <div class="text-xs font-extrabold text-[#231012]">Kelola Produk Terbuka</div>
                            <p class="text-[11px] text-[#7A6A65] mt-1 leading-relaxed">
                                Unggah katalog produk &amp; atur stok toko Anda.
                            </p>
                        </div>
                    </div>

                    <!-- Fitur 2: Terima Pesanan & Resi -->
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-bag-shopping text-[#680B16] text-sm mt-0.5 shrink-0"></i>
                        <div>
                            <div class="text-xs font-extrabold text-[#231012]">Terima Pesanan &amp; Resi</div>
                            <p class="text-[11px] text-[#7A6A65] mt-1 leading-relaxed">
                                Proses order masuk dan input nomor resi kurir.
                            </p>
                        </div>
                    </div>

                    <!-- Fitur 3: Laporan Penjualan -->
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-chart-simple text-[#680B16] text-sm mt-0.5 shrink-0"></i>
                        <div>
                            <div class="text-xs font-extrabold text-[#231012]">Laporan Penjualan</div>
                            <p class="text-[11px] text-[#7A6A65] mt-1 leading-relaxed">
                                Pantau omzet harian, mingguan, dan bulanan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Status 2: Pending / Sedang Ditinjau Super Admin (PERSIS DESAIN FIGMA) --}}
        @elseif($existingStore->status === 'pending')
        <div class="max-w-3xl mx-auto space-y-5 anim-card" x-data="{ refreshing: false }">

            <!-- Kartu 1: Kartu Putih Utama Status Verifikasi Pending -->
            <div class="bg-white rounded-[24px] border border-[#EFE5DC] shadow-[0_14px_34px_rgba(58,5,12,0.08)] p-6 sm:p-8">

                <!-- Baris Atas: Ikon Jam Pasir Emas + Badge + Judul + Estimasi 1x24 jam -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <!-- Lingkaran Emas Lembut + Ikon Jam Pasir -->
                        <div class="w-14 h-14 rounded-full bg-[#EFE2BE] text-[#6E4D12] flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-hourglass-half"></i>
                        </div>
                        <div>
                            <!-- Badge Pill Emas Lembut -->
                            <span class="inline-block px-3.5 py-1 rounded-full bg-[#F3E6C2] text-[#7A5612] text-[11px] font-bold">
                                Menunggu Verifikasi Super Admin
                            </span>
                            <!-- Judul Utama Status -->
                            <h1 class="text-xl sm:text-[22px] font-extrabold text-[#231012] mt-1.5 leading-tight tracking-tight">
                                Pendaftaran Toko Sedang Ditinjau
                            </h1>
                        </div>
                    </div>

                    <!-- Estimasi Waktu Verifikasi (klik untuk cek / refresh status terbaru) -->
                    <button type="button"
                        @click="refreshing = true; setTimeout(() => window.location.reload(), 250)"
                        title="Klik untuk memperbarui status verifikasi"
                        class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#8E7D78] hover:text-[#680B16] transition cursor-pointer">
                        <span>Estimasi: 1×24 jam</span>
                        <i class="fa-solid fa-arrows-rotate text-[10px]" :class="refreshing ? 'animate-spin text-[#680B16]' : ''"></i>
                    </button>
                </div>

                <!-- Garis Pemisah Tipis -->
                <hr class="border-[#EFE5DC] my-6">

                <!-- Banner Pemberitahuan Blush Merah Muda: Fitur Seller Terkunci Sementara -->
                <div class="bg-[#F4E1E4] border border-[#EBCFD4] rounded-[16px] px-5 py-4 flex items-center gap-3.5">
                    <i class="fa-solid fa-lock text-[#680B16] text-base shrink-0"></i>
                    <p class="text-xs text-[#5E2831] leading-relaxed">
                        Fitur <strong class="font-extrabold text-[#47161E]">Dashboard Seller</strong>,
                        <strong class="font-extrabold text-[#47161E]">Kelola Produk</strong>, dan
                        <strong class="font-extrabold text-[#47161E]">Kelola Pesanan</strong>
                        terkunci sementara hingga Super Admin menyetujui pendaftaran Anda.
                    </p>
                </div>

                <!-- 3 Langkah Progres Verifikasi -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-5">
                    <!-- Tahap 1: Data Terkirim (Selesai - Centang Hijau) -->
                    <div class="bg-[#F6EFEA] rounded-[16px] p-4 flex items-start gap-3">
                        <span class="w-5 h-5 rounded-full bg-[#217852] text-white flex items-center justify-center text-[10px] mt-0.5 shrink-0">
                            <i class="fa-solid fa-check"></i>
                        </span>
                        <div>
                            <div class="font-bold text-xs text-[#231012]">1. Data Terkirim</div>
                            <div class="text-[11px] text-[#7A6A65] mt-0.5">{{ $existingStore->created_at->format('d M Y, H:i') }} WIB</div>
                        </div>
                    </div>

                    <!-- Tahap 2: Review Super Admin (Aktif - Kartu Krem-Emas Berbingkai) -->
                    <div class="bg-[#F9F0D8] border border-[#D4B465] rounded-[16px] p-4 flex items-start gap-3">
                        <span class="w-5 h-5 rounded-full border-[1.5px] border-[#9A6E1C] text-[#9A6E1C] flex items-center justify-center text-[9px] mt-0.5 shrink-0">
                            <i class="fa-solid fa-ellipsis"></i>
                        </span>
                        <div>
                            <div class="font-bold text-xs text-[#231012]">2. Review Super Admin</div>
                            <div class="text-[11px] text-[#6E5C45] mt-0.5">Pemeriksaan KTP &amp; NIB</div>
                        </div>
                    </div>

                    <!-- Tahap 3: Toko Aktif (Belum Aktif - Abu Lembut) -->
                    <div class="bg-[#F6F2EE] rounded-[16px] p-4 flex items-start gap-3 opacity-65">
                        <i class="fa-solid fa-store text-[#9A8B86] text-sm mt-0.5 shrink-0"></i>
                        <div>
                            <div class="font-bold text-xs text-[#7A6A65]">3. Toko Aktif</div>
                            <div class="text-[11px] text-[#9A8B86] mt-0.5">Siap jual produk</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kartu 2: Kartu Ringkasan 4 Kolom Data Pengajuan (Nama Pemilik, Nama Toko, Kategori, Kota & Provinsi) -->
            <div class="bg-white rounded-[20px] border border-[#EFE5DC] shadow-[0_10px_28px_rgba(58,5,12,0.07)] px-6 sm:px-8 py-5">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                    <div>
                        <div class="text-[11px] text-[#8E7D78] font-medium">Nama Pemilik</div>
                        <div class="text-xs sm:text-[13px] font-extrabold text-[#231012] mt-1">{{ auth()->user()->name }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] text-[#8E7D78] font-medium">Nama Toko</div>
                        <div class="text-xs sm:text-[13px] font-extrabold text-[#231012] mt-1">{{ $existingStore->store_name }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] text-[#8E7D78] font-medium">Kategori Usaha</div>
                        <div class="text-xs sm:text-[13px] font-extrabold text-[#231012] mt-1">{{ $existingStore->category_name }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] text-[#8E7D78] font-medium">Kota &amp; Provinsi</div>
                        <div class="text-xs sm:text-[13px] font-extrabold text-[#231012] mt-1">{{ $existingStore->city }}, {{ $existingStore->province }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Status 3: Ditolak / Perlu Perbaikan / Nonaktif (PERSIS DESAIN FIGMA) --}}
        @else
        <div class="max-w-3xl mx-auto space-y-5 anim-card">

            <!-- Kartu 1: Kartu Putih Utama Status Ditolak / Perlu Perbaikan Data -->
            <div class="bg-white rounded-[24px] border border-[#EFE5DC] shadow-[0_14px_34px_rgba(58,5,12,0.08)] p-6 sm:p-8">

                <!-- Baris Atas: Ikon Perisai Merah + Badge + Judul + Tombol Perbaiki Data & Ajukan Ulang -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <!-- Lingkaran Merah + Ikon Perisai Silang Putih -->
                        <div class="w-14 h-14 rounded-full bg-[#B91C1C] text-white flex items-center justify-center shadow-sm shrink-0">
                            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                <path d="M9.5 9.5l5 5"></path>
                                <path d="M14.5 9.5l-5 5"></path>
                            </svg>
                        </div>
                        <div>
                            <!-- Badge Pill Merah -->
                            <span class="inline-block px-3.5 py-1 rounded-full bg-[#B91C1C] text-white text-[10px] font-bold tracking-wide">
                                {{ $existingStore->status === 'inactive' ? 'Toko Dinonaktifkan' : ($existingStore->status === 'revision' ? 'Perlu Perbaikan Dokumen' : 'Ditolak Super Admin') }}
                            </span>
                            <!-- Judul Utama Status -->
                            <h1 class="text-xl sm:text-[22px] font-extrabold text-[#231012] mt-1.5 leading-snug tracking-tight max-w-xs">
                                {{ $existingStore->status === 'inactive' ? 'Toko Anda Dinonaktifkan Sementara' : 'Pengajuan Memerlukan Perbaikan Data' }}
                            </h1>
                        </div>
                    </div>

                    <!-- Tombol Pill Marun: Perbaiki Data & Ajukan Ulang (muncul untuk status rejected / revision) -->
                    @if(in_array($existingStore->status, ['revision', 'rejected']))
                    <button type="button"
                        @click="showResubmitForm = true; $nextTick(() => document.getElementById('form-pengajuan-ulang')?.scrollIntoView({ behavior: 'smooth', block: 'start' }))"
                        class="px-6 py-3 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold shadow-[0_8px_18px_rgba(104,11,22,0.28)] transition flex items-center gap-2 cursor-pointer shrink-0">
                        <i class="fa-regular fa-pen-to-square text-xs"></i>
                        <span>Perbaiki Data &amp; Ajukan Ulang</span>
                    </button>
                    @endif
                </div>

                <!-- Garis Pemisah Tipis -->
                <hr class="border-[#EFE5DC] my-6">

                <!-- 3 Tahap Progres Verifikasi -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Tahap 1: Data Terkirim (Centang Hijau) -->
                    <div class="bg-[#F6EFEA] rounded-[16px] p-4 flex items-start gap-3">
                        <span class="w-5 h-5 rounded-full bg-[#216E4E] text-white flex items-center justify-center text-[10px] mt-0.5 shrink-0">
                            <i class="fa-solid fa-check"></i>
                        </span>
                        <div>
                            <div class="font-bold text-xs text-[#231012]">1. Data Terkirim</div>
                            <div class="text-[11px] text-[#7A6A65] mt-0.5">{{ $existingStore->created_at->format('d M Y, H:i') }} WIB</div>
                        </div>
                    </div>

                    <!-- Tahap 2: Review Super Admin (Merah Muda Berbingkai + Ikon Silang Merah) -->
                    <div class="bg-[#F9E6E8] border border-[#E2A8AE] rounded-[16px] p-4 flex items-start gap-3">
                        <span class="w-5 h-5 rounded-full bg-[#B91C1C] text-white flex items-center justify-center text-[10px] mt-0.5 shrink-0">
                            <i class="fa-solid fa-xmark"></i>
                        </span>
                        <div>
                            <div class="font-bold text-xs text-[#B91C1C]">2. Review Super Admin</div>
                            <div class="text-[11px] text-[#6E3B41] mt-0.5">
                                {{ $existingStore->status === 'inactive' ? 'Toko dinonaktifkan' : 'Perlu perbaikan dokumen' }}
                            </div>
                        </div>
                    </div>

                    <!-- Tahap 3: Toko Aktif (Terkunci - Abu Lembut) -->
                    <div class="bg-[#F6F2EE] rounded-[16px] p-4 flex items-start gap-3 opacity-65">
                        <i class="fa-solid fa-lock text-[#9A8B86] text-sm mt-0.5 shrink-0"></i>
                        <div>
                            <div class="font-bold text-xs text-[#7A6A65]">3. Toko Aktif</div>
                            <div class="text-[11px] text-[#9A8B86] mt-0.5">Akses masih terkunci</div>
                        </div>
                    </div>
                </div>

                <!-- Kotak Alasan Penolakan dari Super Admin (Blush Merah Muda Berbingkai) -->
                <div class="mt-5 bg-[#F8E7E9] border border-[#E3B2B8] rounded-[18px] p-5">
                    <div class="flex items-center gap-2 text-[#B91C1C] font-extrabold text-xs sm:text-[13px]">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>Alasan Penolakan dari Super Admin</span>
                    </div>
                    <p class="mt-2.5 pl-6 text-xs text-[#3A1E21] leading-relaxed whitespace-pre-line">{{ $existingStore->status_reason ?: "Foto KTP pemilik belum terbaca dengan jelas.\nAlamat lengkap usaha perlu dilengkapi dengan nama kecamatan dan kode pos yang sesuai." }}</p>
                </div>
            </div>

            <!-- Kartu 2: Kartu Ringkasan 4 Kolom Data Pengajuan di Bawah -->
            <div class="bg-white rounded-[20px] border border-[#EFE5DC] shadow-[0_10px_28px_rgba(58,5,12,0.07)] px-6 sm:px-8 py-5">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                    <div>
                        <div class="text-[11px] text-[#8E7D78] font-medium">Nama Pemilik</div>
                        <div class="text-xs sm:text-[13px] font-extrabold text-[#231012] mt-1">{{ auth()->user()->name }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] text-[#8E7D78] font-medium">Nama Toko</div>
                        <div class="text-xs sm:text-[13px] font-extrabold text-[#231012] mt-1">{{ $existingStore->store_name }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] text-[#8E7D78] font-medium">Kategori Usaha</div>
                        <div class="text-xs sm:text-[13px] font-extrabold text-[#231012] mt-1">{{ $existingStore->category_name }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] text-[#8E7D78] font-medium">Kota &amp; Provinsi</div>
                        <div class="text-xs sm:text-[13px] font-extrabold text-[#231012] mt-1">{{ $existingStore->city }}, {{ $existingStore->province }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @endif


        {{-- =====================================================================
             4. LAYOUT 2 KOLOM PENDAFTARAN SELLER UMKM (SESUAI DESAIN FIGMA)
             - Tampil langsung untuk pendaftar baru
             - Untuk status Ditolak/Revisi, muncul otomatis saat tombol
               "Perbaiki Data & Ajukan Ulang" diklik
        ===================================================================== --}}
        @if(!$existingStore || in_array($existingStore->status, ['revision', 'rejected']))
        <div id="form-pengajuan-ulang"
            @if($existingStore) x-show="showResubmitForm" x-cloak x-transition @endif
            class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start anim-card scroll-mt-24"
            x-data="sellerRegistrationForm({{ auth()->check() ? 2 : 1 }})">

            {{-- ===============================================================
                 KOLOM KIRI: PANEL INFO MARUN GELAP + STEPPER 4 LANGKAH
            =============================================================== --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-24 bg-gradient-to-b from-[#6C0B17] to-[#560711] text-white rounded-[24px] p-7 shadow-[0_18px_40px_rgba(92,10,20,0.22)]">

                <!-- Badge Emas "Daftar sebagai UMKM" -->
                <div>
                    <span class="inline-block bg-[#C8A14B] text-[#2A1517] text-[10px] font-bold px-3.5 py-1 rounded-full tracking-wide">
                        Daftar sebagai UMKM
                    </span>
                </div>

                <!-- Judul Utama Panel Kiri -->
                <h1 class="text-2xl sm:text-[26px] font-extrabold text-white mt-5 leading-[1.2] tracking-tight">
                    Buka Toko UMKM<br>
                    Anda &amp; Jangkau<br>
                    Pembeli Nasional
                </h1>

                <!-- Deskripsi Singkat Verifikasi 1x24 Jam -->
                <p class="text-xs text-[#EBDAD0]/85 mt-4 leading-relaxed">
                    Lengkapi data pemilik, identitas usaha, dan dokumen pendukung. Super Admin akan memverifikasi pengajuan Anda maksimal 1×24 jam.
                </p>

                <!-- Daftar 4 Langkah Pendaftaran Interaktif -->
                <ol class="mt-7 space-y-3.5 text-xs">
                    <!-- Langkah 1: Data Pemilik Usaha -->
                    <li>
                        <a href="#bagian-pemilik" @click="activeStep = 1"
                            class="flex items-center gap-3 group transition">
                            <span class="w-6 h-6 rounded-full text-[11px] font-extrabold flex items-center justify-center shrink-0 transition"
                                :class="activeStep === 1 ? 'bg-[#C8A14B] text-[#2A1517] shadow-sm' : 'bg-black/25 text-white/90 group-hover:bg-white/20'">
                                1
                            </span>
                            <span class="transition"
                                :class="activeStep === 1 ? 'font-bold text-white' : 'font-medium text-[#EBDAD0]/85 group-hover:text-white'">
                                Data Pemilik Usaha
                            </span>
                        </a>
                    </li>

                    <!-- Langkah 2: Data Usaha & Toko -->
                    <li>
                        <a href="#bagian-usaha" @click="activeStep = 2"
                            class="flex items-center gap-3 group transition">
                            <span class="w-6 h-6 rounded-full text-[11px] font-extrabold flex items-center justify-center shrink-0 transition"
                                :class="activeStep === 2 ? 'bg-[#C8A14B] text-[#2A1517] shadow-sm' : 'bg-black/25 text-white/90 group-hover:bg-white/20'">
                                2
                            </span>
                            <span class="transition"
                                :class="activeStep === 2 ? 'font-bold text-white' : 'font-medium text-[#EBDAD0]/85 group-hover:text-white'">
                                Data Usaha &amp; Toko
                            </span>
                        </a>
                    </li>

                    <!-- Langkah 3: Dokumen Pendukung -->
                    <li>
                        <a href="#bagian-dokumen" @click="activeStep = 3"
                            class="flex items-center gap-3 group transition">
                            <span class="w-6 h-6 rounded-full text-[11px] font-extrabold flex items-center justify-center shrink-0 transition"
                                :class="activeStep === 3 ? 'bg-[#C8A14B] text-[#2A1517] shadow-sm' : 'bg-black/25 text-white/90 group-hover:bg-white/20'">
                                3
                            </span>
                            <span class="transition"
                                :class="activeStep === 3 ? 'font-bold text-white' : 'font-medium text-[#EBDAD0]/85 group-hover:text-white'">
                                Dokumen Pendukung
                            </span>
                        </a>
                    </li>

                    <!-- Langkah 4: Verifikasi Super Admin (Tahap setelah kirim form) -->
                    <li class="flex items-center gap-3 opacity-60">
                        <span class="w-6 h-6 rounded-full bg-black/25 text-white/75 text-[11px] font-bold flex items-center justify-center shrink-0">
                            4
                        </span>
                        <span class="font-medium text-[#EBDAD0]/80">
                            Verifikasi Super Admin
                        </span>
                    </li>
                </ol>
            </aside>


            {{-- ===============================================================
                 KOLOM KANAN: KARTU PUTIH FORMULIR 3 BAGIAN LENGKAP
            =============================================================== --}}
            <section class="lg:col-span-8 bg-white rounded-[24px] border border-[#EFE5DC] shadow-[0_12px_36px_rgba(58,5,12,0.08)] p-6 sm:p-9">
                <form action="{{ route('reseller.register.post') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    {{-- =======================================================
                         BAGIAN 1: DATA PEMILIK
                    ======================================================= --}}
                    <div id="bagian-pemilik" @focusin="activeStep = 1" class="scroll-mt-24">
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-[#F2E9E1]">
                            <h2 class="text-base sm:text-[17px] font-extrabold text-[#231012]">
                                1. Data Pemilik
                            </h2>
                            <span class="text-[11px] font-bold text-[#8E2A37]">
                                @auth Akun Terhubung @else Wajib diisi @endauth
                            </span>
                        </div>

                        <div class="mt-5 space-y-4">
                            @guest
                            <!-- Nama Lengkap Pemilik (Lebar Penuh) -->
                            <div>
                                <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Nama Lengkap Pemilik</label>
                                <input type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    placeholder="Nadia Kusuma Wardani"
                                    class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] placeholder:text-[#B9AAA2] focus:outline-none transition">
                            </div>

                            <!-- Baris 2 Kolom: Email & Nomor Telepon -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Email</label>
                                    <input type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        placeholder="nadia.atelier@umkm.id"
                                        class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] placeholder:text-[#B9AAA2] focus:outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Nomor Telepon</label>
                                    <input type="text"
                                        name="phone"
                                        value="{{ old('phone') }}"
                                        required
                                        placeholder="0812-8845-3190"
                                        class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] placeholder:text-[#B9AAA2] focus:outline-none transition">
                                </div>
                            </div>

                            <!-- Baris 2 Kolom: Password & Konfirmasi Password -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Password</label>
                                    <div class="relative">
                                        <input :type="showPass ? 'text' : 'password'"
                                            name="password"
                                            required
                                            placeholder="Minimal 6 karakter"
                                            class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] pl-4 pr-10 text-xs sm:text-sm text-[#231012] placeholder:text-[#B9AAA2] focus:outline-none transition">
                                        <button type="button" @click="showPass = !showPass"
                                            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-[#8E7D78] hover:text-[#680B16] cursor-pointer">
                                            <i class="fa-regular text-xs" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Konfirmasi Password</label>
                                    <div class="relative">
                                        <input :type="showConf ? 'text' : 'password'"
                                            name="password_confirmation"
                                            required
                                            placeholder="Ulangi password"
                                            class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] pl-4 pr-10 text-xs sm:text-sm text-[#231012] placeholder:text-[#B9AAA2] focus:outline-none transition">
                                        <button type="button" @click="showConf = !showConf"
                                            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-[#8E7D78] hover:text-[#680B16] cursor-pointer">
                                            <i class="fa-regular text-xs" :class="showConf ? 'fa-eye-slash' : 'fa-eye'"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @else
                            <!-- Jika sudah login sebagai Customer: tampilkan data pemilik otomatis (readonly) -->
                            <div>
                                <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Nama Lengkap Pemilik</label>
                                <input type="text"
                                    value="{{ auth()->user()->name }}"
                                    readonly
                                    class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] rounded-[12px] px-4 text-xs sm:text-sm text-[#5C4A3E] cursor-not-allowed">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Email</label>
                                    <input type="email"
                                        value="{{ auth()->user()->email }}"
                                        readonly
                                        class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] rounded-[12px] px-4 text-xs sm:text-sm text-[#5C4A3E] cursor-not-allowed">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Nomor Telepon</label>
                                    <input type="text"
                                        value="{{ auth()->user()->phone ?: '-' }}"
                                        readonly
                                        class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] rounded-[12px] px-4 text-xs sm:text-sm text-[#5C4A3E] cursor-not-allowed">
                                </div>
                            </div>
                            <p class="text-[11px] text-[#8E7D78]">
                                <i class="fa-solid fa-circle-info text-[#680B16] mr-1"></i>
                                Data pemilik diambil otomatis dari akun PEARLYS yang sedang login.
                            </p>
                            @endguest
                        </div>
                    </div>


                    {{-- =======================================================
                         BAGIAN 2: DATA USAHA
                    ======================================================= --}}
                    <div id="bagian-usaha" @focusin="activeStep = 2" class="scroll-mt-24">
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-[#F2E9E1]">
                            <h2 class="text-base sm:text-[17px] font-extrabold text-[#231012]">
                                2. Data Usaha
                            </h2>
                            <span class="text-[11px] font-bold text-[#8E2A37]">
                                Identitas UMKM
                            </span>
                        </div>

                        <div class="mt-5 space-y-4">
                            <!-- Baris 1: Nama Usaha & Nama Toko -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Nama Usaha</label>
                                    <input type="text"
                                        name="business_name"
                                        value="{{ old('business_name', $existingStore->business_name ?? '') }}"
                                        required
                                        placeholder="CV Atelier Nusa Kreasi"
                                        class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] placeholder:text-[#B9AAA2] focus:outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Nama Toko</label>
                                    <input type="text"
                                        name="store_name"
                                        value="{{ old('store_name', $existingStore->store_name ?? '') }}"
                                        required
                                        placeholder="Atelier Nusa Perhiasan"
                                        class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] placeholder:text-[#B9AAA2] focus:outline-none transition">
                                </div>
                            </div>

                            <!-- Baris 2: Kategori Usaha & Nomor Telepon Toko -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Kategori Usaha</label>
                                    <div class="relative">
                                        <select name="category_name" required
                                            class="w-full h-11 appearance-none bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] pl-4 pr-10 text-xs sm:text-sm text-[#231012] focus:outline-none transition cursor-pointer">
                                            @forelse($categories as $cat)
                                            <option value="{{ $cat->name }}" @selected(old('category_name', $existingStore->category_name ?? '') == $cat->name)>
                                                {{ $cat->name }}
                                            </option>
                                            @empty
                                            <option value="Perhiasan & Aksesori Wanita">Perhiasan &amp; Aksesori Wanita</option>
                                            @endforelse
                                        </select>
                                        <i class="fa-solid fa-chevron-down text-[10px] text-[#7A6A65] pointer-events-none absolute right-4 top-1/2 -translate-y-1/2"></i>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Nomor Telepon Toko</label>
                                    <input type="text"
                                        name="store_phone"
                                        value="{{ old('store_phone', $existingStore->phone ?? '') }}"
                                        required
                                        placeholder="0274-558210"
                                        class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] placeholder:text-[#B9AAA2] focus:outline-none transition">
                                </div>
                            </div>

                            <!-- Baris 3: Kota / Kabupaten (Kiri) & Provinsi (Kanan) sesuai urutan desain -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Kota / Kabupaten</label>
                                    <input type="text"
                                        name="city"
                                        value="{{ old('city', $existingStore->city ?? '') }}"
                                        required
                                        placeholder="Kota Yogyakarta"
                                        class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] placeholder:text-[#B9AAA2] focus:outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Provinsi</label>
                                    <input type="text"
                                        name="province"
                                        value="{{ old('province', $existingStore->province ?? '') }}"
                                        required
                                        placeholder="DI Yogyakarta"
                                        class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] placeholder:text-[#B9AAA2] focus:outline-none transition">
                                </div>
                            </div>

                            <!-- Baris 4: Deskripsi Usaha -->
                            <div>
                                <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Deskripsi Usaha</label>
                                <textarea name="description"
                                    rows="3"
                                    required
                                    placeholder="Pengrajin perhiasan mutiara air tawar dan aksesori wanita buatan tangan dari pengrajin lokal..."
                                    class="w-full bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 py-3 text-xs sm:text-sm text-[#231012] placeholder:text-[#B9AAA2] focus:outline-none transition resize-none leading-relaxed">{{ old('description', $existingStore->description ?? '') }}</textarea>
                            </div>

                            <!-- Baris 5: Alamat Lengkap Usaha -->
                            <div>
                                <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Alamat Lengkap Usaha</label>
                                <textarea name="address"
                                    rows="2"
                                    required
                                    placeholder="Jl. Prawirotaman No. 42B, Kec. Mergangsan, Kota Yogyakarta 55153"
                                    class="w-full bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 py-3 text-xs sm:text-sm text-[#231012] placeholder:text-[#B9AAA2] focus:outline-none transition resize-none leading-relaxed">{{ old('address', $existingStore->address ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>


                    {{-- =======================================================
                         BAGIAN 3: DOKUMEN PENDUKUNG (GRID 2×2 KARTU UNGGAH)
                    ======================================================= --}}
                    <div id="bagian-dokumen" @focusin="activeStep = 3" @click="activeStep = 3" class="scroll-mt-24">
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-[#F2E9E1]">
                            <h2 class="text-base sm:text-[17px] font-extrabold text-[#231012]">
                                3. Dokumen Pendukung
                            </h2>
                            <span class="text-[11px] font-medium text-[#8E7D78]">
                                Format JPG / PNG / PDF
                            </span>
                        </div>

                        <!-- Grid 2 Kolom Kartu Unggah Dokumen -->
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5">

                            <!-- Dokumen 1: Foto KTP Pemilik * -->
                            <label class="group bg-[#F4E7E2] hover:bg-[#EFE0DA] border border-[#E7D4CC] rounded-[16px] px-4 py-3.5 flex items-center justify-between gap-3 cursor-pointer transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <template x-if="previews.ktp_photo">
                                        <img :src="previews.ktp_photo" alt="Preview KTP"
                                            class="w-9 h-9 rounded-lg object-cover border border-white shadow-sm shrink-0">
                                    </template>
                                    <template x-if="!previews.ktp_photo">
                                        <div class="w-9 h-9 rounded-lg bg-white/75 text-[#680B16] flex items-center justify-center text-sm shrink-0">
                                            <i class="fa-regular fa-id-card"></i>
                                        </div>
                                    </template>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-[#231012] truncate">
                                            Foto KTP Pemilik <span class="text-[#680B16]">*</span>
                                        </div>
                                        <div x-show="files.ktp_photo" x-cloak x-text="files.ktp_photo"
                                            class="text-[10px] text-[#680B16] font-medium truncate mt-0.5"></div>
                                    </div>
                                </div>
                                <span class="bg-[#E8D5CD] group-hover:bg-[#680B16] text-[#680B16] group-hover:text-white text-[11px] font-bold px-3.5 py-1.5 rounded-full transition shrink-0"
                                    x-text="files.ktp_photo ? 'Ganti' : 'Unggah'"></span>
                                <input type="file" name="ktp_photo" accept="image/*" class="hidden"
                                    @change="onFileChange($event, 'ktp_photo', true)">
                            </label>

                            <!-- Dokumen 2: Identitas Usaha (NIB) -->
                            <label class="group bg-[#F4E7E2] hover:bg-[#EFE0DA] border border-[#E7D4CC] rounded-[16px] px-4 py-3.5 flex items-center justify-between gap-3 cursor-pointer transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-lg bg-white/75 text-[#680B16] flex items-center justify-center text-sm shrink-0">
                                        <i class="fa-regular fa-file-lines"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-[#231012] truncate">
                                            Identitas Usaha (NIB)
                                        </div>
                                        <div x-show="files.business_doc" x-cloak x-text="files.business_doc"
                                            class="text-[10px] text-[#680B16] font-medium truncate mt-0.5"></div>
                                    </div>
                                </div>
                                <span class="bg-[#E8D5CD] group-hover:bg-[#680B16] text-[#680B16] group-hover:text-white text-[11px] font-bold px-3.5 py-1.5 rounded-full transition shrink-0"
                                    x-text="files.business_doc ? 'Ganti' : 'Unggah'"></span>
                                <input type="file" name="business_doc" accept=".jpg,.jpeg,.png,.pdf" class="hidden"
                                    @change="onFileChange($event, 'business_doc', false)">
                            </label>

                            <!-- Dokumen 3: Foto Tempat Usaha * -->
                            <label class="group bg-[#F4E7E2] hover:bg-[#EFE0DA] border border-[#E7D4CC] rounded-[16px] px-4 py-3.5 flex items-center justify-between gap-3 cursor-pointer transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <template x-if="previews.store_photo">
                                        <img :src="previews.store_photo" alt="Preview Tempat Usaha"
                                            class="w-9 h-9 rounded-lg object-cover border border-white shadow-sm shrink-0">
                                    </template>
                                    <template x-if="!previews.store_photo">
                                        <div class="w-9 h-9 rounded-lg bg-white/75 text-[#680B16] flex items-center justify-center text-sm shrink-0">
                                            <i class="fa-solid fa-store"></i>
                                        </div>
                                    </template>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-[#231012] truncate">
                                            Foto Tempat Usaha <span class="text-[#680B16]">*</span>
                                        </div>
                                        <div x-show="files.store_photo" x-cloak x-text="files.store_photo"
                                            class="text-[10px] text-[#680B16] font-medium truncate mt-0.5"></div>
                                    </div>
                                </div>
                                <span class="bg-[#E8D5CD] group-hover:bg-[#680B16] text-[#680B16] group-hover:text-white text-[11px] font-bold px-3.5 py-1.5 rounded-full transition shrink-0"
                                    x-text="files.store_photo ? 'Ganti' : 'Unggah'"></span>
                                <input type="file" name="store_photo" accept="image/*" class="hidden"
                                    @change="onFileChange($event, 'store_photo', true)">
                            </label>

                            <!-- Dokumen 4: Dokumen Lainnya (Garis Putus-Putus / Opsional) -->
                            <label class="group bg-[#FDFBF9] hover:bg-[#FAF5F0] border border-dashed border-[#D8C5BC] rounded-[16px] px-4 py-3.5 flex items-center justify-between gap-3 cursor-pointer transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-lg bg-[#F4E7E2] text-[#680B16] flex items-center justify-center text-sm shrink-0">
                                        <i class="fa-solid fa-file-arrow-up"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-[#231012] truncate">
                                            Dokumen Lainnya
                                        </div>
                                        <div class="text-[10px] text-[#8E7D78] truncate mt-0.5"
                                            x-text="files.other_doc ? files.other_doc : 'Opsional (NPWP/Sertifikat)'"></div>
                                    </div>
                                </div>
                                <span class="bg-[#F4E7E2] group-hover:bg-[#680B16] text-[#680B16] group-hover:text-white text-[11px] font-bold px-3.5 py-1.5 rounded-full transition shrink-0"
                                    x-text="files.other_doc ? 'Ganti' : 'Unggah'"></span>
                                <input type="file" name="other_doc" accept=".jpg,.jpeg,.png,.pdf" class="hidden"
                                    @change="onFileChange($event, 'other_doc', false)">
                            </label>

                        </div>
                    </div>


                    {{-- =======================================================
                         BARIS AKSI BAWAH: CHECKBOX PERSETUJUAN & TOMBOL KIRIM
                    ======================================================= --}}
                    <div class="pt-4 border-t border-[#F2E9E1] flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                        <!-- Checkbox Bulat Marun Persetujuan Verifikasi -->
                        <label class="inline-flex items-center gap-2.5 text-xs text-[#5C4E4A] cursor-pointer select-none">
                            <input type="checkbox"
                                name="agree_docs"
                                value="1"
                                required
                                checked
                                class="w-4 h-4 rounded-full accent-[#680B16] cursor-pointer shrink-0">
                            <span>Data usaha dan dokumen siap diverifikasi Super Admin.</span>
                        </label>

                        <!-- Tombol Utama Marun: Kirim Pendaftaran -->
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 bg-[#680B16] hover:bg-[#4F0811] text-white text-xs sm:text-sm font-bold px-7 py-3 rounded-full shadow-[0_8px_20px_rgba(104,11,22,0.28)] transition cursor-pointer shrink-0">
                            <i class="fa-regular fa-paper-plane text-xs"></i>
                            <span>{{ $existingStore ? 'Kirim Pengajuan Ulang' : 'Kirim Pendaftaran' }}</span>
                        </button>
                    </div>

                </form>
            </section>

        </div>
        @endif

    </main>

    <!-- Script Alpine.js untuk menyorot langkah aktif di panel marun & preview dokumen yang dipilih -->
    <script>
        function sellerRegistrationForm(initialStep) {
            return {
                activeStep: initialStep,
                showPass: false,
                showConf: false,
                files: {
                    ktp_photo: '',
                    business_doc: '',
                    store_photo: '',
                    other_doc: ''
                },
                previews: {
                    ktp_photo: '',
                    store_photo: ''
                },
                onFileChange(event, field, isImage) {
                    const file = event.target.files && event.target.files[0];
                    if (!file) return;
                    this.files[field] = file.name;
                    if (isImage && file.type.startsWith('image/')) {
                        this.previews[field] = URL.createObjectURL(file);
                    }
                    this.activeStep = 3;
                }
            }
        }
    </script>
</body>

</html>