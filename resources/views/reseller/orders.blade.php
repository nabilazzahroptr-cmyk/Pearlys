{{-- Menggunakan kerangka Sidebar & Header Seller dari resources/views/layouts/reseller.blade.php --}}
@extends('layouts.reseller')

@php
/*
|--------------------------------------------------------------------------
| 1. SUBJUDUL DINAMIS SESUAI TAB STATUS PESANAN (PERSIS DESAIN FIGMA)
|--------------------------------------------------------------------------
*/
$pageSubtitles = [
'pending_payment' => 'Terima pesanan baru yang masuk dan terbitkan nomor resi pengiriman',
'processing' => 'Proses pesanan masuk, terbitkan barcode resi, kemas siap kirim, hingga lacak pengiriman',
'ready_to_ship' => 'Pesanan selesai dikemas dan siap diserahkan ke kurir ekspedisi',
'shipped' => 'Pantau status pengiriman kurir untuk pesanan yang sedang dalam perjalanan',
'completed' => 'Daftar pesanan yang telah selesai diterima oleh pembeli',
'cancelled' => 'Daftar pesanan yang dibatalkan oleh pembeli atau sistem',
];
$currentSubtitle = $pageSubtitles[$status] ?? 'Proses pesanan masuk, terbitkan barcode resi, kemas siap kirim, hingga lacak pengiriman';

/*
|--------------------------------------------------------------------------
| 2. FILTER PESANAN REAL (MENYEMBUNYIKAN SEMUA PESANAN DUMMY TANPA PRODUK FOTO)
|--------------------------------------------------------------------------
| Hanya pesanan yang berisi produk real (sudah diunggah fotonya oleh Seller)
| yang ditampilkan di tabel dan dihitung pada setiap tab status.
*/
$realOrders = collect($orders ?? [])->filter(function ($order) {
return $order->items->contains(fn ($it) => !empty($it->product?->image));
})->values();

// Hitung ulang jumlah real per status murni dari pesanan produk berfoto
$allRealStoreOrders = \App\Models\Order::with('items.product')
->where('store_id', $store->id)
->get()
->filter(fn ($order) => $order->items->contains(fn ($it) => !empty($it->product?->image)));

$realCounts = [
'pending_payment' => $allRealStoreOrders->where('status', 'pending_payment')->count(),
'processing' => $allRealStoreOrders->where('status', 'processing')->count(),
'ready_to_ship' => $allRealStoreOrders->where('status', 'ready_to_ship')->count(),
'shipped' => $allRealStoreOrders->where('status', 'shipped')->count(),
'completed' => $allRealStoreOrders->where('status', 'completed')->count(),
'cancelled' => $allRealStoreOrders->where('status', 'cancelled')->count(),
];

/*
|--------------------------------------------------------------------------
| 3. PEMETAAN LABEL STATUS & WARNA BADGE BAHASA INDONESIA
|--------------------------------------------------------------------------
*/
$statusMeta = function (string $st) {
return match ($st) {
'pending_payment' => ['short' => 'Pesanan Masuk', 'upper' => 'PESANAN MASUK', 'badge' => 'bg-[#F7E5E7] text-[#8E2A37]'],
'processing' => ['short' => 'Diproses', 'upper' => 'DIPROSES', 'badge' => 'bg-[#F7ECC8] text-[#7A5912]'],
'ready_to_ship' => ['short' => 'Siap Kirim', 'upper' => 'SIAP KIRIM (DIKEMAS)', 'badge' => 'bg-[#F7ECC8] text-[#7A5912]'],
'shipped' => ['short' => 'Dikirim', 'upper' => 'DIKIRIM • DALAM PERJALANAN', 'badge' => 'bg-[#F7E5E7] text-[#8E2A37]'],
'completed' => ['short' => 'Selesai', 'upper' => 'SELESAI', 'badge' => 'bg-[#E6F4EC] text-[#216E4E]'],
'cancelled' => ['short' => 'Dibatalkan', 'upper' => 'DIBATALKAN', 'badge' => 'bg-stone-200 text-stone-600'],
default => ['short' => ucfirst(str_replace('_', ' ', $st)), 'upper' => strtoupper(str_replace('_', ' ', $st)), 'badge' => 'bg-stone-100 text-stone-600'],
};
};

