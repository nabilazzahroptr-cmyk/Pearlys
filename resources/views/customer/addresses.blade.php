{{-- Menggunakan kerangka Navbar & Footer dari resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Judul tab browser (diperbarui ke PEARLYS) --}}
@section('title', 'Alamat Pengiriman — PEARLYS')

@section('content')

@php
/*
|--------------------------------------------------------------------------
| MENGAMBIL RINGKASAN KERANJANG USER UNTUK KARTU "RINGKASAN PESANAN"
|--------------------------------------------------------------------------
| Supaya kartu Ringkasan Pesanan di bawah form alamat tampil dengan data
| produk nyata yang ada di keranjang user saat ini (tanpa ubah controller).
*/
$cartItems = auth()->check()
? \App\Models\Cart::with('product')->where('user_id', auth()->id())->get()
: collect();

$cartSubtotal = 0;
$cartQty = 0;
foreach ($cartItems as $ci) {
if ($ci->product) {
$cartSubtotal += $ci->product->price * $ci->quantity;
$cartQty += $ci->quantity;
}
}
$shippingFee = $cartQty > 0 ? 9000 : 0;
$grandTotal = $cartSubtotal + $shippingFee;
@endphp

<!--
    WADAH UTAMA HALAMAN ALAMAT PENGIRIMAN
    x-data (Alpine.js) mengelola:
    - form       : nilai semua kotak input agar tombol "Isi data contoh" bisa mengisi otomatis
    - isComplete : mengecek apakah seluruh kolom wajib sudah terisi untuk ubah teks tombol marun
