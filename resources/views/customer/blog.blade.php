{{-- Menggunakan kerangka Navbar & Footer dari resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Judul yang muncul di tab browser --}}
@section('title', 'Blog PEARLYS — Jurnal Gaya & Perawatan')

@section('content')

@php
/*
|--------------------------------------------------------------------------
| 1. FOTO LOKAL BLOG PEARLYS (100% DARI FOLDER public/images/, TANPA URL)
|--------------------------------------------------------------------------
| - style 1.jpg, style 2.jpg, style 3.jpg : 3 foto Referensi Styling (slide 1 per 1)
| - ft1.jpg, ft2.jpg, ft3.jpg : 3 foto Ide Kado Spesial (slide 1 per 1)
| - Ring.jpg : Foto Tips Mengukur Lingkar Jari dari Rumah
| - perawatan.jpg : Foto Cara Perawatan Perhiasan
| rawurlencode() dipakai agar spasi pada nama file terbaca mulus di semua browser.
*/
$stylingImages = [
asset('images/' . rawurlencode('style 1.jpg')),
asset('images/' . rawurlencode('style 2.jpg')),
asset('images/' . rawurlencode('style 3.jpg')),
];

$kadoImages = [
asset('images/' . rawurlencode('ft1.jpg')),
asset('images/' . rawurlencode('ft2.jpg')),
asset('images/' . rawurlencode('ft3.jpg')),
];

$ringImage = asset('images/' . rawurlencode('Ring.jpg'));
$perawatanImage = asset('images/' . rawurlencode('perawatan.jpg'));

