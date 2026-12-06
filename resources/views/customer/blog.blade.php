@extends('layouts.customer')

@section('title', 'Blog PEARLYS — Jurnal Gaya & Perawatan')

@section('content')

@php
    $cms = \App\Models\MarketplaceSetting::getAllMap();
    $blogLabel = !empty($cms['blog_label']) ? $cms['blog_label'] : 'JURNAL GAYA & PERAWATAN';
    $blogTitle = !empty($cms['blog_title']) ? $cms['blog_title'] : 'Blog PEARLYS';

    // 100% ARTIKEL DARI SUPER ADMIN (DATABASE blogs) — TANPA DATA DUMMY!
    $blogList = collect($blogs ?? [])
        ->values()
        ->map(function ($b, $i) {
            $wordCount   = str_word_count(strip_tags($b->content ?? ''));
            $readMinutes = max(1, (int) ceil($wordCount / 200));
            $imgUrl      = !empty($b->image) ? asset('storage/' . $b->image) : null;

            return [
                'id'        => $i,
                'label'     => $b->category ?: 'ARTIKEL PEARLYS',
                'title'     => $b->title,
                'excerpt'   => $b->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($b->content ?? ''), 150),
                'content'   => $b->content,
                'author'    => $b->author->name ?? 'Super Admin',
                'date'      => $b->created_at ? $b->created_at->format('d M Y') : now()->format('d M Y'),
                'read_time' => $readMinutes . ' menit baca',
                'image'     => $imgUrl,
            ];
        });

    $featuredPost = $blogList->first();
    $otherPosts   = $blogList->slice(1)->values();
@endphp