-->
<div
    x-data="{
        form: {
            recipient_name: '',
            province: '',
            city: '',
            district: '',
            village: '',
            landmark: '',
            house_number: '',
            postal_code: '',
            phone: ''
        },
        isiContoh() {
            this.form.recipient_name = 'Nadia Putri';
            this.form.province = 'DKI Jakarta';
            this.form.city = 'Jakarta Selatan';
            this.form.district = 'Kebayoran Baru';
            this.form.village = 'Senayan';
            this.form.landmark = 'Depan Masjid / Pagar Putih';
            this.form.house_number = 'No. 24';
            this.form.postal_code = '12190';
            this.form.phone = '081234567890';
        },
        get isComplete() {
            return this.form.recipient_name.trim() !== '' &&
                   this.form.province.trim() !== '' &&
                   this.form.city.trim() !== '' &&
                   this.form.district.trim() !== '' &&
                   this.form.village.trim() !== '' &&
                   this.form.postal_code.trim() !== '' &&
                   this.form.phone.trim() !== '';
        }
    }"
    class="max-w-7xl mx-auto px-4 md:px-6 pt-5 pb-16">

    {{-- =====================================================================
         1. TOMBOL KEMBALI (KIRI ATAS — SAMA PERSIS DENGAN DESAIN)
    ===================================================================== --}}
    <div class="mb-6">
        <a href="{{ route('customer.cart') }}"
            class="inline-flex items-center gap-2 bg-[#EFE0D8] hover:bg-[#E5CFC3] text-[#680B16] text-xs font-semibold px-4 py-1.5 rounded-full transition">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali</span>
        </a>
    </div>

    <!-- Layout 2 Kolom di Laptop: Kiri (7 kolom) = Form Alamat & Ringkasan Pesanan persis desain; Kanan (5 kolom) = Daftar Alamat Tersimpan -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- =================================================================
             KOLOM KIRI (7 KOLOM): KARTU 1 (ALAMAT) + KARTU 2 (RINGKASAN PESANAN)
        ================================================================= --}}
        <div class="lg:col-span-7 space-y-6">

            {{-- KARTU 1: 1. ALAMAT PENGIRIMAN (PERSIS GAMBAR DESAIN) --}}
            <section class="bg-white rounded-[26px] p-6 sm:p-8 border border-[#EFE5DC] shadow-[0_10px_30px_rgba(58,5,12,0.08)]">

                <!-- Header Kartu: "1. Alamat Pengiriman" + Tombol Pill "Isi data contoh" -->
                <div class="flex items-center justify-between gap-3 pb-4 border-b border-[#E8DED4]">
                    <h1 class="text-lg sm:text-xl font-extrabold text-[#231012]">
                        1. Alamat Pengiriman
                    </h1>
                    <button type="button"
                        @click="isiContoh()"
                        class="bg-[#EFE3BE] hover:bg-[#E4D29B] text-[#3A2610] text-[11px] font-bold px-3.5 py-1 rounded-full transition cursor-pointer">
                        Isi data contoh
                    </button>
                </div>

                <!-- Form Simpan Alamat (id="addressForm" dihubungkan ke tombol marun di Kartu Ringkasan Pesanan) -->
                <form id="addressForm" action="{{ route('customer.addresses.store') }}" method="POST" class="mt-5 space-y-3.5">
                    @csrf

                    <!-- Baris 1: Nama Lengkap -->
                    <div>
                        <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">Nama Lengkap</label>
                        <input type="text"
                            name="recipient_name"
                            x-model="form.recipient_name"
                            placeholder="Nama penerima"
                            required
                            class="w-full bg-[#F7F1EB] border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] placeholder:text-[#8E7D78] focus:outline-none transition">
                    </div>

                    <!-- Baris 2: Provinsi & Kabupaten / Kota -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">Provinsi</label>
                            <input type="text"
                                name="province"
                                x-model="form.province"
                                placeholder="Contoh: DKI Jakarta"
                                required
                                class="w-full bg-[#F7F1EB] border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] placeholder:text-[#8E7D78] focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">Kabupaten / Kota</label>
                            <input type="text"
                                name="city"
                                x-model="form.city"
                                placeholder="Contoh: Jakarta Selatan"
                                required
                                class="w-full bg-[#F7F1EB] border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] placeholder:text-[#8E7D78] focus:outline-none transition">
                        </div>
                    </div>

                    <!-- Baris 3: Kecamatan & Desa / Kelurahan -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">Kecamatan</label>
                            <input type="text"
                                name="district"
                                x-model="form.district"
                                placeholder="Contoh: Kebayoran Baru"
                                required
                                class="w-full bg-[#F7F1EB] border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] placeholder:text-[#8E7D78] focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">Desa / Kelurahan</label>
                            <input type="text"
                                name="village"
                                x-model="form.village"
                                placeholder="Contoh: Senayan"
                                required
                                class="w-full bg-[#F7F1EB] border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] placeholder:text-[#8E7D78] focus:outline-none transition">
                        </div>
                    </div>

                    <!-- Baris 4: Patokan -->
                    <div>
                        <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">Patokan</label>
                        <input type="text"
                            name="landmark"
                            x-model="form.landmark"
                            placeholder="Contoh: Depan Masjid / Pagar Putih"
                            class="w-full bg-[#F7F1EB] border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] placeholder:text-[#8E7D78] focus:outline-none transition">
                    </div>

                    <!-- Baris 5: No. Rumah & Kode Pos -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">No. Rumah</label>
                            <input type="text"
                                name="house_number"
                                x-model="form.house_number"
                                placeholder="Contoh: No. 24"
                                class="w-full bg-[#F7F1EB] border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] placeholder:text-[#8E7D78] focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">Kode Pos</label>
                            <input type="text"
                                name="postal_code"
                                x-model="form.postal_code"
                                placeholder="12190"
                                required
                                class="w-full bg-[#F7F1EB] border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] placeholder:text-[#8E7D78] focus:outline-none transition">
                        </div>
                    </div>

                    <!-- Baris 6: No. Telp -->
                    <div>
                        <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">No. Telp</label>
                        <input type="text"
                            name="phone"
                            x-model="form.phone"
                            placeholder="0812xxxxxxxx"
                            required
                            class="w-full bg-[#F7F1EB] border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] placeholder:text-[#8E7D78] focus:outline-none transition">
                    </div>

                    <!-- Checkbox Jadikan Alamat Utama -->
                    <label class="inline-flex items-center gap-2 pt-1 text-xs font-medium text-[#5C4E4A] cursor-pointer">
                        <input type="checkbox"
                            name="is_default"
                            value="1"
                            @checked($addresses->isEmpty())
                        class="rounded border-[#D5C5B8] text-[#680B16] focus:ring-[#680B16]">
                        <span>Jadikan Alamat Utama</span>
                    </label>
                </form>
            </section>


            {{-- KARTU 2: RINGKASAN PESANAN + TOMBOL MARUN PANJANG (PERSIS GAMBAR DESAIN) --}}
            <section class="bg-white rounded-[26px] p-6 sm:p-8 border border-[#EFE5DC] shadow-[0_10px_30px_rgba(58,5,12,0.08)]">
                <!-- Header Ringkasan Pesanan -->
                <div class="flex items-center justify-between pb-4 border-b border-[#E8DED4]">
                    <h2 class="text-base sm:text-lg font-extrabold text-[#231012]">Ringkasan Pesanan</h2>
                    <span class="text-xs font-bold text-[#7A1320]">{{ $cartQty }} item</span>
                </div>

                <!-- Daftar Item dari Keranjang User -->
                <div class="py-4 space-y-3 border-b border-[#EFE5DC]">
                    @forelse($cartItems as $ci)
                    @if($ci->product)
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <!-- Kotak Thumbnail Produk -->
                            <div class="w-12 h-12 rounded-xl overflow-hidden bg-[#FAF6F1] border border-[#E8DED4] shrink-0 flex items-center justify-center">
                                @if($ci->product->image)
                                <img src="{{ asset('storage/' . $ci->product->image) }}" alt="{{ $ci->product->name }}" class="w-full h-full object-cover">
                                @else
                                <i class="fa-regular fa-gem text-[#C8A14B] text-sm"></i>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <div class="font-bold text-xs sm:text-sm text-[#231012] truncate">{{ $ci->product->name }}</div>
                                <div class="text-[11px] text-[#8E7D78]">
                                    {{ $ci->quantity }}x • {{ $ci->product->size_spec ?? $ci->product->material }}
                                </div>
                            </div>
                        </div>
                        <div class="font-bold text-xs sm:text-sm text-[#231012] shrink-0">
                            Rp {{ number_format($ci->product->price * $ci->quantity, 0, ',', '.') }}
                        </div>
                    </div>
                    @endif
                    @empty
                    <p class="text-xs text-[#8E7D78]">Belum ada produk di keranjang.</p>
                    @endforelse
                </div>

                <!-- Rincian Subtotal & Ongkos Kirim -->
                <div class="py-4 space-y-2 text-xs sm:text-sm border-b border-[#EFE5DC]">
                    <div class="flex items-center justify-between text-[#5C4E4A]">
                        <span>Subtotal</span>
                        <span class="font-semibold text-[#231012]">Rp {{ number_format($cartSubtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-[#5C4E4A]">
                        <span>Ongkos Kirim (Reguler)</span>
                        <span class="font-semibold text-[#231012]">Rp {{ number_format($shippingFee, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Total Bayar -->
                <div class="pt-4 flex items-center justify-between">
                    <span class="text-sm sm:text-base font-extrabold text-[#231012]">Total Bayar</span>
                    <span class="text-xl sm:text-2xl font-extrabold text-[#680B16]">
                        Rp {{ number_format($grandTotal, 0, ',', '.') }}
                    </span>
                </div>

                <!--
                    Tombol Submit yang terhubung ke form #addressForm di atas:
                    - Jika alamat belum lengkap -> bertuliskan "Lengkapi alamat untuk lanjut"
                    - Jika semua kolom wajib sudah terisi -> bertuliskan "Simpan Alamat"
                -->
                <button type="submit"
                    form="addressForm"
                    class="mt-6 w-full bg-[#680B16] hover:bg-[#4F0811] text-white py-3.5 rounded-full text-xs sm:text-sm font-bold shadow-[0_6px_18px_rgba(104,11,22,0.25)] transition cursor-pointer">
                    <span x-text="isComplete ? 'Simpan Alamat' : 'Lengkapi alamat untuk lanjut'"></span>
                </button>
            </section>

        </div>


        {{-- =================================================================
             KOLOM KANAN (5 KOLOM): DAFTAR ALAMAT TERSIMPAN (GAYA PEARLYS)
        ================================================================= --}}
        <aside class="lg:col-span-5 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold tracking-[0.12em] text-[#7A1320] uppercase">BUKU ALAMAT</p>
                    <h2 class="text-lg font-extrabold text-[#231012]">Daftar Alamat Tersimpan</h2>
                </div>
                @if($addresses->isNotEmpty())
                <a href="{{ route('customer.cart') }}"
                    class="text-xs font-bold text-[#680B16] hover:underline">
                    Ke Keranjang →
                </a>
                @endif
            </div>

            @forelse($addresses as $a)
            <!-- Kartu Alamat Tersimpan (garis tepi emas jika menjadi Alamat Utama) -->
            <div class="bg-white rounded-[20px] p-5 border {{ $a->is_default ? 'border-[#C8A14B] ring-1 ring-[#C8A14B]/30' : 'border-[#EFE5DC]' }} shadow-[0_8px_24px_rgba(58,5,12,0.06)]">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <strong class="text-sm font-bold text-[#231012]">{{ $a->recipient_name }}</strong>
                            @if($a->is_default)
                            <span class="bg-[#C8A14B] text-[#2A1517] text-[10px] font-bold px-2.5 py-0.5 rounded-full">
                                Utama
                            </span>
                            @endif
                        </div>

                        <p class="text-xs text-[#680B16] font-semibold mt-1">
                            <i class="fa-solid fa-phone text-[10px] mr-1"></i>{{ $a->phone }}
                        </p>

                        <p class="text-xs text-[#5C4E4A] mt-2 leading-relaxed">
                            {{ $a->house_number ? $a->house_number . ', ' : '' }}{{ $a->village }}, Kec. {{ $a->district }}, {{ $a->city }}, {{ $a->province }} {{ $a->postal_code }}
                        </p>

                        @if($a->landmark)
                        <p class="text-[11px] text-[#8E7D78] mt-1">
                            <i class="fa-solid fa-location-dot text-[#C8A14B] mr-1"></i>Patokan: {{ $a->landmark }}
                        </p>
                        @endif
                    </div>

                    <!-- Tombol Hapus Alamat (terhubung ke customer.addresses.delete) -->
                    <form action="{{ route('customer.addresses.delete', $a->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            title="Hapus alamat"
                            class="text-[#8E7D78] hover:text-red-600 p-1.5 transition cursor-pointer">
                            <i class="fa-regular fa-trash-can text-sm"></i>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-[20px] border border-[#EFE5DC] p-6 text-center shadow-sm">
                <div class="w-12 h-12 mx-auto rounded-full bg-[#F4E9E3] text-[#680B16] flex items-center justify-center mb-3">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <p class="text-xs font-bold text-[#231012]">Belum ada alamat tersimpan</p>
                <p class="text-[11px] text-[#8E7D78] mt-1">
                    Isi formulir di sebelah kiri (atau klik <strong>Isi data contoh</strong>) lalu klik <strong>Simpan Alamat</strong>.
                </p>
            </div>
            @endforelse
        </aside>

    </div>
</div>
@endsection