// Format metode pembayaran singkat (QRIS, Transfer Bank, dll)
$formatPayment = function (?string $method) {
$lower = strtolower($method ?? '');
if (str_contains($lower, 'qris')) return 'QRIS';
return $method ?: 'QRIS';
};

// Format alamat pengiriman lengkap dari address_snapshot
$formatAddress = function ($snap) {
$parts = array_filter([
$snap['landmark'] ?? null,
!empty($snap['house_number']) ? ('No. ' . $snap['house_number']) : null,
$snap['village'] ?? null,
$snap['district'] ?? null,
$snap['city'] ?? null,
$snap['postal_code'] ?? null,
]);
return implode(', ', $parts) ?: '-';
};

/*
|--------------------------------------------------------------------------
| 4. PAYLOAD JSON PESANAN REAL UNTUK PANEL DETAIL KANAN & MODAL BARCODE
|--------------------------------------------------------------------------
*/
$ordersPayload = $realOrders->map(function ($o) use ($statusMeta, $formatPayment, $formatAddress) {
$meta = $statusMeta($o->status);
$firstItem = $o->items->first();
$firstImg = ($firstItem && $firstItem->product && $firstItem->product->image)
? asset('storage/' . $firstItem->product->image)
: '';
$totalGram = $o->items->sum(fn ($it) => (float) ($it->product->weight_gram ?? 5) * $it->quantity);
$weightStr = rtrim(rtrim(number_format($totalGram, 1, '.', ''), '0'), '.') . ' gr';

return [
'id' => $o->id,
'order_number' => $o->order_number,
'customer' => $o->user->name ?? 'Pembeli',
'phone' => $o->address_snapshot['phone'] ?? ($o->user->phone ?? '-'),
'address' => $formatAddress($o->address_snapshot ?? []),
'city' => $o->address_snapshot['city'] ?? '',
'courier' => $o->courier ?: 'J&T Express',
'resi' => $o->tracking_number ?: ('PRL-RESI-' . date('Y') . str_pad($o->id, 4, '0', STR_PAD_LEFT)),
'subtotal_fmt' => 'Rp ' . number_format($o->subtotal, 0, ',', '.'),
'payment_method' => $formatPayment($o->payment_method),
'status' => $o->status,
'status_upper' => $meta['upper'],
'created_at' => $o->created_at ? ($o->created_at->format('d M Y, H:i') . ' WIB') : '',
'shipped_at' => $o->shipped_at ? ($o->shipped_at->format('d M Y, H:i') . ' WIB') : '',
'items_text' => $o->items->map(fn ($it) => $it->quantity . '× ' . $it->product_name)->join(', '),
'first_image' => $firstImg,
'total_weight' => $weightStr,
'accept_url' => route('reseller.orders.accept', $o->id),
'ready_url' => route('reseller.orders.ready', $o->id),
'ship_url' => route('reseller.orders.ship', $o->id),
'complete_url' => route('reseller.orders.complete', $o->id),
'label_url' => route('reseller.orders.label', $o->id),
];
})->keyBy('id');

$ordersConfig = [
'orders' => $ordersPayload,
'firstId' => $realOrders->first()->id ?? null,
];

// Tabel 7 kolom penuh dipakai pada tab Pesanan Masuk / Diproses / Semua; 4 kolom ringkas pada Siap Kirim / Dikirim / Selesai / Dibatalkan
$isDetailedTable = in_array($status, ['all', 'pending_payment', 'processing']);
@endphp

{{-- Judul, subjudul dinamis, & badge Isolasi Toko di kanan header --}}
@section('page_title', 'Kelola Pesanan & Pengiriman')
@section('page_subtitle', $currentSubtitle)

@section('header_actions')
<span class="px-4 py-2 rounded-full bg-[#F3E7C6] text-[#6E5111] text-xs font-bold">
    Isolasi Toko: {{ $store->store_name }}
</span>
@endsection

@section('content')

<!-- Data JSON pesanan real untuk panel detail & pop-up barcode (aman dari formatter editor) -->
<script id="orders-data-json" type="application/json">
    @json($ordersConfig)
</script>

<div x-data="ordersPage()" @keydown.escape.window="barcodeModal = false" class="space-y-5">

    {{-- =====================================================================
         1. BAR TAB STATUS PESANAN & KOLOM PENCARIAN NO. PESANAN / RESI
    ===================================================================== --}}
    <section class="flex flex-wrap items-center justify-between gap-3">
        <!-- Kiri: 6 Tab Status Pesanan -->
        <div class="flex flex-wrap items-center gap-2 text-xs">
            @foreach([
            'pending_payment' => 'Pesanan Masuk',
            'processing' => 'Diproses',
            'ready_to_ship' => 'Siap Kirim',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            ] as $stKey => $stLabel)
            @php $cnt = $realCounts[$stKey] ?? 0; @endphp
            <a href="{{ route('reseller.orders', ['status' => $stKey, 'q' => $q]) }}"
                class="px-4 py-2 rounded-full border transition {{ $status === $stKey ? 'bg-[#680B16] text-white border-[#680B16] font-bold shadow-sm' : 'bg-white text-[#5C4A3E] border-[#E6DACF] hover:bg-[#FAF5F0] font-semibold' }}">
                {{ $stLabel }}@if($stKey !== 'cancelled' || $cnt > 0) ({{ $cnt }})@endif
            </a>
            @endforeach
        </div>

        <!-- Kanan: Pencarian Nomor Pesanan atau Nomor Resi -->
        <form method="GET" action="{{ route('reseller.orders') }}" class="relative w-full sm:w-64">
            <input type="hidden" name="status" value="{{ $status }}">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-[#8E7D78] text-xs"></i>
            <input type="text"
                name="q"
                value="{{ $q }}"
                placeholder="Cari no. pesanan / resi..."
                class="w-full bg-white border border-[#E6DACF] focus:border-[#680B16] rounded-full pl-9 pr-4 py-2 text-xs text-[#231012] placeholder:text-[#9A8B86] focus:outline-none transition">
        </form>
    </section>


    {{-- =====================================================================
         2. LAYOUT 2 KOLOM: TABEL PESANAN (KIRI) & PANEL DETAIL PESANAN (KANAN)
    ===================================================================== --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KIRI (7 KOLOM): Tabel Pesanan Real -->
        <div class="lg:col-span-7 bg-white rounded-[22px] border border-[#EFE5DC] shadow-[0_12px_32px_rgba(58,5,12,0.07)] overflow-hidden">
            @if($realOrders->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse">
                    <!-- Header Tabel Warna Blush Lembut -->
                    <thead>
                        <tr class="bg-[#F5ECE7] text-[#5C4A3E] border-b border-[#EFE5DC]">
                            @if($isDetailedTable)
                            <th class="px-4 py-4 font-bold whitespace-nowrap">ID Pesanan</th>
                            <th class="px-3 py-4 font-bold">Nama</th>
                            <th class="px-3 py-4 font-bold">Produk</th>
                            <th class="px-3 py-4 font-bold whitespace-nowrap">Metode Bayar</th>
                            <th class="px-3 py-4 font-bold whitespace-nowrap">Total</th>
                            <th class="px-3 py-4 font-bold">Status</th>
                            <th class="px-4 py-4 font-bold">Alamat</th>
                            @else
                            <th class="px-5 py-4 font-bold">Pesanan &amp; Customer</th>
                            <th class="px-4 py-4 font-bold">Produk</th>
                            <th class="px-4 py-4 font-bold">Total</th>
                            <th class="px-5 py-4 font-bold">Status</th>
                            @endif
                        </tr>
                    </thead>

                    <!-- Baris Pesanan Real (klik baris untuk menampilkan detail di panel kanan) -->
                    <tbody class="divide-y divide-[#F0E6DE]">
                        @foreach($realOrders as $o)
                        @php
                        $meta = $statusMeta($o->status);
                        $itemsSummary = $o->items->map(fn ($it) => $it->quantity . '× ' . $it->product_name)->join(', ');
                        $shortAddress = $formatAddress($o->address_snapshot ?? []);
                        @endphp
                        <tr @click="selectOrder({{ $o->id }})"
                            :class="active && active.id === {{ $o->id }} ? 'bg-[#FDF5F6]' : 'hover:bg-[#FDFBF9]'"
                            class="cursor-pointer transition align-middle">

                            @if($isDetailedTable)
                            <td class="px-4 py-4 font-extrabold text-[#680B16] whitespace-nowrap">
                                #{{ $o->order_number }}
                            </td>
                            <td class="px-3 py-4 font-semibold text-[#231012]">
                                {{ $o->user->name ?? 'Pembeli' }}
                            </td>
                            <td class="px-3 py-4 text-[#5C4A3E] max-w-[140px]">
                                <span class="line-clamp-2">{{ $itemsSummary }}</span>
                            </td>
                            <td class="px-3 py-4 text-[#5C4A3E] whitespace-nowrap">
                                {{ $formatPayment($o->payment_method) }}
                            </td>
                            <td class="px-3 py-4 font-extrabold text-[#231012] whitespace-nowrap">
                                Rp {{ number_format($o->subtotal, 0, ',', '.') }}
                            </td>
                            <td class="px-3 py-4 whitespace-nowrap">
                                <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold {{ $meta['badge'] }}">
                                    {{ $meta['short'] }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-[#7A6A65] max-w-[140px]">
                                <span class="line-clamp-2">{{ $shortAddress }}</span>
                            </td>
                            @else
                            <td class="px-5 py-4">
                                <div class="font-extrabold text-[#231012]">#{{ $o->order_number }}</div>
                                <div class="text-[11px] text-[#7A6A65] mt-0.5">
                                    {{ $o->user->name ?? 'Pembeli' }} • {{ $o->created_at->format('d M Y') }}
                                </div>
                            </td>
                            <td class="px-4 py-4 text-[#5C4A3E] max-w-[180px]">
                                <span class="line-clamp-2">{{ $itemsSummary }}</span>
                            </td>
                            <td class="px-4 py-4 font-extrabold text-[#231012] whitespace-nowrap">
                                Rp {{ number_format($o->subtotal, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold {{ $meta['badge'] }}">
                                    {{ $meta['short'] }}
                                </span>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <!-- Tampilan Kosong Bersih Jika Belum Ada Pesanan Real di Status Ini -->
            <div class="py-14 px-6 text-center">
                <div class="w-14 h-14 mx-auto rounded-full bg-[#F4EAE4] text-[#680B16] flex items-center justify-center text-xl mb-3.5">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
                <p class="text-sm font-extrabold text-[#231012]">Belum ada pesanan pada status ini</p>
                <p class="text-xs text-[#8E7D78] mt-1 max-w-sm mx-auto leading-relaxed">
                    Pesanan nyata dari pembeli untuk produk toko Anda akan muncul otomatis di sini.
                </p>
            </div>
            @endif
        </div>


        <!-- KANAN (5 KOLOM): Panel Detail Pesanan & Aksi Alur Pengiriman -->
        <aside class="lg:col-span-5 bg-white rounded-[22px] border border-[#EFE5DC] p-6 sm:p-7 shadow-[0_14px_34px_rgba(58,5,12,0.08)]">
            <template x-if="active">
                <div class="space-y-4 text-xs">

                    <!-- Header Detail: Label Status, Nomor Pesanan, & Harga Total -->
                    <div class="flex justify-between items-start gap-3 pb-3.5 border-b border-[#F2E9E1]">
                        <div>
                            <div class="text-[10px] font-extrabold tracking-[0.08em] text-[#9E424F] uppercase"
                                x-text="active.status_upper"></div>
                            <h3 class="text-lg font-extrabold text-[#231012] mt-0.5 tracking-tight"
                                x-text="'Detail #' + active.order_number"></h3>
                        </div>
                        <div class="text-base font-extrabold text-[#680B16] whitespace-nowrap"
                            x-text="active.subtotal_fmt"></div>
                    </div>

                    <!-- Kartu Info Penerima & Alamat (Blush Lembut) -->
                    <div class="bg-[#F4EAE4] rounded-[16px] p-4">
                        <div class="font-extrabold text-[#231012]"
                            x-text="active.customer + ' (' + active.phone + ')'"></div>
                        <div class="text-[11px] text-[#6E5C57] mt-1 leading-relaxed"
                            x-text="active.address"></div>
                    </div>

                    <!-- Kartu Ringkasan Produk, Kurir, & Berat -->
                    <div class="border border-[#E8DDD5] bg-white rounded-[16px] p-4 flex items-center gap-3.5">
                        <template x-if="active.first_image">
                            <img :src="active.first_image" :alt="active.items_text"
                                class="w-11 h-11 rounded-[12px] object-cover border border-[#EFE5DC] shrink-0">
                        </template>
                        <div class="min-w-0">
                            <div class="font-extrabold text-[#231012] leading-snug" x-text="active.items_text"></div>
                            <div class="text-[11px] text-[#7A6A65] mt-0.5"
                                x-text="active.courier + ' • ' + active.total_weight"></div>
                        </div>
                    </div>

                    {{-- =====================================================
                         TAMPILAN KHUSUS STATUS: PESANAN MASUK & DIPROSES (Gambar 1)
                    ===================================================== --}}
                    <template x-if="active.status === 'pending_payment' || active.status === 'processing'">
                        <div class="space-y-3.5">
                            <!-- Baris No. Resi & Barcode -->
                            <div class="border border-[#E8DDD5] rounded-[14px] px-4 py-3.5 flex items-center justify-between gap-2">
                                <span class="text-[#5C4A3E] font-medium inline-flex items-center gap-2">
                                    <i class="fa-solid fa-barcode text-[#680B16] text-sm"></i>
                                    <span>No. Resi &amp; Barcode:</span>
                                </span>
                                <strong class="font-extrabold text-[#680B16] tracking-wide" x-text="active.resi"></strong>
                            </div>

                            <!-- 2 Tombol: Tampilkan Barcode (Emas) & Packing Slip (Putih Outline) -->
                            <div class="grid grid-cols-2 gap-3">
                                <button type="button" @click="barcodeModal = true"
                                    class="py-2.5 px-4 rounded-full bg-[#C8A14B] hover:bg-[#B48E3A] text-[#231012] font-bold shadow-sm transition inline-flex items-center justify-center gap-1.5 cursor-pointer">
                                    <i class="fa-solid fa-qrcode text-xs"></i>
                                    <span>Tampilkan Barcode</span>
                                </button>
                                <a :href="active.label_url" target="_blank"
                                    class="py-2.5 px-4 rounded-full border border-[#DFD2C9] hover:bg-[#FAF5F0] text-center font-bold text-[#231012] transition inline-flex items-center justify-center">
                                    Packing Slip
                                </a>
                            </div>

                            <!-- Tombol Aksi Utama Marun -->
                            <template x-if="active.status === 'pending_payment'">
                                <form :action="active.accept_url" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full py-3 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white font-bold shadow-[0_8px_18px_rgba(104,11,22,0.28)] transition cursor-pointer">
                                        Terima &amp; Terbitkan Resi
                                    </button>
                                </form>
                            </template>

                            <template x-if="active.status === 'processing'">
                                <form :action="active.ready_url" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full py-3 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white font-bold shadow-[0_8px_18px_rgba(104,11,22,0.28)] transition cursor-pointer">
                                        Selesai Dikemas (Siap Kirim)
                                    </button>
                                </form>
                            </template>
                        </div>
                    </template>

                    {{-- =====================================================
                         TAMPILAN KHUSUS STATUS: SIAP KIRIM (Gambar 3)
                    ===================================================== --}}
                    <template x-if="active.status === 'ready_to_ship'">
                        <div class="space-y-3.5">
                            <!-- Info Kurir & No. Resi Terbit -->
                            <div class="bg-[#FAF6F1] border border-[#E8DDD5] rounded-[16px] p-4 space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[#7A6A65]">Kurir &amp; Layanan</span>
                                    <span class="font-extrabold text-[#231012]" x-text="active.courier"></span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[#7A6A65]">No. Resi Terbit</span>
                                    <span class="font-extrabold text-[#680B16]" x-text="active.resi"></span>
                                </div>
                            </div>

                            <!-- Checklist STATUS PENGEMASAN -->
                            <div class="bg-[#F4EAE4] rounded-[16px] p-4 space-y-2">
                                <div class="text-[10px] font-extrabold tracking-[0.06em] text-[#7A6A65] uppercase">
                                    STATUS PENGEMASAN
                                </div>
                                <div class="flex items-center gap-2 text-[11px] text-[#3A1E21]">
                                    <i class="fa-regular fa-circle-check text-[#216E4E]"></i>
                                    <span>Box perhiasan &amp; segel aman terpasang</span>
                                </div>
                                <div class="flex items-center gap-2 text-[11px] text-[#3A1E21]">
                                    <i class="fa-regular fa-circle-check text-[#216E4E]"></i>
                                    <span>Label barcode 100×150mm sudah ditempel</span>
                                </div>
                            </div>

                            <!-- 2 Tombol Putih Outline: Label 100×150mm & Packing Slip -->
                            <div class="grid grid-cols-2 gap-3">
                                <button type="button" @click="barcodeModal = true"
                                    class="py-2.5 px-4 rounded-full border border-[#DFD2C9] hover:bg-[#FAF5F0] text-[#231012] font-bold transition inline-flex items-center justify-center gap-1.5 cursor-pointer">
                                    <i class="fa-solid fa-barcode text-[#680B16] text-xs"></i>
                                    <span>Label 100×150mm</span>
                                </button>
                                <a :href="active.label_url" target="_blank"
                                    class="py-2.5 px-4 rounded-full border border-[#DFD2C9] hover:bg-[#FAF5F0] text-center font-bold text-[#231012] transition inline-flex items-center justify-center">
                                    Packing Slip
                                </a>
                            </div>

                            <!-- Tombol Aksi Utama Marun: Serahkan ke Kurir (Dikirim) -->
                            <form :action="active.ship_url" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full py-3 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white font-bold shadow-[0_8px_18px_rgba(104,11,22,0.28)] transition inline-flex items-center justify-center gap-2 cursor-pointer">
                                    <i class="fa-solid fa-truck-fast text-xs"></i>
                                    <span>Serahkan ke Kurir (Dikirim)</span>
                                </button>
                            </form>
                        </div>
                    </template>

                    {{-- =====================================================
                         TAMPILAN KHUSUS STATUS: DIKIRIM (Gambar 4)
                    ===================================================== --}}
                    <template x-if="active.status === 'shipped'">
                        <div class="space-y-4">
                            <!-- Kartu Timeline Pelacakan Pengiriman Kurir -->
                            <div class="bg-[#FAF5F0] border border-[#EFE5DC] rounded-[16px] p-4 space-y-3.5">
                                <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-[#EAE0D5]">
                                    <span class="text-[11px] font-bold text-[#7A6A65] uppercase" x-text="active.courier"></span>
                                    <span class="text-[11px] font-extrabold text-[#680B16]" x-text="active.resi"></span>
                                </div>

                                <!-- Titik 1 (Aktif Hijau) -->
                                <div class="flex items-start gap-3">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#216E4E] mt-1 shrink-0"></span>
                                    <div>
                                        <div class="font-bold text-[#231012] leading-snug">
                                            Paket dalam pengantaran kurir ke alamat tujuan
                                        </div>
                                        <div class="text-[11px] text-[#8E7D78] mt-0.5"
                                            x-text="(active.shipped_at || active.created_at) + (active.city ? ' • Hub ' + active.city : '')"></div>
                                    </div>
                                </div>

                                <!-- Titik 2 (Riwayat Sebelumnya) -->
                                <div class="flex items-start gap-3">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#D8CCC4] mt-1 shrink-0"></span>
                                    <div>
                                        <div class="font-medium text-[#7A6A65]">
                                            Telah diserahkan ke kurir (<span x-text="active.order_number"></span>)
                                        </div>
                                        <div class="text-[11px] text-[#9A8B86] mt-0.5" x-text="active.created_at"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Aksi Utama Hijau: Tandai Pesanan Selesai -->
                            <form :action="active.complete_url" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full py-3 rounded-full bg-[#216E4E] hover:bg-[#19563C] text-white font-bold shadow-[0_8px_18px_rgba(33,110,78,0.28)] transition inline-flex items-center justify-center gap-2 cursor-pointer">
                                    <i class="fa-regular fa-circle-check text-sm"></i>
                                    <span>Tandai Pesanan Selesai</span>
                                </button>
                            </form>
                        </div>
                    </template>

                    {{-- =====================================================
                         TAMPILAN STATUS: SELESAI ATAU DIBATALKAN
                    ===================================================== --}}
                    <template x-if="active.status === 'completed' || active.status === 'cancelled'">
                        <div class="space-y-3">
                            <div class="border border-[#E8DDD5] rounded-[14px] px-4 py-3 flex items-center justify-between gap-2">
                                <span class="text-[#7A6A65]">No. Resi Pengiriman</span>
                                <strong class="text-[#680B16]" x-text="active.resi"></strong>
                            </div>
                            <div class="grid grid-cols-2 gap-3" x-show="active.status === 'completed'">
                                <button type="button" @click="barcodeModal = true"
                                    class="py-2.5 px-4 rounded-full border border-[#DFD2C9] hover:bg-[#FAF5F0] text-[#231012] font-bold transition cursor-pointer">
                                    Lihat Label
                                </button>
                                <a :href="active.label_url" target="_blank"
                                    class="py-2.5 px-4 rounded-full border border-[#DFD2C9] hover:bg-[#FAF5F0] text-center font-bold text-[#231012] transition">
                                    Packing Slip
                                </a>
                            </div>
                        </div>
                    </template>

                </div>
            </template>

            <!-- Tampilan Panel Kanan Jika Belum Ada Pesanan yang Dipilih -->
            <template x-if="!active">
                <div class="py-12 text-center">
                    <div class="w-12 h-12 mx-auto rounded-full bg-[#FAF5F0] text-[#8E7D78] flex items-center justify-center mb-3">
                        <i class="fa-regular fa-clipboard"></i>
                    </div>
                    <p class="text-xs text-[#8E7D78] leading-relaxed">
                        Pilih salah satu pesanan di sebelah kiri untuk melihat detail, barcode resi, dan aksi pengiriman.
                    </p>
                </div>
            </template>
        </aside>

    </section>


    {{-- =====================================================================
         3. POP-UP MODAL LABEL PENGIRIMAN & BARCODE 100×150mm (PERSIS GAMBAR 2)
    ===================================================================== --}}
    <div x-show="barcodeModal"
        x-cloak
        x-transition.opacity.duration.200ms
        @click.self="barcodeModal = false"
        class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">

        <div class="bg-white w-full max-w-[460px] rounded-[24px] shadow-2xl border border-[#EFE5DC] p-6 sm:p-7 space-y-5">
            <template x-if="active">
                <div class="space-y-5">
                    <!-- Header Modal -->
                    <div class="flex justify-between items-start gap-3 pb-3 border-b border-[#F2E9E1]">
                        <div>
                            <h3 class="font-extrabold text-base text-[#231012]">
                                Label Pengiriman &amp; Barcode
                            </h3>
                            <p class="text-[11px] text-[#8E7D78] mt-0.5"
                                x-text="'Format standar kurir 100 × 150 mm • #' + active.order_number"></p>
                        </div>
                        <button type="button" @click="barcodeModal = false"
                            aria-label="Tutup modal barcode"
                            class="w-8 h-8 rounded-full hover:bg-[#FAF5F0] text-[#5C4A3E] hover:text-[#680B16] flex items-center justify-center cursor-pointer transition">
                            <i class="fa-solid fa-xmark text-base"></i>
                        </button>
                    </div>

                    <!-- Kartu Bingkai Label Pengiriman Standar Kurir -->
                    <div class="border-[1.8px] border-[#3A050C] rounded-[16px] p-5 space-y-3 text-xs bg-white">
                        <!-- Baris Logo PEARLYS & Kotak Kurir -->
                        <div class="flex justify-between items-center border-b border-[#EFE5DC] pb-3">
                            <span class="font-extrabold text-base tracking-[0.12em] text-[#680B16]">PEARLYS</span>
                            <span class="px-3 py-1 border border-[#3A050C] rounded-md font-bold text-[10px] text-[#231012]"
                                x-text="active.courier"></span>
                        </div>

                        <!-- Pengirim -->
                        <div class="border-b border-[#EFE5DC] pb-2.5 text-[#3A1E21]">
                            <strong class="text-[#231012]">Pengirim:</strong>
                            <span>{{ $store->store_name }} • {{ $store->city }}</span>
                        </div>

                        <!-- Penerima -->
                        <div class="border-b border-[#EFE5DC] pb-2.5 text-[#3A1E21] leading-relaxed">
                            <div>
                                <strong class="text-[#231012]">Penerima:</strong>
                                <span x-text="active.customer + ' (' + active.phone + ')'"></span>
                            </div>
                            <div class="text-[#5C4A3E] mt-0.5" x-text="active.address"></div>
                        </div>

                        <!-- Isi & Berat -->
                        <div class="flex justify-between items-start gap-3 border-b border-[#EFE5DC] pb-2.5 text-[#3A1E21]">
                            <span>
                                <strong class="text-[#231012]">Isi:</strong>
                                <span x-text="active.items_text"></span>
                            </span>
                            <span class="whitespace-nowrap shrink-0">
                                <strong class="text-[#231012]">Berat:</strong>
                                <span x-text="active.total_weight"></span>
                            </span>
                        </div>

                        <!-- Barcode Pengiriman Vector + Nomor Resi -->
                        <div class="text-center pt-1.5">
                            <div class="text-[10px] font-semibold text-[#8E7D78] tracking-[0.12em] uppercase">
                                NO. RESI &amp; BARCODE PENGIRIMAN
                            </div>
                            <div class="my-2.5 flex justify-center">
                                <svg class="h-12 w-56 text-[#231012]" viewBox="0 0 220 48" fill="currentColor" aria-label="Barcode Pengiriman">
                                    <rect x="4" y="0" width="3" height="48"></rect>
                                    <rect x="10" y="0" width="1.5" height="48"></rect>
                                    <rect x="14" y="0" width="4" height="48"></rect>
                                    <rect x="21" y="0" width="2" height="48"></rect>
                                    <rect x="26" y="0" width="5" height="48"></rect>
                                    <rect x="34" y="0" width="2" height="48"></rect>
                                    <rect x="39" y="0" width="1.5" height="48"></rect>
                                    <rect x="44" y="0" width="4" height="48"></rect>
                                    <rect x="51" y="0" width="2" height="48"></rect>
                                    <rect x="56" y="0" width="3" height="48"></rect>
                                    <rect x="62" y="0" width="1.5" height="48"></rect>
                                    <rect x="67" y="0" width="5" height="48"></rect>
                                    <rect x="75" y="0" width="2" height="48"></rect>
                                    <rect x="80" y="0" width="3" height="48"></rect>
                                    <rect x="86" y="0" width="4" height="48"></rect>
                                    <rect x="93" y="0" width="1.5" height="48"></rect>
                                    <rect x="98" y="0" width="3" height="48"></rect>
                                    <rect x="104" y="0" width="5" height="48"></rect>
                                    <rect x="112" y="0" width="2" height="48"></rect>
                                    <rect x="117" y="0" width="1.5" height="48"></rect>
                                    <rect x="122" y="0" width="4" height="48"></rect>
                                    <rect x="129" y="0" width="2" height="48"></rect>
                                    <rect x="134" y="0" width="3" height="48"></rect>
                                    <rect x="140" y="0" width="5" height="48"></rect>
                                    <rect x="148" y="0" width="1.5" height="48"></rect>
                                    <rect x="153" y="0" width="3" height="48"></rect>
                                    <rect x="159" y="0" width="2" height="48"></rect>
                                    <rect x="164" y="0" width="4" height="48"></rect>
                                    <rect x="171" y="0" width="1.5" height="48"></rect>
                                    <rect x="176" y="0" width="3" height="48"></rect>
                                    <rect x="182" y="0" width="5" height="48"></rect>
                                    <rect x="190" y="0" width="2" height="48"></rect>
                                    <rect x="195" y="0" width="3" height="48"></rect>
                                    <rect x="201" y="0" width="1.5" height="48"></rect>
                                    <rect x="206" y="0" width="4" height="48"></rect>
                                    <rect x="213" y="0" width="3" height="48"></rect>
                                </svg>
                            </div>
                            <div class="font-mono font-extrabold text-sm tracking-[0.12em] text-[#231012]"
                                x-text="active.resi"></div>
                        </div>
                    </div>

                    <!-- Tombol Bawah Modal: Tutup & Cetak Label -->
                    <div class="flex justify-end items-center gap-2.5">
                        <button type="button" @click="barcodeModal = false"
                            class="px-5 py-2.5 rounded-full border border-[#DFD2C9] hover:bg-[#FAF5F0] text-xs font-semibold text-[#5C4A3E] cursor-pointer transition">
                            Tutup
                        </button>
                        <a :href="active.label_url" target="_blank"
                            class="px-6 py-2.5 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold shadow-[0_6px_16px_rgba(104,11,22,0.28)] inline-flex items-center gap-2 transition">
                            <i class="fa-solid fa-print text-xs"></i>
                            <span>Cetak Label</span>
                        </a>
                    </div>
                </div>
            </template>
        </div>
    </div>

</div>

<!-- Script Alpine.js untuk memilih pesanan di tabel & membuka pop-up barcode -->
<script>
    function ordersPage() {
        const el = document.getElementById('orders-data-json');
        let cfg = {
            orders: {},
            firstId: null
        };
        try {
            if (el) cfg = JSON.parse(el.textContent || '{}');
        } catch (e) {}

        const map = cfg.orders || {};
        const first = cfg.firstId && map[cfg.firstId] ? map[cfg.firstId] : null;

        return {
            orders: map,
            active: first,
            barcodeModal: false,
            selectOrder(id) {
                if (this.orders[id]) {
                    this.active = this.orders[id];
                }
            }
        };
    }
</script>
@endsection