/*
|--------------------------------------------------------------------------
| 2. DAFTAR 4 ARTIKEL EDITORIAL UTAMA PEARLYS (SESUAI DESAIN & PERMINTAAN)
|--------------------------------------------------------------------------
| - Index 0 (Banner Marun) : Referensi Styling (style 1.jpg, style 2.jpg, style 3.jpg)
| - Index 1 (Kartu Putih 1): Ide Kado untuk Seseorang yang Spesial (ft1.jpg, ft2.jpg, ft3.jpg)
| - Index 2 (Kartu Putih 2): Tips Mengukur Lingkar Jari dari Rumah (Ring.jpg)
| - Index 3 (Kartu Putih 3): Cara Perawatan Perhiasan (perawatan.jpg)
*/
$editorialPosts = collect([
[
'id' => 0,
'label' => 'Referensi Styling',
'title' => 'Referensi Styling Perhiasan untuk Tampilan Elegan',
'excerpt' => 'Padukan kalung mutiara, rantai emas, dan tumpukan gelang minimalis bersama kemeja putih atau busana netral untuk gaya kasual, ngantor, hingga acara spesial.',
'content' => "Memadukan perhiasan dengan busana harian tidak perlu rumit. Berikut 3 inspirasi styling dari koleksi PEARLYS:\n\n1. Kasual Chic (Style 1): Padukan kemeja putih oversized dan celana denim dengan kalung mutiara pendek (choker) serta tumpukan gelang emas tipis di pergelangan tangan.\n\n2. Elegan Klasik (Style 2): Tumpuk 2 hingga 3 kalung mutiara dan rantai emas tipis bersama blus krem, cincin mutiara statement, serta gelang mutiara yang dipadukan dengan jam tangan emas.\n\n3. Effortless Modern (Style 3): Kenakan kalung rantai emas bertekstur dan anting hoop minimalis bersama kemeja putih serta celana kain warna krem untuk kesan hangat dan berkelas saat santai maupun bertemu klien.",
'date' => '24 Nov 2026',
'read_time' => '4 menit baca',
'image' => $stylingImages[0],
'gallery' => $stylingImages,
],
[
'id' => 1,
'label' => 'IDE KADO',
'title' => 'Ide Kado untuk Seseorang yang Spesial',
'excerpt' => 'Rekomendasi set perhiasan mutiara & emas 18K lengkap dengan kemasan cantik untuk hadiah ulang tahun, wisuda, atau anniversary.',
'content' => "Memberikan perhiasan adalah cara manis untuk mengabadikan momen berharga bersama orang tersayang.\n\nUntuk sahabat, ibu, atau pasangan yang menyukai gaya elegan, pilih set kalung mutiara, gelang, atau cincin berlapis emas 18K yang mudah dipadukan setiap hari. Setiap pesanan di PEARLYS juga dikemas rapi dengan kotak beludru cantik sehingga siap langsung diberikan sebagai kado spesial.",
'date' => '20 Nov 2026',
'read_time' => '3 menit baca',
'image' => $kadoImages[0],
'gallery' => $kadoImages,
],
[
'id' => 2,
'label' => 'PANDUAN UKURAN',
'title' => 'Tips Mengukur Lingkar Jari dari Rumah',
'excerpt' => 'Gunakan pita ukur kertas untuk memastikan lingkar jari yang akurat sebelum memilih cincin favoritmu.',
'content' => "Mengukur ukuran cincin sendiri di rumah sangat mudah dan akurat.\n\n1. Potong selembar kertas tipis selebar 1 cm.\n2. Lingkarkan kertas di pangkal jari yang diinginkan, pastikan tidak terlalu ketat agar nyaman melewati buku jari.\n3. Tandai titik pertemuan kertas dengan pulpen, lalu ukur panjangnya menggunakan penggaris dalam satuan milimeter (mm).\n4. Cocokkan hasil ukuran milimeter dengan panduan ukuran cincin sebelum checkout.",
'date' => '18 Nov 2026',
'read_time' => '3 menit baca',
'image' => $ringImage,
'gallery' => [$ringImage],
],
[
'id' => 3,
'label' => 'PERAWATAN',
'title' => 'Cara Perawatan Perhiasan',
'excerpt' => 'Panduan praktis membersihkan dan menyimpan koleksi perhiasan agar kilau mutiara dan lapisan emas 18K tetap awet.',
'content' => "Agar kilau perhiasan mutiara dan lapisan emas 18K tetap indah dalam jangka panjang, terapkan kebiasaan sederhana berikut:\n\n• Pakai parfum, hairspray, dan lotion terlebih dahulu sebelum mengenakan perhiasan.\n• Lepas perhiasan sebelum mandi, berenang, atau berolahraga agar tidak terkena bahan kimia dan keringat berlebih.\n• Setelah dipakai, seka lembut permukaan perhiasan memakai kain microfiber kering yang bersih.\n• Simpan di kotak beludru atau pouch terpisah agar tidak saling tergores.",
'date' => '15 Nov 2026',
'read_time' => '4 menit baca',
'image' => $perawatanImage,
'gallery' => [$perawatanImage],
],
]);

/*
|--------------------------------------------------------------------------
| 3. TAMBAHAN ARTIKEL REAL DARI ADMIN (JIKA ADMIN MEMPOSTING BLOG BERGAMBAR)
|--------------------------------------------------------------------------
| Menyaring artikel database agar artikel dummy lama tanpa gambar disembunyikan,
| sedangkan artikel baru yang benar-benar di-upload Admin otomatis tampil.
*/
$adminUploadedBlogs = collect($blogs ?? [])
->filter(fn ($b) => !empty($b->image))
->values()
->map(function ($b, $i) use ($editorialPosts) {
$wordCount = str_word_count(strip_tags($b->content ?? ''));
$readMinutes = max(3, (int) ceil($wordCount / 200));
$imgUrl = asset('storage/' . $b->image);

return [
'id' => $editorialPosts->count() + $i,
'label' => 'ARTIKEL PEARLYS',
'title' => $b->title,
'excerpt' => $b->excerpt,
'content' => $b->content,
'date' => $b->created_at ? $b->created_at->format('d M Y') : now()->format('d M Y'),
'read_time' => $readMinutes . ' menit baca',
'image' => $imgUrl,
'gallery' => [$imgUrl],
];
});

