@extends('layouts.superadmin')
@section('page_title', 'Kelola Beranda & Tentang Kami')
@section('page_subtitle', 'Atur teks berjalan, hero banner, banner promo beranda, profil Tentang Kami, header blog, dan footer marketplace')

@section('header_actions')
    <a href="{{ route('home') }}" target="_blank"
       class="px-4 py-2 rounded-full border border-[#EAE0D5] bg-white hover:bg-[#FAF6F1] text-[#640D19] text-xs font-bold transition flex items-center gap-1.5">
        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i> Lihat Beranda
    </a>
    <a href="{{ route('about') }}" target="_blank"
       class="px-4 py-2 rounded-full border border-[#EAE0D5] bg-white hover:bg-[#FAF6F1] text-[#640D19] text-xs font-bold transition flex items-center gap-1.5">
        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i> Lihat Tentang Kami
    </a>
@endsection

@section('content')
<div x-data="cmsEditor(@js($tickerItems))" class="space-y-6">

    {{-- TAB SWITCHER --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-2 shadow-sm inline-flex flex-wrap gap-1.5 text-xs font-bold">
        <button type="button" @click="tab = 'home'"
                :class="tab === 'home' ? 'bg-[#640D19] text-white shadow-sm' : 'text-[#5C4A3E] hover:bg-[#FAF6F1]'"
                class="px-5 py-2.5 rounded-xl transition flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-house"></i>
            <span>Beranda &amp; Teks Berjalan</span>
        </button>
        <button type="button" @click="tab = 'about'"
                :class="tab === 'about' ? 'bg-[#640D19] text-white shadow-sm' : 'text-[#5C4A3E] hover:bg-[#FAF6F1]'"
                class="px-5 py-2.5 rounded-xl transition flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-circle-info"></i>
            <span>Halaman Tentang Kami</span>
        </button>
        <button type="button" @click="tab = 'footer'"
                :class="tab === 'footer' ? 'bg-[#640D19] text-white shadow-sm' : 'text-[#5C4A3E] hover:bg-[#FAF6F1]'"
                class="px-5 py-2.5 rounded-xl transition flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-address-card"></i>
            <span>Header Blog &amp; Footer</span>
        </button>
    </div>

    {{-- =====================================================================
         TAB 1: BERANDA & TEKS BERJALAN
    ===================================================================== --}}
    <form x-show="tab === 'home'" x-cloak action="{{ route('superadmin.content.home') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- 1. TEKS BERJALAN (MARQUEE TICKER BAR) --}}
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-[#F4EAE1]">
                <div>
                    <h2 class="text-base font-extrabold text-[#2B0A0F] flex items-center gap-2">
                        <i class="fa-solid fa-bullhorn text-[#640D19]"></i>
                        <span>Tulisan Berjalan (Ticker Bar Atas)</span>
                    </h2>
                    <p class="text-xs text-stone-500 mt-0.5">Teks promo/tagline yang berjalan di bar maroon tepat di bawah navbar customer. Kosongkan semua jika ingin menyembunyikan bar ini.</p>
                </div>
                <button type="button" @click="addTicker()"
                        class="px-4 py-2 rounded-full bg-[#FAF6F1] hover:bg-[#F4EAE1] border border-[#640D19] text-[#640D19] text-xs font-bold transition cursor-pointer">
                    <i class="fa-solid fa-plus mr-1"></i> Tambah Teks
                </button>
            </div>

            <div class="space-y-2.5">
                <template x-for="(item, idx) in tickers" :key="idx">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full bg-[#FAF6F1] border border-[#EAE0D5] text-[11px] font-bold text-[#640D19] flex items-center justify-center shrink-0"
                              x-text="idx + 1"></span>
                        <input type="text" name="ticker_items[]" x-model="tickers[idx]"
                               placeholder="Contoh: Sentuhan klasik untuk gaya sehari-hari / Diskon 15% akhir pekan"
                               class="flex-1 bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 text-xs text-[#2B0A0F] focus:outline-none">
                        <button type="button" @click="removeTicker(idx)"
                                class="w-9 h-9 rounded-xl border border-red-200 text-red-600 hover:bg-red-50 flex items-center justify-center shrink-0 cursor-pointer transition"
                                title="Hapus teks">
                            <i class="fa-solid fa-trash-can text-xs"></i>
                        </button>
                    </div>
                </template>
                <div x-show="tickers.length === 0" class="text-xs text-stone-400 bg-[#FAF6F1] border border-dashed border-[#EAE0D5] rounded-xl p-4 text-center">
                    Belum ada teks berjalan. Klik <strong>+ Tambah Teks</strong> untuk menampilkan tulisan berjalan di atas beranda.
                </div>
            </div>
        </div>

        {{-- 2. HERO BANNER UTAMA BERANDA --}}
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-5">
            <div class="pb-3 border-b border-[#F4EAE1]">
                <h2 class="text-base font-extrabold text-[#2B0A0F] flex items-center gap-2">
                    <i class="fa-solid fa-panorama text-[#640D19]"></i>
                    <span>Hero Banner Utama Beranda</span>
                </h2>
                <p class="text-xs text-stone-500 mt-0.5">Banner marun besar di bagian paling atas halaman Beranda (badge, judul, deskripsi, foto kanan, dan 3 poin keunggulan).</p>
            </div>

            <div class="grid lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 space-y-4 text-xs">
                    <div>
                        <label class="block font-bold text-[#640D19] mb-1">Badge Pill Emas</label>
                        <input type="text" name="hero_badge" value="{{ old('hero_badge', $cms['hero_badge'] ?? '') }}"
                               placeholder="Contoh: Marketplace Perhiasan UMKM Terverifikasi"
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">
                    </div>

                    <div>
                        <label class="block font-bold text-[#640D19] mb-1">Judul Utama Hero (bisa tekan Enter untuk baris baru)</label>
                        <textarea name="hero_title" rows="3" placeholder="Contoh:&#10;Kilau Feminin&#10;dalam&#10;Setiap Detail"
                                  class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">{{ old('hero_title', $cms['hero_title'] ?? '') }}</textarea>
                    </div>

                    <div>
                        <label class="block font-bold text-[#640D19] mb-1">Deskripsi Singkat Hero</label>
                        <textarea name="hero_description" rows="3" placeholder="Contoh: Temukan perhiasan mutiara air tawar dan lapisan emas 18K langsung dari pengrajin UMKM pilihan Indonesia..."
                                  class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">{{ old('hero_description', $cms['hero_description'] ?? '') }}</textarea>
                    </div>
                </div>

                {{-- Upload Foto Kanan Hero --}}
                <div class="lg:col-span-5 space-y-3 text-xs">
                    <label class="block font-bold text-[#640D19]">Foto Banner Kanan Hero</label>
                    <div class="rounded-2xl overflow-hidden border border-[#EAE0D5] bg-[#4D0710] h-48 flex items-center justify-center relative">
                        @if(!empty($cms['hero_image']))
                            <img :src="heroPreview || '{{ asset('storage/' . $cms['hero_image']) }}'" class="w-full h-full object-cover">
                        @else
                            <template x-if="heroPreview">
                                <img :src="heroPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!heroPreview">
                                <div class="text-center text-[#EBDAD0]/70 px-4">
                                    <i class="fa-regular fa-image text-3xl mb-2"></i>
                                    <div class="text-[11px]">Belum ada foto Hero yang diunggah</div>
                                </div>
                            </template>
                        @endif
                    </div>

                    <input type="file" name="hero_image" accept="image/*" @change="previewFile($event, 'heroPreview')"
                           class="w-full text-xs bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3 py-2">

                    @if(!empty($cms['hero_image']))
                        <label class="inline-flex items-center gap-2 text-[11px] text-red-600 font-semibold cursor-pointer">
                            <input type="checkbox" name="remove_hero_image" value="1" class="accent-red-600">
                            <span>Hapus foto Hero saat ini</span>
                        </label>
                    @endif
                </div>
            </div>

            {{-- 3 Poin Jaminan / Highlight Bawah Hero --}}
            <div class="pt-4 border-t border-[#F4EAE1]">
                <div class="text-xs font-bold text-[#640D19] mb-3">3 Poin Keunggulan / Jaminan (Bagian Bawah Hero)</div>
                <div class="grid md:grid-cols-3 gap-4 text-xs">
                    @for($i = 1; $i <= 3; $i++)
                        <div class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl p-4 space-y-2.5">
                            <div class="text-[10px] font-extrabold uppercase tracking-wider text-stone-400">Poin {{ $i }}</div>
                            <input type="text" name="hero_stat{{ $i }}_title" value="{{ old('hero_stat'.$i.'_title', $cms['hero_stat'.$i.'_title'] ?? '') }}"
                                   placeholder="{{ $i === 1 ? 'Contoh: 100% Asli' : ($i === 2 ? 'Contoh: UMKM Kurasi' : 'Contoh: Transaksi Aman') }}"
                                   class="w-full bg-white border border-[#EAE0D5] rounded-xl px-3 py-2 focus:outline-none focus:border-[#640D19]">
                            <input type="text" name="hero_stat{{ $i }}_sub" value="{{ old('hero_stat'.$i.'_sub', $cms['hero_stat'.$i.'_sub'] ?? '') }}"
                                   placeholder="{{ $i === 1 ? 'Contoh: Sertifikat Keaslian' : ($i === 2 ? 'Contoh: Seller Terverifikasi' : 'Contoh: Asuransi Pengiriman') }}"
                                   class="w-full bg-white border border-[#EAE0D5] rounded-xl px-3 py-2 focus:outline-none focus:border-[#640D19]">
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        {{-- 3. BANNER PROMO KHUSUS BERANDA --}}
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-[#F4EAE1]">
                <div>
                    <h2 class="text-base font-extrabold text-[#2B0A0F] flex items-center gap-2">
                        <i class="fa-solid fa-ticket text-[#640D19]"></i>
                        <span>Banner Promo Khusus Beranda</span>
                    </h2>
                    <p class="text-xs text-stone-500 mt-0.5">Banner penawaran khusus berwarna marun di bagian tengah-bawah halaman Beranda.</p>
                </div>
                <label class="inline-flex items-center gap-2.5 bg-[#FAF6F1] border border-[#EAE0D5] px-4 py-2 rounded-full text-xs font-bold text-[#2B0A0F] cursor-pointer">
                    <input type="checkbox" name="promo_active" value="1" @checked(($cms['promo_active'] ?? '0') === '1') class="accent-[#640D19] w-4 h-4">
                    <span>Tampilkan Banner Promo</span>
                </label>
            </div>

            <div class="grid md:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-bold text-[#640D19] mb-1">Badge Pill Emas</label>
                    <input type="text" name="promo_badge" value="{{ old('promo_badge', $cms['promo_badge'] ?? '') }}"
                           placeholder="Contoh: Penawaran Khusus Marketplace"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-[#640D19] mb-1">Kode Voucher Sorotan (Opsional)</label>
                    <input type="text" name="promo_voucher_code" value="{{ old('promo_voucher_code', $cms['promo_voucher_code'] ?? '') }}"
                           placeholder="Contoh: PEARLYSLOVE"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 uppercase font-bold focus:outline-none">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-bold text-[#640D19] mb-1">Judul Banner Promo</label>
                    <textarea name="promo_title" rows="2" placeholder="Contoh:&#10;Kemasan Hadiah Eksklusif&#10;&amp; Potongan Rp 50.000"
                              class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">{{ old('promo_title', $cms['promo_title'] ?? '') }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block font-bold text-[#640D19] mb-1">Deskripsi Banner Promo</label>
                    <textarea name="promo_description" rows="3" placeholder="Contoh: Gunakan kode voucher saat checkout untuk pembelian perhiasan UMKM terverifikasi minimal Rp 400.000."
                              class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">{{ old('promo_description', $cms['promo_description'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-7 py-3 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white text-xs font-bold shadow-md transition cursor-pointer">
                <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Konten Beranda &amp; Teks Berjalan
            </button>
        </div>
    </form>

    {{-- =====================================================================
         TAB 2: HALAMAN TENTANG KAMI
    ===================================================================== --}}
    <form x-show="tab === 'about'" x-cloak action="{{ route('superadmin.content.about') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- 1. HEADER TENTANG KAMI --}}
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-4 text-xs">
            <div class="pb-3 border-b border-[#F4EAE1]">
                <h2 class="text-base font-extrabold text-[#2B0A0F] flex items-center gap-2">
                    <i class="fa-solid fa-heading text-[#640D19]"></i>
                    <span>Header Halaman Tentang Kami</span>
                </h2>
                <p class="text-xs text-stone-500 mt-0.5">Bagian judul paling atas pada halaman `/tentang-kami`.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-[#640D19] mb-1">Label Kecil Atas</label>
                    <input type="text" name="about_label" value="{{ old('about_label', $cms['about_label'] ?? '') }}"
                           placeholder="Contoh: TENTANG PEARLYS"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-[#640D19] mb-1">Judul Utama (bisa pakai Enter)</label>
                    <textarea name="about_title" rows="2" placeholder="Contoh: Dari Meja Kecil, Menemani Gaya Harianmu"
                              class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">{{ old('about_title', $cms['about_title'] ?? '') }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block font-bold text-[#640D19] mb-1">Paragraf Perkenalan Singkat</label>
                    <textarea name="about_subtitle" rows="2" placeholder="Paragraf singkat pengenalan brand di bawah judul..."
                              class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">{{ old('about_subtitle', $cms['about_subtitle'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        {{-- 2. KISAH & FILOSOFI + FOTO + 3 STATISTIK --}}
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-5 text-xs">
            <div class="pb-3 border-b border-[#F4EAE1]">
                <h2 class="text-base font-extrabold text-[#2B0A0F] flex items-center gap-2">
                    <i class="fa-solid fa-book-open text-[#640D19]"></i>
                    <span>Kartu Kisah &amp; Filosofi Kami</span>
                </h2>
                <p class="text-xs text-stone-500 mt-0.5">Kartu blush besar berisi foto kiri, cerita brand, dan 3 kotak angka statistik.</p>
            </div>

            <div class="grid lg:grid-cols-12 gap-6">
                <div class="lg:col-span-5 space-y-3">
                    <label class="block font-bold text-[#640D19]">Foto Tentang Kami (Sisi Kiri)</label>
                    <div class="rounded-2xl overflow-hidden border border-[#EAE0D5] bg-[#F4EAE4] h-48 flex items-center justify-center">
                        @if(!empty($cms['about_image']))
                            <img :src="aboutPreview || '{{ asset('storage/' . $cms['about_image']) }}'" class="w-full h-full object-cover">
                        @else
                            <template x-if="aboutPreview">
                                <img :src="aboutPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!aboutPreview">
                                <div class="text-center text-stone-400 px-4">
                                    <i class="fa-regular fa-image text-3xl mb-2"></i>
                                    <div class="text-[11px]">Belum ada foto Tentang Kami</div>
                                </div>
                            </template>
                        @endif
                    </div>
                    <input type="file" name="about_image" accept="image/*" @change="previewFile($event, 'aboutPreview')"
                           class="w-full text-xs bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3 py-2">
                    @if(!empty($cms['about_image']))
                        <label class="inline-flex items-center gap-2 text-[11px] text-red-600 font-semibold cursor-pointer">
                            <input type="checkbox" name="remove_about_image" value="1" class="accent-red-600">
                            <span>Hapus foto saat ini</span>
                        </label>
                    @endif
                </div>

                <div class="lg:col-span-7 space-y-4">
                    <div>
                        <label class="block font-bold text-[#640D19] mb-1">Label Kecil Kisah</label>
                        <input type="text" name="about_story_label" value="{{ old('about_story_label', $cms['about_story_label'] ?? '') }}"
                               placeholder="Contoh: KISAH & FILOSOFI KAMI"
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-[#640D19] mb-1">Judul Kisah</label>
                        <textarea name="about_story_title" rows="2" placeholder="Contoh: Perhiasan yang Nyaman Dipakai Setiap Hari"
                                  class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">{{ old('about_story_title', $cms['about_story_title'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block font-bold text-[#640D19] mb-1">Isi Cerita / Filosofi Brand (tekan Enter 2x untuk paragraf baru)</label>
                        <textarea name="about_story_content" rows="5" placeholder="Tulis kisah perjalanan dan filosofi Pearlys..."
                                  class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">{{ old('about_story_content', $cms['about_story_content'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- 3 Kotak Angka Statistik --}}
            <div class="pt-4 border-t border-[#F4EAE1]">
                <div class="font-bold text-[#640D19] mb-3">3 Kotak Angka Statistik</div>
                <div class="grid md:grid-cols-3 gap-4">
                    @for($i = 1; $i <= 3; $i++)
                        <div class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl p-4 space-y-2.5">
                            <div class="text-[10px] font-extrabold uppercase tracking-wider text-stone-400">Statistik {{ $i }}</div>
                            <input type="text" name="about_stat{{ $i }}_value" value="{{ old('about_stat'.$i.'_value', $cms['about_stat'.$i.'_value'] ?? '') }}"
                                   placeholder="{{ $i === 1 ? 'Contoh: 2024' : ($i === 2 ? 'Contoh: 18K' : 'Contoh: 5+') }}"
                                   class="w-full bg-white border border-[#EAE0D5] rounded-xl px-3 py-2 font-bold focus:outline-none focus:border-[#640D19]">
                            <input type="text" name="about_stat{{ $i }}_label" value="{{ old('about_stat'.$i.'_label', $cms['about_stat'.$i.'_label'] ?? '') }}"
                                   placeholder="{{ $i === 1 ? 'Contoh: Tahun Berdiri' : ($i === 2 ? 'Contoh: Lapisan Emas' : 'Contoh: Kategori Utama') }}"
                                   class="w-full bg-white border border-[#EAE0D5] rounded-xl px-3 py-2 focus:outline-none focus:border-[#640D19]">
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        {{-- 3. TIGA KARTU KEUNGGULAN --}}
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-4 text-xs">
            <div class="pb-3 border-b border-[#F4EAE1]">
                <h2 class="text-base font-extrabold text-[#2B0A0F] flex items-center gap-2">
                    <i class="fa-solid fa-gem text-[#640D19]"></i>
                    <span>3 Kartu Keunggulan (Bagian Bawah Tentang Kami)</span>
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-4">
                @for($i = 1; $i <= 3; $i++)
                    <div class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl p-4 space-y-2.5">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-stone-400">Kartu Keunggulan {{ $i }}</div>
                        <input type="text" name="about_card{{ $i }}_title" value="{{ old('about_card'.$i.'_title', $cms['about_card'.$i.'_title'] ?? '') }}"
                               placeholder="Judul kartu {{ $i }}..."
                               class="w-full bg-white border border-[#EAE0D5] rounded-xl px-3 py-2 font-bold focus:outline-none focus:border-[#640D19]">
                        <textarea name="about_card{{ $i }}_desc" rows="3" placeholder="Deskripsi singkat keunggulan {{ $i }}..."
                                  class="w-full bg-white border border-[#EAE0D5] rounded-xl px-3 py-2 focus:outline-none focus:border-[#640D19]">{{ old('about_card'.$i.'_desc', $cms['about_card'.$i.'_desc'] ?? '') }}</textarea>
                    </div>
                @endfor
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-7 py-3 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white text-xs font-bold shadow-md transition cursor-pointer">
                <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Konten Tentang Kami
            </button>
        </div>
    </form>

    {{-- =====================================================================
         TAB 3: HEADER BLOG & FOOTER MARKETPLACE
    ===================================================================== --}}
    <form x-show="tab === 'footer'" x-cloak action="{{ route('superadmin.content.footer') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-4 text-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-[#F4EAE1]">
                <div>
                    <h2 class="text-base font-extrabold text-[#2B0A0F] flex items-center gap-2">
                        <i class="fa-solid fa-newspaper text-[#640D19]"></i>
                        <span>Header Halaman Blog</span>
                    </h2>
                    <p class="text-xs text-stone-500 mt-0.5">Artikel blog dikelola penuh melalui menu <strong>Kelola Blog</strong> (tanpa data dummy).</p>
                </div>
                <a href="{{ route('superadmin.blogs') }}" class="px-4 py-2 rounded-full bg-[#FAF6F1] border border-[#640D19] text-[#640D19] font-bold hover:bg-[#F4EAE1] transition">
                    Buka Kelola Blog →
                </a>
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-[#640D19] mb-1">Label Kecil Blog</label>
                    <input type="text" name="blog_label" value="{{ old('blog_label', $cms['blog_label'] ?? '') }}"
                           placeholder="Contoh: JURNAL GAYA & PERAWATAN"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-[#640D19] mb-1">Judul Halaman Blog</label>
                    <input type="text" name="blog_title" value="{{ old('blog_title', $cms['blog_title'] ?? '') }}"
                           placeholder="Contoh: Blog PEARLYS"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-4 text-xs">
            <div class="pb-3 border-b border-[#F4EAE1]">
                <h2 class="text-base font-extrabold text-[#2B0A0F] flex items-center gap-2">
                    <i class="fa-solid fa-shoe-prints text-[#640D19]"></i>
                    <span>Informasi Footer &amp; Kontak Usaha</span>
                </h2>
                <p class="text-xs text-stone-500 mt-0.5">Ditampilkan pada bagian footer di seluruh halaman Customer.</p>
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-[#640D19] mb-1">Label Tahun Berdiri</label>
                    <input type="text" name="footer_since" value="{{ old('footer_since', $cms['footer_since'] ?? '') }}"
                           placeholder="Contoh: Since 2024"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-[#640D19] mb-1">Email Kontak</label>
                    <input type="text" name="footer_email" value="{{ old('footer_email', $cms['footer_email'] ?? '') }}"
                           placeholder="Contoh: hello@pearlys.id"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-[#640D19] mb-1">WhatsApp Kontak</label>
                    <input type="text" name="footer_whatsapp" value="{{ old('footer_whatsapp', $cms['footer_whatsapp'] ?? '') }}"
                           placeholder="Contoh: +62 812-3456-7890"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-[#640D19] mb-1">Deskripsi Singkat Brand (Footer)</label>
                    <input type="text" name="footer_description" value="{{ old('footer_description', $cms['footer_description'] ?? '') }}"
                           placeholder="Deskripsi singkat Pearlys di footer..."
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-bold text-[#640D19] mb-1">Alamat Lengkap (Footer)</label>
                    <textarea name="footer_address" rows="2" placeholder="Alamat studio / kantor marketplace..."
                              class="w-full bg-[#FAF6F1] border border-[#EAE0D5] focus:border-[#640D19] rounded-xl px-4 py-2.5 focus:outline-none">{{ old('footer_address', $cms['footer_address'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-7 py-3 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white text-xs font-bold shadow-md transition cursor-pointer">
                <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Pengaturan Header Blog &amp; Footer
            </button>
        </div>
    </form>

</div>

<script>
function cmsEditor(initialTickers) {
    return {
        tab: 'home',
        tickers: Array.isArray(initialTickers) ? [...initialTickers] : [],
        heroPreview: null,
        aboutPreview: null,
        addTicker() {
            this.tickers.push('');
        },
        removeTicker(idx) {
            this.tickers.splice(idx, 1);
        },
        previewFile(event, target) {
            const file = event.target.files?.[0];
            if (file) {
                this[target] = URL.createObjectURL(file);
            }
        }
    }
}
</script>
@endsection
