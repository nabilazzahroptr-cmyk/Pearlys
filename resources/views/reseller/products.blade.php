{{-- Menggunakan kerangka Sidebar & Header Seller dari resources/views/layouts/reseller.blade.php --}}
@extends('layouts.reseller')

{{-- Judul, subjudul, & tombol aksi kanan header (persis sesuai desain Figma) --}}
@section('page_title', 'Kelola Produk Toko')
@section('page_subtitle', 'Klik tombol Tambah, Detail, Edit, atau Hapus untuk membuka pop-up aksi produk')

@section('header_actions')
<button type="button"
    @click="$dispatch('open-prod-create')"
    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold shadow-[0_8px_18px_rgba(104,11,22,0.28)] transition cursor-pointer">
    <i class="fa-solid fa-plus text-[11px]"></i>
    <span>Tambah Produk</span>
</button>
@endsection

@section('content')

@php
/*
|--------------------------------------------------------------------------
| 1. FILTER PRODUK REAL (MENYEMBUNYIKAN SEMUA DATA DUMMY TANPA FOTO UPLOAD)
|--------------------------------------------------------------------------
| Hanya produk yang benar-benar sudah diunggah fotonya oleh Seller
| (!empty($p->image)) yang ditampilkan di tabel & dihitung di kartu KPI.
*/
$realProducts = collect($products ?? [])->filter(fn ($p) => !empty($p->image))->values();

// Hitung angka 3 kartu KPI murni dari produk real toko (tanpa dummy)
$allRealStoreProducts = \App\Models\Product::where('store_id', $store->id)
->whereNotNull('image')
->where('image', '!=', '')
->get();

