{{-- Memakai kerangka Navbar & Footer dari resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Judul halaman pada tab browser --}}
@section('title', 'Ubah Nomor Handphone — PEARLYS')

@section('content')

<!--
    WADAH UTAMA HALAMAN UBAH NOMOR HANDPHONE
    max-w-xl mx-auto : Lebar kolom tengah fokus & rapi persis seperti desain
    px-4 md:px-6     : Jarak kiri-kanan layar
    pt-7 pb-16       : Jarak atas dan bawah sebelum footer
-->
<div class="max-w-xl mx-auto px-4 md:px-6 pt-7 pb-16">

    {{-- =====================================================================
         1. BARIS ATAS: TOMBOL "← Kembali ke Profil Saya" & BADGE KEAMANAN AKUN
    ===================================================================== --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <!-- Tombol pill blush lembut kembali ke Profil Customer -->
        <a href="{{ route('customer.profile') }}"
            class="inline-flex items-center gap-2 bg-[#EFE0D8] hover:bg-[#E5CFC3] text-[#680B16] text-xs font-semibold px-4 py-2 rounded-full transition">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali ke Profil Saya</span>
        </a>

        <!-- Badge emas lembut Keamanan Akun di sisi kanan -->
        <span class="inline-flex items-center gap-1.5 bg-[#F3E7C6] text-[#6E5111] text-[11px] font-bold px-4 py-1.5 rounded-full">
            <i class="fa-solid fa-shield-halved text-[11px]"></i>
            <span>Keamanan Akun</span>
        </span>
    </div>


    {{-- =====================================================================
         2. JUDUL HALAMAN & SUBJUDUL
    ===================================================================== --}}
    <section class="mt-6">
        <h1 class="text-2xl sm:text-[28px] font-extrabold text-[#680B16] tracking-tight leading-tight">
            Ubah Nomor Handphone
        </h1>
        <p class="text-xs sm:text-[13px] text-[#6E5C57] mt-1.5 leading-relaxed">
            Perbarui nomor handphone Anda untuk notifikasi pesanan dan keamanan akun PEARLYS.
        </p>
    </section>


    {{-- =====================================================================
         3. KARTU BLUSH INFO NOMOR HANDPHONE TERDAFTAR SAAT INI
    ===================================================================== --}}
    <section class="mt-6 bg-[#F3E8E3] border border-[#E7D8D1] rounded-[20px] px-5 py-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3.5">
            <!-- Ikon telepon bulat blush muda -->
            <div class="w-10 h-10 rounded-full bg-[#F8E4E6] text-[#680B16] flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-phone"></i>
            </div>
            <div>
                <div class="text-[11px] text-[#7A6A65]">Nomor Handphone Terdaftar Saat Ini</div>
                <div class="text-sm font-extrabold text-[#231012] mt-0.5">
                    {{ $user->phone ?: 'Belum diatur' }}
                </div>
            </div>
        </div>

        <!-- Badge status Terverifikasi hijau lembut -->
        @if($user->phone)
        <span class="inline-flex items-center gap-1.5 bg-[#DCE8DC] text-[#216E4A] text-[11px] font-bold px-3.5 py-1 rounded-full">
            <i class="fa-regular fa-circle-check text-xs"></i>
            <span>Terverifikasi</span>
        </span>
        @else
        <span class="inline-flex items-center gap-1.5 bg-white/80 text-[#7A6A65] text-[11px] font-semibold px-3.5 py-1 rounded-full">
            <span>Belum Diatur</span>
        </span>
        @endif
    </section>


    {{-- =====================================================================
         4. KARTU PUTIH FORMULIR NOMOR BARU, PILIHAN OTP, & 6-DIGIT KODE OTP
         Menggunakan Alpine.js untuk:
         - Menggabungkan awalan +62 dengan input nomor baru
         - Memilih metode pengiriman OTP (WhatsApp / SMS Reguler)
         - Mengirim kode OTP simulasi + hitung mundur timer otomatis
         - Navigasi otomatis antar 6 kotak bulat input digit OTP
    ===================================================================== --}}
    <section
        x-data="{
            rawPhone: '',
            otpMethod: 'whatsapp',
            otpDigits: ['', '', '', '', '', ''],
            generatedOtp: '',
            otpSent: false,
            secondsLeft: 105,
            timerInterval: null,
            otpError: '',

            // Format waktu mundur MM:SS (contoh: 01:45)
            get formattedTimer() {
                const m = String(Math.floor(this.secondsLeft / 60)).padStart(2, '0');
                const s = String(this.secondsLeft % 60).padStart(2, '0');
                return m + ':' + s;
            },

            // Menggabungkan awalan 0/+62 menjadi format nomor HP bersih untuk disimpan ke database
            get finalPhone() {
                let clean = this.rawPhone.trim().replace(/^(\+62|62|0)/, '');
                return clean ? '0' + clean : '';
            },

            // Menjalankan simulasi kirim kode OTP 6 digit & mulai timer hitung mundur
            sendOtp() {
                if (!this.finalPhone) {
                    this.otpError = 'Masukkan nomor handphone baru terlebih dahulu sebelum mengirim OTP.';
                    return;
                }
                this.otpError = '';
                this.generatedOtp = String(Math.floor(100000 + Math.random() * 900000));
                this.otpSent = true;
                this.secondsLeft = 105;
                if (this.timerInterval) clearInterval(this.timerInterval);
                this.timerInterval = setInterval(() => {
                    if (this.secondsLeft > 0) this.secondsLeft--;
                    else clearInterval(this.timerInterval);
                }, 1000);
            },

            // Pindah fokus otomatis ke kotak OTP berikutnya saat mengetik 1 angka
            onDigitInput(idx, event) {
                const val = event.target.value.replace(/[^0-9]/g, '').slice(-1);
                this.otpDigits[idx] = val;
                event.target.value = val;
                if (val && idx < 5) {
                    this.$refs['otp' + (idx + 1)]?.focus();
                }
            },

            // Pindah fokus mundur saat menekan Backspace pada kotak kosong
            onDigitBackspace(idx, event) {
                if (!this.otpDigits[idx] && idx > 0) {
                    this.$refs['otp' + (idx - 1)]?.focus();
                }
            },

            // Validasi ringan sebelum form dikirim ke server
            handleSubmit(event) {
                if (!this.finalPhone) {
                    event.preventDefault();
                    this.otpError = 'Nomor handphone baru wajib diisi.';
                    return;
                }
                if (this.otpSent && this.otpDigits.join('') !== this.generatedOtp) {
                    event.preventDefault();
                    this.otpError = 'Kode OTP belum sesuai. Masukkan 6 digit kode OTP: ' + this.generatedOtp;
                }
            }
        }"
        class="mt-6 bg-white rounded-[24px] p-6 sm:p-7 border border-[#EFE5DC] shadow-[0_12px_32px_rgba(58,5,12,0.08)]">

        <form action="{{ route('customer.profile.update') }}"
            method="POST"
            @submit="handleSubmit($event)"
            class="space-y-5">
            @csrf

            <!-- Input tersembunyi yang mengirim nomor HP bersih ke backend route('customer.profile.update') -->
            <input type="hidden" name="phone" :value="finalPhone">

            <!-- Field 1: Nomor Handphone Baru (+62 + input kapsul krem) -->
            <div>
                <label class="block text-xs font-bold text-[#231012] mb-2">
                    Nomor Handphone Baru <span class="text-[#C81E32]">*</span>
                </label>

                <div class="flex items-center gap-2.5">
                    <!-- Pill kode negara +62 -->
                    <span class="w-14 h-11 rounded-full bg-[#EFE2DC] text-[#5C3A3D] text-xs font-bold flex items-center justify-center shrink-0">
                        +62
                    </span>

                    <!-- Input nomor HP baru -->
                    <input type="text"
                        x-model="rawPhone"
                        required
                        placeholder="813-9900-4455"
                        class="flex-1 h-11 bg-[#F8F3EE] border border-[#E5D7CE] focus:border-[#680B16] rounded-full px-5 text-xs sm:text-sm text-[#231012] placeholder:text-[#9A8B86] focus:outline-none transition">
                </div>

                <p class="text-[11px] text-[#7A6A65] mt-2">
                    Pastikan nomor aktif di WhatsApp atau SMS untuk menerima kode verifikasi.
                </p>
            </div>

            <!-- Field 2: Pilihan Kirim Kode OTP Melalui (WhatsApp / SMS Reguler) -->
            <div>
                <label class="block text-xs font-bold text-[#231012] mb-2.5">
                    Kirim Kode OTP Melalui
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <!-- Opsi 1: WhatsApp -->
                    <button type="button"
                        @click="otpMethod = 'whatsapp'"
                        :class="otpMethod === 'whatsapp'
                            ? 'border-2 border-[#680B16] bg-[#FAF4F3]'
                            : 'border border-[#E5D7CE] bg-[#FAF6F1] hover:border-[#680B16]'"
                        class="rounded-2xl px-4 py-3 text-left flex items-center gap-3 transition cursor-pointer">
                        <!-- Radio bulatan marun -->
                        <span class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                            :class="otpMethod === 'whatsapp' ? 'border-[#680B16] bg-[#680B16]' : 'border-[#A39691] bg-white'">
                            <span x-show="otpMethod === 'whatsapp'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                        </span>

                        <i class="fa-regular fa-message text-[#680B16] text-sm shrink-0"></i>

                        <div>
                            <div class="text-xs font-extrabold text-[#231012]">WhatsApp</div>
                            <div class="text-[11px] text-[#7A6A65]">Lebih cepat &amp; instan</div>
                        </div>
                    </button>

                    <!-- Opsi 2: SMS Reguler -->
                    <button type="button"
                        @click="otpMethod = 'sms'"
                        :class="otpMethod === 'sms'
                            ? 'border-2 border-[#680B16] bg-[#FAF4F3]'
                            : 'border border-[#E5D7CE] bg-[#FAF6F1] hover:border-[#680B16]'"
                        class="rounded-2xl px-4 py-3 text-left flex items-center gap-3 transition cursor-pointer">
                        <!-- Radio bulatan marun -->
                        <span class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                            :class="otpMethod === 'sms' ? 'border-[#680B16] bg-[#680B16]' : 'border-[#A39691] bg-white'">
                            <span x-show="otpMethod === 'sms'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                        </span>

                        <i class="fa-regular fa-comment-dots text-[#680B16] text-sm shrink-0"></i>

                        <div>
                            <div class="text-xs font-extrabold text-[#231012]">SMS Reguler</div>
                            <div class="text-[11px] text-[#7A6A65]">Kirim ke nomor baru</div>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Field 3: Kotak Blush 6-Digit Kode OTP -->
            <div class="bg-[#F2E7E1] border border-[#E7D8D1] rounded-[20px] p-5">
                <div class="flex items-center justify-between gap-2 mb-3.5">
                    <span class="text-xs font-extrabold text-[#231012]">Masukkan 6-Digit Kode OTP</span>
                    <button type="button"
                        @click="sendOtp()"
                        class="text-xs font-bold text-[#680B16] hover:underline cursor-pointer">
                        <span x-text="otpSent ? 'Kirim Ulang OTP' : 'Kirim Kode OTP'"></span>
                    </button>
                </div>

                <!-- 6 Lingkaran Putih Input Digit OTP -->
                <div class="flex items-center gap-2 sm:gap-3 flex-wrap">
                    @for($i = 0; $i < 6; $i++)
                        <input type="text"
                        inputmode="numeric"
                        maxlength="1"
                        x-ref="otp{{ $i }}"
                        :value="otpDigits[{{ $i }}]"
                        @input="onDigitInput({{ $i }}, $event)"
                        @keydown.backspace="onDigitBackspace({{ $i }}, $event)"
                        aria-label="Digit OTP {{ $i + 1 }}"
                        class="w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white border border-[#E6D9D1] focus:border-[#680B16] text-center text-base font-extrabold text-[#231012] shadow-sm focus:outline-none transition">
                        @endfor
                </div>

                <!-- Notifikasi simulasi kode OTP setelah tombol "Kirim Kode OTP" ditekan -->
                <div x-show="otpSent" x-cloak
                    class="mt-3 bg-white/80 border border-[#E5D3CA] rounded-xl px-3.5 py-2 text-[11px] text-[#4A3B38]">
                    Kode OTP telah dikirim via <strong class="uppercase text-[#680B16]" x-text="otpMethod"></strong>.
                    Kode verifikasi Anda: <strong class="text-[#680B16] tracking-widest" x-text="generatedOtp"></strong>
                </div>

                <!-- Pesan error validasi jika nomor belum diisi / OTP salah -->
                <p x-show="otpError" x-cloak class="mt-2.5 text-[11px] font-semibold text-[#B42336]" x-text="otpError"></p>

                <!-- Keterangan batas waktu berlaku kode OTP -->
                <p class="text-[11px] text-[#6E5C57] mt-3.5">
                    Kode OTP berlaku selama <strong class="text-[#680B16]" x-text="formattedTimer"></strong>. Jangan bagikan kode kepada siapa pun.
                </p>
            </div>

            <!-- Baris Bawah: Garis Pemisah & Tombol "Batal" + "Simpan Nomor Baru" -->
            <div class="pt-5 border-t border-[#EFE5DC] flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('customer.profile') }}"
                    class="border border-[#DFD2C8] bg-white hover:bg-[#FAF6F1] text-[#231012] text-xs font-bold px-6 py-2.5 rounded-full transition">
                    Batal
                </a>

                <button type="submit"
                    class="inline-flex items-center gap-2 bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold px-6 py-2.5 rounded-full shadow-[0_6px_16px_rgba(104,11,22,0.28)] transition cursor-pointer">
                    <i class="fa-regular fa-circle-check text-xs"></i>
                    <span>Simpan Nomor Baru</span>
                </button>
            </div>
        </form>
    </section>

</div>
@endsection
