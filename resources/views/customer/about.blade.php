@extends('layouts.customer')

@section('title', 'Tentang Kami — PEARLYS')

@section('content')

@php
    // Ambil seluruh konten Tentang Kami 100% dari database (inputan Super Admin)
    $cms = \App\Models\MarketplaceSetting::getAllMap();

    $hasHeader = !empty($cms['about_label']) || !empty($cms['about_title']) || !empty($cms['about_subtitle']);
    $hasStory  = !empty($cms['about_image']) || !empty($cms['about_story_label']) || !empty($cms['about_story_title']) || !empty($cms['about_story_content']);

    $aboutStats = collect([1, 2, 3])
        ->map(fn($i) => [
            'value' => trim((string) ($cms["about_stat{$i}_value"] ?? '')),
            'label' => trim((string) ($cms["about_stat{$i}_label"] ?? '')),
        ])
        ->filter(fn($s) => $s['value'] !== '' || $s['label'] !== '')
        ->values();

    $cardIcons = [
        ['icon' => 'fa-regular fa-gem', 'bg' => 'bg-[#F6E6E8]', 'text' => 'text-[#680B16]'],
        ['icon' => 'fa-regular fa-circle-check', 'bg' => 'bg-[#F7F0DB]', 'text' => 'text-[#9A721C]'],
        ['icon' => 'fa-regular fa-message', 'bg' => 'bg-[#F6E6E8]', 'text' => 'text-[#680B16]'],
    ];

    $aboutCards = collect([1, 2, 3])
        ->map(fn($i) => [
            'title' => trim((string) ($cms["about_card{$i}_title"] ?? '')),
            'desc'  => trim((string) ($cms["about_card{$i}_desc"] ?? '')),
            'style' => $cardIcons[$i - 1],
        ])
        ->filter(fn($c) => $c['title'] !== '' || $c['desc'] !== '')
        ->values();

    $hasAnyAbout = $hasHeader || $hasStory || $aboutStats->isNotEmpty() || $aboutCards->isNotEmpty();
@endphp