$realTotalCount = $allRealStoreProducts->count();
$realActiveCount = $allRealStoreProducts->where('is_active', true)->count();
$realOutOfStockCount = $allRealStoreProducts->where('stock', '<=', 0)->count();

    /*
    |--------------------------------------------------------------------------
    | 2. PEMETAAN LABEL KATEGORI SINGKAT SESUAI DESAIN
    |--------------------------------------------------------------------------
    */
    $categoryDisplayName = function (?string $name) {
    $lower = strtolower($name ?? '');
    if (str_contains($lower, 'kalung') || str_contains($lower, 'necklace')) return 'Necklace';
    if (str_contains($lower, 'cincin') || str_contains($lower, 'ring')) return 'Rings';
    if (str_contains($lower, 'anting') || str_contains($lower, 'earring')) return 'Earrings';
    if (str_contains($lower, 'gelang') || str_contains($lower, 'bracelet')) return 'Bracelet';
    return $name ?: 'Perhiasan';
    };

    /*
    |--------------------------------------------------------------------------
    | 3. PAYLOAD JSON PRODUK & KONFIGURASI UNTUK POP-UP DETAIL / EDIT / HAPUS
    |--------------------------------------------------------------------------
    */
    $productConfig = [
    'firstCategoryId' => $categories->first()->id ?? 1,
    'storeUrl' => route('reseller.products.store'),
    ];

    $productsJson = $realProducts->map(fn ($p) => [
    'id' => $p->id,
    'name' => $p->name,
    'sku' => $p->sku ?? ('PRL-' . str_pad($p->id, 3, '0', STR_PAD_LEFT)),
    'category_id' => $p->category_id,
    'category_name' => $categoryDisplayName($p->category->name ?? null),
    'price' => $p->price,
    'price_formatted' => 'Rp ' . number_format($p->price, 0, ',', '.'),
    'stock' => $p->stock,
    'sold_count' => $p->sold_count ?? 0,
    'weight_gram' => $p->weight_gram,
    'material' => $p->material ?? '',
    'purity_karat' => $p->purity_karat ?? '',
    'certificate_code' => $p->certificate_code ?? '',
    'description' => $p->description ?? '',
    'is_active' => (bool) $p->is_active,
    'image_url' => asset('storage/' . $p->image),
    'image_name' => basename($p->image),
    'update_url' => route('reseller.products.update', $p->id),
    'toggle_url' => route('reseller.products.toggle', $p->id),
    'delete_url' => route('reseller.products.delete', $p->id),
    ])->keyBy('id');
    @endphp

    <!-- Data JSON konfigurasi & daftar produk real (aman dari auto-formatter editor) -->
    <script id="product-manager-config" type="application/json">
        @json($productConfig)
    </script>
    <script id="product-list-json" type="application/json">
        @json($productsJson)
    </script>

    <div x-data="productManager()"
        @open-prod-create.window="openCreate()"
        @keydown.escape.window="closeAllModals()"
        class="space-y-5">

        {{-- =====================================================================
         1. TIGA KARTU KPI INTERAKTIF (SESUAI DESAIN FIGMA)
         [ Total Produk ] [ Aktif Dijual (Hijau) ] [ Stok Habis (Merah) ]
    ===================================================================== --}}
        <section class="grid grid-cols-1 sm:grid-cols-3 gap-5">

            <!-- Kartu 1: Total Produk -->
            <a href="{{ route('reseller.products', ['card' => 'all', 'status' => 'all', 'q' => $q]) }}"
                class="bg-white rounded-[20px] border p-6 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover block transition {{ ($card === 'all' && $status === 'all') ? 'border-[#680B16] ring-2 ring-[#680B16]/10' : 'border-[#EFE5DC]' }}">
                <div class="text-xs font-medium text-[#7A6A65]">Total Produk</div>
                <div class="text-3xl font-extrabold text-[#231012] mt-2 tracking-tight">
                    {{ $realTotalCount }}
                </div>
            </a>

            <!-- Kartu 2: Aktif Dijual (Angka Hijau) -->
            <a href="{{ route('reseller.products', ['card' => 'all', 'status' => 'active', 'q' => $q]) }}"
                class="bg-white rounded-[20px] border p-6 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover block transition {{ ($card === 'all' && $status === 'active') ? 'border-[#216E4E] ring-2 ring-[#216E4E]/15' : 'border-[#EFE5DC]' }}">
                <div class="text-xs font-medium text-[#7A6A65]">Aktif Dijual</div>
                <div class="text-3xl font-extrabold text-[#216E4E] mt-2 tracking-tight">
                    {{ $realActiveCount }}
                </div>
            </a>

            <!-- Kartu 3: Stok Habis (Angka Merah) -->
            <a href="{{ route('reseller.products', ['card' => 'out_of_stock', 'status' => 'all', 'q' => $q]) }}"
                class="bg-white rounded-[20px] border p-6 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover block transition {{ $card === 'out_of_stock' ? 'border-[#B91C1C] ring-2 ring-[#B91C1C]/15' : 'border-[#EFE5DC]' }}">
                <div class="text-xs font-medium text-[#7A6A65]">Stok Habis</div>
                <div class="text-3xl font-extrabold text-[#B91C1C] mt-2 tracking-tight">
                    {{ $realOutOfStockCount }}
                </div>
            </a>

        </section>


        {{-- =====================================================================
         2. BAR FILTER STATUS PILL & PENCARIAN NAMA PRODUK / SKU
    ===================================================================== --}}
        <section class="bg-white rounded-[20px] border border-[#EFE5DC] px-5 py-3.5 shadow-[0_10px_28px_rgba(58,5,12,0.06)] flex flex-wrap items-center justify-between gap-3">

            <!-- Kiri: Pill Filter Status -->
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <a href="{{ route('reseller.products', ['card' => 'all', 'status' => 'all', 'q' => $q]) }}"
                    class="px-4 py-2 rounded-full transition {{ ($card === 'all' && $status === 'all') ? 'bg-[#680B16] text-white font-bold shadow-sm' : 'bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#5C4A3E] font-semibold' }}">
                    Semua ({{ $realTotalCount }})
                </a>
                <a href="{{ route('reseller.products', ['card' => 'all', 'status' => 'active', 'q' => $q]) }}"
                    class="px-4 py-2 rounded-full transition {{ ($card === 'all' && $status === 'active') ? 'bg-[#680B16] text-white font-bold shadow-sm' : 'bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#5C4A3E] font-semibold' }}">
                    Aktif
                </a>
                <a href="{{ route('reseller.products', ['card' => 'all', 'status' => 'inactive', 'q' => $q]) }}"
                    class="px-4 py-2 rounded-full transition {{ ($card === 'all' && $status === 'inactive') ? 'bg-[#680B16] text-white font-bold shadow-sm' : 'bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#5C4A3E] font-semibold' }}">
                    Tidak Aktif
                </a>
                <a href="{{ route('reseller.products', ['card' => 'out_of_stock', 'status' => 'all', 'q' => $q]) }}"
                    class="px-4 py-2 rounded-full transition {{ $card === 'out_of_stock' ? 'bg-[#680B16] text-white font-bold shadow-sm' : 'bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#5C4A3E] font-semibold' }}">
                    Habis
                </a>
            </div>

            <!-- Kanan: Pencarian Nama Produk atau SKU -->
            <form method="GET" action="{{ route('reseller.products') }}" class="relative w-full sm:w-64">
                <input type="hidden" name="card" value="{{ $card }}">
                <input type="hidden" name="status" value="{{ $status }}">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-[#8E7D78] text-xs"></i>
                <input type="text"
                    name="q"
                    value="{{ $q }}"
                    placeholder="Cari nama produk atau SKU..."
                    class="w-full bg-[#FAF6F1] border border-[#E6DACF] focus:border-[#680B16] rounded-full pl-9 pr-4 py-2 text-xs text-[#231012] placeholder:text-[#9A8B86] focus:outline-none transition">
            </form>

        </section>


        {{-- =====================================================================
         3. TABEL DAFTAR PRODUK REAL (6 KOLOM SESUAI DESAIN FIGMA)
         Kolom: Produk | Kategori | Harga | Stok | Berat | Aksi
    ===================================================================== --}}
        <section class="bg-white rounded-[22px] border border-[#EFE5DC] shadow-[0_12px_32px_rgba(58,5,12,0.07)] overflow-hidden">
            @if($realProducts->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse min-w-[720px]">
                    <!-- Header Tabel Warna Blush Lembut -->
                    <thead>
                        <tr class="bg-[#F5ECE7] text-[#5C4A3E] border-b border-[#EFE5DC]">
                            <th class="px-6 py-4 font-bold">Produk</th>
                            <th class="px-4 py-4 font-bold">Kategori</th>
                            <th class="px-4 py-4 font-bold">Harga</th>
                            <th class="px-4 py-4 font-bold">Stok</th>
                            <th class="px-4 py-4 font-bold">Berat</th>
                            <th class="px-6 py-4 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>

                    <!-- Daftar Baris Produk Real -->
                    <tbody class="divide-y divide-[#F0E6DE]">
                        @foreach($realProducts as $p)
                        <tr class="hover:bg-[#FDFBF9] transition align-middle">

                            <!-- Kolom 1: Foto Produk + Nama Produk + SKU (klik untuk Pop-up Detail) -->
                            <td class="px-6 py-4">
                                <button type="button"
                                    @click="openDetail({{ $p->id }})"
                                    class="flex items-center gap-3.5 text-left group cursor-pointer">
                                    <div class="w-11 h-11 rounded-[12px] bg-[#FAF5F0] border border-[#E8DDD5] overflow-hidden shrink-0">
                                        <img src="{{ asset('storage/' . $p->image) }}"
                                            alt="{{ $p->name }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-extrabold text-[13px] text-[#231012] group-hover:text-[#680B16] transition flex items-center gap-1.5">
                                            <span>{{ $p->name }}</span>
                                            @if(!$p->is_active)
                                            <span class="px-2 py-0.5 rounded-full bg-stone-200 text-stone-600 text-[9px] font-bold">Nonaktif</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-[#8E7D78] mt-0.5">
                                            SKU: {{ $p->sku ?? ('PRL-' . str_pad($p->id, 3, '0', STR_PAD_LEFT)) }}
                                        </div>
                                    </div>
                                </button>
                            </td>

                            <!-- Kolom 2: Kategori -->
                            <td class="px-4 py-4 text-[#5C4A3E] font-medium whitespace-nowrap">
                                {{ $categoryDisplayName($p->category->name ?? null) }}
                            </td>

                            <!-- Kolom 3: Harga -->
                            <td class="px-4 py-4 font-extrabold text-[13px] text-[#231012] whitespace-nowrap">
                                Rp {{ number_format($p->price, 0, ',', '.') }}
                            </td>

                            <!-- Kolom 4: Stok -->
                            <td class="px-4 py-4 font-bold whitespace-nowrap {{ $p->stock <= 0 ? 'text-[#B91C1C]' : 'text-[#5C4A3E]' }}">
                                {{ $p->stock }} pcs
                            </td>

                            <!-- Kolom 5: Berat -->
                            <td class="px-4 py-4 text-[#5C4A3E] whitespace-nowrap">
                                {{ rtrim(rtrim(number_format((float) $p->weight_gram, 1, '.', ''), '0'), '.') }} gr
                            </td>

                            <!-- Kolom 6: Aksi (Ikon Pensil Edit & Ikon Sampah Hapus persis desain Figma) -->
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-3">
                                    <!-- Tombol Edit -->
                                    <button type="button"
                                        @click="openEdit({{ $p->id }})"
                                        title="Edit Produk"
                                        class="w-7 h-7 rounded-full hover:bg-[#F5EBE6] text-[#5C4A3E] hover:text-[#680B16] inline-flex items-center justify-center transition cursor-pointer">
                                        <i class="fa-solid fa-pen text-xs"></i>
                                    </button>

                                    <!-- Tombol Hapus (Membuka Pop-up Konfirmasi Hapus) -->
                                    <button type="button"
                                        @click="openDelete({{ $p->id }})"
                                        title="Hapus Produk"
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
            <!-- Tampilan Kosong Bersih Jika Belum Ada Produk Real -->
            <div class="py-14 px-6 text-center">
                <div class="w-16 h-16 mx-auto rounded-full bg-[#F4EAE4] text-[#680B16] flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <h3 class="text-base sm:text-lg font-extrabold text-[#231012]">
                    Belum Ada Produk pada Kategori / Filter Ini
                </h3>
                <p class="text-xs sm:text-sm text-[#7A6A65] mt-1.5 max-w-md mx-auto leading-relaxed">
                    Klik tombol <strong>+ Tambah Produk</strong> untuk mengunggah produk perhiasan pertama Anda beserta fotonya ke katalog PEARLYS.
                </p>
                <div class="mt-6">
                    <button type="button"
                        @click="openCreate()"
                        class="inline-flex items-center gap-2 bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold px-6 py-2.5 rounded-full shadow-md transition cursor-pointer">
                        <i class="fa-solid fa-plus text-[11px]"></i>
                        <span>Tambah Produk Sekarang</span>
                    </button>
                </div>
            </div>
            @endif
        </section>


        {{-- =====================================================================
         4. POP-UP MODAL TAMBAH PRODUK BARU & EDIT PRODUK (PERSIS DESAIN FIGMA)
         - Mode Tambah: kotak foto dashed "Unggah Foto Produk Utama" + "Pilih File",
           label "Stok Awal", "Deskripsi Produk", tombol "Simpan".
         - Mode Edit: kotak foto blush solid "Foto Produk Saat Ini" + "Ganti Foto",
           subjudul "SKU: ... • Status: ...", label "Stok", "Deskripsi", tombol "Simpan Perubahan".
    ===================================================================== --}}
        <div x-show="modalOpen"
            x-cloak
            x-transition.opacity.duration.200ms
            @click.self="modalOpen = false"
            class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">

            <div class="bg-white w-full max-w-[520px] rounded-[24px] shadow-2xl border border-[#EFE5DC] p-7 space-y-5 max-h-[90vh] overflow-y-auto">
                <!-- Header Modal -->
                <div class="flex justify-between items-start pb-3.5 border-b border-[#F2E9E1]">
                    <div>
                        <h3 class="text-lg font-extrabold text-[#231012] tracking-tight"
                            x-text="isEdit ? 'Edit Produk' : 'Tambah Produk Baru'"></h3>
                        <p class="text-[11px] text-[#8E7D78] mt-0.5"
                            x-text="isEdit ? ('SKU: ' + form.sku + ' • Status: ' + (form.is_active ? 'Aktif' : 'Tidak Aktif')) : 'Produk baru akan ditinjau Super Admin sebelum tampil di katalog'"></p>
                    </div>
                    <button type="button" @click="modalOpen = false"
                        aria-label="Tutup modal"
                        class="w-8 h-8 rounded-full hover:bg-[#FAF5F0] text-[#5C4A3E] hover:text-[#680B16] flex items-center justify-center cursor-pointer transition">
                        <i class="fa-solid fa-xmark text-base"></i>
                    </button>
                </div>

                <!-- Form Tambah / Edit Produk -->
                <form :action="formAction" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <!-- Upload Foto Produk (Dashed Krem untuk Tambah, Blush Solid untuk Edit) -->
                    <div>
                        <label x-show="!isEdit" class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">
                            Foto Produk
                        </label>
                        <label class="flex items-center justify-between gap-3 rounded-[16px] p-4 cursor-pointer transition"
                            :class="isEdit ? 'bg-[#F4E7E2] hover:bg-[#EFE0DA] border border-[#E7D4CC]' : 'bg-[#FAF6F0] hover:bg-[#F5EBE6] border border-dashed border-[#D8C5BC]'">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <!-- Preview Thumbnail Foto atau Ikon Gambar -->
                                <template x-if="previewUrl">
                                    <img :src="previewUrl" alt="Preview Foto Produk"
                                        class="w-12 h-12 rounded-[12px] object-cover border border-white shadow-sm shrink-0">
                                </template>
                                <template x-if="!previewUrl">
                                    <div class="w-11 h-11 rounded-[12px] bg-[#F7E5E8] text-[#680B16] flex items-center justify-center text-base shrink-0">
                                        <i class="fa-regular fa-image"></i>
                                    </div>
                                </template>

                                <!-- Judul & Nama File / Keterangan Format -->
                                <div class="min-w-0">
                                    <div class="text-xs font-extrabold text-[#231012] truncate"
                                        x-text="isEdit ? 'Foto Produk Saat Ini' : (fileName ? 'Foto Dipilih' : 'Unggah Foto Produk Utama')"></div>
                                    <div class="text-[10px] text-[#7A6A65] mt-0.5 leading-snug truncate"
                                        x-text="fileName || (isEdit ? form.image_name : 'Format JPG/PNG, latar polos disarankan (maks. 2 MB)')"></div>
                                </div>
                            </div>

                            <!-- Tombol Pill Outline Marun: "Pilih File" / "Ganti Foto" -->
                            <span class="px-4 py-1.5 rounded-full bg-white border border-[#680B16] text-[#680B16] text-[11px] font-bold shrink-0 shadow-sm"
                                x-text="isEdit ? 'Ganti Foto' : 'Pilih File'"></span>

                            <input type="file"
                                name="image"
                                accept="image/*"
                                :required="!isEdit"
                                class="hidden"
                                @change="onImageSelected($event)">
                        </label>
                    </div>

                    <!-- Input Nama Produk -->
                    <div>
                        <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Nama Produk</label>
                        <input type="text" name="name" x-model="form.name" required placeholder="Contoh: Gelang Mutiara Klasik"
                            class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] placeholder:text-[#B5A69E] focus:outline-none transition">
                    </div>

                    <!-- Grid 2×2: Kategori, Harga (Rp), Stok / Stok Awal, Berat (gram) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Kategori</label>
                            <div class="relative">
                                <select name="category_id" x-model="form.category_id" required
                                    class="w-full h-11 appearance-none bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] pl-4 pr-10 text-xs sm:text-sm text-[#231012] focus:outline-none transition cursor-pointer">
                                    @foreach($categories as $c)
                                    <option value="{{ $c->id }}">{{ $categoryDisplayName($c->name) }}</option>
                                    @endforeach
                                </select>
                                <i class="fa-solid fa-chevron-down text-[10px] text-[#7A6A65] pointer-events-none absolute right-4 top-1/2 -translate-y-1/2"></i>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Harga (Rp)</label>
                            <input type="number" name="price" x-model="form.price" min="1000" required placeholder="250000"
                                class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] placeholder:text-[#B5A69E] focus:outline-none transition">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5"
                                x-text="isEdit ? 'Stok' : 'Stok Awal'"></label>
                            <input type="number" name="stock" x-model="form.stock" min="0" required placeholder="20"
                                class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] placeholder:text-[#B5A69E] focus:outline-none transition">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5">Berat (gram)</label>
                            <input type="number" step="0.1" min="0.1" name="weight_gram" x-model="form.weight_gram" required placeholder="100"
                                class="w-full h-11 bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 text-xs sm:text-sm text-[#231012] placeholder:text-[#B5A69E] focus:outline-none transition">
                        </div>
                    </div>

                    <!-- Deskripsi Produk -->
                    <div>
                        <label class="block text-[11px] font-bold text-[#3A1E21] mb-1.5"
                            x-text="isEdit ? 'Deskripsi' : 'Deskripsi Produk'"></label>
                        <textarea name="description" x-model="form.description" rows="3" required
                            placeholder="Jelaskan bahan, ukuran, dan keunggulan produk UMKM Anda..."
                            class="w-full bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[12px] px-4 py-3 text-xs sm:text-sm text-[#231012] placeholder:text-[#B5A69E] focus:outline-none transition resize-none leading-relaxed"></textarea>
                    </div>

                    <!-- Tombol Aksi Modal (Kanan Bawah: Batal & Simpan / Simpan Perubahan) -->
                    <div class="flex justify-end items-center gap-2.5 pt-3 border-t border-[#F2E9E1]">
                        <button type="button" @click="modalOpen = false"
                            class="px-5 py-2.5 rounded-full border border-[#DFD2C9] hover:bg-[#FAF5F0] text-xs font-semibold text-[#5C4A3E] cursor-pointer transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-6 py-2.5 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold shadow-[0_6px_16px_rgba(104,11,22,0.28)] cursor-pointer transition">
                            <span x-text="isEdit ? 'Simpan Perubahan' : 'Simpan'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>


        {{-- =====================================================================
         5. POP-UP MODAL DETAIL PRODUK (TERMASUK TOGGLE STATUS AKTIF/NONAKTIF)
    ===================================================================== --}}
        <div x-show="detailItem"
            x-cloak
            x-transition.opacity.duration.200ms
            @click.self="detailItem = null"
            class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">

            <div class="bg-white w-full max-w-md rounded-[24px] shadow-2xl border border-[#EFE5DC] overflow-hidden">
                <template x-if="detailItem">
                    <div>
                        <div class="relative h-52 bg-[#F4EBE5]">
                            <img :src="detailItem.image_url" :alt="detailItem.name" class="w-full h-full object-cover">
                            <button type="button" @click="detailItem = null"
                                class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-white/90 hover:bg-white text-[#680B16] shadow flex items-center justify-center cursor-pointer">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                            <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full text-[10px] font-bold shadow-sm"
                                :class="detailItem.is_active ? 'bg-[#216E4E] text-white' : 'bg-stone-200 text-stone-700'"
                                x-text="detailItem.is_active ? 'Aktif Dijual' : 'Tidak Aktif'"></span>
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
                                    <div class="text-[10px] text-[#8E7D78]">Berat</div>
                                    <div class="font-extrabold text-[#231012] mt-0.5" x-text="detailItem.weight_gram + ' gr'"></div>
                                </div>
                            </div>

                            <p class="text-[#5C4A3E] leading-relaxed" x-text="detailItem.description"></p>

                            <div class="pt-3 border-t border-[#F2E9E1] flex items-center justify-between gap-2">
                                <!-- Form Toggle Aktif / Nonaktif -->
                                <form :action="detailItem.toggle_url" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="px-4 py-2 rounded-full border border-[#DFD2C9] hover:border-[#680B16] text-[#5C4A3E] hover:text-[#680B16] font-bold cursor-pointer transition"
                                        x-text="detailItem.is_active ? 'Nonaktifkan' : 'Aktifkan Produk'"></button>
                                </form>

                                <button type="button"
                                    @click="let id = detailItem.id; detailItem = null; openEdit(id);"
                                    class="px-5 py-2 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white font-bold shadow cursor-pointer transition">
                                    Edit Produk
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>


        {{-- =====================================================================
         6. POP-UP KONFIRMASI HAPUS PRODUK
    ===================================================================== --}}
        <div x-show="deleteItem"
            x-cloak
            x-transition.opacity.duration.200ms
            @click.self="deleteItem = null"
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
                            <button type="button" @click="deleteItem = null"
                                class="px-5 py-2.5 rounded-full border border-[#DFD2C9] hover:bg-[#FAF5F0] text-xs font-semibold text-[#5C4A3E] cursor-pointer transition">
                                Batal
                            </button>
                            <form :action="deleteItem.delete_url" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-5 py-2.5 rounded-full bg-[#B91C1C] hover:bg-[#991B1B] text-white text-xs font-bold shadow cursor-pointer transition">
                                    Ya, Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </template>
            </div>
        </div>

    </div>

    <!-- Script Alpine.js untuk mengelola pop-up Tambah, Detail, Edit, & Hapus Produk -->
    <script>
        function productManager() {
            const cfgEl = document.getElementById('product-manager-config');
            const listEl = document.getElementById('product-list-json');
            let cfg = {
                firstCategoryId: 1,
                storeUrl: ''
            };
            let items = {};

            try {
                if (cfgEl) cfg = JSON.parse(cfgEl.textContent || '{}');
                if (listEl) items = JSON.parse(listEl.textContent || '{}');
            } catch (e) {}

            const defaultForm = function() {
                return {
                    name: '',
                    sku: '',
                    category_id: cfg.firstCategoryId || 1,
                    price: '',
                    stock: '',
                    weight_gram: '',
                    material: 'Emas 18K & Mutiara',
                    purity_karat: '18K',
                    certificate_code: '',
                    description: '',
                    image_name: ''
                };
            };

            return {
                items: items,
                modalOpen: false,
                isEdit: false,
                fileName: '',
                previewUrl: '',
                formAction: cfg.storeUrl || '',
                form: defaultForm(),
                detailItem: null,
                deleteItem: null,

                openCreate() {
                    this.isEdit = false;
                    this.fileName = '';
                    this.previewUrl = '';
                    this.formAction = cfg.storeUrl || '';
                    this.form = defaultForm();
                    this.modalOpen = true;
                },
                openEdit(id) {
                    const p = this.items[id];
                    if (!p) return;
                    this.isEdit = true;
                    this.fileName = '';
                    this.previewUrl = p.image_url || '';
                    this.formAction = p.update_url;
                    this.form = {
                        ...p
                    };
                    this.modalOpen = true;
                },
                openDetail(id) {
                    this.detailItem = this.items[id] || null;
                },
                openDelete(id) {
                    this.deleteItem = this.items[id] || null;
                },
                closeAllModals() {
                    this.modalOpen = false;
                    this.detailItem = null;
                    this.deleteItem = null;
                },
                onImageSelected(event) {
                    const file = event.target.files && event.target.files[0];
                    if (!file) return;
                    this.fileName = file.name;
                    if (file.type.startsWith('image/')) {
                        this.previewUrl = URL.createObjectURL(file);
                    }
                }
            };
        }
    </script>
    @endsection