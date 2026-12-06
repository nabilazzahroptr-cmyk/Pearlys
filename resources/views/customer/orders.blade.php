{{-- Memakai kerangka Navbar & Footer dari resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Judul halaman pada tab browser --}}
@section('title', 'Pesanan Saya — PEARLYS')

@section('content')

@php
/*
|--------------------------------------------------------------------------
| 1. FILTER PESANAN REAL (MENYEMBUNYIKAN PESANAN DUMMY TANPA PRODUK SELLER)
|--------------------------------------------------------------------------
| Hanya menampilkan pesanan yang berisi produk real (sudah di-upload fotonya
| oleh Seller). Jika belum ada pesanan produk real, tabel otomatis kosong
| dan menampilkan status "Belum Ada Pesanan".
*/
$realOrders = $orders->filter(function ($order) {
return $order->items->contains(fn ($item) => !empty($item->product?->image));
});

/*
|--------------------------------------------------------------------------
| 2. PEMETAAN LABEL & WARNA BADGE STATUS PESANAN (SESUAI DESAIN PEARLYS)
|--------------------------------------------------------------------------
| Mengubah status database (pending_payment, processing, ready_to_ship,
| shipped, completed, cancelled) menjadi label Bahasa Indonesia & warna
| pill yang sama persis dengan desain.
*/
$statusConfig = function (string $status) {
return match ($status) {
'pending_payment' => [
'label' => 'Proses',
'class' => 'bg-[#F7E5E7] text-[#8E2A37]',
],
'processing' => [
'label' => 'Proses',
'class' => 'bg-[#F7E5E7] text-[#8E2A37]',
],
'ready_to_ship' => [
'label' => 'Sedang Dikemas',
'class' => 'bg-[#F3E8C8] text-[#7A5912]',
],
'shipped' => [
'label' => 'Dalam Pengiriman',
'class' => 'bg-[#680B16] text-white',
],
'completed' => [
'label' => 'Selesai',
'class' => 'bg-[#217852] text-white',
],
'cancelled' => [
'label' => 'Dibatalkan',
'class' => 'bg-stone-200 text-stone-600',
],
default => [
'label' => ucfirst(str_replace('_', ' ', $status)),
'class' => 'bg-stone-100 text-stone-700',
],
};
};
@endphp

<!--
    WADAH UTAMA HALAMAN PESANAN SAYA
    max-w-5xl mx-auto : Lebar tabel rapi & proporsional di tengah layar
    px-4 md:px-6      : Jarak kiri-kanan layar
    pt-7 pb-16        : Jarak atas dan bawah sebelum footer
    x-data            : Mengatur Pop-up Modal "Batalkan Pesanan" & Pop-up Modal "Pesanan Selesai"