<div x-data="{
        activePost: null,
        posts: @js($blogList->values()),
        openPost(id) {
            this.activePost = this.posts[id] || null;
        }
    }"
    class="max-w-7xl mx-auto px-4 md:px-6 pt-6 pb-16 space-y-8">

    {{-- 1. HEADER HALAMAN BLOG --}}
    <section class="pb-5 border-b border-[#E8DED4]">
        <p class="text-[11px] font-bold tracking-[0.08em] text-[#7A1320] uppercase">
            {{ $blogLabel }}
        </p>
        <h1 class="text-3xl sm:text-[34px] font-extrabold text-[#231012] mt-1 tracking-tight leading-tight">
            {{ $blogTitle }}
        </h1>
    </section>

    @if($blogList->isEmpty())
        {{-- Tampilan jujur jika belum ada artikel yang dipublikasikan Super Admin --}}
        <section class="bg-white rounded-[24px] border border-[#EFE5DC] p-12 text-center shadow-sm">
            <div class="w-16 h-16 mx-auto rounded-full bg-[#F4E9E3] text-[#680B16] flex items-center justify-center text-2xl mb-4">
                <i class="fa-regular fa-newspaper"></i>
            </div>
            <h2 class="text-lg font-extrabold text-[#231012]">Belum Ada Artikel Blog</h2>
            <p class="text-xs sm:text-sm text-[#7A6A65] mt-1.5 max-w-md mx-auto leading-relaxed">
                Artikel panduan, inspirasi styling, dan tips perawatan perhiasan akan tampil otomatis di sini setelah dipublikasikan oleh Super Admin.
            </p>
        </section>
    @else

        {{-- 2. ARTIKEL UTAMA (FEATURED BANNER — ARTIKEL TERBARU DARI SUPER ADMIN) --}}
        @if($featuredPost)
        <article @click="openPost({{ $featuredPost['id'] }})"
            class="group rounded-[24px] overflow-hidden shadow-[0_12px_30px_rgba(58,5,12,0.14)] grid grid-cols-1 md:grid-cols-12 bg-[#550812] text-white cursor-pointer">

            <div class="md:col-span-5 relative h-[280px] sm:h-[340px] md:h-[360px] overflow-hidden bg-[#3B0610] flex items-center justify-center">
                @if($featuredPost['image'])
                    <img src="{{ $featuredPost['image'] }}"
                        alt="{{ $featuredPost['title'] }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                @else
                    <i class="fa-solid fa-newspaper text-6xl text-[#C8A14B]/45"></i>
                @endif
            </div>

            <div class="md:col-span-7 p-8 sm:p-10 md:p-12 flex flex-col justify-center bg-gradient-to-br from-[#5B0914] to-[#46060E]">
                <div>
                    <span class="inline-block bg-[#C8A14B] text-[#2A1517] text-[10px] font-bold px-3.5 py-1 rounded-full uppercase">
                        {{ $featuredPost['label'] }}
                    </span>
                </div>

                <h2 class="text-2xl sm:text-3xl font-extrabold text-white mt-4 leading-[1.2] tracking-tight group-hover:text-[#F3D89A] transition">
                    {{ $featuredPost['title'] }}
                </h2>

                <p class="text-xs sm:text-sm text-[#EBDAD0]/85 mt-3 max-w-lg leading-relaxed line-clamp-3">
                    {{ $featuredPost['excerpt'] }}
                </p>

                <div class="mt-5 text-[11px] font-semibold text-[#C8A14B]">
                    {{ $featuredPost['date'] }} • {{ $featuredPost['read_time'] }} • {{ $featuredPost['author'] }}
                </div>
            </div>
        </article>
        @endif

        {{-- 3. GRID 3 KOLOM ARTIKEL LAINNYA (100% DARI SUPER ADMIN) --}}
        @if($otherPosts->isNotEmpty())
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($otherPosts as $post)
            <article @click="openPost({{ $post['id'] }})"
                class="group bg-white rounded-[20px] overflow-hidden border border-[#F0E7DF] shadow-[0_8px_24px_rgba(58,5,12,0.07)] hover:shadow-[0_12px_30px_rgba(58,5,12,0.12)] transition-all duration-300 flex flex-col cursor-pointer">

                <div class="aspect-[16/11] overflow-hidden bg-gradient-to-br from-[#520914] to-[#741220] flex items-center justify-center">
                    @if($post['image'])
                        <img src="{{ $post['image'] }}"
                            alt="{{ $post['title'] }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                        <i class="fa-solid fa-newspaper text-4xl text-[#C9A24B]/60"></i>
                    @endif
                </div>

                <div class="p-6 flex-1 flex flex-col">
                    <p class="text-[10px] font-bold tracking-[0.12em] text-[#7A1320] uppercase">
                        {{ $post['label'] }}
                    </p>

                    <h3 class="text-base sm:text-lg font-extrabold text-[#231012] group-hover:text-[#680B16] mt-1.5 leading-snug transition">
                        {{ $post['title'] }}
                    </h3>

                    <p class="text-xs text-[#6E5C57] mt-2 leading-relaxed line-clamp-3">
                        {{ $post['excerpt'] }}
                    </p>

                    <div class="mt-auto pt-4 text-[11px] text-[#8E7D78]">
                        {{ $post['date'] }} • {{ $post['read_time'] }}
                    </div>
                </div>
            </article>
            @endforeach
        </section>
        @endif

    @endif

    {{-- 4. MODAL / POP-UP BACA ARTIKEL LENGKAP --}}
    <div x-show="activePost"
        x-cloak
        x-transition.opacity
        @keydown.escape.window="activePost = null"
        @click.self="activePost = null"
        class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">

        <div class="bg-white rounded-[24px] max-w-2xl w-full max-h-[85vh] overflow-y-auto shadow-2xl border border-[#EFE5DC]">
            <div class="relative h-60 sm:h-72 bg-[#3B0610] overflow-hidden flex items-center justify-center">
                <template x-if="activePost && activePost.image">
                    <img :src="activePost.image" :alt="activePost.title" class="w-full h-full object-cover">
                </template>
                <template x-if="activePost && !activePost.image">
                    <i class="fa-solid fa-newspaper text-6xl text-[#C8A14B]/45"></i>
                </template>

                <button type="button"
                    @click="activePost = null"
                    aria-label="Tutup Artikel"
                    class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#680B16] shadow-md flex items-center justify-center cursor-pointer transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-6 sm:p-8">
                <div class="flex items-center gap-3 text-[11px] font-semibold text-[#7A1320]">
                    <span x-text="activePost?.label" class="uppercase tracking-wider"></span>
                    <span class="text-[#C8B9B2]">•</span>
                    <span x-text="activePost?.date" class="text-[#8E7D78] font-normal"></span>
                    <span class="text-[#C8B9B2]">•</span>
                    <span x-text="activePost?.author" class="text-[#8E7D78] font-normal"></span>
                </div>

                <h2 x-text="activePost?.title"
                    class="text-xl sm:text-2xl font-extrabold text-[#231012] mt-2 leading-tight"></h2>

                <p x-text="activePost?.excerpt"
                    class="text-xs sm:text-sm font-medium text-[#680B16] mt-3 leading-relaxed"></p>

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