// Gabungkan 4 artikel utama PEARLYS + artikel baru unggahan Admin (jika ada)
$blogList = $editorialPosts->concat($adminUploadedBlogs)->values();

// Pisahkan artikel pertama sebagai Banner Utama (Featured) dan sisanya sebagai Grid 3 Kolom
$featuredPost = $blogList->first();
$otherPosts = $blogList->slice(1)->values();
@endphp

<!--
    WADAH UTAMA HALAMAN BLOG
    x-data (Alpine.js) mengelola pop-up baca artikel lengkap (activePost) & indeks slide modal (modalSlide)
    max-w-7xl mx-auto : Lebar sama persis dengan Navbar atas
-->
<div x-data="{
        activePost: null,
        modalSlide: 0,
        posts: @js($blogList->values()),
        openPost(id) {
            this.activePost = this.posts[id];
            this.modalSlide = 0;
        }
    }"
    class="max-w-7xl mx-auto px-4 md:px-6 pt-6 pb-16 space-y-8">

    {{-- =====================================================================
         1. HEADER HALAMAN MINIMALIS ("Blog PEARLYS")
         border-b border-[#E8DED4] : Garis pemisah tipis di bawah judul
    ===================================================================== --}}
    <section class="pb-5 border-b border-[#E8DED4]">
        <p class="text-[11px] font-bold tracking-[0.08em] text-[#7A1320] uppercase">
            JURNAL GAYA &amp; PERAWATAN
        </p>
        <h1 class="text-3xl sm:text-[34px] font-extrabold text-[#231012] mt-1 tracking-tight leading-tight">
            Blog PEARLYS
        </h1>
    </section>


    {{-- =====================================================================
         2. KARTU ARTIKEL UTAMA (FEATURED BANNER — SLIDER 3 FOTO SATU PER SATU)
         Foto style 1.jpg, style 2.jpg, style 3.jpg tampil satu per satu dan
         bisa digeser dengan tombol panah kiri/kanan, titik indikator, atau
         usap layar (swipe) di HP.
    ===================================================================== --}}
    @if($featuredPost)
    <article @click="openPost({{ $featuredPost['id'] }})"
        class="group rounded-[24px] overflow-hidden shadow-[0_12px_30px_rgba(58,5,12,0.14)] grid grid-cols-1 md:grid-cols-12 bg-[#550812] text-white cursor-pointer">

        <!-- SISI KIRI (5 KOLOM): Slider Foto Referensi Styling (1 foto per tampilan, bisa digeser) -->
        <div
            x-data="{
                slides: @js($featuredPost['gallery']),
                current: 0,
                touchStartX: 0,
                paused: false,
                next() { this.current = (this.current + 1) % this.slides.length; },
                prev() { this.current = (this.current - 1 + this.slides.length) % this.slides.length; },
                init() {
                    setInterval(() => { if (!this.paused) this.next(); }, 4500);
                }
            }"
            @mouseenter="paused = true"
            @mouseleave="paused = false"
            @touchstart="touchStartX = $event.changedTouches[0].screenX"
            @touchend="
                let diff = $event.changedTouches[0].screenX - touchStartX;
                if (diff < -40) next();
                if (diff > 40) prev();
            "
            class="md:col-span-5 relative h-[320px] sm:h-[360px] md:h-[380px] overflow-hidden bg-[#3B0610] select-none">

            <!-- Track geser horizontal halus (1 foto penuh setiap geseran) -->
            <div class="flex h-full transition-transform duration-500 ease-out"
                :style="'transform: translateX(-' + (current * 100) + '%)'">
                <template x-for="(img, idx) in slides" :key="idx">
                    <div class="w-full h-full shrink-0">
                        <img :src="img"
                            :alt="'Referensi Styling PEARLYS ' + (idx + 1)"
                            class="w-full h-full object-cover object-top">
                    </div>
                </template>
            </div>

            <!-- Nomor slide di pojok kiri atas (contoh: 1 / 3) -->
            <span class="absolute top-3.5 left-3.5 bg-black/55 backdrop-blur-sm text-white text-[10px] font-bold px-3 py-1 rounded-full">
                <span x-text="current + 1"></span> / <span x-text="slides.length"></span>
            </span>

            <!-- Tombol Geser Kiri -->
            <button type="button"
                @click.stop="prev()"
                aria-label="Foto sebelumnya"
                class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white/85 hover:bg-white text-[#680B16] shadow-md flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-chevron-left text-xs"></i>
            </button>

            <!-- Tombol Geser Kanan -->
            <button type="button"
                @click.stop="next()"
                aria-label="Foto berikutnya"
                class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white/85 hover:bg-white text-[#680B16] shadow-md flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-chevron-right text-xs"></i>
            </button>

            <!-- Titik Indikator Slide di Bawah Foto -->
            <div class="absolute bottom-3.5 inset-x-0 flex items-center justify-center gap-2">
                <template x-for="(img, idx) in slides" :key="idx">
                    <button type="button"
                        @click.stop="current = idx"
                        :aria-label="'Pilih slide ' + (idx + 1)"
                        :class="current === idx ? 'w-6 bg-[#C8A14B]' : 'w-2 bg-white/70 hover:bg-white'"
                        class="h-2 rounded-full transition-all duration-300 cursor-pointer"></button>
                </template>
            </div>
        </div>

        <!-- SISI KANAN (7 KOLOM): Panel Marun Gelap berisi Badge Emas, Judul, & Ringkasan -->
        <div class="md:col-span-7 p-8 sm:p-10 md:p-12 flex flex-col justify-center bg-gradient-to-br from-[#5B0914] to-[#46060E]">
            <!-- Badge Emas ("Referensi Styling") -->
            <div>
                <span class="inline-block bg-[#C8A14B] text-[#2A1517] text-[10px] font-bold px-3.5 py-1 rounded-full">
                    {{ $featuredPost['label'] }}
                </span>
            </div>

            <!-- Judul Artikel Utama -->
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white mt-4 leading-[1.2] tracking-tight group-hover:text-[#F3D89A] transition">
                {{ $featuredPost['title'] }}
            </h2>

            <!-- Ringkasan Artikel -->
            <p class="text-xs sm:text-sm text-[#EBDAD0]/85 mt-3 max-w-lg leading-relaxed">
                {{ $featuredPost['excerpt'] }}
            </p>

            <!-- Tanggal Terbit & Estimasi Waktu Baca warna emas -->
            <div class="mt-5 text-[11px] font-semibold text-[#C8A14B]">
                {{ $featuredPost['date'] }} • {{ $featuredPost['read_time'] }}
            </div>
        </div>
    </article>
    @endif


    {{-- =====================================================================
         3. GRID 3 KOLOM ARTIKEL LAINNYA (KARTU PUTIH MELAYANG)
         1. Ide Kado untuk Seseorang yang Spesial (slider 1 per 1: ft1, ft2, ft3)
         2. Tips Mengukur Lingkar Jari dari Rumah (Ring.jpg)
         3. Cara Perawatan Perhiasan (pperawatan.jpg)
    ===================================================================== --}}
    @if($otherPosts->isNotEmpty())
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($otherPosts as $post)
        <!-- Klik kartu untuk membuka pop-up baca artikel lengkap -->
        <article @click="openPost({{ $post['id'] }})"
            class="group bg-white rounded-[20px] overflow-hidden border border-[#F0E7DF] shadow-[0_8px_24px_rgba(58,5,12,0.07)] hover:shadow-[0_12px_30px_rgba(58,5,12,0.12)] transition-all duration-300 flex flex-col cursor-pointer">

            <!-- Foto Atas Kartu: otomatis jadi slider geser 1 per 1 jika punya >1 foto (Ide Kado), atau 1 foto penuh -->
            @if(count($post['gallery']) > 1)
            <div
                x-data="{
                    slides: @js($post['gallery']),
                    current: 0,
                    touchStartX: 0,
                    next() { this.current = (this.current + 1) % this.slides.length; },
                    prev() { this.current = (this.current - 1 + this.slides.length) % this.slides.length; }
                }"
                @touchstart="touchStartX = $event.changedTouches[0].screenX"
                @touchend="
                    let diff = $event.changedTouches[0].screenX - touchStartX;
                    if (diff < -40) next();
                    if (diff > 40) prev();
                "
                class="relative aspect-[16/11] overflow-hidden bg-[#EFE2DA] select-none">

                <!-- Track geser horizontal 1 foto per slide -->
                <div class="flex h-full transition-transform duration-500 ease-out"
                    :style="'transform: translateX(-' + (current * 100) + '%)'">
                    <template x-for="(gImg, gIdx) in slides" :key="gIdx">
                        <div class="w-full h-full shrink-0">
                            <img :src="gImg"
                                :alt="@js($post['title']) + ' ' + (gIdx + 1)"
                                class="w-full h-full object-cover">
                        </div>
                    </template>
                </div>

                <!-- Tombol Geser Kiri & Kanan -->
                <button type="button"
                    @click.stop="prev()"
                    aria-label="Foto sebelumnya"
                    class="absolute left-2.5 top-1/2 -translate-y-1/2 w-7 h-7 rounded-full bg-white/85 hover:bg-white text-[#680B16] shadow flex items-center justify-center transition cursor-pointer">
                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                </button>
                <button type="button"
                    @click.stop="next()"
                    aria-label="Foto berikutnya"
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 w-7 h-7 rounded-full bg-white/85 hover:bg-white text-[#680B16] shadow flex items-center justify-center transition cursor-pointer">
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </button>

                <!-- Titik Indikator Slide -->
                <div class="absolute bottom-2.5 inset-x-0 flex items-center justify-center gap-1.5">
                    <template x-for="(gImg, gIdx) in slides" :key="gIdx">
                        <button type="button"
                            @click.stop="current = gIdx"
                            :class="current === gIdx ? 'w-5 bg-[#680B16]' : 'w-1.5 bg-white/80'"
                            class="h-1.5 rounded-full transition-all duration-300 cursor-pointer"></button>
                    </template>
                </div>
            </div>
            @else
            <div class="aspect-[16/11] overflow-hidden bg-[#EFE2DA]">
                <img src="{{ $post['image'] }}"
                    alt="{{ $post['title'] }}"
                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>
            @endif

            <!-- Isi Teks Kartu (Label Kategori, Judul, & Ringkasan) -->
            <div class="p-6 flex-1 flex flex-col">
                <!-- Label Kategori Kecil Marun -->
                <p class="text-[10px] font-bold tracking-[0.12em] text-[#7A1320] uppercase">
                    {{ $post['label'] }}
                </p>

                <!-- Judul Artikel -->
                <h3 class="text-base sm:text-lg font-extrabold text-[#231012] group-hover:text-[#680B16] mt-1.5 leading-snug transition">
                    {{ $post['title'] }}
                </h3>

                <!-- Ringkasan Singkat -->
                <p class="text-xs text-[#6E5C57] mt-2 leading-relaxed line-clamp-3">
                    {{ $post['excerpt'] }}
                </p>
            </div>
        </article>
        @endforeach
    </section>
    @endif


    {{-- =====================================================================
         4. MODAL / POP-UP BACA ARTIKEL LENGKAP (ALPINE.JS)
         Foto di bagian atas pop-up juga mendukung geser 1 per 1 untuk artikel
         yang memiliki lebih dari 1 foto (Referensi Styling & Ide Kado).
    ===================================================================== --}}
    <div x-show="activePost"
        x-cloak
        x-transition.opacity
        @keydown.escape.window="activePost = null"
        @click.self="activePost = null"
        class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">

        <!-- Kotak Konten Modal -->
        <div class="bg-white rounded-[24px] max-w-2xl w-full max-h-[85vh] overflow-y-auto shadow-2xl border border-[#EFE5DC]">

            <!-- Header Foto Modal (slider 1 per 1 jika >1 foto) + Tombol Tutup (X) -->
            <div class="relative h-64 sm:h-80 bg-[#3B0610] overflow-hidden select-none">
                <template x-if="activePost && activePost.gallery && activePost.gallery.length > 0">
                    <div class="flex h-full transition-transform duration-500 ease-out"
                        :style="'transform: translateX(-' + (modalSlide * 100) + '%)'">
                        <template x-for="(imgSrc, gIdx) in activePost.gallery" :key="gIdx">
                            <div class="w-full h-full shrink-0">
                                <img :src="imgSrc" :alt="activePost.title + ' ' + (gIdx + 1)" class="w-full h-full object-cover object-top">
                            </div>
                        </template>
                    </div>
                </template>

                <!-- Tombol Geser & Titik Indikator Modal (muncul jika artikel punya >1 foto) -->
                <template x-if="activePost && activePost.gallery && activePost.gallery.length > 1">
                    <div>
                        <button type="button"
                            @click="modalSlide = (modalSlide - 1 + activePost.gallery.length) % activePost.gallery.length"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-[#680B16] shadow-md flex items-center justify-center cursor-pointer transition">
                            <i class="fa-solid fa-chevron-left text-xs"></i>
                        </button>
                        <button type="button"
                            @click="modalSlide = (modalSlide + 1) % activePost.gallery.length"
                            class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-[#680B16] shadow-md flex items-center justify-center cursor-pointer transition">
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </button>
                        <div class="absolute bottom-3.5 inset-x-0 flex items-center justify-center gap-2">
                            <template x-for="(imgSrc, gIdx) in activePost.gallery" :key="gIdx">
                                <button type="button"
                                    @click="modalSlide = gIdx"
                                    :class="modalSlide === gIdx ? 'w-6 bg-[#C8A14B]' : 'w-2 bg-white/75'"
                                    class="h-2 rounded-full transition-all duration-300 cursor-pointer"></button>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- Tombol Tutup Modal (X) -->
                <button type="button"
                    @click="activePost = null"
                    aria-label="Tutup Artikel"
                    class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#680B16] shadow-md flex items-center justify-center cursor-pointer transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Isi Artikel Lengkap -->
            <div class="p-6 sm:p-8">
                <div class="flex items-center gap-3 text-[11px] font-semibold text-[#7A1320]">
                    <span x-text="activePost?.label" class="uppercase tracking-wider"></span>
                    <span class="text-[#C8B9B2]">•</span>
                    <span x-text="activePost?.date" class="text-[#8E7D78] font-normal"></span>
                </div>

                <h2 x-text="activePost?.title"
                    class="text-xl sm:text-2xl font-extrabold text-[#231012] mt-2 leading-tight"></h2>

                <p x-text="activePost?.excerpt"
                    class="text-xs sm:text-sm font-medium text-[#680B16] mt-3 leading-relaxed"></p>

                <!-- whitespace-pre-line mempertahankan baris paragraf asli -->
                <div x-text="activePost?.content"
                    class="mt-4 pt-4 border-t border-[#EFE5DC] text-xs sm:text-sm text-[#4A3B38] leading-relaxed whitespace-pre-line"></div>

                <div class="mt-6 pt-4 border-t border-[#EFE5DC] flex justify-end">
                    <button type="button"
                        @click="activePost = null"
                        class="bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-semibold px-6 py-2 rounded-full transition cursor-pointer">
                        Tutup Artikel
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection