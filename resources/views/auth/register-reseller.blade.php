<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Reseller UMKM — Pearlys</title>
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
        .swipe-viewport {
            overflow: hidden;
            margin-left: -2rem;
            margin-right: -2rem;
            padding-top: 4px;
            padding-bottom: 4px;
            -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 7%, #000 93%, transparent 100%);
            mask-image: linear-gradient(to right, transparent 0%, #000 7%, #000 93%, transparent 100%);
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
<body class="bg-[#6D0F1B] min-h-screen flex flex-col items-center justify-center p-4 py-8">

    <div class="bg-white w-full max-w-[520px] rounded-[28px] shadow-2xl p-8"
         x-data="resellerSwipe({{ auth()->check() ? 1 : 0 }})"
         @touchstart="startX = $event.touches[0].clientX"
         @touchend="handleSwipe($event.changedTouches[0].clientX)">

        {{-- Judul Tetap Tajam --}}
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-[#6D0F1B]">Daftar Reseller UMKM</h1>
            <p class="text-xs text-stone-400 mt-1" x-text="subtitles[step]"></p>
        </div>

        @if($existingStore)
            <div class="p-4 rounded-2xl mb-5 border text-xs {{ $existingStore->status === 'approved' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : ($existingStore->status === 'pending' ? 'bg-[#FAF6F1] border-[#C9A24B] text-[#6D0F1B]' : 'bg-red-50 border-red-200 text-red-700') }}">
                <div class="font-bold">Status Toko "{{ $existingStore->store_name }}": <span class="uppercase">{{ $existingStore->status }}</span></div>
                @if($existingStore->status === 'pending')
                    <p class="mt-1">Toko Anda sedang ditinjau oleh Super Admin Pearlys. Mohon tunggu persetujuan.</p>
                @elseif($existingStore->status === 'approved')
                    <p class="mt-1">Selamat! Toko Anda sudah aktif. <a href="{{ route('reseller.dashboard') }}" class="underline font-bold">Buka Dashboard Reseller →</a></p>
                @else
                    <p class="mt-1 font-semibold">Alasan Super Admin: {{ $existingStore->status_reason }}</p>
                    <p class="mt-0.5">Silakan perbaiki data & dokumen di bawah lalu kirim ulang.</p>
                @endif
            </div>
        @endif

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-xl p-3 mb-4">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl p-3 mb-4">
                <ul class="list-disc pl-4">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
            </div>
        @endif

        @if(!$existingStore || in_array($existingStore->status, ['revision', 'rejected']))

        {{-- Pill Step Switcher 3 Tahap --}}
        <div class="relative bg-[#F4EAE1] p-1 rounded-full grid grid-cols-3 mb-6 text-xs font-semibold select-none">
            <div class="absolute top-1 bottom-1 left-1 w-[calc(33.333%-3px)] bg-[#6D0F1B] rounded-full shadow-sm swipe-pill"
                 :style="`transform: translateX(${step * 100}%)`"></div>

            <button type="button" @click="goTo(0)" class="relative z-10 py-2.5 rounded-full transition-colors duration-300"
                    :class="step === 0 ? 'text-white' : 'text-[#6D0F1B]'">1. Pemilik</button>
            <button type="button" @click="goTo(1)" class="relative z-10 py-2.5 rounded-full transition-colors duration-300"
                    :class="step === 1 ? 'text-white' : 'text-[#6D0F1B]'">2. Data Usaha</button>
            <button type="button" @click="goTo(2)" class="relative z-10 py-2.5 rounded-full transition-colors duration-300"
                    :class="step === 2 ? 'text-white' : 'text-[#6D0F1B]'">3. Dokumen</button>
        </div>

        <form action="{{ route('reseller.register.post') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="swipe-viewport" :style="panelHeight ? `height: ${panelHeight}px` : ''">
                <div class="flex w-[300%] items-start swipe-track"
                     :style="`transform: translateX(-${step * (100 / 3)}%)`">

                    {{-- STEP 1: DATA PEMILIK --}}
                    <div class="w-1/3 shrink-0 px-8 space-y-3.5"
                         :class="(isSwiping || step !== 0) ? 'blur-fields' : ''"
                         x-ref="pane0">
                        @guest
                            <div class="swipe-item">
                                <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Nama Lengkap Pemilik</label>
                                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama sesuai KTP"
                                       class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#6D0F1B]">
                            </div>
                            <div class="grid sm:grid-cols-2 gap-3 swipe-item">
                                <div>
                                    <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Email</label>
                                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#6D0F1B]">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-[#6D0F1B] mb-1">No. HP</label>
                                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="0812xxxxxxxx"
                                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#6D0F1B]">
                                </div>
                            </div>
                            <div class="grid sm:grid-cols-2 gap-3 swipe-item">
                                <div>
                                    <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Password</label>
                                    <div class="relative">
                                        <input :type="showPass ? 'text' : 'password'" name="password" required placeholder="Min. 6 karakter"
                                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 pr-9 text-sm focus:outline-none focus:border-[#6D0F1B]">
                                        <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-[#6D0F1B]">
                                            <i class="fa-regular text-xs" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Konfirmasi Password</label>
                                    <div class="relative">
                                        <input :type="showConf ? 'text' : 'password'" name="password_confirmation" required placeholder="Ulangi password"
                                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 pr-9 text-sm focus:outline-none focus:border-[#6D0F1B]">
                                        <button type="button" @click="showConf = !showConf" class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-[#6D0F1B]">
                                            <i class="fa-regular text-xs" :class="showConf ? 'fa-eye-slash' : 'fa-eye'"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="swipe-item bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl p-5 text-sm space-y-1.5">
                                <div class="text-xs font-bold text-[#6D0F1B] uppercase tracking-wider">Akun Pemilik Terhubung</div>
                                <div class="font-bold text-stone-800">{{ auth()->user()->name }}</div>
                                <div class="text-xs text-stone-500">{{ auth()->user()->email }} • {{ auth()->user()->phone ?? '-' }}</div>
                                <p class="text-[11px] text-stone-400 pt-2">Data pemilik diambil otomatis dari akun Anda. Lanjutkan ke pengisian data usaha.</p>
                            </div>
                        @endguest

                        <div class="swipe-item pt-1">
                            <button type="button" @click="goTo(1)"
                                    class="w-full bg-[#6D0F1B] hover:bg-[#520914] text-white py-3 rounded-full font-semibold text-sm shadow-md transition">
                                Lanjut ke Data Usaha <i class="fa-solid fa-arrow-right ml-1.5"></i>
                            </button>
                        </div>
                    </div>

                    {{-- STEP 2: DATA USAHA & TOKO --}}
                    <div class="w-1/3 shrink-0 px-8 space-y-3"
                         :class="(isSwiping || step !== 1) ? 'blur-fields' : ''"
                         x-ref="pane1">
                        <div class="grid sm:grid-cols-2 gap-3 swipe-item">
                            <div>
                                <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Nama Usaha</label>
                                <input type="text" name="business_name" value="{{ old('business_name', $existingStore->business_name ?? '') }}" required placeholder="CV / UD / Perorangan"
                                       class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#6D0F1B]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Nama Toko</label>
                                <input type="text" name="store_name" value="{{ old('store_name', $existingStore->store_name ?? '') }}" required placeholder="Nama butik Anda"
                                       class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#6D0F1B]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Kategori Usaha</label>
                                <select name="category_name" required
                                        class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#6D0F1B]">
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->name }}" @selected(old('category_name', $existingStore->category_name ?? '') == $cat->name)>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Telepon Toko</label>
                                <input type="text" name="store_phone" value="{{ old('store_phone', $existingStore->phone ?? '') }}" required placeholder="0812xxxxxxxx"
                                       class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#6D0F1B]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Provinsi</label>
                                <input type="text" name="province" value="{{ old('province', $existingStore->province ?? '') }}" required placeholder="Contoh: Sumatera Utara"
                                       class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#6D0F1B]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Kota / Kabupaten</label>
                                <input type="text" name="city" value="{{ old('city', $existingStore->city ?? '') }}" required placeholder="Contoh: Medan"
                                       class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#6D0F1B]">
                            </div>
                        </div>

                        <div class="swipe-item">
                            <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Deskripsi Usaha</label>
                            <textarea name="description" rows="2" required placeholder="Ceritakan produk perhiasan UMKM Anda..."
                                      class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-[#6D0F1B]">{{ old('description', $existingStore->description ?? '') }}</textarea>
                        </div>

                        <div class="swipe-item">
                            <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Alamat Lengkap Usaha</label>
                            <textarea name="address" rows="2" required placeholder="Jalan, nomor, kecamatan..."
                                      class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-[#6D0F1B]">{{ old('address', $existingStore->address ?? '') }}</textarea>
                        </div>

                        <div class="swipe-item grid grid-cols-2 gap-3 pt-1">
                            <button type="button" @click="goTo(0)"
                                    class="border border-[#EAE0D5] text-[#6D0F1B] hover:bg-[#FAF6F1] py-2.5 rounded-full font-semibold text-xs transition">
                                ← Kembali
                            </button>
                            <button type="button" @click="goTo(2)"
                                    class="bg-[#6D0F1B] hover:bg-[#520914] text-white py-2.5 rounded-full font-semibold text-xs shadow-md transition">
                                Lanjut ke Dokumen →
                            </button>
                        </div>
                    </div>

                    {{-- STEP 3: DOKUMEN PENDUKUNG --}}
                    <div class="w-1/3 shrink-0 px-8 space-y-3.5"
                         :class="(isSwiping || step !== 2) ? 'blur-fields' : ''"
                         x-ref="pane2">
                        <div class="grid sm:grid-cols-2 gap-3 text-xs swipe-item">
                            <div class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl p-3">
                                <label class="block font-bold text-[#6D0F1B] mb-1.5"><i class="fa-regular fa-id-card mr-1"></i>Foto KTP Pemilik</label>
                                <input type="file" name="ktp_photo" class="w-full text-[11px] text-stone-500">
                            </div>
                            <div class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl p-3">
                                <label class="block font-bold text-[#6D0F1B] mb-1.5"><i class="fa-solid fa-store mr-1"></i>Foto Tempat Usaha</label>
                                <input type="file" name="store_photo" class="w-full text-[11px] text-stone-500">
                            </div>
                            <div class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl p-3">
                                <label class="block font-bold text-[#6D0F1B] mb-1.5"><i class="fa-regular fa-file-lines mr-1"></i>Identitas Usaha (NIB)</label>
                                <input type="file" name="business_doc" class="w-full text-[11px] text-stone-500">
                            </div>
                            <div class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl p-3">
                                <label class="block font-bold text-[#6D0F1B] mb-1.5"><i class="fa-solid fa-paperclip mr-1"></i>Dokumen Lainnya</label>
                                <input type="file" name="other_doc" class="w-full text-[11px] text-stone-500">
                            </div>
                        </div>

                        <label class="swipe-item flex items-start gap-2.5 bg-[#FAF6F1] border border-[#EAE0D5] p-3.5 rounded-xl text-xs text-stone-600 cursor-pointer">
                            <input type="checkbox" name="agree_docs" required class="mt-0.5 accent-[#6D0F1B]">
                            <span>Saya menyatakan seluruh data usaha dan dokumen pendukung yang diunggah adalah benar dan siap diverifikasi oleh Super Admin Pearlys.</span>
                        </label>

                        <div class="swipe-item grid grid-cols-2 gap-3 pt-1">
                            <button type="button" @click="goTo(1)"
                                    class="border border-[#EAE0D5] text-[#6D0F1B] hover:bg-[#FAF6F1] py-3 rounded-full font-semibold text-xs transition">
                                ← Kembali
                            </button>
                            <button type="submit"
                                    class="bg-[#6D0F1B] hover:bg-[#520914] text-white py-3 rounded-full font-semibold text-xs shadow-md transition">
                                Kirim Pendaftaran
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
        @endif

        <div class="text-center mt-6 pt-4 border-t border-[#F4EAE1] flex justify-between text-xs text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-[#6D0F1B]">← Kembali ke Beranda</a>
            <a href="{{ route('login') }}" class="text-[#6D0F1B] font-semibold hover:underline">Sudah punya akun? Masuk</a>
        </div>
    </div>

    <script>
        function resellerSwipe(initialStep) {
            return {
                step: initialStep,
                isSwiping: false,
                swipeTimer: null,
                panelHeight: null,
                showPass: false,
                showConf: false,
                startX: 0,
                subtitles: [
                    'Langkah 1 dari 3 — Lengkapi informasi pemilik akun UMKM.',
                    'Langkah 2 dari 3 — Isi profil toko dan alamat usaha Anda.',
                    'Langkah 3 dari 3 — Unggah dokumen pendukung untuk verifikasi.'
                ],
                init() {
                    this.$nextTick(() => this.updateHeight());
                    window.addEventListener('resize', () => this.updateHeight());
                },
                goTo(target) {
                    if (this.step === target) return;
                    clearTimeout(this.swipeTimer);
                    this.isSwiping = true;
                    this.step = target;
                    this.updateHeight();
                    this.swipeTimer = setTimeout(() => { this.isSwiping = false; }, 240);
                },
                updateHeight() {
                    const el = this.$refs['pane' + this.step];
                    if (el) this.panelHeight = el.scrollHeight + 12;
                },
                handleSwipe(endX) {
                    const diff = this.startX - endX;
                    if (diff > 50 && this.step < 2) this.goTo(this.step + 1);
                    if (diff < -50 && this.step > 0) this.goTo(this.step - 1);
                }
            }
        }
    </script>
</body>
</html>