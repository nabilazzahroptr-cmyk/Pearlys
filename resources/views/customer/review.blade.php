{{-- Memakai kerangka Navbar & Footer dari resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Judul halaman pada tab browser --}}
@section('title', 'Ruang Ulasan — PEARLYS')

@section('content')

@php
/*
|--------------------------------------------------------------------------
| DATA ITEM PRODUK YANG AKAN DIULAS DARI PESANAN SELESAI
|--------------------------------------------------------------------------
| Mengambil produk pertama di dalam pesanan sebagai produk utama yang tampil
| di bagian atas kartu. Jika pesanan berisi lebih dari 1 produk, customer
| dapat mengganti produk yang ingin diulas melalui dropdown pilihan.
*/
$firstItem = $order->items->first();
$orderCode = str_starts_with($order->order_number, '#') ? $order->order_number : '#' . $order->order_number;

// Menyiapkan data ringkas tiap item untuk Alpine.js (agar nama & foto berubah otomatis jika pesanan berisi >1 produk)
$itemsData = $order->items->map(function ($it) use ($order) {
$specParts = array_filter([
$it->product?->size_spec,
$it->product?->material,
]);
return [
'product_id' => $it->product_id,
'name' => $it->product_name,
'subtitle' => count($specParts) ? implode(' • ', $specParts) : ($order->store?->store_name ?? 'Perhiasan PEARLYS'),
'image' => ($it->product && $it->product->image) ? asset('storage/' . $it->product->image) : null,
];
})->values();
@endphp

<!--
    WADAH UTAMA HALAMAN RUANG ULASAN
    max-w-3xl mx-auto : Lebar kolom tengah elegan persis seperti desain
    px-4 md:px-6      : Jarak kiri-kanan layar
    pt-8 pb-16        : Jarak atas dan bawah sebelum footer
