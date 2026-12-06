{{-- Menggunakan kerangka Sidebar & Header Seller dari resources/views/layouts/reseller.blade.php --}}
@extends('layouts.reseller')

{{-- Judul, subjudul, & tombol periode + Lihat Laporan + Export di kanan header (persis desain Figma) --}}
@section('page_title', 'Laporan Penjualan Toko')
@section('page_subtitle', 'Ringkasan omzet, grafik penjualan, dan pratinjau dokumen laporan resmi milik ' . $store->store_name)

@section('header_actions')
<div class="flex flex-wrap items-center gap-2.5 text-xs">
    <!-- Switcher Periode: Harian | Mingguan | Bulanan -->
    <div class="inline-flex items-center bg-[#F4EAE4] p-1 rounded-full">
        @foreach(['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan'] as $k => $lbl)
        <a href="{{ route('reseller.reports', ['period' => $k]) }}"
            class="px-4 py-1.5 rounded-full transition {{ $period === $k ? 'bg-[#680B16] text-white font-bold shadow-sm' : 'text-[#5C4A3E] hover:text-[#680B16] font-semibold' }}">
            {{ $lbl }}
        </a>
        @endforeach
    </div>

    <!-- Tombol Putih Outline: Lihat Laporan (PDF Resmi) -->
    <a href="{{ route('reseller.reports.pdf', ['period' => $period]) }}"
        target="_blank"
        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white border border-[#3A050C]/35 hover:border-[#680B16] hover:bg-[#FAF5F0] text-[#231012] font-bold transition">
        <i class="fa-regular fa-file-lines text-xs"></i>
        <span>Lihat Laporan</span>
    </a>

    <!-- Tombol Marun Pekat: Export (Excel Resmi) -->
    <a href="{{ route('reseller.reports.excel', ['period' => $period]) }}"
        class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white font-bold shadow-[0_6px_14px_rgba(104,11,22,0.25)] transition">
        <i class="fa-solid fa-download text-xs"></i>
        <span>Export</span>
    </a>
</div>
@endsection

@section('content')

@php
/*
|--------------------------------------------------------------------------
| 1. HITUNG ULANG DATA LAPORAN MURNI DARI PRODUK REAL (TANPA DATA DUMMY)
|--------------------------------------------------------------------------
| Menyaring transaksi lunas pada periode terpilih agar hanya pesanan yang
| berisi produk berfoto upload seller (!empty($it->product?->image)) yang
| masuk ke kartu KPI, grafik tren, produk terlaris, & tabel dokumen laporan.
*/
$categoryDisplayName = function (?string $name) {
$lower = strtolower($name ?? '');
if (str_contains($lower, 'kalung') || str_contains($lower, 'necklace')) return 'Necklace';
if (str_contains($lower, 'cincin') || str_contains($lower, 'ring')) return 'Rings';
if (str_contains($lower, 'anting') || str_contains($lower, 'earring')) return 'Earrings';
if (str_contains($lower, 'gelang') || str_contains($lower, 'bracelet')) return 'Bracelet';
return $name ?: 'Perhiasan';
};

$paidQuery = \App\Models\Order::with(['items.product.category'])
->where('store_id', $store->id)
->where('payment_status', 'paid');

if ($period === 'daily') {
$paidQuery->whereDate('created_at', today());
} elseif ($period === 'weekly') {
$paidQuery->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
} else {
$paidQuery->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month);
}

$realPaidOrders = $paidQuery->get()
->filter(fn ($o) => $o->items->contains(fn ($it) => !empty($it->product?->image)))
->values();

$realGrossSales = $realPaidOrders->sum('subtotal');
$realCommissionSum = $realPaidOrders->sum('commission_amount');
$realDiscountSum = $realPaidOrders->sum('store_discount');
$realNetIncome = max(0, $realGrossSales - $realCommissionSum - $realDiscountSum);
$realCompletedCount = $realPaidOrders->where('status', 'completed')->count();
$realCompletionRate = $realPaidOrders->count() > 0
? round(($realCompletedCount / $realPaidOrders->count()) * 100, 1)
: 0;

