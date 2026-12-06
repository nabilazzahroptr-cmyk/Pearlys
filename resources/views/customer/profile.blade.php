{{-- Memakai kerangka Navbar & Footer dari resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Judul halaman pada tab browser --}}
@section('title', 'Profil Saya — PEARLYS')

@section('content')

@php
/*
|--------------------------------------------------------------------------
| FORMAT ALAMAT UTAMA CUSTOMER
|--------------------------------------------------------------------------
| Menggabungkan detail alamat default dari tabel addresses menjadi satu baris
| ringkas untuk ditampilkan di kartu "Akun & Alamat Saya".
*/
$formattedAddress = null;
if ($defaultAddress) {
$parts = array_filter([
$defaultAddress->landmark,
$defaultAddress->house_number ? 'No. ' . $defaultAddress->house_number : null,
$defaultAddress->village,
$defaultAddress->district,
$defaultAddress->city,
$defaultAddress->postal_code,
]);
$formattedAddress = implode(', ', $parts);
}
@endphp

<!--
    WADAH UTAMA HALAMAN PROFIL
    max-w-3xl mx-auto : Lebar kolom tengah elegan persis seperti desain
    px-4 md:px-6      : Jarak kiri-kanan layar agar rapi di HP maupun laptop
    pt-6 pb-16        : Jarak atas dan bawah sebelum footer
