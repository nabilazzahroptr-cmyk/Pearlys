{{-- Memakai kerangka Navbar & Footer dari resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Judul halaman pada tab browser --}}
@section('title', 'Form Pengajuan Pengembalian — PEARLYS')

@section('content')

@php
/*
|--------------------------------------------------------------------------
| DATA RINGKAS PESANAN & PRODUK YANG DIAJUKAN PENGEMBALIAN
|--------------------------------------------------------------------------
| Menyiapkan kode pesanan berawalan #, produk utama, dan jumlah maksimal
| barang (pcs) yang boleh dikembalikan sesuai isi pesanan asli di database.
*/
$orderCode = str_starts_with($order->order_number, '#') ? $order->order_number : '#' . $order->order_number;
$firstItem = $order->items->first();
$totalQty = max((int) $order->items->sum('quantity'), 1);
@endphp

<!--
    WADAH UTAMA HALAMAN FORM PENGAJUAN PENGEMBALIAN
    max-w-3xl mx-auto : Lebar kolom tengah rapi & elegan persis seperti desain
    px-4 md:px-6      : Jarak kiri-kanan layar
    pt-7 pb-16        : Jarak atas dan bawah sebelum footer
-->
<div class="max-w-3xl mx-auto px-4 md:px-6 pt-7 pb-16">

    {{-- =====================================================================
         1. TOMBOL KEMBALI & HEADER LAYANAN PURNA JUAL PEARLYS
    ===================================================================== --}}
    <div>
        <!-- Tombol pill blush lembut kembali ke halaman Pesanan Saya -->
        <a href="{{ route('customer.orders') }}"
            class="inline-flex items-center gap-2 bg-[#EFE0D8] hover:bg-[#E5CFC3] text-[#680B16] text-xs font-semibold px-4 py-1.5 rounded-full transition">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali ke Pesanan Selesai</span>
        </a>

        <!-- Label kecil marun di atas judul -->
        <p class="text-[10px] font-bold tracking-[0.08em] text-[#7A1320] uppercase mt-5">
            LAYANAN PURNA JUAL PEARLYS
        </p>

        <!-- Judul Utama Halaman -->
        <h1 class="text-2xl sm:text-[30px] font-extrabold text-[#231012] mt-1 tracking-tight leading-tight">
            Form Pengajuan Pengembalian
        </h1>

        <!-- Subjudul ketentuan pengembalian -->
        <p class="text-xs sm:text-[13px] text-[#6E5C57] mt-1.5">
            Ajukan penukaran unit baru atau pengembalian dana maksimal 7 hari setelah pesanan diterima.
        </p>
    </div>


    {{-- =====================================================================
         2. KARTU PUTIH FORMULIR PENGAJUAN PENGEMBALIAN
         Menggunakan Alpine.js untuk menggabungkan Alasan, Jumlah, Rekening,
         dan Detail Kendala secara otomatis ke input "reason" agar langsung
         tersimpan ke backend route('customer.orders.claim') tanpa ubah DB.
    ===================================================================== --}}
    <section
        x-data="{
            alasan: 'Barang rusak / cacat',
            solusi: 'return',
            jumlah: '1 pcs',
            rekening: '',
            detail: '',
            get compiledReason() {
                let text = 'Alasan: ' + this.alasan + ' | Jumlah: ' + this.jumlah;
                if (this.rekening.trim() !== '') {
                    text += ' | Rekening/E-Wallet: ' + this.rekening.trim();
                }
                if (this.detail.trim() !== '') {
                    text += ' | Detail Kendala: ' + this.detail.trim();
                }
                return text;
            }
        }"
        class="mt-6 bg-white rounded-[24px] p-6 sm:p-8 border border-[#EFE5DC] shadow-[0_12px_32px_rgba(58,5,12,0.08)]">

        <!-- Baris Atas Kartu: Nomor Pesanan, Nomor Resi, & Badge Hijau "Pesanan Diterima" -->
        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-[#EFE5DC]">
            <div class="flex flex-wrap items-baseline gap-2.5">
                <span class="font-extrabold text-sm text-[#231012]">{{ $orderCode }}</span>
                <span class="text-[11px] text-[#8E7D78]">
                    Resi: {{ $order->tracking_number ?? 'Belum dicetak' }}
                </span>
            </div>

            <!-- Badge Status Hijau -->
            <span class="inline-block bg-[#217852] text-white text-[11px] font-bold px-3.5 py-1 rounded-full">
                Pesanan Diterima
            </span>
        </div>

        <!-- Kotak Krem Ringkasan Produk Pesanan -->
        <div class="mt-5 bg-[#F8F3EE] border border-[#EAE0D6] rounded-2xl px-5 py-4 flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-1">
                @foreach($order->items as $item)
                <div>
                    <div class="font-extrabold text-sm text-[#231012]">{{ $item->product_name }}</div>
                    <div class="text-[11px] text-[#7A6A65] mt-0.5">
                        {{ $item->quantity }}x
                        @if($item->product && $item->product->material)
                        <span> • {{ $item->product->material }}</span>
                        @endif
                        @if($order->completed_at)
                        <span> • Diterima {{ $order->completed_at->format('d M Y') }}</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Total Harga Pesanan berwarna marun -->
            <div class="font-extrabold text-sm text-[#680B16] whitespace-nowrap">
                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </div>
        </div>

        <!-- Form Pengajuan Pengembalian (POST ke customer.orders.claim) -->
        <form action="{{ route('customer.orders.claim', $order->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="mt-6 space-y-4">
            @csrf

            <!-- Input tersembunyi reason yang otomatis menggabungkan seluruh isian form -->
            <input type="hidden" name="reason" :value="compiledReason">

            <!-- Baris 1: Alasan Pengembalian & Solusi yang Diinginkan (2 kolom sejajar) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Dropdown 1: Alasan Pengembalian -->
                <div>
                    <label class="block text-[11px] font-bold text-[#231012] mb-1.5">
                        Alasan Pengembalian
                    </label>
                    <div class="relative">
                        <select x-model="alasan"
                            class="appearance-none w-full h-10 bg-[#F8F3EE] border border-[#E5D7CE] focus:border-[#680B16] rounded-xl pl-4 pr-9 text-xs text-[#231012] focus:outline-none cursor-pointer transition">
                            <option value="Barang rusak / cacat">Barang rusak / cacat</option>
                            <option value="Barang tidak sesuai pesanan">Barang tidak sesuai pesanan</option>
                            <option value="Jumlah barang kurang">Jumlah barang kurang</option>
                            <option value="Produk salah ukuran / varian">Produk salah ukuran / varian</option>
                        </select>
                        <i class="fa-solid fa-chevron-down text-[10px] text-[#7A6A65] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Dropdown 2: Solusi yang Diinginkan (dikirim ke field "type" backend: return / refund / damage) -->
                <div>
                    <label class="block text-[11px] font-bold text-[#231012] mb-1.5">
                        Solusi yang Diinginkan
                    </label>
                    <div class="relative">
                        <select name="type" x-model="solusi"
                            class="appearance-none w-full h-10 bg-[#F8F3EE] border border-[#E5D7CE] focus:border-[#680B16] rounded-xl pl-4 pr-9 text-xs text-[#231012] focus:outline-none cursor-pointer transition">
                            <option value="return">Tukar Unit Baru</option>
                            <option value="refund">Pengembalian Dana (Refund)</option>
                            <option value="damage">Klaim Barang Rusak / Cacat</option>
                        </select>
                        <i class="fa-solid fa-chevron-down text-[10px] text-[#7A6A65] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>
            </div>

            <!-- Baris 2: Jumlah Barang Dikembalikan & Rekening / E-Wallet (2 kolom sejajar) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Dropdown 3: Jumlah Barang Dikembalikan -->
                <div>
                    <label class="block text-[11px] font-bold text-[#231012] mb-1.5">
                        Jumlah Barang Dikembalikan
                    </label>
                    <div class="relative">
                        <select x-model="jumlah"
                            class="appearance-none w-full h-10 bg-[#F8F3EE] border border-[#E5D7CE] focus:border-[#680B16] rounded-xl pl-4 pr-9 text-xs text-[#231012] focus:outline-none cursor-pointer transition">
                            @for($q = 1; $q <= $totalQty; $q++)
                                <option value="{{ $q }} pcs">{{ $q }} pcs</option>
                                @endfor
                        </select>
                        <i class="fa-solid fa-chevron-down text-[10px] text-[#7A6A65] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Input Teks: Rekening / E-Wallet (Jika Refund) -->
                <div>
                    <label class="block text-[11px] font-bold text-[#231012] mb-1.5">
                        Rekening / E-Wallet (Jika Refund)
                    </label>
                    <input type="text"
                        x-model="rekening"
                        placeholder="Contoh: BCA 1234567890 a.n Nadia"
                        class="w-full h-10 bg-[#F8F3EE] border border-[#E5D7CE] focus:border-[#680B16] rounded-xl px-4 text-xs text-[#231012] placeholder:text-[#9A8B86] focus:outline-none transition">
                </div>
            </div>

            <!-- Baris 3: Textarea Detail Kendala -->
            <div>
                <label class="block text-[11px] font-bold text-[#231012] mb-1.5">
                    Detail Kendala
                </label>
                <textarea x-model="detail"
                    rows="4"
                    required
                    placeholder="Jelaskan kondisi barang yang diterima secara detail..."
                    class="w-full bg-[#F8F3EE] border border-[#E5D7CE] focus:border-[#680B16] rounded-xl p-4 text-xs text-[#231012] placeholder:text-[#9A8B86] focus:outline-none resize-none transition"></textarea>
            </div>

            <!-- Baris 4: Upload Foto / Video Bukti Kondisi Barang -->
            <div>
                <label class="block text-[11px] font-bold text-[#231012] mb-1.5">
                    Foto / Video Bukti Kondisi Barang
                </label>
                <div class="w-full bg-[#F8F3EE] border border-[#E5D7CE] rounded-xl px-3.5 py-2 flex items-center">
                    <input type="file"
                        name="media"
                        accept=".jpg,.jpeg,.png,.mp4,.mov"
                        class="w-full text-xs text-[#5C4E4A] file:mr-3 file:py-1 file:px-3 file:rounded-md file:border file:border-[#6E5C57] file:text-xs file:font-semibold file:bg-white file:text-[#231012] hover:file:bg-[#FAF6F1] cursor-pointer">
                </div>
            </div>

            <!-- Baris 5: Garis Pemisah & Tombol Aksi "Batal" + "Kirim Pengajuan Pengembalian" -->
            <div class="pt-5 mt-2 border-t border-[#EFE5DC] flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('customer.orders') }}"
                    class="border border-[#DFD2C8] bg-white hover:bg-[#FAF6F1] text-[#231012] text-xs font-bold px-6 py-2.5 rounded-full transition">
                    Batal
                </a>

                <button type="submit"
                    class="bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold px-6 py-2.5 rounded-full shadow-[0_6px_16px_rgba(104,11,22,0.28)] transition cursor-pointer">
                    Kirim Pengajuan Pengembalian
                </button>
            </div>
        </form>
    </section>

</div>
@endsection