// Rekap produk terjual real untuk daftar Produk Terlaris & tabel Preview Dokumen
$realProductMap = [];
$realTotalQtySold = 0;
foreach ($realPaidOrders as $o) {
foreach ($o->items as $it) {
if (empty($it->product?->image)) continue;
$realTotalQtySold += $it->quantity;
$pid = $it->product_id;
if (!isset($realProductMap[$pid])) {
$realProductMap[$pid] = [
'name' => $it->product_name,
'category' => $categoryDisplayName($it->product->category->name ?? null),
'qty' => 0,
'price' => $it->price,
'subtotal' => 0,
'image' => $it->product->image,
];
}
$realProductMap[$pid]['qty'] += $it->quantity;
$realProductMap[$pid]['subtotal'] += $it->subtotal;
}
}
$realProductRows = array_values($realProductMap);
usort($realProductRows, fn ($a, $b) => $b['subtotal'] <=> $a['subtotal']);

    // Jumlah kategori aktif real dari produk berfoto milik toko
    $realActiveCategoriesCount = \App\Models\Product::where('store_id', $store->id)
    ->whereNotNull('image')
    ->where('image', '!=', '')
    ->where('is_active', true)
    ->distinct('category_id')
    ->count('category_id');

    // Data 4 minggu terakhir (Mg 1 s/d Mg 4) murni dari pesanan produk real
    $realWeeks = [];
    for ($w = 3; $w >= 0; $w--) {
    $start = now()->subWeeks($w)->startOfWeek();
    $end = now()->subWeeks($w)->endOfWeek();
    $val = (int) \App\Models\Order::with('items.product')
    ->where('store_id', $store->id)
    ->where('payment_status', 'paid')
    ->whereBetween('created_at', [$start, $end])
    ->get()
    ->filter(fn ($o) => $o->items->contains(fn ($it) => !empty($it->product?->image)))
    ->sum('subtotal');
    $realWeeks[] = [
    'label' => 'Mg ' . (4 - $w),
    'value' => $val,
    ];
    }
    $realMaxWeek = max(1, collect($realWeeks)->max('value'));

    // Warna 4 batang grafik sesuai gradasi desain Figma
    $barColors = ['#F4E1E4', '#F1DADF', '#9A5B63', '#680B16'];

    // Kode ID Reseller resmi toko
    $umkmIdCode = '#RSL-' . ($store->created_at ? $store->created_at->format('Y') : date('Y')) . '-' . str_pad($store->id, 3, '0', STR_PAD_LEFT);
    @endphp

    <div class="space-y-6">

        {{-- =====================================================================
         1. EMPAT KARTU KPI RINGKASAN PENJUALAN (SESUAI DESAIN FIGMA)
    ===================================================================== --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            <!-- Kartu 1: Total Penjualan (Gross) — Marun Pekat -->
            <div class="bg-gradient-to-br from-[#680B16] to-[#520812] text-white rounded-[20px] p-6 shadow-[0_12px_28px_rgba(92,10,20,0.22)] card-hover">
                <div class="text-xs font-medium text-[#F3D8DA]/90">Total Penjualan (Gross)</div>
                <div class="text-2xl font-extrabold mt-2 tracking-tight">
                    Rp {{ number_format($realGrossSales, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-[#E9B4B8] mt-1.5 font-medium">
                    Periode {{ $periodLabel }}
                </div>
            </div>

            <!-- Kartu 2: Pendapatan Bersih — Hijau -->
            <div class="bg-white rounded-[20px] border border-[#EFE5DC] p-6 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover">
                <div class="text-xs font-medium text-[#7A6A65]">Pendapatan Bersih</div>
                <div class="text-2xl font-extrabold text-[#216E4E] mt-2 tracking-tight">
                    Rp {{ number_format($realNetIncome, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-[#8E7D78] mt-1.5">
                    Setelah biaya platform
                </div>
            </div>

            <!-- Kartu 3: Jumlah Produk Terjual -->
            <div class="bg-white rounded-[20px] border border-[#EFE5DC] p-6 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover">
                <div class="text-xs font-medium text-[#7A6A65]">Jumlah Produk Terjual</div>
                <div class="text-2xl font-extrabold text-[#231012] mt-2 tracking-tight">
                    {{ $realTotalQtySold }} pcs
                </div>
                <div class="text-[11px] text-[#8E7D78] mt-1.5">
                    Dari {{ $realActiveCategoriesCount }} kategori aktif
                </div>
            </div>

            <!-- Kartu 4: Jumlah Pesanan Selesai -->
            <div class="bg-white rounded-[20px] border border-[#EFE5DC] p-6 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover">
                <div class="text-xs font-medium text-[#7A6A65]">Jumlah Pesanan Selesai</div>
                <div class="text-2xl font-extrabold text-[#231012] mt-2 tracking-tight">
                    {{ $realCompletedCount }} pesanan
                </div>
                <div class="text-[11px] text-[#8E7D78] mt-1.5">
                    Tingkat selesai {{ $realCompletionRate }}%
                </div>
            </div>

        </section>


        {{-- =====================================================================
         2. GRAFIK TREN PENDAPATAN (KIRI 8 KOLOM) & PRODUK TERLARIS (KANAN 4 KOLOM)
    ===================================================================== --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <!-- KIRI: Kartu Grafik Batang Tren Pendapatan (Mg 1 s/d Mg 4) -->
            <div class="lg:col-span-8 bg-white rounded-[22px] border border-[#EFE5DC] p-6 sm:p-7 shadow-[0_12px_32px_rgba(58,5,12,0.07)] flex flex-col justify-between">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
                    <h2 class="font-extrabold text-base text-[#231012] tracking-tight">
                        Grafik Tren Pendapatan
                    </h2>
                    <span class="text-xs text-[#8E7D78] font-medium">
                        {{ now()->subWeeks(3)->translatedFormat('F') }} – {{ now()->translatedFormat('F Y') }}
                    </span>
                </div>

                <div>
                    <!-- 4 Batang Vertikal Gradasi Blush ke Marun Pekat -->
                    <div class="grid grid-cols-4 gap-4 sm:gap-5 items-end h-48 pt-4 border-b border-[#EFE5DC]">
                        @foreach($realWeeks as $i => $w)
                        @php
                        $barHeight = $w['value'] > 0
                        ? max(24, round(($w['value'] / $realMaxWeek) * 100))
                        : 14;
                        @endphp
                        <div class="h-full flex flex-col justify-end group relative">
                            <!-- Tooltip Nominal Saat Kursor Diarahkan -->
                            <div class="opacity-0 group-hover:opacity-100 pointer-events-none transition absolute -top-7 left-1/2 -translate-x-1/2 bg-[#231012] text-white text-[10px] font-bold px-2.5 py-1 rounded-full whitespace-nowrap shadow">
                                Rp {{ number_format($w['value'], 0, ',', '.') }}
                            </div>
                            <div class="w-full rounded-t-[14px] transition-all duration-500"
                                style="height: {{ $barHeight }}%; background-color: {{ $barColors[$i] }};"></div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Label Minggu di Bawah Batang -->
                    <div class="grid grid-cols-4 gap-4 sm:gap-5 text-center text-xs pt-3">
                        @foreach($realWeeks as $i => $w)
                        <span class="{{ $i === 3 ? 'font-extrabold text-[#231012]' : 'font-medium text-[#7A6A65]' }}">
                            {{ $w['label'] }}
                        </span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- KANAN: Kartu Daftar 3 Produk Terlaris Real -->
            <div class="lg:col-span-4 bg-white rounded-[22px] border border-[#EFE5DC] p-6 shadow-[0_12px_32px_rgba(58,5,12,0.07)] space-y-3.5">
                <h2 class="font-extrabold text-base text-[#231012] tracking-tight">
                    Produk Terlaris
                </h2>

                <div class="space-y-3">
                    @forelse(array_slice($realProductRows, 0, 3) as $row)
                    <div class="bg-[#F6ECE7] rounded-[16px] p-3.5 flex items-center gap-3.5 text-xs">
                        <div class="w-11 h-11 rounded-[12px] bg-white border border-[#EFE5DC] overflow-hidden shrink-0">
                            <img src="{{ asset('storage/' . $row['image']) }}"
                                alt="{{ $row['name'] }}"
                                class="w-full h-full object-cover">
                        </div>
                        <div class="min-w-0">
                            <div class="font-extrabold text-[#231012] truncate">
                                {{ $row['name'] }}
                            </div>
                            <div class="text-[11px] text-[#7A6A65] mt-0.5">
                                {{ $row['qty'] }} terjual • Rp {{ number_format($row['subtotal'], 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="py-10 text-center text-xs text-[#8E7D78]">
                        Belum ada produk terjual pada periode ini.
                    </div>
                    @endforelse
                </div>
            </div>

        </section>


        {{-- =====================================================================
         3. PREVIEW DOKUMEN LAPORAN PENJUALAN RESMI (PERSIS BAGIAN BAWAH FIGMA)
    ===================================================================== --}}
        <section id="preview-dokumen-laporan" class="bg-white rounded-[24px] border border-[#EFE5DC] p-7 sm:p-8 shadow-[0_14px_34px_rgba(58,5,12,0.08)] space-y-6">

            <!-- Header Dokumen Resmi -->
            <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b-2 border-[#680B16]">
                <!-- Kiri: Logo Toko + Identitas Dokumen -->
                <div class="flex items-center gap-4 min-w-0">
                    <div class="w-12 h-12 rounded-[14px] bg-[#F4EAE4] border border-[#E5D7CE] flex items-center justify-center font-extrabold text-[#680B16] overflow-hidden shrink-0">
                        @if(!empty($store->logo))
                        <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->store_name }}" class="w-full h-full object-cover">
                        @elseif(!empty($store->store_photo))
                        <img src="{{ asset('storage/' . $store->store_photo) }}" alt="{{ $store->store_name }}" class="w-full h-full object-cover">
                        @else
                        <span>{{ strtoupper(substr($store->store_name, 0, 1)) }}</span>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <div class="text-[10px] font-extrabold tracking-[0.1em] text-[#9E424F] uppercase">
                            PREVIEW DOKUMEN LAPORAN PENJUALAN
                        </div>
                        <h2 class="text-base sm:text-lg font-extrabold text-[#231012] mt-0.5 leading-snug">
                            LAPORAN PENJUALAN TOKO — {{ strtoupper($store->store_name) }}
                        </h2>
                        <div class="text-[11px] text-[#7A6A65] mt-0.5">
                            ID Reseller: {{ $umkmIdCode }} • Periode: {{ $periodLabel }}
                        </div>
                    </div>
                </div>

                <!-- Kanan: No. Dokumen, Tanggal Cetak, & Tombol Marun Export Laporan -->
                <div class="flex flex-wrap items-center gap-4">
                    <div class="text-right text-[11px]">
                        <div class="font-extrabold text-[#231012]">No. Dokumen: {{ $docNumber }}</div>
                        <div class="text-[#8E7D78] mt-0.5">Dicetak: {{ now()->format('j M Y, H:i') }} WIB</div>
                    </div>
                    <a href="{{ route('reseller.reports.excel', ['period' => $period]) }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold shadow-[0_6px_16px_rgba(104,11,22,0.28)] transition shrink-0">
                        <i class="fa-solid fa-download text-xs"></i>
                        <span>Export Laporan</span>
                    </a>
                </div>
            </div>

            <!-- Tabel Rincian Penjualan Produk Real -->
            <div class="overflow-x-auto rounded-[16px] border border-[#EFE5DC]">
                <table class="w-full text-xs text-left border-collapse min-w-[640px]">
                    <thead>
                        <tr class="bg-[#F5ECE7] text-[#5C4A3E] border-b border-[#EFE5DC]">
                            <th class="px-5 py-3.5 font-bold">No</th>
                            <th class="px-4 py-3.5 font-bold">Nama Produk</th>
                            <th class="px-4 py-3.5 font-bold">Kategori</th>
                            <th class="px-4 py-3.5 font-bold">Terjual</th>
                            <th class="px-4 py-3.5 font-bold text-right">Harga Satuan</th>
                            <th class="px-5 py-3.5 font-bold text-right">Subtotal Penjualan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0E6DE]">
                        @forelse($realProductRows as $idx => $r)
                        <tr class="hover:bg-[#FDFBF9] transition">
                            <td class="px-5 py-3.5 text-[#7A6A65]">{{ $idx + 1 }}</td>
                            <td class="px-4 py-3.5 font-bold text-[#231012]">{{ $r['name'] }}</td>
                            <td class="px-4 py-3.5 text-[#7A6A65]">{{ $r['category'] }}</td>
                            <td class="px-4 py-3.5 text-[#5C4A3E]">{{ $r['qty'] }} pcs</td>
                            <td class="px-4 py-3.5 text-right text-[#5C4A3E] whitespace-nowrap">
                                Rp {{ number_format($r['price'], 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 text-right font-extrabold text-[#231012] whitespace-nowrap">
                                Rp {{ number_format($r['subtotal'], 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-[#8E7D78]">
                                Belum ada penjualan produk real pada periode ini.
                            </td>
                        </tr>
                        @endforelse

                        <!-- Baris Ringkasan Total Penjualan Kotor & Pendapatan Bersih -->
                        <tr class="bg-[#F5ECE7]/80 font-extrabold text-[#231012]">
                            <td colspan="5" class="px-5 py-3.5 text-right">Total Penjualan Kotor (Gross)</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                Rp {{ number_format($realGrossSales, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr class="bg-[#F5ECE7] font-extrabold text-[#680B16]">
                            <td colspan="5" class="px-5 py-3.5 text-right">Total Pendapatan Bersih Seller</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                Rp {{ number_format($realNetIncome, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer Pengesahan Dokumen -->
            <div class="flex flex-wrap justify-between items-end gap-6 pt-4 text-xs">
                <p class="text-[11px] text-[#7A6A65]">
                    Catatan: Data bersumber langsung dari pesanan berstatus <strong class="text-[#231012]">Selesai</strong> / lunas milik toko.
                </p>
                <div class="text-right min-w-[200px]">
                    <div class="text-[11px] text-[#7A6A65]">
                        {{ $store->city }}, {{ now()->translatedFormat('j F Y') }}
                    </div>
                    <div class="h-10"></div>
                    <div class="font-extrabold text-[#231012]">{{ auth()->user()->name }}</div>
                    <div class="text-[11px] text-[#7A6A65] mt-0.5">Pemilik {{ $store->store_name }}</div>
                </div>
            </div>

        </section>

    </div>
    @endsection