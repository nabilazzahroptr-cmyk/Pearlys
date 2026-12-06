@extends('layouts.customer')
@section('title', 'Daftar Reseller — Pearlys')

@section('content')
<style>
    @keyframes fadeSlideUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .anim-card { animation: fadeSlideUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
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
    .swipe-track { transition: transform 0.52s cubic-bezier(0.22, 1, 0.36, 1); will-change: transform; }
    .swipe-pill { transition: transform 0.48s cubic-bezier(0.22, 1, 0.36, 1); will-change: transform; }
    .swipe-item { transition: filter 0.32s ease, opacity 0.32s ease; will-change: filter, opacity; }
    .blur-fields .swipe-item { filter: blur(4px); opacity: 0.55; }
</style>

<div class="max-w-4xl mx-auto px-4 md:px-6 my-8 space-y-6">

    {{-- ================= KARTU STATUS JIKA SUDAH PERNAH MENDAFTAR ================= --}}
    @if($existingStore)

        {{-- 1. STATUS DISETUJUI / TOKO AKTIF (PERSIS GAMBAR 3) --}}
        @if($existingStore->status === 'approved')
            <div class="bg-white rounded-[28px] border border-[#EFE5DC] shadow-md p-6 md:p-8 space-y-6 anim-card">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-full bg-[#2E7D57] text-white flex items-center justify-center text-2xl shadow-md shrink-0">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <div>
                            <span class="inline-block px-3.5 py-1 rounded-full bg-[#2E7D57] text-white text-[11px] font-bold">
                                Disetujui Super Admin · Toko Aktif
                            </span>
                            <h1 class="text-2xl md:text-[28px] font-extrabold text-[#2B0A0F] mt-1.5 leading-tight">
                                Selamat! Toko Reseller Anda Sudah Aktif
                            </h1>
                        </div>
                    </div>

                    <a href="{{ route('reseller.dashboard') }}"
                       class="px-6 py-3 rounded-full bg-[#6D0F1B] hover:bg-[#4B0811] text-white text-xs font-bold shadow-md transition transform hover:-translate-y-0.5 flex items-center gap-2">
                        <i class="fa-solid fa-table-cells-large"></i> Masuk Dashboard Seller
                    </a>
                </div>

                <hr class="border-[#EFE5DC]">

                {{-- 3 Step Progress --}}
                <div class="grid md:grid-cols-3 gap-4">
                    <div class="bg-[#F6EFE9] rounded-2xl p-4 flex items-start gap-3">
                        <i class="fa-solid fa-circle-check text-[#2E7D57] text-lg mt-0.5"></i>
                        <div>
                            <div class="font-bold text-xs text-[#2B0A0F]">1. Data Terkirim</div>
                            <div class="text-[11px] text-stone-500 mt-0.5">{{ $existingStore->created_at->format('d M Y, H:i') }} WIB</div>
                        </div>
                    </div>
                    <div class="bg-[#F6EFE9] rounded-2xl p-4 flex items-start gap-3">
                        <i class="fa-solid fa-circle-check text-[#2E7D57] text-lg mt-0.5"></i>
                        <div>
                            <div class="font-bold text-xs text-[#2B0A0F]">2. Review Super Admin</div>
                            <div class="text-[11px] text-stone-500 mt-0.5">Dokumen KTP & NIB valid</div>
                        </div>
                    </div>
                    <div class="bg-[#EBF5F0] border border-[#B7DEC9] rounded-2xl p-4 flex items-start gap-3">
                        <i class="fa-solid fa-store text-[#2E7D57] text-lg mt-0.5"></i>
                        <div>
                            <div class="font-bold text-xs text-[#2E7D57]">3. Toko Aktif</div>
                            <div class="text-[11px] text-stone-600 mt-0.5">Akses penuh dibuka</div>
                        </div>
                    </div>
                </div>

                {{-- Ringkasan Profil Toko --}}
                <div class="bg-[#F6EFE9] rounded-2xl p-4 flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-[#FAF6F1] border border-[#E5D7CA] flex items-center justify-center font-extrabold text-[#6D0F1B] text-lg overflow-hidden shrink-0">
                        @if($existingStore->logo)
                            <img src="{{ asset('storage/'.$existingStore->logo) }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($existingStore->store_name, 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <div class="font-extrabold text-base text-[#2B0A0F] flex items-center gap-1.5">
                            <span>{{ $existingStore->store_name }}</span>
                            <i class="fa-solid fa-circle-check text-[#2E7D57] text-sm"></i>
                        </div>
                        <div class="text-xs text-stone-500 mt-0.5">
                            {{ $existingStore->category_name }} · {{ $existingStore->city }}, {{ $existingStore->province }}
                        </div>
                    </div>
                </div>
            </div>

        {{-- 2. STATUS PENDING / SEDANG DITINJAU SUPER ADMIN --}}
        @elseif($existingStore->status === 'pending')
            <div class="bg-white rounded-[28px] border border-[#EFE5DC] shadow-md p-6 md:p-8 space-y-6 anim-card"
                 x-data="{ refreshing: false }">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-full bg-[#C9A24B] text-white flex items-center justify-center text-2xl shadow-md shrink-0 animate-pulse">
                            <i class="fa-solid fa-hourglass-half"></i>
                        </div>
                        <div>
                            <span class="inline-block px-3.5 py-1 rounded-full bg-[#F5EDD6] text-[#8A6213] text-[11px] font-bold">
                                Menunggu Verifikasi · Sedang Ditinjau
                            </span>
                            <h1 class="text-2xl md:text-[26px] font-extrabold text-[#2B0A0F] mt-1.5 leading-tight">
                                Toko Anda Sedang Ditinjau Super Admin
                            </h1>
                        </div>
                    </div>

                    <button type="button"
                            @click="refreshing = true; setTimeout(() => window.location.reload(), 300)"
                            class="px-6 py-3 rounded-full bg-[#6D0F1B] hover:bg-[#4B0811] text-white text-xs font-bold shadow-md transition transform hover:-translate-y-0.5 flex items-center gap-2">
                        <i class="fa-solid fa-arrows-rotate" :class="refreshing ? 'animate-spin' : ''"></i>
                        <span>Cek Status Peninjauan Akun</span>
                    </button>
                </div>

                <hr class="border-[#EFE5DC]">

                {{-- 3 Step Progress --}}
                <div class="grid md:grid-cols-3 gap-4">
                    <div class="bg-[#F6EFE9] rounded-2xl p-4 flex items-start gap-3">
                        <i class="fa-solid fa-circle-check text-[#2E7D57] text-lg mt-0.5"></i>
                        <div>
                            <div class="font-bold text-xs text-[#2B0A0F]">1. Data Terkirim</div>
                            <div class="text-[11px] text-stone-500 mt-0.5">{{ $existingStore->created_at->format('d M Y, H:i') }} WIB</div>
                        </div>
                    </div>
                    <div class="bg-[#FDF8EA] border border-[#E8D299] rounded-2xl p-4 flex items-start gap-3">
                        <i class="fa-solid fa-clock text-[#B48422] text-lg mt-0.5"></i>
                        <div>
                            <div class="font-bold text-xs text-[#8A6213]">2. Review Super Admin</div>
                            <div class="text-[11px] text-stone-600 mt-0.5">Memeriksa KTP & dokumen usaha</div>
                        </div>
                    </div>
                    <div class="bg-[#F9F6F3] border border-[#EFE5DC] rounded-2xl p-4 flex items-start gap-3 opacity-65">
                        <i class="fa-solid fa-lock text-stone-400 text-lg mt-0.5"></i>
                        <div>
                            <div class="font-bold text-xs text-stone-500">3. Toko Aktif</div>
                            <div class="text-[11px] text-stone-400 mt-0.5">Menunggu persetujuan</div>
                        </div>
                    </div>
                </div>

                {{-- Ringkasan Profil Toko --}}
                <div class="bg-[#F6EFE9] rounded-2xl p-4 flex items-center justify-between gap-4 flex-wrap">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-[#FAF6F1] border border-[#E5D7CA] flex items-center justify-center font-extrabold text-[#6D0F1B] text-lg shrink-0">
                            {{ strtoupper(substr($existingStore->store_name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="font-extrabold text-base text-[#2B0A0F]">{{ $existingStore->store_name }}</div>
                            <div class="text-xs text-stone-500 mt-0.5">
                                {{ $existingStore->category_name }} · {{ $existingStore->city }}, {{ $existingStore->province }}
                            </div>
                        </div>
                    </div>
                    <span class="px-3.5 py-1 rounded-full bg-[#F5EDD6] text-[#8A6213] text-xs font-bold">Status: PENDING</span>
                </div>
            </div>

        {{-- 3. STATUS DITOLAK / PERLU PERBAIKAN / NONAKTIF --}}
        @else
            <div class="bg-white rounded-[28px] border border-[#F2D5D9] shadow-md p-6 md:p-8 space-y-6 anim-card"
                 x-data="{ refreshing: false }">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-full bg-[#B91C1C] text-white flex items-center justify-center text-2xl shadow-md shrink-0">
                            <i class="fa-solid {{ $existingStore->status === 'revision' ? 'fa-file-pen' : 'fa-circle-xmark' }}"></i>
                        </div>
                        <div>
                            <span class="inline-block px-3.5 py-1 rounded-full bg-[#F9DDE1] text-[#9B1C31] text-[11px] font-bold uppercase">
                                {{ $existingStore->status === 'revision' ? 'Perlu Perbaikan Dokumen' : ($existingStore->status === 'inactive' ? 'Toko Dinonaktifkan Sementara' : 'Pendaftaran Ditolak Super Admin') }}
                            </span>
                            <h1 class="text-2xl md:text-[26px] font-extrabold text-[#2B0A0F] mt-1.5 leading-tight">
                                {{ $existingStore->status === 'revision' ? 'Mohon Perbaiki Data & Dokumen Toko Anda' : ($existingStore->status === 'inactive' ? 'Toko Anda Sedang Dinonaktifkan' : 'Pendaftaran Toko Reseller Ditolak') }}
                            </h1>
                        </div>
                    </div>

                    <button type="button"
                            @click="refreshing = true; setTimeout(() => window.location.reload(), 300)"
                            class="px-5 py-2.5 rounded-full border border-[#6D0F1B] text-[#6D0F1B] hover:bg-[#FDF5F6] text-xs font-bold transition flex items-center gap-2">
                        <i class="fa-solid fa-arrows-rotate" :class="refreshing ? 'animate-spin' : ''"></i>
                        <span>Cek Status Peninjauan Akun</span>
                    </button>
                </div>

                <hr class="border-[#EFE5DC]">

                {{-- 3 Step Progress --}}
                <div class="grid md:grid-cols-3 gap-4">
                    <div class="bg-[#F6EFE9] rounded-2xl p-4 flex items-start gap-3">
                        <i class="fa-solid fa-circle-check text-[#2E7D57] text-lg mt-0.5"></i>
                        <div>
                            <div class="font-bold text-xs text-[#2B0A0F]">1. Data Terkirim</div>
                            <div class="text-[11px] text-stone-500 mt-0.5">{{ $existingStore->created_at->format('d M Y, H:i') }} WIB</div>
                        </div>
                    </div>
                    <div class="bg-[#FDF2F4] border border-[#F2C5CB] rounded-2xl p-4 flex items-start gap-3">
                        <i class="fa-solid fa-circle-exclamation text-[#B91C1C] text-lg mt-0.5"></i>
                        <div>
                            <div class="font-bold text-xs text-[#B91C1C]">2. Review Super Admin</div>
                            <div class="text-[11px] text-stone-600 mt-0.5">
                                {{ $existingStore->status === 'revision' ? 'Memerlukan revisi dokumen' : 'Tidak lolos verifikasi' }}
                            </div>
                        </div>
                    </div>
                    <div class="bg-[#F9F6F3] border border-[#EFE5DC] rounded-2xl p-4 flex items-start gap-3 opacity-65">
                        <i class="fa-solid fa-lock text-stone-400 text-lg mt-0.5"></i>
                        <div>
                            <div class="font-bold text-xs text-stone-500">3. Toko Aktif</div>
                            <div class="text-[11px] text-stone-400 mt-0.5">Belum dapat diakses</div>
                        </div>
                    </div>
                </div>

                {{-- Catatan / Alasan dari Super Admin --}}
                <div class="bg-[#FDF4F5] border border-[#F2C5CB] rounded-2xl p-4 text-xs text-[#7A202D] space-y-1">
                    <div class="font-extrabold uppercase tracking-wider text-[10px]">Alasan / Catatan dari Super Admin:</div>
                    <p class="text-sm font-medium">{{ $existingStore->status_reason ?: 'Mohon periksa kembali kelengkapan foto KTP, identitas usaha, dan alamat toko Anda.' }}</p>
                </div>

                {{-- Ringkasan Profil Toko --}}
                <div class="bg-[#F6EFE9] rounded-2xl p-4 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-[#FAF6F1] border border-[#E5D7CA] flex items-center justify-center font-extrabold text-[#6D0F1B] shrink-0">
                        {{ strtoupper(substr($existingStore->store_name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-extrabold text-sm text-[#2B0A0F]">{{ $existingStore->store_name }}</div>
                        <div class="text-xs text-stone-500">{{ $existingStore->category_name }} · {{ $existingStore->city }}, {{ $existingStore->province }}</div>
                    </div>
                </div>
            </div>
        @endif
    @endif

    {{-- ================= FORMULIR PENDAFTARAN / PENGAJUAN ULANG (SWIPE 3 LANGKAH) ================= --}}
    @if(!$existingStore || in_array($existingStore->status, ['revision', 'rejected']))
        <div class="bg-white max-w-[560px] mx-auto rounded-[28px] shadow-md border border-[#EFE5DC] p-7 md:p-8 anim-card"
             x-data="resellerSwipe({{ auth()->check() ? 1 : 0 }})"
             @touchstart="startX = $event.touches[0].clientX"
             @touchend="handleSwipe($event.changedTouches[0].clientX)">

            <div class="text-center mb-6">
                <h2 class="text-2xl font-extrabold text-[#6D0F1B]">
                    {{ $existingStore ? 'Perbaiki & Ajukan Ulang Toko Reseller' : 'Daftar Reseller' }}
                </h2>
                <p class="text-xs text-stone-400 mt-1" x-text="subtitles[step]"></p>
            </div>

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
                                    <div class="text-xs text-stone-500">{{ auth()->user()->email }} · {{ auth()->user()->phone ?? '-' }}</div>
                                    <p class="text-[11px] text-stone-400 pt-2">Data pemilik diambil otomatis dari akun yang sedang login.</p>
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
                                    <select name="category_name" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6D0F1B]">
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
                                <textarea name="description" rows="2" required placeholder="Ceritakan produk perhiasan Anda..."
                                          class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-[#6D0F1B]">{{ old('description', $existingStore->description ?? '') }}</textarea>
                            </div>

                            <div class="swipe-item">
                                <label class="block text-xs font-bold text-[#6D0F1B] mb-1">Alamat Lengkap Usaha</label>
                                <textarea name="address" rows="2" required placeholder="Jalan, nomor, kecamatan..."
                                          class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-[#6D0F1B]">{{ old('address', $existingStore->address ?? '') }}</textarea>
                            </div>

                            <div class="swipe-item grid grid-cols-2 gap-3 pt-1">
                                <button type="button" @click="goTo(0)" class="border border-[#EAE0D5] text-[#6D0F1B] hover:bg-[#FAF6F1] py-2.5 rounded-full font-semibold text-xs transition">← Kembali</button>
                                <button type="button" @click="goTo(2)" class="bg-[#6D0F1B] hover:bg-[#520914] text-white py-2.5 rounded-full font-semibold text-xs shadow-md transition">Lanjut ke Dokumen →</button>
                            </div>
                        </div>

                        {{-- STEP 3: DOKUMEN PENDUKUNG --}}
                        <div class="w-1/3 shrink-0 px-8 space-y-3.5"
                             :class="(isSwiping || step !== 2) ? 'blur-fields' : ''"
                             x-ref="pane2">
                            <div class="grid sm:grid-cols-2 gap-3 text-xs swipe-item">
                                <div class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl p-3">
                                    <label class="block font-bold text-[#6D0F1B] mb-1.5">
                                        <i class="fa-regular fa-id-card mr-1"></i>Foto KTP Pemilik <span class="text-red-600">*</span>
                                    </label>
                                    <input type="file" name="ktp_photo" accept="image/*" @required(!($existingStore?->ktp_photo)) class="w-full text-[11px] text-stone-500">
                                    @if($existingStore?->ktp_photo)
                                        <div class="text-[10px] text-emerald-700 font-semibold mt-1">✓ Dokumen sebelumnya tersimpan (opsional ganti)</div>
                                    @endif
                                </div>
                                <div class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl p-3">
                                    <label class="block font-bold text-[#6D0F1B] mb-1.5">
                                        <i class="fa-solid fa-store mr-1"></i>Foto Tempat Usaha <span class="text-red-600">*</span>
                                    </label>
                                    <input type="file" name="store_photo" accept="image/*" @required(!($existingStore?->store_photo)) class="w-full text-[11px] text-stone-500">
                                    @if($existingStore?->store_photo)
                                        <div class="text-[10px] text-emerald-700 font-semibold mt-1">✓ Dokumen sebelumnya tersimpan (opsional ganti)</div>
                                    @endif
                                </div>
                                <div class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl p-3">
                                    <label class="block font-bold text-[#6D0F1B] mb-1.5">
                                        <i class="fa-regular fa-file-lines mr-1"></i>Identitas Usaha (NIB) <span class="text-red-600">*</span>
                                    </label>
                                    <input type="file" name="business_doc" accept=".jpg,.jpeg,.png,.pdf" @required(!($existingStore?->business_doc)) class="w-full text-[11px] text-stone-500">
                                    @if($existingStore?->business_doc)
                                        <div class="text-[10px] text-emerald-700 font-semibold mt-1">✓ Dokumen sebelumnya tersimpan (opsional ganti)</div>
                                    @endif
                                </div>
                                <div class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl p-3">
                                    <label class="block font-bold text-[#6D0F1B] mb-1.5">
                                        <i class="fa-solid fa-paperclip mr-1"></i>Dokumen Lainnya <span class="text-stone-400 font-normal">(Opsional)</span>
                                    </label>
                                    <input type="file" name="other_doc" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-[11px] text-stone-500">
                                </div>
                            </div>

                            <label class="swipe-item flex items-start gap-2.5 bg-[#FAF6F1] border border-[#EAE0D5] p-3.5 rounded-xl text-xs text-stone-600 cursor-pointer">
                                <input type="checkbox" name="agree_docs" required class="mt-0.5 accent-[#6D0F1B]">
                                <span>Saya menyatakan seluruh data usaha dan dokumen pendukung yang diunggah adalah benar dan siap diverifikasi oleh Super Admin Pearlys.</span>
                            </label>

                            <div class="swipe-item grid grid-cols-2 gap-3 pt-1">
                                <button type="button" @click="goTo(1)" class="border border-[#EAE0D5] text-[#6D0F1B] hover:bg-[#FAF6F1] py-3 rounded-full font-semibold text-xs transition">← Kembali</button>
                                <button type="submit" class="bg-[#6D0F1B] hover:bg-[#520914] text-white py-3 rounded-full font-semibold text-xs shadow-md transition">
                                    {{ $existingStore ? 'Kirim Pengajuan Ulang' : 'Kirim Pendaftaran' }}
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    @endif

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
            'Langkah 1 dari 3 — Lengkapi informasi pemilik akun Reseller.',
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
@endsection