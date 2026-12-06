@extends('layouts.reseller')

@section('page_title', 'Kelola Produk Toko')
@section('page_subtitle', 'Kelola produk, kategori produk toko Anda, switcher aktif/nonaktif, restok & batas stok menipis, serta 3 produk terlaris')

@section('header_actions')
<button type="button"
    @click="$dispatch('open-cat-modal')"
    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white hover:bg-[#FAF6F1] border border-[#680B16] text-[#680B16] text-xs font-bold shadow-sm transition cursor-pointer">
    <i class="fa-solid fa-tags text-[11px]"></i>
    <span>Kategori Produk ({{ $productCategories->count() }})</span>
</button>
<button type="button"
    @click="$dispatch('open-prod-create')"
    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold shadow-[0_8px_18px_rgba(104,11,22,0.28)] transition cursor-pointer">
    <i class="fa-solid fa-plus text-[11px]"></i>
    <span>Tambah Produk</span>
</button>
@endsection

@section('content')

@php
    $productConfig = [
        'firstGeneralCategoryId' => $generalCategories->first()->id ?? '',
        'firstCategoryId'        => $productCategories->first()->id ?? '',
        'storeUrl'               => route('reseller.products.store'),
    ];

    $productsJson = $products->map(fn ($p) => [
        'id'                  => $p->id,
        'name'                => $p->name,
        'sku'                 => $p->sku ?? ('PRL-' . str_pad($p->id, 3, '0', STR_PAD_LEFT)),
        'category_id'         => $p->category_id ?? '',
        'product_category_id' => $p->product_category_id ?? '',
        'category_name'       => $p->display_category_name,
        'price'               => $p->price,
        'compare_price'       => $p->compare_price ?? '',
        'price_formatted'     => 'Rp ' . number_format($p->price, 0, ',', '.'),
        'stock'               => $p->stock,
        'low_stock_threshold' => $p->low_stock_threshold ?? 5,
        'sold_count'          => $p->sold_count ?? 0,
        'weight_gram'         => $p->weight_gram,
        'material'            => $p->material ?? '',
        'packaging'           => $p->packaging ?? '',
        'certificate_code'    => $p->certificate_code ?? '',
        'size_spec'           => $p->size_spec ?? '',
        'description'         => $p->description ?? '',
        'is_active'           => (bool) $p->is_active,
        'image_url'           => $p->image ? asset('storage/' . $p->image) : null,
        'image_name'          => $p->image ? basename($p->image) : 'Belum ada foto',
        'update_url'          => route('reseller.products.update', $p->id),
        'toggle_url'          => route('reseller.products.toggle', $p->id),
        'stock_url'           => route('reseller.products.stock', $p->id),
        'delete_url'          => route('reseller.products.delete', $p->id),
    ])->keyBy('id');
@endphp

<script id="product-manager-config" type="application/json">@json($productConfig)</script>
<script id="product-list-json" type="application/json">@json($productsJson)</script>

<div x-data="productManager()"
     @open-prod-create.window="openCreate()"
     @open-cat-modal.window="catModalOpen = true"
     @keydown.escape.window="closeAllModals()"
     class="space-y-6">

    {{-- =====================================================================
         1. EMPAT KARTU KPI INTERAKTIF (Total, Aktif, Stok Menipis, Stok Habis)
    ===================================================================== --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <!-- Kartu 1: Total Produk -->
        <a href="{{ route('reseller.products', ['card' => 'all', 'status' => 'all', 'q' => $q]) }}"
           class="bg-white rounded-[20px] border p-5 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover block transition {{ ($card === 'all' && $status === 'all') ? 'border-[#680B16] ring-2 ring-[#680B16]/10' : 'border-[#EFE5DC]' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-[#7A6A65]">Total Produk</span>
                <span class="w-8 h-8 rounded-xl bg-[#FAF6F1] text-[#680B16] flex items-center justify-center text-xs"><i class="fa-solid fa-box-open"></i></span>
            </div>
            <div class="text-3xl font-extrabold text-[#231012] mt-2 tracking-tight">{{ $counts['total'] }}</div>
            <div class="text-[11px] text-[#8E7D78] mt-1">{{ $productCategories->count() }} kategori produk</div>
        </a>

        <!-- Kartu 2: Aktif Dijual -->
        <a href="{{ route('reseller.products', ['card' => 'all', 'status' => 'active', 'q' => $q]) }}"
           class="bg-white rounded-[20px] border p-5 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover block transition {{ ($card === 'all' && $status === 'active') ? 'border-[#216E4E] ring-2 ring-[#216E4E]/15' : 'border-[#EFE5DC]' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-[#7A6A65]">Aktif Dijual</span>
                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-[#216E4E] flex items-center justify-center text-xs"><i class="fa-solid fa-circle-check"></i></span>
            </div>
            <div class="text-3xl font-extrabold text-[#216E4E] mt-2 tracking-tight">{{ $counts['active'] }}</div>
            <div class="text-[11px] text-[#8E7D78] mt-1">Tampil di etalase customer</div>
        </a>

        <!-- Kartu 3: Stok Menipis (Dapat diatur batas notifikasi & restok cepat) -->
        <a href="{{ route('reseller.products', ['card' => 'low_stock', 'status' => 'all', 'q' => $q]) }}"
           class="bg-white rounded-[20px] border p-5 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover block transition {{ $card === 'low_stock' ? 'border-[#C98A1A] ring-2 ring-[#C98A1A]/20' : 'border-[#EFE5DC]' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-[#7A6A65]">Stok Menipis</span>
                <span class="w-8 h-8 rounded-xl bg-[#FDF5E2] text-[#B47A14] flex items-center justify-center text-xs"><i class="fa-solid fa-triangle-exclamation"></i></span>
            </div>
            <div class="text-3xl font-extrabold text-[#B47A14] mt-2 tracking-tight">{{ $counts['low_stock'] }}</div>
            <div class="text-[11px] text-[#8E7D78] mt-1">Stok ≤ batas peringatan produk</div>
        </a>

        <!-- Kartu 4: Stok Habis -->
        <a href="{{ route('reseller.products', ['card' => 'out_of_stock', 'status' => 'all', 'q' => $q]) }}"
           class="bg-white rounded-[20px] border p-5 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover block transition {{ $card === 'out_of_stock' ? 'border-[#B91C1C] ring-2 ring-[#B91C1C]/15' : 'border-[#EFE5DC]' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-[#7A6A65]">Stok Habis</span>
                <span class="w-8 h-8 rounded-xl bg-red-50 text-[#B91C1C] flex items-center justify-center text-xs"><i class="fa-solid fa-box"></i></span>
            </div>
            <div class="text-3xl font-extrabold text-[#B91C1C] mt-2 tracking-tight">{{ $counts['out_of_stock'] }}</div>
            <div class="text-[11px] text-[#8E7D78] mt-1">Perlu penambahan stok segera</div>
        </a>
    </section>

    {{-- =====================================================================
         2. TOP 3 PRODUK TERLARIS TOKO (100% DARI PRODUK YANG DIJUAL RESELLER)
    ===================================================================== --}}
    @if($top3Products->isNotEmpty())
    <section class="bg-white rounded-[22px] border border-[#EFE5DC] p-5 sm:p-6 shadow-[0_10px_28px_rgba(58,5,12,0.06)]">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-sm sm:text-base font-extrabold text-[#231012] flex items-center gap-2">
                    <i class="fa-solid fa-trophy text-[#C9A24B]"></i>
                    <span>3 Produk Terlaris Toko Anda</span>
                </h2>
                <p class="text-[11px] text-[#8E7D78] mt-0.5">Peringkat otomatis berdasarkan jumlah unit terjual dari produk toko Anda</p>
            </div>
            <a href="{{ route('reseller.products', ['card' => 'best_seller', 'status' => 'all']) }}"
               class="text-xs font-bold text-[#680B16] hover:underline">
                Urutkan Semua Terlaris →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($top3Products as $idx => $tp)
                @php
                    $rankColors = [
                        0 => 'bg-[#C9A24B] text-[#2B0A0F]',
                        1 => 'bg-[#680B16] text-white',
                        2 => 'bg-[#4A3B38] text-white',
                    ];
                @endphp
                <div class="rounded-2xl border border-[#EFE5DC] bg-[#FAF6F1]/70 p-4 flex items-center gap-3.5 hover:border-[#680B16]/40 transition">
                    <div class="relative w-14 h-14 rounded-xl bg-white border border-[#E8DDD5] overflow-hidden shrink-0 flex items-center justify-center">
                        @if($tp->image)
                            <img src="{{ asset('storage/' . $tp->image) }}" alt="{{ $tp->name }}" class="w-full h-full object-cover">
                        @else
                            <i class="fa-solid fa-gem text-[#C9A24B]/60 text-lg"></i>
                        @endif
                        <span class="absolute top-1 left-1 text-[9px] font-extrabold px-1.5 py-0.5 rounded-full shadow-sm {{ $rankColors[$idx] ?? 'bg-stone-700 text-white' }}">
                            #{{ $idx + 1 }}
                        </span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="font-extrabold text-xs text-[#231012] truncate">{{ $tp->name }}</div>
                        <div class="text-[10px] text-[#8E7D78] truncate mt-0.5">{{ $tp->display_category_name }}</div>
                        <div class="flex items-center justify-between gap-2 mt-1.5">
                            <span class="text-xs font-extrabold text-[#680B16]">Rp {{ number_format($tp->price, 0, ',', '.') }}</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 whitespace-nowrap">
                                {{ $tp->sold_count ?? 0 }} terjual
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- =====================================================================
         3. BAR FILTER STATUS PILL & PENCARIAN
    ===================================================================== --}}
    <section class="bg-white rounded-[20px] border border-[#EFE5DC] px-5 py-3.5 shadow-[0_10px_28px_rgba(58,5,12,0.06)] flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <a href="{{ route('reseller.products', ['card' => 'all', 'status' => 'all', 'q' => $q]) }}"
               class="px-4 py-2 rounded-full transition {{ ($card === 'all' && $status === 'all') ? 'bg-[#680B16] text-white font-bold shadow-sm' : 'bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#5C4A3E] font-semibold' }}">
                Semua ({{ $counts['total'] }})
            </a>
            <a href="{{ route('reseller.products', ['card' => 'all', 'status' => 'active', 'q' => $q]) }}"
               class="px-4 py-2 rounded-full transition {{ ($card === 'all' && $status === 'active') ? 'bg-[#680B16] text-white font-bold shadow-sm' : 'bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#5C4A3E] font-semibold' }}">
                Aktif ({{ $counts['active'] }})
            </a>
            <a href="{{ route('reseller.products', ['card' => 'all', 'status' => 'inactive', 'q' => $q]) }}"
               class="px-4 py-2 rounded-full transition {{ ($card === 'all' && $status === 'inactive') ? 'bg-[#680B16] text-white font-bold shadow-sm' : 'bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#5C4A3E] font-semibold' }}">
                Tidak Aktif
            </a>
            <a href="{{ route('reseller.products', ['card' => 'low_stock', 'status' => 'all', 'q' => $q]) }}"
               class="px-4 py-2 rounded-full transition {{ $card === 'low_stock' ? 'bg-[#B47A14] text-white font-bold shadow-sm' : 'bg-[#FDF5E2] hover:bg-[#F7E8C3] text-[#8A5D0E] font-semibold' }}">
                Stok Menipis ({{ $counts['low_stock'] }})
            </a>
            <a href="{{ route('reseller.products', ['card' => 'out_of_stock', 'status' => 'all', 'q' => $q]) }}"
               class="px-4 py-2 rounded-full transition {{ $card === 'out_of_stock' ? 'bg-[#B91C1C] text-white font-bold shadow-sm' : 'bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#5C4A3E] font-semibold' }}">
                Habis ({{ $counts['out_of_stock'] }})
            </a>
            <a href="{{ route('reseller.products', ['card' => 'best_seller', 'status' => 'all', 'q' => $q]) }}"
               class="px-4 py-2 rounded-full transition {{ $card === 'best_seller' ? 'bg-[#680B16] text-white font-bold shadow-sm' : 'bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#5C4A3E] font-semibold' }}">
                Terlaris
            </a>
        </div>

        <form method="GET" action="{{ route('reseller.products') }}" class="relative w-full sm:w-64">
            <input type="hidden" name="card" value="{{ $card }}">
            <input type="hidden" name="status" value="{{ $status }}">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-[#8E7D78] text-xs"></i>
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama produk atau SKU..."
                   class="w-full bg-[#FAF6F1] border border-[#E6DACF] focus:border-[#680B16] rounded-full pl-9 pr-4 py-2 text-xs text-[#231012] placeholder:text-[#9A8B86] focus:outline-none transition">
        </form>
    </section>

    {{-- =====================================================================
         4. TABEL DAFTAR PRODUK (DENGAN SWITCHER AKTIF/NONAKTIF & RESTOK/BATAS)
    ===================================================================== --}}
    <section class="bg-white rounded-[22px] border border-[#EFE5DC] shadow-[0_12px_32px_rgba(58,5,12,0.07)] overflow-hidden">
        @if($products->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse min-w-[820px]">
                <thead>
                    <tr class="bg-[#F5ECE7] text-[#5C4A3E] border-b border-[#EFE5DC]">
                        <th class="px-6 py-4 font-bold">Produk</th>
                        <th class="px-4 py-4 font-bold">Kategori Produk</th>
                        <th class="px-4 py-4 font-bold">Harga</th>
                        <th class="px-4 py-4 font-bold">Stok &amp; Batas Notif</th>
                        <th class="px-4 py-4 font-bold text-center">Aktifkan</th>
                        <th class="px-6 py-4 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0E6DE]">
                    @foreach($products as $p)
                    @php
                        $threshold = $p->low_stock_threshold ?? 5;
                        $isLow     = $p->stock > 0 && $p->stock <= $threshold;
                    @endphp
                    <tr class="hover:bg-[#FDFBF9] transition align-middle">
                        <!-- Produk -->
                        <td class="px-6 py-4">
                            <button type="button" @click="openDetail({{ $p->id }})" class="flex items-center gap-3.5 text-left group cursor-pointer">
                                <div class="w-11 h-11 rounded-[12px] bg-[#FAF5F0] border border-[#E8DDD5] overflow-hidden shrink-0 flex items-center justify-center">
                                    @if($p->image)
                                        <img src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    @else
                                        <i class="fa-solid fa-gem text-[#C9A24B]/50"></i>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="font-extrabold text-[13px] text-[#231012] group-hover:text-[#680B16] transition flex items-center gap-1.5">
                                        <span>{{ $p->name }}</span>
                                        @if(!$p->is_active)
                                            <span class="px-2 py-0.5 rounded-full bg-stone-200 text-stone-600 text-[9px] font-bold">Nonaktif</span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-[#8E7D78] mt-0.5">
                                        SKU: {{ $p->sku ?? ('PRL-' . str_pad($p->id, 3, '0', STR_PAD_LEFT)) }} • {{ $p->sold_count ?? 0 }} terjual
                                    </div>
                                </div>
                            </button>
                        </td>

                        <!-- Kategori Umum & Kategori Produk Toko -->
                        <td class="px-4 py-4">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if($p->category)
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#680B16]/10 text-[#680B16] font-bold text-[10px]">
                                        {{ $p->category->name }}
                                    </span>
                                @endif
                                @if($p->productCategory)
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#FAF6F1] border border-[#EAE0D5] text-[#5C4A3E] font-semibold text-[10px]">
                                        {{ $p->productCategory->name }}
                                    </span>
                                @endif
                                @if(!$p->category && !$p->productCategory)
                                    <span class="text-stone-400 text-[11px]">-</span>
                                @endif
                            </div>
                        </td>

                        <!-- Harga (+ Harga Coret jika ada) -->
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="font-extrabold text-[13px] text-[#231012]">
                                Rp {{ number_format($p->price, 0, ',', '.') }}
                            </div>
                            @if($p->compare_price && $p->compare_price > $p->price)
                                <div class="text-[10px] text-stone-400 line-through">
                                    Rp {{ number_format($p->compare_price, 0, ',', '.') }}
                                </div>
                            @endif
                        </td>

                        <!-- Stok & Batas Notifikasi + Tombol Quick Restok -->
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <span class="font-extrabold {{ $p->stock <= 0 ? 'text-[#B91C1C]' : ($isLow ? 'text-[#B47A14]' : 'text-[#231012]') }}">
                                    {{ $p->stock }} pcs
                                </span>
                                @if($p->stock <= 0)
                                    <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-700 text-[10px] font-bold">Habis</span>
                                @elseif($isLow)
                                    <span class="px-2 py-0.5 rounded-full bg-[#FDF5E2] text-[#9A6510] text-[10px] font-bold">Menipis</span>
                                @endif
                            </div>
                            <div class="mt-1">
                                <span class="text-[10px] text-[#8E7D78]">Batas notif: ≤ {{ $threshold }} pcs</span>
                            </div>
                        </td>

                        <!-- SWITCHER BUTTON AKTIF / NONAKTIF -->
                        <td class="px-4 py-4 text-center whitespace-nowrap">
                            <form action="{{ route('reseller.products.toggle', $p->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit"
                                        title="{{ $p->is_active ? 'Klik untuk nonaktifkan produk' : 'Klik untuk aktifkan produk' }}"
                                        class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200 cursor-pointer {{ $p->is_active ? 'bg-[#216E4E]' : 'bg-stone-300' }}">
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform duration-200 {{ $p->is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                </button>
                                <div class="text-[10px] font-semibold mt-1 {{ $p->is_active ? 'text-[#216E4E]' : 'text-stone-400' }}">
                                    {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                                </div>
                            </form>
                        </td>

                        <!-- Aksi -->
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-2">
                                <button type="button" @click="openStock({{ $p->id }})" title="Restok & Atur Batas Stok Menipis"
                                        class="w-7 h-7 rounded-full hover:bg-[#FDF5E2] text-[#B47A14] inline-flex items-center justify-center transition cursor-pointer">
                                    <i class="fa-solid fa-boxes-stacked text-xs"></i>
                                </button>
                                <button type="button" @click="openEdit({{ $p->id }})" title="Edit Produk"
                                        class="w-7 h-7 rounded-full hover:bg-[#F5EBE6] text-[#5C4A3E] hover:text-[#680B16] inline-flex items-center justify-center transition cursor-pointer">
                                    <i class="fa-solid fa-pen text-xs"></i>
                                </button>
                                <button type="button" @click="openDelete({{ $p->id }})" title="Hapus Produk"
                                        class="w-7 h-7 rounded-full hover:bg-[#FDECEF] text-[#B91C1C] hover:text-[#8E1B2A] inline-flex items-center justify-center transition cursor-pointer">
                                    <i class="fa-regular fa-trash-can text-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="py-14 px-6 text-center">
            <div class="w-16 h-16 mx-auto rounded-full bg-[#F4EAE4] text-[#680B16] flex items-center justify-center text-2xl mb-4">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <h3 class="text-base sm:text-lg font-extrabold text-[#231012]">Belum Ada Produk pada Filter Ini</h3>
            <p class="text-xs sm:text-sm text-[#7A6A65] mt-1.5 max-w-md mx-auto leading-relaxed">
                Buat kategori produk terlebih dahulu atau klik <strong>+ Tambah Produk</strong> untuk mulai menjual di etalase PEARLYS.
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-2.5">
                <button type="button" @click="catModalOpen = true"
                        class="inline-flex items-center gap-2 bg-white border border-[#680B16] text-[#680B16] hover:bg-[#FAF6F1] text-xs font-bold px-5 py-2.5 rounded-full transition cursor-pointer">
                    <i class="fa-solid fa-tags text-[11px]"></i>
                    <span>Kelola Kategori Produk</span>
                </button>
                <button type="button" @click="openCreate()"
                        class="inline-flex items-center gap-2 bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold px-6 py-2.5 rounded-full shadow-md transition cursor-pointer">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>Tambah Produk Sekarang</span>
                </button>
            </div>
        </div>
        @endif
    </section>

    {{-- =====================================================================
         MODAL 1: TAMBAH / EDIT PRODUK (DENGAN KATEGORI PRODUK RESELLER & BATAS STOK)
    ===================================================================== --}}
    <div x-show="modalOpen" x-cloak x-transition.opacity.duration.200ms @click.self="modalOpen = false"
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">

        <div class="bg-white w-full max-w-[600px] rounded-[24px] shadow-2xl border border-[#EFE5DC] p-7 space-y-5 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-start pb-3.5 border-b border-[#F2E9E1]">
                <div>
                    <h3 class="text-lg font-extrabold text-[#231012] tracking-tight" x-text="isEdit ? 'Edit Produk' : 'Tambah Produk Baru'"></h3>
                    <p class="text-[11px] text-[#8E7D78] mt-0.5"
                       x-text="isEdit ? ('SKU: ' + form.sku + ' • Status: ' + (form.is_active ? 'Aktif' : 'Nonaktif')) : 'Lengkapi detail produk, kategori produk toko Anda, dan batas stok menipis'"></p>
                </div>
                <button type="button" @click="modalOpen = false" class="w-8 h-8 rounded-full hover:bg-[#FAF5F0] text-[#5C4A3E] hover:text-[#680B16] flex items-center justify-center cursor-pointer transition">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>

            <form :action="formAction" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>

                <!-- Upload Foto Produk -->
                <div>
                    <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Foto Produk</label>
                    <label class="flex items-center justify-between gap-3 rounded-[16px] p-4 cursor-pointer transition"
                           :class="isEdit ? 'bg-[#F4E7E2] hover:bg-[#EFE0DA] border border-[#E7D4CC]' : 'bg-[#FAF6F0] hover:bg-[#F5EBE6] border border-dashed border-[#D8C5BC]'">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <template x-if="previewUrl">
                                <img :src="previewUrl" alt="Preview" class="w-12 h-12 rounded-[12px] object-cover border border-white shadow-sm shrink-0">
                            </template>
                            <template x-if="!previewUrl">
                                <div class="w-11 h-11 rounded-[12px] bg-[#F7E5E8] text-[#680B16] flex items-center justify-center text-base shrink-0">
                                    <i class="fa-regular fa-image"></i>
                                </div>
                            </template>
                            <div class="min-w-0">
                                <div class="text-xs font-extrabold text-[#231012] truncate" x-text="isEdit ? 'Foto Produk Saat Ini' : (fileName ? 'Foto Dipilih' : 'Unggah Foto Produk Utama')"></div>
                                <div class="text-[10px] text-[#7A6A65] mt-0.5 truncate" x-text="fileName || (isEdit ? form.image_name : 'Format JPG/PNG (maks. 4 MB)')"></div>
                            </div>
                        </div>
                        <span class="px-4 py-1.5 rounded-full bg-white border border-[#680B16] text-[#680B16] text-[11px] font-bold shrink-0 shadow-sm" x-text="isEdit ? 'Ganti Foto' : 'Pilih File'"></span>
                        <input type="file" name="image" accept="image/*" :required="!isEdit" class="hidden" @change="onImageSelected($event)">
                    </label>
                </div>

                <!-- Nama Produk -->
                <div>
                    <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Nama Produk *</label>
                    <input type="text" name="name" x-model="form.name" required placeholder="Contoh: Gelang Mutiara Klasik"
                           class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] focus:outline-none">
                </div>

                <!-- 2 Dropdown Kategori Sejajar: Kategori Umum (Super Admin) & Kategori Produk Toko (Seller) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Kategori Umum (Super Admin) {{ $generalCategories->isNotEmpty() ? '*' : '' }}</label>
                        <select name="category_id" x-model="form.category_id" @required($generalCategories->isNotEmpty())
                                class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-3.5 text-xs sm:text-sm text-[#231012] focus:outline-none cursor-pointer">
                            <option value="">-- Pilih Kategori Umum --</option>
                            @foreach($generalCategories as $gc)
                                <option value="{{ $gc->id }}">{{ $gc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Kategori Produk Toko</label>
                        <select name="product_category_id" x-model="form.product_category_id"
                                class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-3.5 text-xs sm:text-sm text-[#231012] focus:outline-none cursor-pointer">
                            <option value="">-- Pilih Kategori Toko --</option>
                            @foreach($productCategories as $pc)
                                <option value="{{ $pc->id }}">{{ $pc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Harga Jual & Harga Coret (Tampilan Harga Dicoret) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Harga Jual Sebenarnya (Rp) *</label>
                        <input type="number" name="price" x-model="form.price" min="1000" required placeholder="250000"
                               class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Harga Coret (Rp) <span class="text-stone-400 font-normal">(Opsional)</span></label>
                        <input type="number" name="compare_price" x-model="form.compare_price" min="0" placeholder="Contoh: 350000"
                               class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] focus:outline-none">
                        <div class="text-[10px] text-[#8E7D78] mt-1">Hanya tampilan harga dicoret (isi lebih besar dari harga jual)</div>
                    </div>
                </div>

                <!-- Stok & Batas Stok (hanya saat Tambah Produk; saat Edit cukup lewat ikon Restok/Batas) + Berat -->
                <div class="grid grid-cols-1 gap-3.5" :class="isEdit ? 'sm:grid-cols-1' : 'sm:grid-cols-3'">
                    <template x-if="!isEdit">
                        <div>
                            <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Stok Awal *</label>
                            <input type="number" name="stock" x-model="form.stock" min="0" required placeholder="20"
                                   class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] focus:outline-none">
                        </div>
                    </template>
                    <template x-if="!isEdit">
                        <div>
                            <label class="block text-[11px] font-bold text-[#B47A14] mb-1.5">Batas Stok Menipis *</label>
                            <input type="number" name="low_stock_threshold" x-model="form.low_stock_threshold" min="1" required placeholder="5"
                                   class="w-full h-11 bg-[#FDF8EA] border border-[#E5C982] focus:border-[#B47A14] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] focus:outline-none">
                        </div>
                    </template>
                    <div>
                        <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Berat (gram) *</label>
                        <input type="number" step="0.1" min="0.1" name="weight_gram" x-model="form.weight_gram" required placeholder="3.5"
                               class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] focus:outline-none">
                    </div>
                </div>

                <!-- Spesifikasi Perhiasan: Material, Kemasan, Kode Keaslian, & Pilihan Diameter/Ukuran -->
                <div class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl p-4 space-y-3">
                    <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#680B16]">Spesifikasi &amp; Varian Produk (Tampil di Detail Produk)</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-[#3A1E21] mb-1">Material</label>
                            <input type="text" name="material" x-model="form.material" placeholder="Contoh: Emas 18K & Mutiara"
                                   class="w-full h-10 bg-white border border-[#E6DACF] focus:border-[#680B16] rounded-xl px-3.5 text-xs text-[#231012] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#3A1E21] mb-1">Kemasan</label>
                            <input type="text" name="packaging" x-model="form.packaging" placeholder="Contoh: Kotak Beludru & Sertifikat Resmi"
                                   class="w-full h-10 bg-white border border-[#E6DACF] focus:border-[#680B16] rounded-xl px-3.5 text-xs text-[#231012] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#3A1E21] mb-1">Kode Keaslian</label>
                            <input type="text" name="certificate_code" x-model="form.certificate_code" placeholder="Contoh: Resmi Pearlys / GIA-2026"
                                   class="w-full h-10 bg-white border border-[#E6DACF] focus:border-[#680B16] rounded-xl px-3.5 text-xs text-[#231012] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#3A1E21] mb-1">Pilihan Diameter / Ukuran</label>
                            <input type="text" name="size_spec" x-model="form.size_spec" placeholder="Contoh: 38 cm, 42 cm, 45 cm"
                                   class="w-full h-10 bg-white border border-[#E6DACF] focus:border-[#680B16] rounded-xl px-3.5 text-xs text-[#231012] focus:outline-none">
                            <div class="text-[10px] text-[#8E7D78] mt-1">Pisahkan dengan koma (,) untuk beberapa pilihan ukuran</div>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi Produk -->
                <div>
                    <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Deskripsi Produk *</label>
                    <textarea name="description" x-model="form.description" rows="3" required placeholder="Jelaskan bahan, ukuran, dan keunggulan produk Anda..."
                              class="w-full bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 py-3 text-xs sm:text-sm text-[#231012] focus:outline-none resize-none"></textarea>
                </div>

                <div class="flex justify-end items-center gap-2.5 pt-3 border-t border-[#F2E9E1]">
                    <button type="button" @click="modalOpen = false" class="px-5 py-2.5 rounded-full border border-[#DFD2C9] hover:bg-[#FAF5F0] text-xs font-semibold text-[#5C4A3E] cursor-pointer">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold shadow cursor-pointer">
                        <span x-text="isEdit ? 'Simpan Perubahan' : 'Simpan Produk'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- =====================================================================
         MODAL 2: RESTOK & ATUR BATAS NOTIFIKASI STOK MENIPIS
    ===================================================================== --}}
    <div x-show="stockItem" x-cloak x-transition.opacity.duration.200ms @click.self="stockItem = null"
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">

        <div class="bg-white w-full max-w-md rounded-[24px] shadow-2xl border border-[#EFE5DC] p-6 space-y-5">
            <template x-if="stockItem">
                <form :action="stockItem.stock_url" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div class="flex justify-between items-start pb-3 border-b border-[#F2E9E1]">
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#FDF5E2] text-[#9A6510] text-[10px] font-bold">PENGELOLAAN STOK</span>
                            <h3 class="text-base font-extrabold text-[#231012] mt-1" x-text="stockItem.name"></h3>
                            <p class="text-[11px] text-[#8E7D78]" x-text="'Stok saat ini: ' + stockItem.stock + ' pcs'"></p>
                        </div>
                        <button type="button" @click="stockItem = null" class="text-stone-400 hover:text-[#680B16] cursor-pointer"><i class="fa-solid fa-xmark text-base"></i></button>
                    </div>

                    <!-- Tambah Stok Baru -->
                    <div>
                        <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Tambah Stok Baru (+ pcs)</label>
                        <input type="number" name="add_stock" x-model.number="stockAdd" min="0" placeholder="0"
                               class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-sm font-bold text-[#231012] focus:outline-none">
                        <div class="flex gap-2 mt-2">
                            <button type="button" @click="stockAdd = (Number(stockAdd) || 0) + 5" class="px-3 py-1 rounded-full bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#680B16] font-bold cursor-pointer">+5 pcs</button>
                            <button type="button" @click="stockAdd = (Number(stockAdd) || 0) + 10" class="px-3 py-1 rounded-full bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#680B16] font-bold cursor-pointer">+10 pcs</button>
                            <button type="button" @click="stockAdd = (Number(stockAdd) || 0) + 25" class="px-3 py-1 rounded-full bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#680B16] font-bold cursor-pointer">+25 pcs</button>
                        </div>
                        <div class="mt-2 text-[11px] text-[#216E4E] font-bold" x-text="'Total stok setelah disimpan: ' + (Number(stockItem.stock) + (Number(stockAdd) || 0)) + ' pcs'"></div>
                    </div>

                    <!-- Batas Notifikasi Stok Menipis -->
                    <div class="bg-[#FDF8EA] border border-[#E5C982] rounded-2xl p-4 space-y-2">
                        <label class="block text-[11px] font-bold text-[#8A5D0E]">
                            <i class="fa-solid fa-bell mr-1"></i> Batas Notifikasi Stok Menipis (pcs) *
                        </label>
                        <input type="number" name="low_stock_threshold" x-model.number="stockThreshold" min="1" required
                               class="w-full h-10 bg-white border border-[#E5C982] focus:border-[#B47A14] rounded-xl px-3.5 text-sm font-bold text-[#231012] focus:outline-none">
                        <p class="text-[11px] text-[#7A5E28] leading-relaxed">
                            Sistem akan menandai produk ini sebagai <strong>Stok Menipis</strong> dan mengirim notifikasi otomatis ke bel atas ketika stok tersisa <strong>≤ <span x-text="stockThreshold || 5"></span> pcs</strong>.
                        </p>
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t border-[#F2E9E1]">
                        <button type="button" @click="stockItem = null" class="px-5 py-2.5 rounded-full border border-[#DFD2C9] text-[#5C4A3E] font-semibold cursor-pointer">Batal</button>
                        <button type="submit" class="px-6 py-2.5 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white font-bold shadow cursor-pointer">
                            Simpan Stok &amp; Batas
                        </button>
                    </div>
                </form>
            </template>
        </div>
    </div>

    {{-- =====================================================================
         MODAL 3: KELOLA KATEGORI PRODUK (DIBUAT KHUSUS OLEH RESELLER)
    ===================================================================== --}}
    <div x-show="catModalOpen" x-cloak x-transition.opacity.duration.200ms @click.self="catModalOpen = false"
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">

        <div class="bg-white w-full max-w-lg rounded-[24px] shadow-2xl border border-[#EFE5DC] overflow-hidden max-h-[88vh] flex flex-col">
            <div class="bg-[#680B16] text-white px-6 py-4 flex justify-between items-center">
                <div>
                    <h3 class="font-extrabold text-base">Kelola Kategori Produk Toko</h3>
                    <p class="text-[11px] text-rose-200/80 mt-0.5">Kategori produk ini dibuat khusus oleh toko Anda dan tampil di halaman toko seller</p>
                </div>
                <button type="button" @click="catModalOpen = false" class="text-white/80 hover:text-white cursor-pointer"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <div class="p-6 space-y-5 overflow-y-auto text-xs">
                <!-- Form Tambah Kategori Produk Baru (Tanpa Upload Gambar) -->
                <form action="{{ route('reseller.product_categories.store') }}" method="POST"
                      class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl p-4 space-y-3">
                    @csrf
                    <div class="font-bold text-[#680B16]">Tambah Kategori Produk Baru</div>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <input type="text" name="name" required placeholder="Nama kategori (mis. Tali, Rantai, Gen Z Style)"
                               class="flex-1 bg-white border border-[#E6DACF] rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-[#680B16]">
                        <button type="submit" class="px-5 py-2.5 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white font-bold shadow-sm transition cursor-pointer shrink-0">
                            Simpan Kategori
                        </button>
                    </div>
                </form>

                <!-- Daftar Kategori Produk Milik Seller -->
                <div class="space-y-2.5">
                    <div class="font-bold text-[#231012]">Daftar Kategori Produk Anda ({{ $productCategories->count() }})</div>
                    @forelse($productCategories as $pc)
                        <div class="border border-[#EFE5DC] rounded-2xl p-3.5 flex items-center justify-between gap-3 bg-white">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-[#FAF6F1] border border-[#EAE0D5] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-tag text-[#680B16]/70"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-[#231012] truncate">{{ $pc->name }}</div>
                                    <div class="text-[11px] text-[#8E7D78]">{{ $pc->products_count }} produk</div>
                                </div>
                            </div>
                            <form action="{{ route('reseller.product_categories.delete', $pc->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus kategori produk {{ addslashes($pc->name) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-full bg-red-50 hover:bg-red-100 text-red-600 font-bold text-[11px] cursor-pointer">
                                    <i class="fa-regular fa-trash-can mr-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-6 text-stone-400 border border-dashed border-[#EAE0D5] rounded-2xl">
                            Belum ada kategori produk. Silakan buat kategori produk pertama Anda di atas.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- =====================================================================
         MODAL 4: DETAIL PRODUK & KONFIRMASI HAPUS PRODUK
    ===================================================================== --}}
    <div x-show="detailItem" x-cloak x-transition.opacity.duration.200ms @click.self="detailItem = null"
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-[24px] shadow-2xl border border-[#EFE5DC] overflow-hidden">
            <template x-if="detailItem">
                <div>
                    <div class="relative h-52 bg-[#F4EBE5] flex items-center justify-center">
                        <template x-if="detailItem.image_url">
                            <img :src="detailItem.image_url" :alt="detailItem.name" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!detailItem.image_url">
                            <i class="fa-solid fa-gem text-5xl text-[#C9A24B]/40"></i>
                        </template>
                        <button type="button" @click="detailItem = null" class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-white/90 hover:bg-white text-[#680B16] shadow flex items-center justify-center cursor-pointer">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                        <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full text-[10px] font-bold shadow-sm"
                              :class="detailItem.is_active ? 'bg-[#216E4E] text-white' : 'bg-stone-200 text-stone-700'"
                              x-text="detailItem.is_active ? 'Aktif Dijual' : 'Nonaktif'"></span>
                    </div>

                    <div class="p-6 space-y-4 text-xs">
                        <div>
                            <div class="text-[11px] font-bold text-[#680B16]" x-text="detailItem.category_name + ' • SKU: ' + detailItem.sku"></div>
                            <h3 class="text-lg font-extrabold text-[#231012] mt-0.5" x-text="detailItem.name"></h3>
                            <div class="text-base font-extrabold text-[#680B16] mt-1" x-text="detailItem.price_formatted"></div>
                        </div>

                        <div class="grid grid-cols-3 gap-2.5 bg-[#FAF5F0] rounded-[14px] p-3.5 text-center">
                            <div>
                                <div class="text-[10px] text-[#8E7D78]">Stok</div>
                                <div class="font-extrabold text-[#231012] mt-0.5" x-text="detailItem.stock + ' pcs'"></div>
                            </div>
                            <div>
                                <div class="text-[10px] text-[#8E7D78]">Terjual</div>
                                <div class="font-extrabold text-[#216E4E] mt-0.5" x-text="detailItem.sold_count + ' pcs'"></div>
                            </div>
                            <div>
                                <div class="text-[10px] text-[#8E7D78]">Batas Menipis</div>
                                <div class="font-extrabold text-[#B47A14] mt-0.5" x-text="'≤ ' + detailItem.low_stock_threshold + ' pcs'"></div>
                            </div>
                        </div>

                        <p class="text-[#5C4A3E] leading-relaxed" x-text="detailItem.description"></p>

                        <div class="pt-3 border-t border-[#F2E9E1] flex items-center justify-between gap-2">
                            <button type="button" @click="let id = detailItem.id; detailItem = null; openStock(id);"
                                    class="px-4 py-2 rounded-full border border-[#B47A14] text-[#B47A14] hover:bg-[#FDF5E2] font-bold cursor-pointer">
                                + Restok / Batas
                            </button>
                            <button type="button" @click="let id = detailItem.id; detailItem = null; openEdit(id);"
                                    class="px-5 py-2 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white font-bold shadow cursor-pointer">
                                Edit Produk
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <div x-show="deleteItem" x-cloak x-transition.opacity.duration.200ms @click.self="deleteItem = null"
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-sm rounded-[24px] shadow-2xl border border-[#EFE5DC] p-6 text-center space-y-4">
            <template x-if="deleteItem">
                <div class="space-y-4">
                    <div class="w-12 h-12 mx-auto rounded-full bg-[#FDECEF] text-[#B91C1C] flex items-center justify-center text-lg">
                        <i class="fa-regular fa-trash-can"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-[#231012]">Hapus Produk Ini?</h3>
                        <p class="text-xs text-[#7A6A65] mt-1 leading-relaxed">
                            Produk <strong class="text-[#231012]" x-text="deleteItem.name"></strong> akan dihapus dari etalase toko Anda.
                        </p>
                    </div>
                    <div class="flex items-center justify-center gap-2.5 pt-2">
                        <button type="button" @click="deleteItem = null" class="px-5 py-2.5 rounded-full border border-[#DFD2C9] text-xs font-semibold text-[#5C4A3E] cursor-pointer">Batal</button>
                        <form :action="deleteItem.delete_url" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-5 py-2.5 rounded-full bg-[#B91C1C] hover:bg-[#991B1B] text-white text-xs font-bold shadow cursor-pointer">Ya, Hapus</button>
                        </form>
                    </div>
                </div>
            </template>
        </div>
    </div>

</div>

<script>
function productManager() {
    const config   = JSON.parse(document.getElementById('product-manager-config')?.textContent || '{}');
    const products = JSON.parse(document.getElementById('product-list-json')?.textContent || '{}');

    return {
        products: products,
        modalOpen: false,
        catModalOpen: false,
        isEdit: false,
        formAction: config.storeUrl || '',
        previewUrl: null,
        fileName: '',
        detailItem: null,
        deleteItem: null,
        stockItem: null,
        stockAdd: 0,
        stockThreshold: 5,
        form: {
            sku: '', is_active: true, name: '', category_id: config.firstGeneralCategoryId || '', product_category_id: config.firstCategoryId || '',
            new_category_name: '', price: '', compare_price: '', stock: '', weight_gram: '', low_stock_threshold: 5,
            material: '', packaging: '', certificate_code: '', size_spec: '',
            description: '', image_name: ''
        },
        openCreate() {
            this.isEdit = false;
            this.formAction = config.storeUrl || '';
            this.previewUrl = null;
            this.fileName = '';
            this.form = {
                sku: '', is_active: true, name: '', category_id: config.firstGeneralCategoryId || '', product_category_id: config.firstCategoryId || '',
                new_category_name: '', price: '', compare_price: '', stock: '', weight_gram: '', low_stock_threshold: 5,
                material: '', packaging: '', certificate_code: '', size_spec: '',
                description: '', image_name: ''
            };
            this.modalOpen = true;
        },
        openEdit(id) {
            const p = this.products[id];
            if (!p) return;
            this.isEdit = true;
            this.formAction = p.update_url;
            this.previewUrl = p.image_url;
            this.fileName = '';
            this.form = {
                sku: p.sku, is_active: p.is_active, name: p.name,
                category_id: p.category_id || '',
                product_category_id: p.product_category_id || '',
                new_category_name: '', price: p.price, compare_price: p.compare_price || '', stock: p.stock,
                weight_gram: p.weight_gram, low_stock_threshold: p.low_stock_threshold || 5,
                material: p.material || '', packaging: p.packaging || '',
                certificate_code: p.certificate_code || '', size_spec: p.size_spec || '',
                description: p.description, image_name: p.image_name
            };
            this.modalOpen = true;
        },
        openStock(id) {
            const p = this.products[id];
            if (!p) return;
            this.stockItem = p;
            this.stockAdd = 0;
            this.stockThreshold = p.low_stock_threshold || 5;
        },
        openDetail(id) {
            this.detailItem = this.products[id] || null;
        },
        openDelete(id) {
            this.deleteItem = this.products[id] || null;
        },
        onImageSelected(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            this.fileName = file.name;
            this.previewUrl = URL.createObjectURL(file);
        },
        closeAllModals() {
            this.modalOpen = false;
            this.catModalOpen = false;
            this.detailItem = null;
            this.deleteItem = null;
            this.stockItem = null;
        }
    };
}
</script>
@endsection
