{{-- Memakai kerangka Navbar & Footer dari resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Judul halaman pada tab browser --}}
@section('title', 'Pengaduan & Pusat Bantuan — PEARLYS')

@section('content')

@php
/*
|--------------------------------------------------------------------------
| FILTER TOKO REAL RESELLER (MENYEMBUNYIKAN TOKO DUMMY BAWAAN DATABASE)
|--------------------------------------------------------------------------
| Hanya menampilkan toko seller yang benar-benar sudah memposting produk
| beserta fotonya. Jika belum ada seller yang mendaftar & upload produk,
| pilihan Nama Toko otomatis kosong agar datanya 100% real.
*/
$realStores = $stores->filter(function ($store) {
return \App\Models\Product::where('store_id', $store->id)
->whereNotNull('image')
->where('image', '!=', '')
->exists();
});

// Hanya menampilkan pesanan real (yang berisi produk dengan foto upload seller)
$realOrders = $orders->filter(function ($order) {
return $order->items()->whereHas('product', fn ($q) => $q->whereNotNull('image')->where('image', '!=', ''))->exists();
});
@endphp

<!--
    WADAH UTAMA HALAMAN
    max-w-5xl mx-auto : Lebar halaman proporsional & rapi persis seperti desain
    px-4 md:px-6      : Jarak kiri-kanan layar
    pt-6 pb-16        : Jarak atas dan bawah sebelum footer