-->
<div class="max-w-5xl mx-auto px-4 md:px-6 pt-7 pb-16"
    x-data="{
        cancelModalOpen: false,
        cancelActionUrl: '',
        cancelOrderCode: '',
        cancelProductName: '',
        cancelReason: 'Ingin mengganti produk atau varian',

        completedModalOpen: false,
        completedOrderCode: '',
        completedProductName: '',
        completedProductMeta: '',
        completedProductImage: '',
        completedReviewUrl: '',
        completedClaimUrl: '',

        openCancelModal(url, code, productName) {
            this.cancelActionUrl = url;
            this.cancelOrderCode = code;
            this.cancelProductName = productName;
            this.cancelReason = 'Ingin mengganti produk atau varian';
            this.cancelModalOpen = true;
        },
        closeCancelModal() {
            this.cancelModalOpen = false;
        },

        openCompletedModal(code, productName, productMeta, productImage, reviewUrl, claimUrl) {
            this.completedOrderCode = code;
            this.completedProductName = productName;
            this.completedProductMeta = productMeta;
            this.completedProductImage = productImage;
            this.completedReviewUrl = reviewUrl;
            this.completedClaimUrl = claimUrl;
            this.completedModalOpen = true;
        },
        closeCompletedModal() {
            this.completedModalOpen = false;
        }
    }"
    @keydown.escape.window="closeCancelModal(); closeCompletedModal()">

    {{-- =====================================================================
         1. HEADER HALAMAN: TOMBOL "← Kembali" & JUDUL "Pesanan Saya"
    ===================================================================== --}}
    <div class="flex flex-wrap items-center gap-4">
        <!-- Tombol pill blush lembut untuk kembali -->
        <a href="{{ route('customer.profile') }}"
            class="inline-flex items-center gap-1.5 bg-[#EFE0D8] hover:bg-[#E5CFC3] text-[#680B16] text-xs font-semibold px-4 py-1.5 rounded-full transition">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali</span>
        </a>

        <!-- Judul Utama Halaman -->
        <h1 class="text-2xl sm:text-[28px] font-extrabold text-[#231012] tracking-tight">
            Pesanan Saya
        </h1>
    </div>


    {{-- =====================================================================
         2. KARTU TABEL PESANAN PUTIH MELAYANG
         Berisi 5 kolom utama: NO. PESANAN, PRODUK, TOTAL, STATUS, & AKSI.
         Hanya menampilkan pesanan real ($realOrders) dari produk seller.
    ===================================================================== --}}
    <section class="mt-6 bg-white rounded-[22px] border border-[#EFE5DC] shadow-[0_12px_32px_rgba(58,5,12,0.08)] overflow-hidden">

        @if($realOrders->isNotEmpty())
        <!-- Wrapper horizontal scroll agar tetap rapi dibuka lewat HP -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[760px]">
                <!-- Header Tabel (Krem lembut dengan huruf kapital kecil) -->
                <thead>
                    <tr class="bg-[#FBF7F4] border-b border-[#EFE5DC] text-[10px] font-bold tracking-[0.06em] text-[#7A6A65] uppercase">
                        <th class="py-4 pl-6 pr-4">NO. PESANAN</th>
                        <th class="py-4 px-4">PRODUK</th>
                        <th class="py-4 px-4">TOTAL</th>
                        <th class="py-4 px-4">STATUS</th>
                        <th class="py-4 pl-4 pr-6 text-right">AKSI</th>
                    </tr>
                </thead>

                <!-- Isi Daftar Pesanan Real dari Database -->
                <tbody class="divide-y divide-[#F0E6DE]">
                    @foreach($realOrders as $o)
                    @php
                    $badge = $statusConfig($o->status);
                    $orderCode = str_starts_with($o->order_number, '#') ? $o->order_number : '#' . $o->order_number;
                    $firstItem = $o->items->first();
                    $firstProductName = $firstItem?->product_name ?? 'Pesanan Perhiasan';
                    $firstProductImage = ($firstItem?->product && $firstItem->product->image) ? asset('storage/' . $firstItem->product->image) : '';
                    $metaParts = array_filter([
                    $firstItem ? ($firstItem->quantity . 'x') : null,
                    $firstItem?->product?->material ?: ($o->store?->store_name),
                    'Rp ' . number_format($o->total_amount, 0, ',', '.'),
                    ]);
                    $firstProductMeta = implode(' • ', $metaParts);
                    @endphp

                    <!-- Baris Utama Pesanan -->
                    <tr class="hover:bg-[#FDFBF9] transition align-middle">

                        <!-- Kolom 1: Nomor Pesanan berwarna marun -->
                        <td class="py-5 pl-6 pr-4 whitespace-nowrap">
                            <div class="text-xs font-bold text-[#680B16]">{{ $orderCode }}</div>
                            @if($o->tracking_number)
                            <div class="text-[10px] text-[#8E7D78] mt-0.5">Resi: {{ $o->tracking_number }}</div>
                            @endif
                        </td>

                        <!-- Kolom 2: Kotak Foto & Detail Produk yang Dipesan -->
                        <td class="py-5 px-4">
                            <div class="space-y-2.5">
                                @foreach($o->items as $item)
                                <div class="flex items-center gap-3.5">
                                    <!-- Kotak Thumbnail Produk (foto real upload seller jika ada) -->
                                    <div class="w-11 h-11 rounded-xl border border-[#E8DDD5] bg-[#FAF6F1] overflow-hidden shrink-0 flex items-center justify-center">
                                        @if($item->product && $item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}"
                                            alt="{{ $item->product_name }}"
                                            class="w-full h-full object-cover">
                                        @else
                                        <i class="fa-regular fa-gem text-[#C8A14B]/70 text-sm"></i>
                                        @endif
                                    </div>

                                    <!-- Nama Produk, Jumlah, & Material -->
                                    <div class="min-w-0">
                                        <div class="text-xs sm:text-[13px] font-bold text-[#231012] leading-snug">
                                            {{ $item->product_name }}
                                        </div>
                                        <div class="text-[11px] text-[#7A6A65] mt-0.5">
                                            {{ $item->quantity }}x
                                            @if($item->product && $item->product->material)
                                            <span> • {{ $item->product->material }}</span>
                                            @elseif($o->store)
                                            <span> • {{ $o->store->store_name }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </td>

                        <!-- Kolom 3: Total Harga Pesanan -->
                        <td class="py-5 px-4 whitespace-nowrap">
                            <span class="text-xs sm:text-[13px] font-bold text-[#231012]">
                                Rp {{ number_format($o->total_amount, 0, ',', '.') }}
                            </span>
                        </td>

                        <!-- Kolom 4: Badge Pill Status Pesanan -->
                        <td class="py-5 px-4 whitespace-nowrap">
                            <span class="inline-block text-[11px] font-bold px-3.5 py-1 rounded-full {{ $badge['class'] }}">
                                {{ $badge['label'] }}
                            </span>
                        </td>

                        <!-- Kolom 5: Tombol Aksi Sesuai Status Pesanan -->
                        <td class="py-5 pl-4 pr-6 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-2">

                                {{-- Jika belum dibayar: tombol Bayar + tombol Batalkan (membuka pop-up) --}}
                                @if($o->status === 'pending_payment')
                                <form action="{{ route('customer.orders.pay', $o->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="bg-[#680B16] hover:bg-[#4F0811] text-white text-[11px] font-semibold px-3.5 py-1.5 rounded-full shadow-sm transition cursor-pointer">
                                        Bayar
                                    </button>
                                </form>
                                <button type="button"
                                    @click="openCancelModal(@js(route('customer.orders.cancel', $o->id)), @js($orderCode), @js($firstProductName))"
                                    class="inline-flex items-center gap-1.5 border border-[#E5B8BE] bg-[#FFF8F9] hover:bg-[#FDECEF] text-[#B42336] text-[11px] font-semibold px-3.5 py-1.5 rounded-full transition cursor-pointer">
                                    <i class="fa-regular fa-circle-xmark text-xs"></i>
                                    <span>Batalkan</span>
                                </button>

                                {{-- Jika sedang diproses: tombol pill outline merah "⊗ Batalkan" (membuka pop-up) --}}
                                @elseif($o->status === 'processing')
                                <button type="button"
                                    @click="openCancelModal(@js(route('customer.orders.cancel', $o->id)), @js($orderCode), @js($firstProductName))"
                                    class="inline-flex items-center gap-1.5 border border-[#E5B8BE] bg-[#FFF8F9] hover:bg-[#FDECEF] text-[#B42336] text-[11px] font-semibold px-4 py-1.5 rounded-full transition cursor-pointer">
                                    <i class="fa-regular fa-circle-xmark text-xs"></i>
                                    <span>Batalkan</span>
                                </button>

                                {{-- Jika sedang dalam pengiriman: tombol Konfirmasi Diterima --}}
                                @elseif($o->status === 'shipped')
                                <form action="{{ route('customer.orders.complete', $o->id) }}" method="POST"
                                    onsubmit="return confirm('Konfirmasi bahwa pesanan {{ $orderCode }} sudah kamu terima?')">
                                    @csrf
                                    <button type="submit"
                                        class="inline-flex items-center gap-1.5 border border-[#217852] bg-white hover:bg-[#217852] text-[#217852] hover:text-white text-[11px] font-semibold px-4 py-1.5 rounded-full transition cursor-pointer">
                                        <i class="fa-regular fa-circle-check text-xs"></i>
                                        <span>Pesanan Diterima</span>
                                    </button>
                                </form>

                                {{-- Jika pesanan selesai: tombol pill outline "••• Opsi Selesai" membuka pop-up Pesanan Selesai --}}
                                @elseif($o->status === 'completed')
                                <button type="button"
                                    @click="openCompletedModal(
                                        @js($orderCode),
                                        @js($firstProductName),
                                        @js($firstProductMeta),
                                        @js($firstProductImage),
                                        @js(route('customer.orders.review.page', $o->id)),
                                        @js(route('customer.orders.claim.page', $o->id))
                                    )"
                                    class="inline-flex items-center gap-1.5 border border-[#DFC7C9] bg-white hover:bg-[#FAF6F1] text-[#680B16] text-[11px] font-semibold px-4 py-1.5 rounded-full transition cursor-pointer">
                                    <i class="fa-solid fa-ellipsis text-xs"></i>
                                    <span>Opsi Selesai</span>
                                </button>

                                {{-- Status Sedang Dikemas / Dibatalkan: tanda garis tipis sesuai desain --}}
                                @else
                                <span class="text-xs text-[#9A8B86] pr-2">—</span>
                                @endif

                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <!-- Tampilan Kosong Rapi Jika Customer Belum Memiliki Pesanan Real -->
        <div class="py-16 px-6 text-center">
            <div class="w-14 h-14 mx-auto rounded-full bg-[#FAF6F1] border border-[#EAE0D6] flex items-center justify-center text-2xl text-[#C8A14B] mb-3">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <p class="font-bold text-base text-[#231012]">Belum Ada Pesanan</p>
            <p class="text-xs text-[#8E7D78] mt-1 max-w-sm mx-auto">
                Pesanan perhiasan yang kamu checkout akan otomatis muncul dan dapat dipantau statusnya di halaman ini.
            </p>
            <a href="{{ route('products.index') }}"
                class="mt-5 inline-flex items-center gap-2 bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold px-6 py-2.5 rounded-full shadow-sm transition">
                <span>Mulai Belanja</span>
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
            </a>
        </div>
        @endif

    </section>

    {{-- =====================================================================
         3. BANNER NOTIFIKASI PESANAN SUDAH DIKEMAS (PERSIS DESAIN PEARLYS)
         Otomatis muncul apabila ada pesanan real yang statusnya sudah
         "Sedang Dikemas" (ready_to_ship) atau "Dalam Pengiriman" (shipped),
         menjelaskan bahwa paket tidak dapat dibatalkan beserta nomor resinya.
    ===================================================================== --}}
    @php
    $lockedOrder = $realOrders->first(fn ($ord) => in_array($ord->status, ['ready_to_ship', 'shipped']));
    @endphp
    @if($lockedOrder)
    <section class="mt-6 bg-[#EFE8DC] border border-[#CEB696] rounded-[20px] p-5 flex items-start sm:items-center gap-4 shadow-sm">
        <!-- Ikon gembok bulat warna cokelat keemasan -->
        <div class="w-11 h-11 rounded-full bg-[#9A5208] text-white flex items-center justify-center shrink-0 shadow-sm">
            <i class="fa-solid fa-lock text-base"></i>
        </div>

        <!-- Judul & penjelasan pemberitahuan -->
        <div>
            <h2 class="font-extrabold text-sm sm:text-[15px] text-[#2B1D14]">
                Pesanan Sudah Dikemas &amp; Tidak Dapat Dibatalkan
            </h2>
            <p class="text-xs sm:text-[13px] text-[#5C4A3E] mt-1 leading-relaxed">
                Paket Anda sudah melewati tahap pemeriksaan kualitas, disegel, dan memiliki label resi pengiriman
                (<strong class="text-[#2B1D14]">{{ $lockedOrder->tracking_number ?? $lockedOrder->order_number }}</strong>).
                Pembatalan tidak dapat dilakukan pada tahap ini. Jika masih ada kendala setelah paket diterima, Anda
                dapat mengajukan pengembalian melalui halaman
                <a href="{{ route('customer.orders') }}" class="text-[#7A2E37] font-semibold underline hover:text-[#4F0811] transition">
                    Pesanan Selesai
                </a>.
            </p>
        </div>
    </section>
    @endif


    {{-- =====================================================================
         4. POP-UP MODAL "BATALKAN PESANAN" (SESUAI DESAIN PEARLYS)
         Muncul otomatis dengan latar buram saat tombol "⊗ Batalkan" diklik.
         Alasan pembatalan langsung dikirim ke backend (field cancel_reason).
    ===================================================================== --}}
    <div x-show="cancelModalOpen"
        x-cloak
        x-transition.opacity.duration.200ms
        @click.self="closeCancelModal()"
        class="fixed inset-0 z-50 bg-[#2A1417]/50 backdrop-blur-sm flex items-center justify-center p-4">

        <!-- Kotak Pop-up Putih Melayang -->
        <div x-show="cancelModalOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white rounded-[24px] w-full max-w-md p-6 shadow-2xl border border-[#EFE5DC]">

            <!-- Header Pop-up: Ikon Merah Muda, Judul + Info Pesanan, & Tombol Tutup (×) -->
            <div class="flex items-start justify-between gap-3 pb-4 border-b border-[#F2E8E0]">
                <div class="flex items-center gap-3.5">
                    <!-- Ikon silang bulat merah lembut -->
                    <div class="w-10 h-10 rounded-full bg-[#FDECEF] text-[#C81E32] flex items-center justify-center shrink-0">
                        <i class="fa-regular fa-circle-xmark text-base"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-extrabold text-base text-[#231012] leading-tight">
                            Batalkan Pesanan
                        </h3>
                        <p class="text-[11px] text-[#7A6A65] mt-0.5 truncate"
                            x-text="cancelOrderCode + ' • ' + cancelProductName"></p>
                    </div>
                </div>

                <!-- Tombol Bulat Tutup Modal (×) -->
                <button type="button"
                    @click="closeCancelModal()"
                    aria-label="Tutup"
                    class="w-8 h-8 rounded-full border border-[#E5D7CE] hover:bg-[#FAF6F1] text-[#5C4E4A] flex items-center justify-center shrink-0 cursor-pointer transition">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>

            <!-- Form Pengiriman Pembatalan Pesanan ke Backend -->
            <form :action="cancelActionUrl" method="POST" class="mt-5">
                @csrf

                <!-- Dropdown Pilihan Alasan Pembatalan -->
                <div>
                    <label class="block text-xs font-bold text-[#231012] mb-2">
                        Alasan Pembatalan
                    </label>
                    <div class="relative">
                        <select name="cancel_reason" x-model="cancelReason"
                            class="appearance-none w-full h-11 bg-[#FAF5F0] border border-[#E5D7CE] focus:border-[#B91C1C] rounded-full pl-4 pr-10 text-xs text-[#231012] focus:outline-none cursor-pointer transition">
                            <option value="Ingin mengganti produk atau varian">Ingin mengganti produk atau varian</option>
                            <option value="Ingin mengubah alamat pengiriman">Ingin mengubah alamat pengiriman</option>
                            <option value="Berubah pikiran / tidak jadi membeli">Berubah pikiran / tidak jadi membeli</option>
                            <option value="Ingin mengganti metode pembayaran atau voucher">Ingin mengganti metode pembayaran atau voucher</option>
                            <option value="Waktu pengiriman terlalu lama">Waktu pengiriman terlalu lama</option>
                        </select>
                        <i class="fa-solid fa-chevron-down text-[10px] text-[#7A6A65] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Kotak Keterangan Krem Lembut -->
                <div class="mt-4 bg-[#FAF5F0] border border-[#EDE1D7] rounded-2xl px-4 py-3.5 text-xs text-[#5C4E4A] leading-relaxed">
                    Pesanan yang baru di-checkout dan belum dikemas dapat dibatalkan langsung.
                </div>

                <!-- Baris Tombol Bawah: "Kembali" & "Ya, Batalkan Pesanan" -->
                <div class="mt-6 flex items-center justify-end gap-3">
                    <button type="button"
                        @click="closeCancelModal()"
                        class="border border-[#DFD2C8] bg-white hover:bg-[#FAF6F1] text-[#231012] text-xs font-bold px-5 py-2.5 rounded-full cursor-pointer transition">
                        Kembali
                    </button>

                    <button type="submit"
                        class="bg-[#B91C1C] hover:bg-[#991B1B] text-white text-xs font-bold px-6 py-2.5 rounded-full shadow-[0_6px_16px_rgba(185,28,28,0.28)] cursor-pointer transition">
                        Ya, Batalkan Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>


    {{-- =====================================================================
         5. POP-UP MODAL "PESANAN SELESAI" (PILIH ULASAN / PENGEMBALIAN)
         Muncul otomatis saat tombol "••• Opsi Selesai" diklik sebelum masuk
         ke halaman Ruang Ulasan atau Form Pengajuan Pengembalian.
    ===================================================================== --}}
    <div x-show="completedModalOpen"
        x-cloak
        x-transition.opacity.duration.200ms
        @click.self="closeCompletedModal()"
        class="fixed inset-0 z-50 bg-[#2A1417]/50 backdrop-blur-sm flex items-center justify-center p-4">

        <!-- Kotak Pop-up Putih Melayang -->
        <div x-show="completedModalOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white rounded-[24px] w-full max-w-md p-6 shadow-2xl border border-[#EFE5DC]">

            <!-- Header Pop-up: Ikon Hijau Mint, Judul "Pesanan Selesai", & Tombol Tutup (×) -->
            <div class="flex items-start justify-between gap-3 pb-4 border-b border-[#F2E8E0]">
                <div class="flex items-center gap-3.5">
                    <!-- Ikon centang bulat hijau lembut -->
                    <div class="w-10 h-10 rounded-full bg-[#E3F3EA] text-[#1E7A50] flex items-center justify-center shrink-0">
                        <i class="fa-regular fa-circle-check text-base"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-extrabold text-base text-[#231012] leading-tight">
                            Pesanan Selesai
                        </h3>
                        <p class="text-[11px] text-[#7A6A65] mt-0.5 truncate"
                            x-text="completedOrderCode + ' • ' + completedProductName"></p>
                    </div>
                </div>

                <!-- Tombol Bulat Tutup Modal (×) -->
                <button type="button"
                    @click="closeCompletedModal()"
                    aria-label="Tutup"
                    class="w-8 h-8 rounded-full border border-[#E5D7CE] hover:bg-[#FAF6F1] text-[#5C4E4A] flex items-center justify-center shrink-0 cursor-pointer transition">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>

            <!-- Kotak Ringkasan Produk Krem Lembut -->
            <div class="mt-4 bg-[#FAF5F0] border border-[#EDE1D7] rounded-2xl p-3.5 flex items-center gap-3.5">
                <!-- Kotak Foto Produk Asli Seller -->
                <div class="w-12 h-12 rounded-xl border border-[#E8DDD5] bg-white overflow-hidden shrink-0 flex items-center justify-center">
                    <template x-if="completedProductImage">
                        <img :src="completedProductImage" :alt="completedProductName" class="w-full h-full object-cover">
                    </template>
                    <template x-if="!completedProductImage">
                        <i class="fa-regular fa-gem text-[#C8A14B]/70 text-sm"></i>
                    </template>
                </div>

                <!-- Nama Produk & Detail Jumlah + Material + Total -->
                <div class="min-w-0">
                    <div class="font-extrabold text-sm text-[#231012] truncate" x-text="completedProductName"></div>
                    <div class="text-[11px] text-[#7A6A65] mt-0.5 truncate" x-text="completedProductMeta"></div>
                </div>
            </div>

            <!-- Teks Instruksi Pilihan Aksi -->
            <p class="text-xs text-[#6E5C57] mt-4 mb-3.5">
                Pilih tindakan untuk pesanan yang sudah selesai ini:
            </p>

            <!-- 2 Tombol Aksi Penuh: "Beri Ulasan Produk" (Marun) & "Ajukan Pengembalian" (Outline Merah) -->
            <div class="space-y-3">
                <a :href="completedReviewUrl"
                    class="w-full bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold py-3 rounded-full shadow-[0_6px_16px_rgba(104,11,22,0.25)] flex items-center justify-center gap-2 transition">
                    <i class="fa-regular fa-comment-dots text-xs"></i>
                    <span>Beri Ulasan Produk</span>
                </a>

                <a :href="completedClaimUrl"
                    class="w-full bg-[#FFFDFC] hover:bg-[#FDECEF] border border-[#E2B8BC] text-[#9E2433] text-xs font-bold py-3 rounded-full flex items-center justify-center gap-2 transition">
                    <i class="fa-solid fa-box-open text-xs"></i>
                    <span>Ajukan Pengembalian</span>
                </a>
            </div>
        </div>
    </div>

</div>
@endsection