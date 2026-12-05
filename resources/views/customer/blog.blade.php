{{-- Menggunakan kerangka Navbar & Footer dari resources/views/layouts/customer.blade.php --}}
@extends('layouts.customer')

{{-- Judul yang muncul di tab browser --}}
@section('title', 'Blog PEARLYS — Jurnal Gaya & Perawatan')

@section('content')

@php
/*
|--------------------------------------------------------------------------
| 1. FOTO & LABEL KATEGORI CADANGAN (FALLBACK)
|--------------------------------------------------------------------------
| Dipakai jika artikel di database belum memiliki gambar atau kategori.
*/
$blogFallbacks = [
'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=900&q=80',
'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80',
'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=800&q=80',
'https://images.unsplash.com/photo-1630019852942-f89202989a59?auto=format&fit=crop&w=800&q=80',
];

$defaultLabels = ['Panduan Gaya', 'PERAWATAN', 'PANDUAN UKURAN', 'INSPIRASI'];

/*
|--------------------------------------------------------------------------
| 2. MENYIAPKAN DAFTAR ARTIKEL BLOG
|--------------------------------------------------------------------------
| Mengambil artikel asli ($blogs) dari database teman backend-mu.
| Jika database blog masih kosong, otomatis menampilkan 4 artikel contoh
| persis seperti desain Figma agar tampilan tetap rapi.
*/
$rawBlogs = collect($blogs ?? [])->values();

if ($rawBlogs->isNotEmpty()) {
$blogList = $rawBlogs->map(function ($b, $idx) use ($blogFallbacks, $defaultLabels) {
// Hitung estimasi waktu baca (~200 kata per menit, minimal 3 menit)
$wordCount = str_word_count(strip_tags($b->content ?? ''));
$readMinutes = max(3, (int) ceil($wordCount / 200));

return [
'id' => $idx,
'label' => $defaultLabels[$idx % count($defaultLabels)],
'title' => $b->title,
'excerpt' => $b->excerpt,
'content' => $b->content,
'date' => $b->created_at ? $b->created_at->format('d M Y') : '24 Nov 2026',
'read_time' => $readMinutes . ' menit baca',
'image' => $b->image ? asset('storage/' . $b->image) : $blogFallbacks[$idx % count($blogFallbacks)],
];
});
} else {
// Data fallback persis seperti teks di desain Figma (hanya tampil jika tabel blog kosong)
$blogList = collect([
[
'id' => 0,
'label' => 'Panduan Gaya',
'title' => 'Cara Layering Kalung Mutiara agar Tetap Elegan',
'excerpt' => 'Padukan panjang 38 cm dan 45 cm dengan liontin minimalis untuk tampilan leher jenjang di acara santai maupun formal.',
'content' => "Teknik layering kalung mutiara memberi kesan anggun sekaligus modern tanpa terlihat berlebihan.\n\nMulailah dengan kalung choker berukuran 38 cm sebagai lapisan pertama, lalu tambahkan kalung rantai tipis 45 cm berliontin kecil agar membentuk efek bertingkat yang manis di tulang selangka.",
'date' => '24 Nov 2026',
'read_time' => '4 menit baca',
'image' => $blogFallbacks[0],
],
[
'id' => 1,
'label' => 'PERAWATAN',
'title' => 'Cara Merawat Kilau Mutiara Air Tawar',
'excerpt' => 'Simpan di kotak beludru terpisah dan hindari paparan parfum langsung.',
'content' => "Mutiara air tawar bersifat organik sehingga perlu perawatan lembut.\n\nSelalu pakai parfum dan lotion terlebih dahulu sebelum mengenakan perhiasan, lalu seka perlahan menggunakan kain lembut setelah selesai dipakai dan simpan di kotak beludru terpisah.",
'date' => '20 Nov 2026',
'read_time' => '3 menit baca',
'image' => $blogFallbacks[1],
],
[
'id' => 2,
'label' => 'PANDUAN UKURAN',
'title' => 'Tips Mengukur Cincin dari Rumah',
'excerpt' => 'Gunakan pita ukur kertas untuk memastikan lingkar jari yang akurat.',
'content' => "Mengukur ukuran cincin sendiri di rumah sangat mudah.\n\nLingkarkan potongan kertas tipis di pangkal jari, tandai titik pertemuannya dengan pulpen, lalu ukur panjangnya menggunakan penggaris dalam satuan milimeter untuk dicocokkan dengan tabel ukuran cincin.",
'date' => '18 Nov 2026',
'read_time' => '3 menit baca',
'image' => $blogFallbacks[2],
],
[
'id' => 3,
'label' => 'INSPIRASI',
'title' => 'Memilih Anting Sesuai Bentuk Wajah',
'excerpt' => 'Model hoop dan drop pearl membantu menyeimbangkan proporsi wajah.',
'content' => "Bentuk anting yang tepat dapat mempertegas karakter wajahmu.\n\nUntuk wajah bulat, pilih anting drop pearl yang memberi efek jenjang. Untuk wajah persegi atau hati, anting hoop berlapis emas membantu melembutkan garis rahang.",
'date' => '15 Nov 2026',
'read_time' => '4 menit baca',
'image' => $blogFallbacks[3],
],
]);
}