-->
<div class="max-w-5xl mx-auto px-4 md:px-6 pt-6 pb-16">

    {{-- =====================================================================
         1. BARIS ATAS: TOMBOL "← Kembali ke Profil Saya" & BADGE LAYANAN CS
    ===================================================================== --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <!-- Tombol pill blush lembut menuju halaman Profil Customer -->
        <a href="{{ route('customer.profile') }}"
            class="inline-flex items-center gap-2 bg-[#EFE0D8] hover:bg-[#E5CFC3] text-[#680B16] text-xs font-semibold px-4 py-2 rounded-full transition">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali ke Profil Saya</span>
        </a>

        <!-- Badge emas lembut di sisi kanan -->
        <span class="inline-block bg-[#F3E7C6] text-[#6E5111] text-[11px] font-bold px-4 py-1.5 rounded-full">
            Layanan Pengaduan &amp; CS PEARLYS
        </span>
    </div>


    {{-- =====================================================================
         2. JUDUL HALAMAN & SUBJUDUL
    ===================================================================== --}}
    <section class="mt-6">
        <h1 class="text-2xl sm:text-[32px] font-extrabold text-[#680B16] tracking-tight leading-tight">
            Pengaduan &amp; Pusat Bantuan
        </h1>
        <p class="text-xs sm:text-sm text-[#6E5C57] mt-1.5">
            Ajukan pengaduan terkait pesanan atau toko, atau kirim pertanyaan langsung ke tim bantuan PEARLYS.
        </p>
    </section>


    {{-- =====================================================================
         3. AREA UTAMA 2 KOLOM:
            - KIRI (7 KOLOM)  : KARTU PUTIH FORMULIR INPUT PENGADUAN / BANTUAN
            - KANAN (5 KOLOM) : KARTU MARUN "BUTUH RESPON CEPAT?"
    ===================================================================== --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-7 mt-7 items-start">

        <!-- SISI KIRI (7 KOLOM): FORMULIR INPUT PENGADUAN / BANTUAN -->
        <div class="lg:col-span-7 bg-white rounded-[24px] p-6 sm:p-7 border border-[#EFE5DC] shadow-[0_12px_32px_rgba(58,5,12,0.08)]">

            <!-- Header Kartu Formulir -->
            <div class="flex items-center gap-2.5 pb-4 border-b border-[#EFE5DC]">
                <i class="fa-solid fa-triangle-exclamation text-[#680B16] text-base"></i>
                <h2 class="font-extrabold text-sm sm:text-base text-[#231012]">
                    Formulir Input Pengaduan / Bantuan
                </h2>
            </div>

            <!-- Form Pengaduan (terhubung langsung ke backend route customer.help.store) -->
            <form action="{{ route('customer.help.store') }}"
                method="POST"
                enctype="multipart/form-data"
                x-data="{ fileName: '' }"
                class="mt-5 space-y-4">
                @csrf

                <!-- Baris 1: Jenis Laporan & Nama Toko (2 kolom sejajar) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Pilihan 1: Jenis Laporan -->
                    <div>
                        <label class="block text-[11px] font-bold text-[#231012] mb-1.5">
                            Jenis Laporan
                        </label>
                        <div class="relative">
                            <select name="type"
                                class="appearance-none w-full h-10 bg-[#F8F3EE] border border-[#E5D7CE] focus:border-[#680B16] rounded-full pl-4 pr-9 text-xs text-[#231012] focus:outline-none cursor-pointer transition">
                                <option value="complaint" @selected(old('type')=='complaint' )>Pengaduan Pesanan / Toko</option>
                                <option value="help" @selected(old('type')=='help' )>Pertanyaan Pusat Bantuan</option>
                            </select>
                            <i class="fa-solid fa-chevron-down text-[10px] text-[#7A6A65] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    <!-- Pilihan 2: Nama Toko (hanya tampil jika sudah ada toko seller real yang posting produk) -->
                    <div>
                        <label class="block text-[11px] font-bold text-[#231012] mb-1.5">
                            Nama Toko
                        </label>
                        <div class="relative">
                            <select name="store_id"
                                class="appearance-none w-full h-10 bg-[#F8F3EE] border border-[#E5D7CE] focus:border-[#680B16] rounded-full pl-4 pr-9 text-xs text-[#231012] focus:outline-none cursor-pointer transition">
                                @if($realStores->isEmpty())
                                <option value="">Belum ada toko terdaftar</option>
                                @else
                                <option value="">Pilih Toko (Opsional)</option>
                                @foreach($realStores as $s)
                                <option value="{{ $s->id }}" @selected(old('store_id')==$s->id)>{{ $s->store_name }}</option>
                                @endforeach
                                @endif
                            </select>
                            <i class="fa-solid fa-chevron-down text-[10px] text-[#7A6A65] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>
                </div>

                <!-- Pilihan Pesanan Terkait (hanya muncul jika customer sudah memiliki riwayat pesanan real) -->
                @if($realOrders->isNotEmpty())
                <div>
                    <label class="block text-[11px] font-bold text-[#231012] mb-1.5">
                        Nomor Pesanan Terkait <span class="text-[#8E7D78] font-normal">(Opsional)</span>
                    </label>
                    <div class="relative">
                        <select name="order_id"
                            class="appearance-none w-full h-10 bg-[#F8F3EE] border border-[#E5D7CE] focus:border-[#680B16] rounded-full pl-4 pr-9 text-xs text-[#231012] focus:outline-none cursor-pointer transition">
                            <option value="">-- Pilih Pesanan Terkait (Opsional) --</option>
                            @foreach($realOrders as $o)
                            <option value="{{ $o->id }}" @selected(old('order_id')==$o->id)>{{ $o->order_number }}</option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down text-[10px] text-[#7A6A65] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>
                @endif

                <!-- Baris 2: Subjek / Judul Keluhan (wajib diisi) -->
                <div>
                    <label class="block text-[11px] font-bold text-[#231012] mb-1.5">
                        Subjek / Judul Keluhan <span class="text-[#C81E32]">*</span>
                    </label>
                    <input type="text"
                        name="subject"
                        value="{{ old('subject') }}"
                        required
                        placeholder="Contoh: Barang diterima kurang 1 pcs atau butuh bantuan retur"
                        class="w-full h-10 bg-[#F8F3EE] border border-[#E5D7CE] focus:border-[#680B16] rounded-full px-4 text-xs text-[#231012] placeholder:text-[#9A8B86] focus:outline-none transition">
                </div>

                <!-- Baris 3: Kronologi & Detail Permintaan (wajib diisi) -->
                <div>
                    <label class="block text-[11px] font-bold text-[#231012] mb-1.5">
                        Kronologi &amp; Detail Permintaan <span class="text-[#C81E32]">*</span>
                    </label>
                    <textarea name="message"
                        rows="4"
                        required
                        placeholder="Ceritakan kendala Anda dengan jelas agar tim PEARLYS dapat membantu lebih cepat..."
                        class="w-full bg-[#F8F3EE] border border-[#E5D7CE] focus:border-[#680B16] rounded-[18px] p-4 text-xs text-[#231012] placeholder:text-[#9A8B86] focus:outline-none resize-none transition">{{ old('message') }}</textarea>
                </div>

                <!-- Baris 4: Kotak Upload Lampiran Bukti Foto / Video Unboxing (garis putus-putus blush) -->
                <div>
                    <label class="block text-[11px] font-bold text-[#231012] mb-1.5">
                        Lampiran Bukti Foto / Video Unboxing
                    </label>
                    <div class="border border-dashed border-[#8E5B5E] bg-[#F2E7E3] rounded-full px-5 py-2.5 flex items-center justify-between gap-3">
                        <!-- Menampilkan nama file setelah dipilih, atau keterangan format jika belum memilih -->
                        <span class="text-xs text-[#6E5C57] truncate"
                            x-text="fileName ? fileName : 'JPG, PNG, atau MP4 (maks. 10 MB)'"></span>

                        <!-- Tombol "Pilih File" -->
                        <label class="shrink-0 border border-[#8E5B5E] bg-[#F6EEEA] hover:bg-white text-[#231012] text-[11px] font-semibold px-4 py-1.5 rounded-full cursor-pointer transition">
                            <span>Pilih File</span>
                            <input type="file"
                                name="media"
                                accept=".jpg,.jpeg,.png,.mp4,.mov"
                                class="hidden"
                                @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''">
                        </label>
                    </div>
                </div>

                <!-- Baris 5: Tombol Submit "Kirim Pengaduan" di pojok kanan bawah -->
                <div class="flex justify-end pt-2">
                    <button type="submit"
                        class="inline-flex items-center gap-2 bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold px-6 py-2.5 rounded-full shadow-[0_6px_16px_rgba(104,11,22,0.28)] transition cursor-pointer">
                        <i class="fa-regular fa-paper-plane text-xs"></i>
                        <span>Kirim Pengaduan</span>
                    </button>
                </div>
            </form>
        </div>


        <!-- SISI KANAN (5 KOLOM): KARTU MARUN "BUTUH RESPON CEPAT?" -->
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-[#680B16] text-white rounded-[22px] p-6 shadow-[0_12px_28px_rgba(104,11,22,0.22)]">
                <!-- Judul & Ikon Headset Emas -->
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-headset text-[#DFBC72] text-base"></i>
                    <h2 class="font-extrabold text-sm sm:text-base text-white">
                        Butuh Respon Cepat?
                    </h2>
                </div>

                <!-- Jam Operasional CS -->
                <p class="text-xs text-[#F2E4DC]/90 mt-2.5 leading-relaxed">
                    Tim Customer Service PEARLYS aktif setiap hari pukul 08.00 – 21.00 WIB.
                </p>

                <!-- Kontak Email & WhatsApp berwarna emas -->
                <p class="text-xs font-semibold text-[#DFBC72] mt-3">
                    Email: hello@pearlys.id · WA: 0811-2233-4455
                </p>
            </div>
        </div>

    </section>


    {{-- =====================================================================
         4. RIWAYAT PENGADUAN & NOTIFIKASI CUSTOMER (REAL DARI DATABASE)
         Menampilkan balasan Super Admin & notifikasi terbaru secara rapi.
    ===================================================================== --}}
    @if($complaints->isNotEmpty() || $notifications->isNotEmpty())
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-7 mt-10 items-start">

        <!-- Kiri (7 Kolom): Riwayat Pengaduan & Balasan Super Admin -->
        <div class="lg:col-span-7 bg-white rounded-[24px] p-6 border border-[#EFE5DC] shadow-[0_8px_24px_rgba(58,5,12,0.06)]">
            <h3 class="font-extrabold text-sm sm:text-base text-[#680B16] pb-3.5 border-b border-[#EFE5DC]">
                Riwayat Pengaduan &amp; Balasan Admin
            </h3>

            <div class="divide-y divide-[#F3EAE2] mt-2">
                @forelse($complaints as $c)
                <div class="py-4">
                    <div class="flex items-start justify-between gap-2">
                        <strong class="text-xs sm:text-sm text-[#231012]">{{ $c->subject }}</strong>
                        <span class="shrink-0 text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full {{ $c->status === 'resolved' ? 'bg-emerald-100 text-emerald-800' : 'bg-[#F4E6E4] text-[#680B16]' }}">
                            {{ $c->status }}
                        </span>
                    </div>
                    <p class="text-xs text-[#6E5C57] mt-1.5 leading-relaxed">{{ $c->message }}</p>

                    @if($c->admin_reply)
                    <div class="mt-3 p-3.5 bg-[#FAF6F1] border-l-4 border-[#680B16] rounded-xl text-xs">
                        <strong class="text-[#680B16]">Balasan Admin PEARLYS:</strong>
                        <p class="text-[#4A3B38] mt-0.5">{{ $c->admin_reply }}</p>
                    </div>
                    @endif
                </div>
                @empty
                <p class="text-xs text-[#8E7D78] py-4">Belum ada riwayat pengaduan.</p>
                @endforelse
            </div>
        </div>

        <!-- Kanan (5 Kolom): Notifikasi Customer -->
        <div class="lg:col-span-5 bg-white rounded-[24px] p-6 border border-[#EFE5DC] shadow-[0_8px_24px_rgba(58,5,12,0.06)]">
            <div class="flex items-center justify-between gap-2 pb-3.5 border-b border-[#EFE5DC]">
                <h3 class="font-extrabold text-sm sm:text-base text-[#680B16]">Notifikasi Anda</h3>
                @if($notifications->where('is_read', false)->isNotEmpty())
                <form action="{{ route('customer.notif.read') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-[11px] font-bold text-[#680B16] hover:underline cursor-pointer">
                        Tandai Dibaca
                    </button>
                </form>
                @endif
            </div>

            <div class="space-y-3 mt-4">
                @forelse($notifications as $n)
                <!-- Kartu Notifikasi bergaya krem-emas & ikon bulat sesuai desain PEARLYS -->
                <div class="rounded-[18px] p-4 border flex items-start gap-3.5 transition {{ $n->is_read ? 'bg-[#FAF6F1] border-[#EFE5DC]' : 'bg-[#EFE8DC] border-[#CEB696]' }}">
                    <div class="w-9 h-9 rounded-full {{ $n->type === 'warning' ? 'bg-[#9A5208]' : 'bg-[#680B16]' }} text-white flex items-center justify-center shrink-0 shadow-sm">
                        <i class="fa-solid {{ $n->type === 'warning' ? 'fa-lock' : 'fa-bell' }} text-xs"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="font-extrabold text-xs text-[#2B1D14]">{{ $n->title }}</div>
                        <p class="text-[11px] text-[#5C4A3E] mt-0.5 leading-relaxed">{{ $n->message }}</p>
                        <div class="text-[10px] text-[#8E7D78] mt-1.5">{{ $n->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                @empty
                <p class="text-xs text-[#8E7D78]">Belum ada notifikasi terbaru.</p>
                @endforelse
            </div>
        </div>

    </section>
    @endif

</div>
@endsection