-->
<div class="max-w-3xl mx-auto px-4 md:px-6 pt-8 pb-16">

    {{-- =====================================================================
         1. HEADER RUANG ULASAN: NOMOR PESANAN, JUDUL, & TOMBOL "← Kembali"
    ===================================================================== --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <!-- Label kecil nomor pesanan berwarna marun -->
            <p class="text-[11px] font-bold tracking-[0.08em] text-[#7A1320] uppercase">
                PESANAN {{ $orderCode }}
            </p>
            <!-- Judul halaman utama -->
            <h1 class="text-2xl sm:text-[32px] font-extrabold text-[#231012] mt-1 tracking-tight leading-tight">
                Ruang Ulasan
            </h1>
        </div>

        <!-- Tombol Kembali ke halaman Pesanan Saya -->
        <a href="{{ route('customer.orders') }}"
            class="inline-flex items-center gap-1.5 text-xs font-bold text-[#680B16] hover:underline transition">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali</span>
        </a>
    </div>


    {{-- =====================================================================
         2. KARTU PUTIH FORMULIR ULASAN (INTERAKTIF BINTANG 1–5 + UPLOAD FOTO)
         Menggunakan Alpine.js untuk pemilihan bintang, teks penilaian otomatis,
         dan menampilkan nama foto yang diunggah sebelum dikirim ke database.
    ===================================================================== --}}
    <section
        x-data="{
            items: @js($itemsData),
            selectedProductId: {{ $firstItem ? $firstItem->product_id : 'null' }},
            rating: 5,
            fileName: '',
            ratingLabels: {
                1: '1 / 5 Sangat Kurang',
                2: '2 / 5 Kurang',
                3: '3 / 5 Cukup',
                4: '4 / 5 Puas',
                5: '5 / 5 Sangat Puas'
            },
            get activeItem() {
                return this.items.find(i => i.product_id == this.selectedProductId) || this.items[0] || null;
            }
        }"
        class="mt-6 bg-white rounded-[24px] p-6 sm:p-7 border border-[#EFE5DC] shadow-[0_12px_32px_rgba(58,5,12,0.08)]">

        <!-- Baris Info Produk yang Diulas (Foto Asli Seller + Nama + Spesifikasi) -->
        <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-[#F0E6DE]">
            <div class="flex items-center gap-4">
                <!-- Kotak Foto Produk -->
                <div class="w-14 h-14 rounded-2xl border border-[#E8DDD5] bg-[#FAF6F1] overflow-hidden shrink-0 flex items-center justify-center">
                    <template x-if="activeItem && activeItem.image">
                        <img :src="activeItem.image" :alt="activeItem.name" class="w-full h-full object-cover">
                    </template>
                    <template x-if="!activeItem || !activeItem.image">
                        <i class="fa-regular fa-gem text-[#C8A14B] text-lg"></i>
                    </template>
                </div>

                <!-- Nama & Spesifikasi Produk -->
                <div>
                    <h2 class="font-extrabold text-sm sm:text-base text-[#231012]"
                        x-text="activeItem ? activeItem.name : 'Produk Perhiasan'"></h2>
                    <p class="text-xs text-[#7A6A65] mt-0.5"
                        x-text="activeItem ? activeItem.subtitle : ''"></p>
                </div>
            </div>

            <!-- Dropdown pilih produk (hanya muncul jika dalam 1 pesanan ada lebih dari 1 produk) -->
            @if($order->items->count() > 1)
            <select x-model="selectedProductId"
                class="h-9 bg-[#F8F3EE] border border-[#E5D7CE] focus:border-[#680B16] rounded-full px-3.5 text-xs font-semibold text-[#231012] focus:outline-none">
                @foreach($order->items as $it)
                <option value="{{ $it->product_id }}">{{ $it->product_name }}</option>
                @endforeach
            </select>
            @endif
        </div>

        <!-- Formulir Kirim Ulasan Real-Time (POST ke customer.orders.review) -->
        <form action="{{ route('customer.orders.review', $order->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="mt-5 space-y-5">
            @csrf

            <!-- Input tersembunyi ID produk & nilai bintang rating -->
            <input type="hidden" name="product_id" :value="selectedProductId">
            <input type="hidden" name="rating" :value="rating">

            <!-- Pemilih Rating Bintang 1–5 Interaktif -->
            <div>
                <label class="block text-xs font-bold text-[#231012] mb-2">
                    Rating Produk
                </label>
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-1.5">
                        @for($star = 1; $star <= 5; $star++)
                            <button type="button"
                            @click="rating = {{ $star }}"
                            aria-label="Beri {{ $star }} bintang"
                            class="text-2xl transition-transform hover:scale-110 cursor-pointer focus:outline-none"
                            :class="rating >= {{ $star }} ? 'text-[#C9A24B]' : 'text-[#E3D8CE]'">
                            ★
                            </button>
                            @endfor
                    </div>

                    <!-- Teks keterangan rating otomatis (contoh: 5 / 5 Sangat Puas) -->
                    <span class="text-xs font-bold text-[#680B16]" x-text="ratingLabels[rating]"></span>
                </div>
            </div>

            <!-- Kolom Teks Ulasan Anda -->
            <div>
                <label class="block text-xs font-bold text-[#231012] mb-2">
                    Ulasan Anda
                </label>
                <textarea name="comment"
                    rows="4"
                    required
                    placeholder="Bagikan pengalaman Anda memakai produk ini..."
                    class="w-full bg-[#F8F3EE] border border-[#E5D7CE] focus:border-[#680B16] rounded-[16px] p-4 text-xs sm:text-[13px] text-[#231012] placeholder:text-[#9A8B86] focus:outline-none resize-none transition">{{ old('comment') }}</textarea>
            </div>

            <!-- Baris Bawah: Tombol "Tambah Foto" (Kiri) & Tombol "Kirim Ulasan" (Kanan) -->
            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                <!-- Tombol Upload Foto/Video Ulasan -->
                <div class="flex items-center gap-2.5">
                    <label class="inline-flex items-center gap-2 bg-[#F8F3EE] hover:bg-[#EFE7DF] border border-[#E5D7CE] text-[#231012] text-xs font-semibold px-4 py-2 rounded-full shadow-sm cursor-pointer transition">
                        <i class="fa-solid fa-camera text-[#680B16] text-xs"></i>
                        <span>Tambah Foto</span>
                        <input type="file"
                            name="media"
                            accept=".jpg,.jpeg,.png,.mp4,.mov"
                            class="hidden"
                            @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''">
                    </label>
                    <span x-show="fileName" x-cloak class="text-[11px] text-[#6E5C57] truncate max-w-[200px]" x-text="fileName"></span>
                </div>

                <!-- Tombol Submit Marun "Kirim Ulasan" -->
                <button type="submit"
                    class="bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold px-7 py-2.5 rounded-full shadow-[0_6px_16px_rgba(104,11,22,0.28)] transition cursor-pointer">
                    Kirim Ulasan
                </button>
            </div>
        </form>
    </section>


    {{-- =====================================================================
         3. SECTION "ULASAN PEMBELI LAINNYA" (100% REAL-TIME DARI DATABASE)
         Menampilkan komentar asli pembeli lain pada produk yang sama.
         Tidak memakai data dummy agar semua ulasan 100% real.
    ===================================================================== --}}
    <section class="mt-9">
        <h2 class="text-lg sm:text-xl font-extrabold text-[#231012] mb-4">
            Ulasan Pembeli Lainnya
        </h2>

        @if($otherReviews->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            @foreach($otherReviews as $rev)
            <!-- Kartu Ulasan Putih Melayang -->
            <div class="bg-white rounded-[20px] p-5 border border-[#EFE5DC] shadow-[0_8px_22px_rgba(58,5,12,0.06)] flex flex-col justify-between">
                <div>
                    <!-- Baris Nama Pembeli & Tanggal Ulasan -->
                    <div class="flex items-center justify-between gap-2">
                        <strong class="text-sm font-bold text-[#231012]">{{ $rev->user->name }}</strong>
                        <span class="text-[11px] text-[#8E7D78]">{{ $rev->created_at->format('d M Y') }}</span>
                    </div>

                    <!-- Bintang Emas Sesuai Rating Asli -->
                    <div class="text-[#C9A24B] text-xs tracking-wider mt-1.5">
                        {{ str_repeat('★', $rev->rating) }}
                    </div>

                    <!-- Isi Komentar Pembeli -->
                    <p class="text-xs text-[#4A3B38] leading-relaxed mt-2.5">
                        {{ $rev->comment }}
                    </p>

                    <!-- Foto/Video Ulasan (jika pembeli mengunggah media) -->
                    @if($rev->media_path)
                    <div class="mt-3">
                        @if($rev->media_type === 'video')
                        <video controls class="h-28 rounded-xl border border-[#EAE0D5]">
                            <source src="{{ asset('storage/' . $rev->media_path) }}">
                        </video>
                        @else
                        <a href="{{ asset('storage/' . $rev->media_path) }}" target="_blank">
                            <img src="{{ asset('storage/' . $rev->media_path) }}"
                                alt="Foto ulasan {{ $rev->user->name }}"
                                class="h-20 rounded-xl border border-[#EAE0D5] object-cover">
                        </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <!-- Tampilan Kosong Jujur Jika Belum Ada Ulasan dari Pembeli Lain -->
        <div class="bg-white rounded-[20px] p-6 border border-[#EFE5DC] shadow-sm text-center text-xs text-[#8E7D78]">
            Belum ada ulasan dari pembeli lainnya untuk produk ini. Jadilah yang pertama memberikan ulasan!
        </div>
        @endif
    </section>

</div>
@endsection