-->
<div class="max-w-3xl mx-auto px-4 md:px-6 pt-6 pb-16">

    {{-- =====================================================================
         1. BARIS ATAS: TOMBOL "← Kembali ke Beranda" (KIRI) & "Keluar" (KANAN)
    ===================================================================== --}}
    <div class="flex items-center justify-between gap-4">
        <!-- Tombol pill blush lembut untuk kembali ke halaman Beranda -->
        <a href="{{ route('home') }}"
            class="inline-flex items-center gap-2 bg-[#EFE0D8] hover:bg-[#E5CFC3] text-[#680B16] text-xs font-semibold px-4 py-2 rounded-full transition">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali ke Beranda</span>
        </a>

        <!-- Form tombol Keluar (Logout akun customer) -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5C4E4A] hover:text-[#680B16] transition cursor-pointer">
                <i class="fa-solid fa-right-from-bracket text-xs"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>


    {{-- =====================================================================
         2. HEADER PROFIL TENGAH (FOTO AVATAR + KAMERA, NAMA, EMAIL, BADGE)
    ===================================================================== --}}
    <section class="text-center mt-6 pb-8 border-b border-[#EAE0D5]">

        <!-- Foto Profil Bulat dengan Bingkai Emas & Tombol Ganti Foto (Kamera) -->
        <div class="relative inline-block">
            <div class="w-24 h-24 rounded-full border-[3px] border-[#C9A24B] bg-[#F4EAE4] shadow-[0_8px_20px_rgba(58,5,12,0.12)] overflow-hidden flex items-center justify-center">
                @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}"
                    alt="{{ $user->name }}"
                    class="w-full h-full object-cover">
                @else
                <!-- Inisial nama jika customer belum meng-upload foto profil -->
                <span class="text-3xl font-extrabold text-[#680B16]">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </span>
                @endif
            </div>

            <!-- Form upload foto profil langsung aktif begitu gambar dipilih -->
            <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label class="absolute bottom-0 right-0 w-7 h-7 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white border-2 border-[#FAF6F1] flex items-center justify-center shadow cursor-pointer transition"
                    title="Ganti Foto Profil">
                    <i class="fa-solid fa-camera text-[10px]"></i>
                    <input type="file" name="avatar" accept="image/*" class="hidden" onchange="this.form.submit()">
                </label>
            </form>
        </div>

        <!-- Nama Lengkap Customer -->
        <h1 class="text-2xl sm:text-[26px] font-extrabold text-[#680B16] mt-4 tracking-tight">
            {{ $user->name }}
        </h1>

        <!-- Email & Nomor Handphone -->
        <p class="text-xs text-[#7A6A65] mt-1">
            {{ $user->email }}
            @if($user->phone)
            <span class="mx-1">•</span>{{ $user->phone }}
            @endif
        </p>

        <!-- Badge Status Keanggotaan Emas Lembut -->
        <div class="mt-3">
            <span class="inline-flex items-center gap-1.5 bg-[#F3E7C6] text-[#6E5111] text-[11px] font-bold px-4 py-1 rounded-full">
                <i class="fa-regular fa-circle-check text-[11px]"></i>
                <span>
                    @if($user->role === 'superadmin')
                    PEARLYS SuperAdmin
                    @elseif($isActiveReseller)
                    PEARLYS Reseller
                    @else
                    PEARLYS Member
                    @endif
                </span>
            </span>
        </div>
    </section>


    {{-- =====================================================================
         3. SECTION "PESANAN SAYA" (3 PILL STATUS: DIPROSES, DIKIRIM, SELESAI)
         Menampilkan jumlah pesanan real dari database sesuai statusnya.
    ===================================================================== --}}
    <section class="py-7 border-b border-[#EAE0D5]">
        <!-- Header section -->
        <div class="flex items-center justify-between gap-2 mb-4">
            <h2 class="text-base font-extrabold text-[#680B16]">Pesanan Saya</h2>
            <a href="{{ route('customer.orders') }}"
                class="text-xs font-bold text-[#680B16] hover:underline inline-flex items-center gap-1">
                <span>Lihat Semua</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <!-- Grid 3 pill status pesanan -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
            <!-- Status 1: Diproses (warna blush lembut + angka bulat marun) -->
            <a href="{{ route('customer.orders') }}"
                class="bg-[#F4E6E4] hover:bg-[#EED9D6] rounded-full px-5 py-3 flex items-center justify-between transition">
                <span class="flex items-center gap-2.5 text-xs font-bold text-[#231012]">
                    <i class="fa-solid fa-box-archive text-[#680B16] text-sm"></i>
                    <span>Diproses</span>
                </span>
                <span class="min-w-[24px] h-5 px-2 rounded-full bg-[#680B16] text-white text-[11px] font-bold flex items-center justify-center">
                    {{ $countDiproses }}
                </span>
            </a>

            <!-- Status 2: Dikirim (warna blush lembut + angka bulat marun) -->
            <a href="{{ route('customer.orders') }}"
                class="bg-[#F4E6E4] hover:bg-[#EED9D6] rounded-full px-5 py-3 flex items-center justify-between transition">
                <span class="flex items-center gap-2.5 text-xs font-bold text-[#231012]">
                    <i class="fa-solid fa-truck-fast text-[#680B16] text-sm"></i>
                    <span>Dikirim</span>
                </span>
                <span class="min-w-[24px] h-5 px-2 rounded-full bg-[#680B16] text-white text-[11px] font-bold flex items-center justify-center">
                    {{ $countDikirim }}
                </span>
            </a>

            <!-- Status 3: Selesai (warna emas krem lembut + angka bulat hijau) -->
            <a href="{{ route('customer.orders') }}"
                class="bg-[#F3E9CE] hover:bg-[#ECDEBA] rounded-full px-5 py-3 flex items-center justify-between transition">
                <span class="flex items-center gap-2.5 text-xs font-bold text-[#231012]">
                    <i class="fa-regular fa-circle-check text-[#1E7A50] text-sm"></i>
                    <span>Selesai</span>
                </span>
                <span class="min-w-[24px] h-5 px-2 rounded-full bg-[#1E7A50] text-white text-[11px] font-bold flex items-center justify-center">
                    {{ $countSelesai }}
                </span>
            </a>
        </div>
    </section>


    {{-- =====================================================================
         4. SECTION "AKTIVITAS SAYA" (2 KARTU PUTIH: KERANJANG & MULAI JUAL)
    ===================================================================== --}}
    <section class="py-7 border-b border-[#EAE0D5]">
        <h2 class="text-base font-extrabold text-[#680B16] mb-4">Aktivitas Saya</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Kartu 1: Keranjang Saya (menampilkan jumlah produk real di keranjang) -->
            <a href="{{ route('customer.cart') }}"
                class="group bg-white rounded-[18px] p-4 border border-[#EFE5DC] shadow-[0_8px_22px_rgba(58,5,12,0.06)] hover:border-[#680B16] flex items-center justify-between gap-3 transition">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-full bg-[#F6E6E8] text-[#680B16] flex items-center justify-center text-sm shrink-0">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-[#231012]">Keranjang Saya</div>
                        <div class="text-[11px] text-[#8E7D78] mt-0.5">
                            {{ $cartCount }} produk siap checkout
                        </div>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-xs text-[#6E5C57] group-hover:translate-x-0.5 transition"></i>
            </a>

            <!-- Kartu 2: Mulai Jual / Dashboard Reseller / Dashboard SuperAdmin -->
            @if($user->role === 'superadmin')
            <a href="{{ route('superadmin.dashboard') }}"
                class="group bg-white rounded-[18px] p-4 border border-[#EFE5DC] shadow-[0_8px_22px_rgba(58,5,12,0.06)] hover:border-[#680B16] flex items-center justify-between gap-3 transition">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-full bg-[#F5ECD3] text-[#8E6A1A] flex items-center justify-center text-sm shrink-0">
                        <i class="fa-solid fa-gauge"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-[#231012]">Dashboard SuperAdmin</div>
                        <div class="text-[11px] text-[#8E7D78] mt-0.5">Kelola sistem &amp; toko PEARLYS</div>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-xs text-[#6E5C57] group-hover:translate-x-0.5 transition"></i>
            </a>
            @elseif($isActiveReseller)
            <a href="{{ route('reseller.dashboard') }}"
                class="group bg-white rounded-[18px] p-4 border border-[#EFE5DC] shadow-[0_8px_22px_rgba(58,5,12,0.06)] hover:border-[#680B16] flex items-center justify-between gap-3 transition">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-full bg-[#F5ECD3] text-[#8E6A1A] flex items-center justify-center text-sm shrink-0">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-[#231012]">Dashboard Toko Reseller</div>
                        <div class="text-[11px] text-[#8E7D78] mt-0.5">Kelola produk &amp; pesanan tokomu</div>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-xs text-[#6E5C57] group-hover:translate-x-0.5 transition"></i>
            </a>
            @else
            <a href="{{ route('reseller.register') }}"
                class="group bg-white rounded-[18px] p-4 border border-[#EFE5DC] shadow-[0_8px_22px_rgba(58,5,12,0.06)] hover:border-[#680B16] flex items-center justify-between gap-3 transition">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-full bg-[#F5ECD3] text-[#8E6A1A] flex items-center justify-center text-sm shrink-0">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-[#231012]">Mulai Jual</div>
                        <div class="text-[11px] text-[#8E7D78] mt-0.5">
                            @if($userStore && $userStore->status === 'pending')
                            Pengajuan toko sedang ditinjau Admin
                            @else
                            Buka toko reseller di PEARLYS
                            @endif
                        </div>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-xs text-[#6E5C57] group-hover:translate-x-0.5 transition"></i>
            </a>
            @endif
        </div>
    </section>


    {{-- =====================================================================
         5. SECTION "AKUN & ALAMAT SAYA" (NOMOR HP & ALAMAT PENGIRIMAN UTAMA)
         Tombol "Ubah No. HP" langsung mengarah ke halaman khusus Ubah Nomor HP.
    ===================================================================== --}}
    <section class="py-7 border-b border-[#EAE0D5]">
        <!-- Header section -->
        <div class="flex items-center justify-between gap-2 mb-4">
            <h2 class="text-base font-extrabold text-[#680B16]">Akun &amp; Alamat Saya</h2>
            <span class="text-[11px] text-[#8E7D78]">Klik Ubah untuk memperbarui</span>
        </div>

        <!-- Satu kartu putih dengan 2 baris dipisahkan garis halus -->
        <div class="bg-white rounded-[20px] border border-[#EFE5DC] shadow-[0_8px_22px_rgba(58,5,12,0.06)] divide-y divide-[#F3EAE2]">

            <!-- Baris 1: Nomor Handphone + tombol "Ubah No. HP" menuju halaman Ubah Nomor HP -->
            <div class="p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-full bg-[#F6E6E8] text-[#680B16] flex items-center justify-center text-sm shrink-0">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-[#231012]">Nomor Handphone</div>
                        <div class="text-xs text-[#7A6A65] mt-0.5">
                            {{ $user->phone ?: 'Belum diatur — klik Ubah No. HP' }}
                        </div>
                    </div>
                </div>

                <a href="{{ route('customer.profile.phone') }}"
                    class="border border-[#E5D5CE] hover:border-[#680B16] hover:bg-[#FAF6F1] text-[#680B16] text-[11px] font-semibold px-4 py-1.5 rounded-full transition shrink-0">
                    Ubah No. HP
                </a>
            </div>

            <!-- Baris 2: Alamat Pengiriman Utama + tombol "Ubah Alamat" -->
            <div class="p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3.5 max-w-lg">
                    <div class="w-10 h-10 rounded-full bg-[#F6E6E8] text-[#680B16] flex items-center justify-center text-sm shrink-0">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-[#231012]">Alamat Pengiriman Utama</div>
                        <div class="text-xs text-[#7A6A65] mt-0.5 leading-relaxed">
                            {{ $formattedAddress ?: 'Belum ada alamat pengiriman tersimpan' }}
                        </div>
                    </div>
                </div>

                <a href="{{ route('customer.addresses') }}"
                    class="border border-[#E5D5CE] hover:border-[#680B16] hover:bg-[#FAF6F1] text-[#680B16] text-[11px] font-semibold px-4 py-1.5 rounded-full transition shrink-0">
                    Ubah Alamat
                </a>
            </div>

        </div>
    </section>


    {{-- =====================================================================
         6. SECTION "VOUCHER SAYA" (DATA VOUCHER AKTIF REAL DARI DATABASE)
         Kartu bergantian warna blush lembut & emas krem lembut + tombol KLAIM.
    ===================================================================== --}}
    <section class="pt-7">
        <!-- Header section -->
        <div class="flex items-center justify-between gap-2 mb-4">
            <h2 class="text-base font-extrabold text-[#680B16]">Voucher Saya</h2>
            <span class="text-[11px] font-semibold text-[#6E5C57]">{{ $vouchers->count() }} Voucher Aktif</span>
        </div>

        <!-- Daftar Voucher Aktif -->
        <div class="space-y-3.5">
            @forelse($vouchers as $idx => $v)
            @php
            // Warna kartu bergantian: genap = blush lembut (#F4E7E4), ganjil = emas lembut (#F3EBD1)
            $isGoldCard = $idx % 2 === 1;
            $isClaimed = in_array($v->id, $claimedIds);
            @endphp
            <div class="{{ $isGoldCard ? 'bg-[#F3EBD1]' : 'bg-[#F4E7E4]' }} rounded-[20px] px-5 py-4 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3.5">
                    <div class="text-base {{ $isGoldCard ? 'text-[#5C4410]' : 'text-[#680B16]' }} w-6 text-center shrink-0">
                        <i class="fa-solid {{ $isGoldCard ? 'fa-truck-fast' : 'fa-ticket' }}"></i>
                    </div>
                    <div>
                        <div class="font-extrabold text-xs sm:text-sm {{ $isGoldCard ? 'text-[#4A3508]' : 'text-[#680B16]' }} tracking-wide">
                            {{ $v->code }}
                        </div>
                        <div class="text-[11px] text-[#6E5C57] mt-0.5">
                            {{ $v->name }} • Min. belanja Rp {{ number_format($v->min_purchase, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <!-- Tombol Klaim Voucher (terhubung langsung ke backend customer.voucher.claim) -->
                @if($isClaimed)
                <span class="bg-white/80 text-[#680B16] border border-[#DFC9C4] text-[10px] font-bold px-4 py-1.5 rounded-full tracking-wide">
                    DIKLAIM ✓
                </span>
                @else
                <form action="{{ route('customer.voucher.claim', $v->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-[#680B16] hover:bg-[#4F0811] text-white text-[10px] font-bold px-5 py-1.5 rounded-full tracking-wider shadow-sm transition cursor-pointer">
                        KLAIM
                    </button>
                </form>
                @endif
            </div>
            @empty
            <!-- Pesan rapi jika belum ada voucher aktif di database -->
            <div class="bg-white rounded-[18px] p-5 border border-[#EFE5DC] text-center text-xs text-[#8E7D78]">
                Belum ada voucher promo yang aktif saat ini.
            </div>
            @endforelse
        </div>
    </section>


    {{-- =====================================================================
         7. DUA KARTU BANTUAN BAWAH: "PENGADUAN SAYA" & "PUSAT BANTUAN"
    ===================================================================== --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">

        <!-- Kartu Kiri: Pengaduan Saya (putih melayang dengan ikon segitiga peringatan blush) -->
        <a href="{{ route('customer.help') }}"
            class="group bg-white rounded-[18px] p-4 border border-[#EFE5DC] shadow-[0_8px_22px_rgba(58,5,12,0.06)] hover:border-[#680B16] flex items-center justify-between gap-3 transition">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-full bg-[#F6E6E8] text-[#680B16] flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <div class="font-bold text-sm text-[#231012]">Pengaduan Saya</div>
                    <div class="text-[11px] text-[#8E7D78] mt-0.5">Laporkan kendala pesanan / toko</div>
                </div>
            </div>
            <i class="fa-solid fa-chevron-right text-xs text-[#6E5C57] group-hover:translate-x-0.5 transition"></i>
        </a>

        <!-- Kartu Kanan: Pusat Bantuan (blush lembut dengan ikon headset marun pekat) -->
        <a href="{{ route('customer.help') }}"
            class="group bg-[#F4EAE4] hover:bg-[#EDE0D8] rounded-[18px] p-4 border border-[#EAE0D8] flex items-center justify-between gap-3 transition">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-full bg-[#680B16] text-white flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <div>
                    <div class="font-bold text-sm text-[#231012]">Pusat Bantuan</div>
                    <div class="text-[11px] text-[#7A6A65] mt-0.5">Tanya CS &amp; input bantuan cepat</div>
                </div>
            </div>
            <i class="fa-solid fa-chevron-right text-xs text-[#6E5C57] group-hover:translate-x-0.5 transition"></i>
        </a>

    </section>

</div>
@endsection