// Pisahkan artikel pertama sebagai "Featured" (banner marun besar) dan sisanya sebagai grid 3 kolom
$featuredPost = $blogList->first();
$otherPosts = $blogList->slice(1)->values();
@endphp

<!--
    WADAH UTAMA HALAMAN BLOG
    x-data (Alpine.js) mengelola pop-up baca artikel lengkap (activePost)
    max-w-7xl mx-auto : Lebar sama persis dengan Navbar
-->
<div x-data="{ activePost: null, posts: @js($blogList->values()) }"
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
         2. KARTU ARTIKEL UTAMA (FEATURED BANNER — KIRI FOTO, KANAN MARUN GELAP)
         Klik di mana saja pada kartu ini untuk membaca isi lengkap artikel
    ===================================================================== --}}
    @if($featuredPost)
    <article @click="activePost = posts[{{ $featuredPost['id'] }}]"
        class="group rounded-[24px] overflow-hidden shadow-[0_12px_30px_rgba(58,5,12,0.14)] grid grid-cols-1 md:grid-cols-12 bg-[#550812] text-white cursor-pointer">

        <!-- SISI KIRI (5 KOLOM): Foto Artikel Utama -->
        <div class="md:col-span-5 relative min-h-[240px] md:min-h-[290px] overflow-hidden bg-[#3B0610]">
            <img src="{{ $featuredPost['image'] }}"
                alt="{{ $featuredPost['title'] }}"
                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        </div>

        <!-- SISI KANAN (7 KOLOM): Panel Marun Gelap berisi Badge Emas, Judul, & Ringkasan -->
        <div class="md:col-span-7 p-8 sm:p-10 md:p-12 flex flex-col justify-center bg-gradient-to-br from-[#5B0914] to-[#46060E]">
            <!-- Badge Emas ("Panduan Gaya") -->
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
         grid-cols-1 md:grid-cols-3 : 1 kolom di HP, 3 kolom sejajar di laptop
    ===================================================================== --}}
    @if($otherPosts->isNotEmpty())
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($otherPosts as $post)
        <!-- Klik kartu untuk membuka pop-up artikel lengkap -->
        <article @click="activePost = posts[{{ $post['id'] }}]"
            class="group bg-white rounded-[20px] overflow-hidden border border-[#F0E7DF] shadow-[0_8px_24px_rgba(58,5,12,0.07)] hover:shadow-[0_12px_30px_rgba(58,5,12,0.12)] transition-all duration-300 flex flex-col cursor-pointer">

            <!-- Foto Atas Kartu (rasio 16:11 agar proporsional seperti desain) -->
            <div class="aspect-[16/11] overflow-hidden bg-[#EFE2DA]">
                <img src="{{ $post['image'] }}"
                    alt="{{ $post['title'] }}"
                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>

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
         Muncul otomatis saat artikel utama atau salah satu kartu di atas diklik
    ===================================================================== --}}
    <div x-show="activePost"
        x-cloak
        x-transition.opacity
        @keydown.escape.window="activePost = null"
        class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">

        <!-- Kotak Konten Modal (klik area gelap di luar kotak akan menutup pop-up) -->
        <div @click.away="activePost = null"
            class="bg-white rounded-[24px] max-w-2xl w-full max-h-[85vh] overflow-y-auto shadow-2xl border border-[#EFE5DC]">

            <!-- Header Foto Modal + Tombol Tutup (X) -->
            <div class="relative h-56 sm:h-64 bg-[#F4E9E3]">
                <img :src="activePost?.image" :alt="activePost?.title" class="w-full h-full object-cover">
                <button type="button"
                    @click="activePost = null"
                    aria-label="Tutup Artikel"
                    class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#680B16] shadow-md flex items-center justify-center cursor-pointer">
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