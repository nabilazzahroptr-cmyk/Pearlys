{{-- Menggunakan kerangka Navbar & Footer dari resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Judul yang muncul di tab browser --}}
@section('title', 'Tentang Kami — PEARLYS')

@section('content')

@php
/*
|--------------------------------------------------------------------------
| FOTO LOKAL HALAMAN TENTANG KAMI (DARI FOLDER public/images/)
|--------------------------------------------------------------------------
| Memanggil file kado.jpg langsung dari folder public/images/kado.jpg
| menggunakan helper asset() bawaan Laravel (tanpa URL internet/Unsplash).
*/
$kadoImage = asset('images/kado.jpg');
@endphp

<!--
    WADAH UTAMA HALAMAN
    max-w-7xl mx-auto : Lebar halaman sejajar lurus dengan Navbar atas
    px-4 md:px-6      : Jarak kiri-kanan layar agar tidak mepet tepi
    pt-8 pb-16        : Jarak atas dan bawah sebelum footer
    space-y-9         : Memberi jarak vertikal rapi antar setiap bagian
-->
<div class="max-w-7xl mx-auto px-4 md:px-6 pt-8 pb-16 space-y-9">

    {{-- =====================================================================
         1. HEADER EDITORIAL "TENTANG PEARLYS"
         Kiri  : Label kecil marun, judul 2 baris besar, & paragraf perkenalan
         Kanan : Tombol pill marun "Lihat Koleksi →" sejajar bawah paragraf
         Bawah : Garis pemisah tipis (border-b) sesuai desain
    ===================================================================== --}}
    <section class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 pb-8 border-b border-[#E5D9CE]">

        <!-- Sisi Kiri: Label, Judul Utama, & Deskripsi Singkat -->
        <div class="max-w-xl">
            <!-- Label kecil huruf kapital marun di atas judul -->
            <p class="text-[11px] font-bold tracking-[0.06em] text-[#7A1320] uppercase">
                TENTANG PEARLYS
            </p>

            <!-- Judul utama 2 baris tegas sesuai desain -->
            <h1 class="text-3xl sm:text-[42px] font-extrabold text-[#231012] leading-[1.15] tracking-tight mt-1.5">
                Dari Meja Kecil, Menemani<br>
                Gaya Harianmu
            </h1>

            <!-- Paragraf perkenalan brand -->
            <p class="text-xs sm:text-[13.5px] text-[#5C4E4A] mt-3.5 leading-relaxed max-w-lg">
                Lahir tahun 2024 di Deli Serdang, PEARLYS merangkai mutiara air tawar dan perhiasan berlapis
                emas 18K yang ringan, awet, dan gampang dipadukan buat ngampus, ngantor, sampai acara spesial.
            </p>
        </div>

        <!-- Sisi Kanan: Tombol Pill Marun menuju Halaman Katalog Produk -->
        <div class="shrink-0">
            <a href="{{ route('products.index') }}"
                class="inline-flex items-center gap-2.5 bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-semibold px-6 py-2.5 rounded-full shadow-[0_6px_16px_rgba(104,11,22,0.28)] transition">
                <span>Lihat Koleksi</span>
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
            </a>
        </div>
    </section>


    {{-- =====================================================================
         2. KARTU BESAR BLUSH LEMBUT: "KISAH & FILOSOFI KAMI"
         bg-[#F4EAE4]   : Warna krem kemerahan lembut sesuai desain
         rounded-[24px] : Sudut melengkung halus dengan bayangan lembut
         grid-cols-12   : Kiri 5 kolom (foto kado.jpg), Kanan 7 kolom (cerita & 3 kotak angka)
    ===================================================================== --}}
    <section class="bg-[#F4EAE4] rounded-[24px] p-7 sm:p-11 lg:p-12 border border-[#EAE0D8] shadow-[0_14px_34px_rgba(58,5,12,0.09)]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

            <!-- SISI KIRI (5 KOLOM): Foto Kotak Hadiah & Perhiasan dari public/images/kado.jpg -->
            <div class="lg:col-span-5">
                <div class="aspect-[4/3.1] rounded-[18px] overflow-hidden bg-[#E7D7CE] shadow-[0_12px_28px_rgba(58,5,12,0.16)]">
                    <img src="{{ $kadoImage }}"
                        alt="Kotak Hadiah & Perhiasan Pearlys"
                        class="w-full h-full object-cover">
                </div>
            </div>

            <!-- SISI KANAN (7 KOLOM): Teks Kisah & 3 Kotak Statistik Putih -->
            <div class="lg:col-span-7">
                <!-- Label kecil marun -->
                <p class="text-[10px] font-bold tracking-[0.12em] text-[#7A1320] uppercase">
                    KISAH &amp; FILOSOFI KAMI
                </p>

                <!-- Judul section 2 baris berwarna marun tua -->
                <h2 class="text-2xl sm:text-[32px] font-extrabold text-[#470B12] leading-[1.2] mt-1.5">
                    Perhiasan yang Nyaman Dipakai<br>
                    Setiap Hari
                </h2>

                <!-- Dua paragraf cerita brand sesuai desain -->
                <div class="text-xs sm:text-[13.5px] text-[#5C4E4A] mt-4 space-y-3.5 leading-relaxed">
                    <p>
                        Berawal dari studio kecil di Deli Serdang pada tahun 2024, PEARLYS hadir untuk
                        menghadirkan aksesori mutiara air tawar dan perhiasan berlapis emas 18K dengan
                        desain yang anggun, ringan, serta terjangkau bagi perempuan muda Indonesia.
                    </p>
                    <p>
                        Setiap kalung, gelang, cincin, anting, hingga aksesori rambut dirangkai dengan ketelitian
                        oleh pengrajin lokal dan melewati pemeriksaan kualitas manual sebelum dikemas rapi
                        untuk Anda.
                    </p>
                </div>

                <!-- 3 Kotak Angka Statistik Putih Sejajar (2024 | 18K | 5) -->
                <div class="grid grid-cols-3 gap-4 mt-7">
                    <!-- Kotak 1: Tahun Berdiri -->
                    <div class="bg-white rounded-2xl px-5 py-4 border border-[#EFE5DE] shadow-[0_4px_14px_rgba(58,5,12,0.05)]">
                        <div class="text-xl sm:text-[22px] font-extrabold text-[#680B16] leading-tight">2024</div>
                        <div class="text-[11px] text-[#7A6A65] mt-1">Tahun Berdiri</div>
                    </div>

                    <!-- Kotak 2: Lapisan Emas -->
                    <div class="bg-white rounded-2xl px-5 py-4 border border-[#EFE5DE] shadow-[0_4px_14px_rgba(58,5,12,0.05)]">
                        <div class="text-xl sm:text-[22px] font-extrabold text-[#680B16] leading-tight">18K</div>
                        <div class="text-[11px] text-[#7A6A65] mt-1">Lapisan Emas</div>
                    </div>

                    <!-- Kotak 3: Kategori Utama -->
                    <div class="bg-white rounded-2xl px-5 py-4 border border-[#EFE5DE] shadow-[0_4px_14px_rgba(58,5,12,0.05)]">
                        <div class="text-xl sm:text-[22px] font-extrabold text-[#680B16] leading-tight">5</div>
                        <div class="text-[11px] text-[#7A6A65] mt-1">Kategori Utama</div>
                    </div>
                </div>
            </div>

        </div>
    </section>


    {{-- =====================================================================
         3. TIGA KARTU KEUNGGULAN PUTIH MELAYANG
         grid-cols-1 md:grid-cols-3 : 1 kolom di HP, 3 kolom sejajar di laptop
    ===================================================================== --}}
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Kartu 1: Bahan Asli & Ringan (Ikon Berlian di lingkaran merah muda lembut) -->
        <div class="bg-white rounded-[20px] p-7 border border-[#F0E7DF] shadow-[0_10px_28px_rgba(58,5,12,0.08)]">
            <div class="w-10 h-10 rounded-full bg-[#F6E6E8] text-[#680B16] flex items-center justify-center text-sm mb-4">
                <i class="fa-regular fa-gem"></i>
            </div>
            <h3 class="font-bold text-[15px] text-[#231012]">Bahan Asli &amp; Ringan</h3>
            <p class="text-xs sm:text-[13px] text-[#5C4E4A] mt-2 leading-relaxed">
                Mutiara air tawar pilihan berpadu lapisan emas 18K yang ramah di kulit dan nggak gampang pudar.
            </p>
        </div>

        <!-- Kartu 2: Dicek Satu Per Satu (Ikon Centang di lingkaran kuning emas lembut) -->
        <div class="bg-white rounded-[20px] p-7 border border-[#F0E7DF] shadow-[0_10px_28px_rgba(58,5,12,0.08)]">
            <div class="w-10 h-10 rounded-full bg-[#F7F0DB] text-[#9A721C] flex items-center justify-center text-sm mb-4">
                <i class="fa-regular fa-circle-check"></i>
            </div>
            <h3 class="font-bold text-[15px] text-[#231012]">Dicek Satu Per Satu</h3>
            <p class="text-xs sm:text-[13px] text-[#5C4E4A] mt-2 leading-relaxed">
                Setiap pengait, kilau mutiara, sampai kotak beludrunya kami periksa manual sebelum dikirim dari studio.
            </p>
        </div>

        <!-- Kartu 3: Ramah Diajak Konsultasi (Ikon Pesan di lingkaran merah muda lembut) -->
        <div class="bg-white rounded-[20px] p-7 border border-[#F0E7DF] shadow-[0_10px_28px_rgba(58,5,12,0.08)]">
            <div class="w-10 h-10 rounded-full bg-[#F6E6E8] text-[#680B16] flex items-center justify-center text-sm mb-4">
                <i class="fa-regular fa-message"></i>
            </div>
            <h3 class="font-bold text-[15px] text-[#231012]">Ramah Diajak Konsultasi</h3>
            <p class="text-xs sm:text-[13px] text-[#5C4E4A] mt-2 leading-relaxed">
                Bingung pilih ukuran cincin atau kado? Tim kami siap bantu lewat WhatsApp dan Instagram @pearlys.atelier.
            </p>
        </div>

    </section>

</div>
@endsection