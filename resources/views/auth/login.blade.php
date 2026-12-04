<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk & Daftar Akun — Pearlys</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0px 1000px #FAF6F1 inset;
            -webkit-text-fill-color: #44403c;
            transition: background-color 5000s ease-in-out 0s;
        }
        /* Viewport melebar ke tepi card dengan gradasi halus di sisi kiri & kanan agar tidak ada garis potong petak */
        .swipe-viewport {
            overflow: hidden;
            margin-left: -2rem;
            margin-right: -2rem;
            padding-top: 4px;
            padding-bottom: 4px;
            -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 8%, #000 92%, transparent 100%);
            mask-image: linear-gradient(to right, transparent 0%, #000 8%, #000 92%, transparent 100%);
            transition: height 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .swipe-track {
            transition: transform 0.52s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }
        .swipe-pill {
            transition: transform 0.48s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }
        /* Blur hanya pada item input/teks/tombol, bukan pada kotak wrapper */
        .swipe-item {
            transition: filter 0.32s ease, opacity 0.32s ease;
            will-change: filter, opacity;
        }
        .blur-fields .swipe-item {
            filter: blur(4px);
            opacity: 0.55;
        }
    </style>
</head>
<body class="bg-[#6D0F1B] min-h-screen flex flex-col items-center justify-center p-4">

    @php
        $defaultTab = old('auth_mode') ?? ($initialTab ?? 'login');
    @endphp

    <div class="bg-white w-full max-w-[410px] rounded-[28px] shadow-2xl p-8"
         x-data="authSwipe('{{ $defaultTab }}')"
         @touchstart="startX = $event.touches[0].clientX"
         @touchend="handleSwipe($event.changedTouches[0].clientX)">

        {{-- Judul Tetap Tajam (Tidak Ikut Ngeblur) --}}
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-[#6D0F1B]"
                x-text="tab === 'login' ? 'Masuk Akun' : 'Daftar Akun'"></h1>
            <p class="text-xs text-stone-400 mt-1"
               x-text="tab === 'login' ? 'Masukkan email dan password akun Pearlys Anda.' : 'Lengkapi data di bawah untuk mulai berbelanja di Pearlys.'"></p>
        </div>

        {{-- Pill Switcher dengan Indikator Maroon Bergeser --}}
        <div class="relative bg-[#F4EAE1] p-1 rounded-full grid grid-cols-2 mb-6 text-xs font-semibold select-none">
            <div class="absolute top-1 bottom-1 left-1 w-[calc(50%-4px)] bg-[#6D0F1B] rounded-full shadow-sm swipe-pill"
                 :class="tab === 'register' ? 'translate-x-full' : 'translate-x-0'"></div>

            <button type="button" @click="switchTab('login')"
                    class="relative z-10 py-2.5 rounded-full transition-colors duration-300"
                    :class="tab === 'login' ? 'text-white' : 'text-[#6D0F1B]'">
                Masuk
            </button>
            <button type="button" @click="switchTab('register')"
                    class="relative z-10 py-2.5 rounded-full transition-colors duration-300"
                    :class="tab === 'register' ? 'text-white' : 'text-[#6D0F1B]'">
                Daftar Akun
            </button>
        </div>

        {{-- Alert --}}
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-xl p-3 mb-4">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl p-3 mb-4">
                <ul class="list-disc pl-4">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
            </div>
        @endif

        {{-- Viewport Swipe Tanpa Garis Petak --}}
        <div class="swipe-viewport" :style="panelHeight ? `height: ${panelHeight}px` : ''">
            <div class="flex w-[200%] items-start swipe-track"
                 :class="tab === 'register' ? '-translate-x-1/2' : 'translate-x-0'">

                {{-- ================= PANEL 1: MASUK AKUN ================= --}}
                <div class="w-1/2 shrink-0 px-8"
                     :class="(isSwiping || tab !== 'login') ? 'blur-fields' : ''"
                     x-ref="loginPane">
                    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="auth_mode" value="login">

                        <div class="swipe-item">
                            <label class="block text-xs font-bold text-[#6D0F1B] mb-1.5">Email</label>
                            <input type="email" name="email" value="{{ old('auth_mode') === 'login' ? old('email') : '' }}" required placeholder="nama@email.com"
                                   class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-3 text-sm text-stone-700 placeholder:text-stone-400 focus:outline-none focus:border-[#6D0F1B]">
                        </div>

                        <div class="swipe-item">
                            <label class="block text-xs font-bold text-[#6D0F1B] mb-1.5">Password</label>
                            <div class="relative">
                                <input :type="showLoginPass ? 'text' : 'password'" name="password" required placeholder="Masukkan password"
                                       class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-3 pr-10 text-sm text-stone-700 placeholder:text-stone-400 focus:outline-none focus:border-[#6D0F1B]">
                                <button type="button" @click="showLoginPass = !showLoginPass" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-[#6D0F1B]">
                                    <i class="fa-regular" :class="showLoginPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>
                            <div class="text-right mt-1.5">
                                <a href="{{ route('home') }}" class="text-[11px] font-medium text-[#6D0F1B] hover:underline">Kembali ke Beranda?</a>
                            </div>
                        </div>

                        <div class="swipe-item">
                            <button class="w-full bg-[#6D0F1B] hover:bg-[#520914] text-white py-3 rounded-full font-semibold text-sm shadow-md transition">
                                Masuk
                            </button>
                        </div>
                    </form>

                    <div class="swipe-item mt-6 pt-4 border-t border-[#F4EAE1] text-[11px] text-stone-500 space-y-1">
                        <div class="font-bold text-[#6D0F1B]">Akun Demo (password: <code>password</code>):</div>
                        <div class="flex justify-between"><span>SuperAdmin:</span><code>admin@pearlys.com</code></div>
                        <div class="flex justify-between"><span>Reseller:</span><code>reseller@pearlys.com</code></div>
                        <div class="flex justify-between"><span>Customer:</span><code>customer@pearlys.com</code></div>
                    </div>
                </div>

                {{-- ================= PANEL 2: DAFTAR AKUN ================= --}}
                <div class="w-1/2 shrink-0 px-8"
                     :class="(isSwiping || tab !== 'register') ? 'blur-fields' : ''"
                     x-ref="registerPane">
                    <form action="{{ route('register.post') }}" method="POST" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="auth_mode" value="register">

                        <div class="swipe-item">
                            <label class="block text-xs font-bold text-[#6D0F1B] mb-1">No. HP</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="0812xxxxxxxx"
                                   class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-stone-700 placeholder:text-stone-400 focus:outline-none focus:border-[#6D0F1B]">
                        </div>

                        <div class="swipe-item">
                            <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('auth_mode') === 'register' ? old('email') : '' }}" required placeholder="nama@email.com"
                                   class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-stone-700 placeholder:text-stone-400 focus:outline-none focus:border-[#6D0F1B]">
                        </div>

                        <div class="swipe-item">
                            <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Password</label>
                            <div class="relative">
                                <input :type="showRegPass ? 'text' : 'password'" name="password" required placeholder="Minimal 6 karakter"
                                       class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 pr-10 text-sm text-stone-700 placeholder:text-stone-400 focus:outline-none focus:border-[#6D0F1B]">
                                <button type="button" @click="showRegPass = !showRegPass" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-[#6D0F1B]">
                                    <i class="fa-regular" :class="showRegPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>
                        </div>

                        <div class="swipe-item">
                            <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Konfirmasi password</label>
                            <div class="relative">
                                <input :type="showRegConf ? 'text' : 'password'" name="password_confirmation" required placeholder="Minimal 6 karakter"
                                       class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 pr-10 text-sm text-stone-700 placeholder:text-stone-400 focus:outline-none focus:border-[#6D0F1B]">
                                <button type="button" @click="showRegConf = !showRegConf" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-[#6D0F1B]">
                                    <i class="fa-regular" :class="showRegConf ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>
                        </div>

                        <div class="swipe-item pt-1">
                            <button class="w-full bg-[#6D0F1B] hover:bg-[#520914] text-white py-3 rounded-full font-semibold text-sm shadow-md transition">
                                Daftar Akun
                            </button>
                        </div>
                    </form>

                    <div class="swipe-item text-center mt-5 text-xs text-stone-500">
                        Ingin membuka toko UMKM perhiasan? <a href="{{ route('reseller.register') }}" class="text-[#6D0F1B] font-semibold hover:underline">Daftar Reseller</a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function authSwipe(initialTab) {
            return {
                tab: initialTab,
                isSwiping: false,
                swipeTimer: null,
                panelHeight: null,
                showLoginPass: false,
                showRegPass: false,
                showRegConf: false,
                startX: 0,
                init() {
                    this.$nextTick(() => this.updateHeight());
                    window.addEventListener('resize', () => this.updateHeight());
                },
                switchTab(target) {
                    if (this.tab === target) return;
                    clearTimeout(this.swipeTimer);
                    this.isSwiping = true;
                    this.tab = target;
                    this.updateHeight();

                    const newUrl = target === 'register' ? '{{ route('register') }}' : '{{ route('login') }}';
                    window.history.replaceState({}, '', newUrl);

                    this.swipeTimer = setTimeout(() => { this.isSwiping = false; }, 240);
                },
                updateHeight() {
                    const el = this.tab === 'register' ? this.$refs.registerPane : this.$refs.loginPane;
                    if (el) this.panelHeight = el.scrollHeight + 12;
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