<div class="max-w-7xl mx-auto px-4 md:px-6 pt-8 pb-16 space-y-9">

    @if(!$hasAnyAbout)
        {{-- Tampilan jujur jika Super Admin belum mengisi halaman Tentang Kami --}}
        <section class="bg-white rounded-[24px] border border-[#EFE5DC] p-12 text-center shadow-sm">
            <div class="w-16 h-16 mx-auto rounded-full bg-[#F4E9E3] text-[#680B16] flex items-center justify-center text-2xl mb-4">
                <i class="fa-solid fa-circle-info"></i>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#231012]">Tentang PEARLYS</h1>
            <p class="text-xs sm:text-sm text-[#7A6A65] mt-2 max-w-md mx-auto leading-relaxed">
                Informasi halaman Tentang Kami belum diisi oleh Super Admin.
            </p>
            <div class="mt-6">
                <a href="{{ route('products.index') }}"
                    class="inline-flex items-center gap-2 bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-semibold px-6 py-2.5 rounded-full shadow-md transition">
                    <span>Lihat Koleksi</span>
                    <i class="fa-solid fa-arrow-right text-[11px]"></i>
                </a>
            </div>
        </section>
    @else

        {{-- =====================================================================
             1. HEADER EDITORIAL TENTANG KAMI (100% DARI SUPER ADMIN)
        ===================================================================== --}}
        @if($hasHeader)
        <section class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 pb-8 border-b border-[#E5D9CE]">
            <div class="max-w-xl">
                @if(!empty($cms['about_label']))
                <p class="text-[11px] font-bold tracking-[0.06em] text-[#7A1320] uppercase">
                    {{ $cms['about_label'] }}
                </p>
                @endif

                @if(!empty($cms['about_title']))
                <h1 class="text-3xl sm:text-[42px] font-extrabold text-[#231012] leading-[1.15] tracking-tight mt-1.5 whitespace-pre-line">{{ $cms['about_title'] }}</h1>
                @endif

                @if(!empty($cms['about_subtitle']))
                <p class="text-xs sm:text-[13.5px] text-[#5C4E4A] mt-3.5 leading-relaxed max-w-lg whitespace-pre-line">{{ $cms['about_subtitle'] }}</p>
                @endif
            </div>

            <div class="shrink-0">
                <a href="{{ route('products.index') }}"
                    class="inline-flex items-center gap-2.5 bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-semibold px-6 py-2.5 rounded-full shadow-[0_6px_16px_rgba(104,11,22,0.28)] transition">
                    <span>Lihat Koleksi</span>
                    <i class="fa-solid fa-arrow-right text-[11px]"></i>
                </a>
            </div>
        </section>
        @endif

        {{-- =====================================================================
             2. KARTU BLUSH LEMBUT: KISAH & FILOSOFI + STATISTIK (100% SUPER ADMIN)
        ===================================================================== --}}
        @if($hasStory || $aboutStats->isNotEmpty())
        <section class="bg-[#F4EAE4] rounded-[24px] p-7 sm:p-11 lg:p-12 border border-[#EAE0D8] shadow-[0_14px_34px_rgba(58,5,12,0.09)]">
            <div class="grid grid-cols-1 {{ !empty($cms['about_image']) ? 'lg:grid-cols-12' : '' }} gap-8 lg:gap-12 items-center">

                @if(!empty($cms['about_image']))
                <div class="lg:col-span-5">
                    <div class="aspect-[4/3.1] rounded-[18px] overflow-hidden bg-[#E7D7CE] shadow-[0_12px_28px_rgba(58,5,12,0.16)]">
                        <img src="{{ asset('storage/' . $cms['about_image']) }}"
                            alt="{{ $cms['about_story_title'] ?? 'Tentang PEARLYS' }}"
                            class="w-full h-full object-cover">
                    </div>
                </div>
                @endif

                <div class="{{ !empty($cms['about_image']) ? 'lg:col-span-7' : '' }}">
                    @if(!empty($cms['about_story_label']))
                    <p class="text-[10px] font-bold tracking-[0.12em] text-[#7A1320] uppercase">
                        {{ $cms['about_story_label'] }}
                    </p>
                    @endif

                    @if(!empty($cms['about_story_title']))
                    <h2 class="text-2xl sm:text-[32px] font-extrabold text-[#470B12] leading-[1.2] mt-1.5 whitespace-pre-line">{{ $cms['about_story_title'] }}</h2>
                    @endif

                    @if(!empty($cms['about_story_content']))
                    <div class="text-xs sm:text-[13.5px] text-[#5C4E4A] mt-4 leading-relaxed whitespace-pre-line">{{ $cms['about_story_content'] }}</div>
                    @endif

                    @if($aboutStats->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-7">
                        @foreach($aboutStats as $st)
                        <div class="bg-white rounded-2xl px-5 py-4 border border-[#EFE5DE] shadow-[0_4px_14px_rgba(58,5,12,0.05)]">
                            <div class="text-xl sm:text-[22px] font-extrabold text-[#680B16] leading-tight">{{ $st['value'] }}</div>
                            @if($st['label'])
                            <div class="text-[11px] text-[#7A6A65] mt-1">{{ $st['label'] }}</div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

            </div>
        </section>
        @endif

        {{-- =====================================================================
             3. TIGA KARTU KEUNGGULAN PUTIH MELAYANG (100% DARI SUPER ADMIN)
        ===================================================================== --}}
        @if($aboutCards->isNotEmpty())
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($aboutCards as $card)
            <div class="bg-white rounded-[20px] p-7 border border-[#F0E7DF] shadow-[0_10px_28px_rgba(58,5,12,0.08)]">
                <div class="w-10 h-10 rounded-full {{ $card['style']['bg'] }} {{ $card['style']['text'] }} flex items-center justify-center text-sm mb-4">
                    <i class="{{ $card['style']['icon'] }}"></i>
                </div>
                @if($card['title'])
                <h3 class="font-bold text-[15px] text-[#231012]">{{ $card['title'] }}</h3>
                @endif
                @if($card['desc'])
                <p class="text-xs sm:text-[13px] text-[#5C4E4A] mt-2 leading-relaxed whitespace-pre-line">{{ $card['desc'] }}</p>
                @endif
            </div>
            @endforeach
        </section>
        @endif

    @endif

</div>
@endsection
