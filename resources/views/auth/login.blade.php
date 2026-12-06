<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk &amp; Daftar Akun — PEARLYS</title>

    <!-- Tailwind CSS (CDN), Alpine.js (animasi geser tab & mata password), Font Awesome, & Plus Jakarta Sans -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Gaya dasar, autofill krem lembut, & animasi geser mulus antara tab Masuk dan Daftar Akun -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }

        /* Menjaga warna krem lembut tetap konsisten saat browser melakukan autofill */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0px 1000px #FAF6F0 inset;
            -webkit-text-fill-color: #231012;
            transition: background-color 5000s ease-in-out 0s;
        }

        /* Viewport swipe melebar ke tepi kartu dengan gradasi halus di kiri-kanan */
        .swipe-viewport {
            overflow: hidden;
            margin-left: -2rem;
            margin-right: -2rem;
            padding-top: 4px;
            padding-bottom: 6px;
            -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 7%, #000 93%, transparent 100%);
            mask-image: linear-gradient(to right, transparent 0%, #000 7%, #000 93%, transparent 100%);
            transition: height 0.42s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .swipe-track {
            transition: transform 0.48s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .swipe-pill {
            transition: transform 0.44s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .swipe-item {
            transition: filter 0.28s ease, opacity 0.28s ease;
            will-change: filter, opacity;
        }

        .blur-fields .swipe-item {
            filter: blur(3px);
            opacity: 0.55;
        }
    </style>
</head>

<!-- Latar belakang penuh marun pekat PEARLYS (#680B16) -->
<body class="bg-[#680B16] min-h-screen flex flex-col items-center justify-center p-4 sm:p-6">

    @php
        // Menentukan tab awal yang aktif ('login' atau 'register') dari route atau input sebelumnya
        $defaultTab = old('auth_mode') ?? ($initialTab ?? 'login');
    @endphp

    {{-- =====================================================================
         KARTU PUTIH UTAMA MASUK & DAFTAR AKUN (SESUAI DESAIN PEARLYS)
    ===================================================================== --}}
    <div class="bg-white w-full max-w-[430px] rounded-[24px] shadow-[0_20px_50px_rgba(30,2,6,0.35)] px-8 py-9"
        x-data="authSwipe('{{ $defaultTab }}')"
        @touchstart="startX = $event.touches[0].clientX"
        @touchend="handleSwipe($event.changedTouches[0].clientX)">

        <!-- Header Judul & Subjudul di Tengah -->
        <div class="text-center mb-6">
            <h1 class="text-[26px] font-extrabold text-[#680B16] tracking-tight"
                x-text="tab === 'login' ? 'Masuk Akun' : 'Daftar Akun'"></h1>
            <p class="text-xs text-[#7A5458] mt-1.5"
                x-text="tab === 'login' ? 'Masukkan email dan password akun PEARLYS Anda.' : 'Lengkapi data di bawah untuk membuat akun PEARLYS.'"></p>
        </div>

        <!-- Tombol Switcher Pill "Masuk" | "Daftar Akun" dengan indikator marun meluncur -->
        <div class="relative bg-[#F3E6E0] border border-[#E6D4CC] p-1 rounded-full grid grid-cols-2 mb-6 text-xs font-bold select-none">
            <!-- Kapsul aktif warna marun pekat yang bergeser mulus -->
            <div class="absolute top-1 bottom-1 left-1 w-[calc(50%-4px)] bg-[#680B16] rounded-full shadow-md swipe-pill"
                :class="tab === 'register' ? 'translate-x-full' : 'translate-x-0'"></div>

            <button type="button" @click="switchTab('login')"
                class="relative z-10 py-2.5 rounded-full transition-colors duration-300 cursor-pointer"
                :class="tab === 'login' ? 'text-white' : 'text-[#680B16]'">
                Masuk
            </button>
            <button type="button" @click="switchTab('register')"
                class="relative z-10 py-2.5 rounded-full transition-colors duration-300 cursor-pointer"
                :class="tab === 'register' ? 'text-white' : 'text-[#680B16]'">
                Daftar Akun
            </button>
        </div>

        <!-- Notifikasi Sukses / Error Validasi dari Backend -->
        @if(session('success'))
        <div class="bg-[#EFE8DC] border border-[#CEB696] text-[#2B1D14] text-xs rounded-2xl px-4 py-3 mb-5 flex items-center gap-2.5">
            <i class="fa-solid fa-circle-check text-[#217852]"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @if($errors->any())
        <div class="bg-[#FDECEF] border border-[#E5B8BE] text-[#8E1B2A] text-xs rounded-2xl px-4 py-3 mb-5">
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Pesan Error Validasi Konfirmasi Password Login (Client-Side Alpine.js) -->
        <div x-show="loginConfirmError" x-cloak
            class="bg-[#FDECEF] border border-[#E5B8BE] text-[#8E1B2A] text-xs rounded-2xl px-4 py-3 mb-5 flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span x-text="loginConfirmError"></span>
        </div>

        <!-- Viewport Animasi Geser antara Panel Masuk & Panel Daftar Akun -->
        <div class="swipe-viewport" :style="panelHeight ? `height: ${panelHeight}px` : ''">
            <div class="flex w-[200%] items-start swipe-track"
                :class="tab === 'register' ? '-translate-x-1/2' : 'translate-x-0'">

                {{-- =========================================================
                     PANEL 1: FORM MASUK AKUN (EMAIL, PASSWORD, KONFIRMASI, LUPA PASSWORD)
                ========================================================= --}}
                <div class="w-1/2 shrink-0 px-8"
                    :class="(isSwiping || tab !== 'login') ? 'blur-fields' : ''"
                    x-ref="loginPane">

                    <form action="{{ route('login.post') }}"
                        method="POST"
                        @submit="validateLoginForm($event)"
                        class="space-y-4">
                        @csrf
                        <input type="hidden" name="auth_mode" value="login">

                        <!-- Input 1: Email -->
                        <div class="swipe-item">
                            <label class="block text-xs font-bold text-[#680B16] mb-1.5">Email</label>
                            <input type="email"
                                name="email"
                                value="{{ old('auth_mode') === 'login' ? old('email') : '' }}"
                                required
                                placeholder="nama@email.com"
                                class="w-full h-12 bg-[#FAF6F0] border border-[#E3D5CA] focus:border-[#680B16] rounded-[14px] px-4 text-xs sm:text-sm text-[#231012] placeholder:text-[#C5B9B2] focus:outline-none transition">
                        </div>

                        <!-- Input 2: Password + Tombol Mata -->
                        <div class="swipe-item">
                            <label class="block text-xs font-bold text-[#680B16] mb-1.5">Password</label>
                            <div class="relative">
                                <input :type="showLoginPass ? 'text' : 'password'"
                                    name="password"
                                    x-model="loginPass"
                                    required
                                    placeholder="Masukkan password"
                                    class="w-full h-12 bg-[#FAF6F0] border border-[#E3D5CA] focus:border-[#680B16] rounded-[14px] pl-4 pr-11 text-xs sm:text-sm text-[#231012] placeholder:text-[#C5B9B2] focus:outline-none transition">
                                <button type="button"
                                    @click="showLoginPass = !showLoginPass"
                                    aria-label="Tampilkan atau sembunyikan password"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-[#5C3A3D] hover:text-[#680B16] cursor-pointer transition">
                                    <i class="fa-regular text-sm" :class="showLoginPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Input 3: Konfirmasi Password + Tombol Mata + Link "Lupa password?" -->
                        <div class="swipe-item">
                            <label class="block text-xs font-bold text-[#680B16] mb-1.5">Konfirmasi password</label>
                            <div class="relative">
                                <input :type="showLoginConf ? 'text' : 'password'"
                                    x-model="loginConf"
                                    required
                                    placeholder="Masukkan password"
                                    class="w-full h-12 bg-[#FAF6F0] border border-[#E3D5CA] focus:border-[#680B16] rounded-[14px] pl-4 pr-11 text-xs sm:text-sm text-[#231012] placeholder:text-[#C5B9B2] focus:outline-none transition">
                                <button type="button"
                                    @click="showLoginConf = !showLoginConf"
                                    aria-label="Tampilkan atau sembunyikan konfirmasi password"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-[#5C3A3D] hover:text-[#680B16] cursor-pointer transition">
                                    <i class="fa-regular text-sm" :class="showLoginConf ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>

                            <!-- Link Lupa Password di kanan bawah kolom konfirmasi -->
                            <div class="text-right mt-2">
                                <button type="button"
                                    @click="showForgotInfo = !showForgotInfo; $nextTick(() => updateHeight())"
                                    class="text-xs font-medium text-[#680B16] hover:underline cursor-pointer">
                                    Lupa password?
                                </button>
                            </div>

                            <!-- Info bantuan reset password jika "Lupa password?" diklik -->
                            <div x-show="showForgotInfo" x-cloak
                                class="mt-2 bg-[#FAF6F0] border border-[#E8D8CE] rounded-xl px-3.5 py-2.5 text-[11px] text-[#5C4E4A] leading-relaxed">
                                Hubungi Customer Service PEARLYS melalui WhatsApp <strong class="text-[#680B16]">+62 812-3456-7890</strong> atau email <strong class="text-[#680B16]">hello@pearlys.id</strong> untuk bantuan reset password.
                            </div>
                        </div>

                        <!-- Tombol Utama Marun: Masuk -->
                        <div class="swipe-item pt-2">
                            <button type="submit"
                                class="w-full h-12 bg-[#680B16] hover:bg-[#4F0811] text-white rounded-full font-bold text-sm shadow-[0_8px_20px_rgba(104,11,22,0.3)] transition cursor-pointer">
                                Masuk
                            </button>
                        </div>
                    </form>
                </div>


                {{-- =========================================================
                     PANEL 2: FORM DAFTAR AKUN (NO. HP, EMAIL, PASSWORD, KONFIRMASI)
                ========================================================= --}}
                <div class="w-1/2 shrink-0 px-8"
                    :class="(isSwiping || tab !== 'register') ? 'blur-fields' : ''"
                    x-ref="registerPane">

                    <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="auth_mode" value="register">

                        <!-- Input 1: No. HP -->
                        <div class="swipe-item">
                            <label class="block text-xs font-bold text-[#680B16] mb-1.5">No. HP</label>
                            <input type="text"
                                name="phone"
                                value="{{ old('phone') }}"
                                required
                                placeholder="0812xxxxxxxx"
                                class="w-full h-12 bg-[#FAF6F0] border border-[#E3D5CA] focus:border-[#680B16] rounded-[14px] px-4 text-xs sm:text-sm text-[#231012] placeholder:text-[#C5B9B2] focus:outline-none transition">
                        </div>

                        <!-- Input 2: Email -->
                        <div class="swipe-item">
                            <label class="block text-xs font-bold text-[#680B16] mb-1.5">Email</label>
                            <input type="email"
                                name="email"
                                value="{{ old('auth_mode') === 'register' ? old('email') : '' }}"
                                required
                                placeholder="nama@email.com"
                                class="w-full h-12 bg-[#FAF6F0] border border-[#E3D5CA] focus:border-[#680B16] rounded-[14px] px-4 text-xs sm:text-sm text-[#231012] placeholder:text-[#C5B9B2] focus:outline-none transition">
                        </div>

                        <!-- Input 3: Password + Tombol Mata -->
                        <div class="swipe-item">
                            <label class="block text-xs font-bold text-[#680B16] mb-1.5">Password</label>
                            <div class="relative">
                                <input :type="showRegPass ? 'text' : 'password'"
                                    name="password"
                                    required
                                    placeholder="Minimal 6 karakter"
                                    class="w-full h-12 bg-[#FAF6F0] border border-[#E3D5CA] focus:border-[#680B16] rounded-[14px] pl-4 pr-11 text-xs sm:text-sm text-[#231012] placeholder:text-[#C5B9B2] focus:outline-none transition">
                                <button type="button"
                                    @click="showRegPass = !showRegPass"
                                    aria-label="Tampilkan atau sembunyikan password"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-[#5C3A3D] hover:text-[#680B16] cursor-pointer transition">
                                    <i class="fa-regular text-sm" :class="showRegPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Input 4: Konfirmasi Password + Tombol Mata -->
                        <div class="swipe-item">
                            <label class="block text-xs font-bold text-[#680B16] mb-1.5">Konfirmasi password</label>
                            <div class="relative">
                                <input :type="showRegConf ? 'text' : 'password'"
                                    name="password_confirmation"
                                    required
                                    placeholder="Minimal 6 karakter"
                                    class="w-full h-12 bg-[#FAF6F0] border border-[#E3D5CA] focus:border-[#680B16] rounded-[14px] pl-4 pr-11 text-xs sm:text-sm text-[#231012] placeholder:text-[#C5B9B2] focus:outline-none transition">
                                <button type="button"
                                    @click="showRegConf = !showRegConf"
                                    aria-label="Tampilkan atau sembunyikan konfirmasi password"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-[#5C3A3D] hover:text-[#680B16] cursor-pointer transition">
                                    <i class="fa-regular text-sm" :class="showRegConf ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Tombol Utama Marun: Daftar Akun -->
                        <div class="swipe-item pt-2">
                            <button type="submit"
                                class="w-full h-12 bg-[#680B16] hover:bg-[#4F0811] text-white rounded-full font-bold text-sm shadow-[0_8px_20px_rgba(104,11,22,0.3)] transition cursor-pointer">
                                Daftar Akun
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- Tautan halus di bawah kartu putih untuk kembali ke Beranda -->
    <div class="mt-5">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs text-[#EBDAD0]/80 hover:text-white transition">
            <i class="fa-solid fa-arrow-left text-[10px]"></i>
            <span>Kembali ke Beranda PEARLYS</span>
        </a>
    </div>

    <!-- Script Alpine.js untuk animasi perpindahan tab Masuk <-> Daftar Akun & validasi password -->
    <script>
        function authSwipe(initialTab) {
            return {
                tab: initialTab,
                isSwiping: false,
                swipeTimer: null,
                panelHeight: null,
                showLoginPass: false,
                showLoginConf: false,
                showRegPass: false,
                showRegConf: false,
                showForgotInfo: false,
                loginPass: '',
                loginConf: '',
                loginConfirmError: '',
                startX: 0,
                init() {
                    this.$nextTick(() => this.updateHeight());
                    window.addEventListener('resize', () => this.updateHeight());
                },
                switchTab(target) {
                    if (this.tab === target) return;
                    clearTimeout(this.swipeTimer);
                    this.loginConfirmError = '';
                    this.isSwiping = true;
                    this.tab = target;
                    this.$nextTick(() => this.updateHeight());

                    const newUrl = target === 'register' ? '{{ route('register') }}' : '{{ route('login') }}';
                    window.history.replaceState({}, '', newUrl);

                    this.swipeTimer = setTimeout(() => {
                        this.isSwiping = false;
                    }, 240);
                },
                updateHeight() {
                    const el = this.tab === 'register' ? this.$refs.registerPane : this.$refs.loginPane;
                    if (el) this.panelHeight = el.scrollHeight + 12;
                },
                validateLoginForm(event) {
                    if (this.loginPass !== this.loginConf) {
                        event.preventDefault();
                        this.loginConfirmError = 'Konfirmasi password tidak cocok dengan password yang Anda masukkan.';
                    } else {
                        this.loginConfirmError = '';
                    }
                },
                handleSwipe(endX) {
                    const diff = this.startX - endX;
                    if (diff > 50 && this.tab === 'login') this.switchTab('register');
                    if (diff < -50 && this.tab === 'register') this.switchTab('login');
                }
            }
        }
    </script>
</body>

</html>
