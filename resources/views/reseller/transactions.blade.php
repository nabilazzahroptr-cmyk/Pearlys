{{-- Menggunakan kerangka Sidebar & Header Seller dari resources/views/layouts/reseller.blade.php --}}
@extends('layouts.reseller')

{{-- Judul, subjudul, & badge khusus toko di kanan header (persis sesuai desain Figma) --}}
@section('page_title', 'Transaksi Toko')
@section('page_subtitle', 'Riwayat pembayaran masuk, metode bayar customer, dan status penyelesaian transaksi toko')

@section('header_actions')
<span class="px-4 py-2 rounded-full bg-[#F3E7C6] text-[#6E5111] text-xs font-bold">
    Khusus Toko {{ $store->store_name }}
</span>
@endsection

@section('content')

@php
/*
|--------------------------------------------------------------------------
| 1. FILTER TRANSAKSI REAL (MENYEMBUNYIKAN SEMUA DATA DUMMY TANPA PRODUK FOTO)
|--------------------------------------------------------------------------
| Hanya menghitung & menampilkan transaksi dari pesanan yang berisi produk
| real (sudah diunggah fotonya oleh Seller).
*/
if ($orders instanceof \Illuminate\Database\Eloquent\Collection) {
$orders->loadMissing('items.product');
}
$realOrders = collect($orders ?? [])
->filter(fn ($order) => $order->items->contains(fn ($it) => !empty($it->product?->image)))
->values();

// Hitung ulang statistik 4 kartu KPI untuk periode bulan terpilih (murni data real)
$monthQuery = \App\Models\Order::with('items.product')->where('store_id', $store->id);
if ($month !== 'all' && preg_match('/^\d{4}-\d{2}$/', $month)) {
[$y, $m] = explode('-', $month);
$monthQuery->whereYear('created_at', $y)->whereMonth('created_at', $m);
}
$allRealMonthOrders = $monthQuery->get()
->filter(fn ($order) => $order->items->contains(fn ($it) => !empty($it->product?->image)));

$realTotalIncome = $allRealMonthOrders->where('payment_status', 'paid')->sum('subtotal');
$realPaidCount = $allRealMonthOrders->where('payment_status', 'paid')->count();
$realUnpaidCount = $allRealMonthOrders->where('payment_status', 'unpaid')->count();
$realRefundCount = $allRealMonthOrders->filter(fn ($o) => $o->payment_status === 'refunded' || $o->status === 'cancelled')->count();

// Format singkat metode pembayaran agar rapi di tabel (contoh: QRIS)
$formatPayment = function (?string $method) {
$lower = strtolower($method ?? '');
if (str_contains($lower, 'qris')) return 'QRIS';
return $method ?: 'QRIS';
};
@endphp

<div class="space-y-5">

    {{-- =====================================================================
         1. EMPAT KARTU KPI RINGKASAN TRANSAKSI (SESUAI DESAIN FIGMA)
         - Kartu 1 (Marun Pekat): Total Pemasukan Sukses
         - Kartu 2 (Putih - Hijau): Transaksi Lunas
         - Kartu 3 (Putih - Emas): Menunggu Pelunasan
         - Kartu 4 (Putih - Merah): Dibatalkan / Refund
    ===================================================================== --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <!-- Kartu 1: Total Pemasukan Sukses (Marun Pekat) -->
        <div class="bg-gradient-to-br from-[#680B16] to-[#520812] text-white rounded-[20px] p-6 shadow-[0_12px_28px_rgba(92,10,20,0.22)] card-hover">
            <div class="text-xs font-medium text-[#F3D8DA]/90">Total Pemasukan Sukses</div>
            <div class="text-2xl font-extrabold mt-2 tracking-tight">
                Rp {{ number_format($realTotalIncome, 0, ',', '.') }}
            </div>
        </div>

        <!-- Kartu 2: Transaksi Lunas (Angka Hijau) -->
        <div class="bg-white rounded-[20px] border border-[#EFE5DC] p-6 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover">
            <div class="text-xs font-medium text-[#7A6A65]">Transaksi Lunas</div>
            <div class="text-2xl sm:text-[26px] font-extrabold text-[#216E4E] mt-2 tracking-tight">
                {{ $realPaidCount }}
            </div>
        </div>

        <!-- Kartu 3: Menunggu Pelunasan (Angka Emas) -->
        <div class="bg-white rounded-[20px] border border-[#EFE5DC] p-6 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover">
            <div class="text-xs font-medium text-[#7A6A65]">Menunggu Pelunasan</div>
            <div class="text-2xl sm:text-[26px] font-extrabold text-[#B8841B] mt-2 tracking-tight">
                {{ $realUnpaidCount }}
            </div>
        </div>

        <!-- Kartu 4: Dibatalkan / Refund (Angka Merah) -->
        <div class="bg-white rounded-[20px] border border-[#EFE5DC] p-6 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover">
            <div class="text-xs font-medium text-[#7A6A65]">Dibatalkan / Refund</div>
            <div class="text-2xl sm:text-[26px] font-extrabold text-[#B91C1C] mt-2 tracking-tight">
                {{ $realRefundCount }}
            </div>
        </div>

    </section>


    {{-- =====================================================================
         2. BAR FILTER STATUS PILL, PILIH BULAN, PENCARIAN, & EXPORT EXCEL
    ===================================================================== --}}
    <section class="bg-white rounded-[20px] border border-[#EFE5DC] px-5 py-3.5 shadow-[0_10px_28px_rgba(58,5,12,0.06)] flex flex-wrap items-center justify-between gap-3 text-xs">

        <!-- Kiri: Pill Filter Status Transaksi -->
        <div class="flex flex-wrap items-center gap-2">
            @foreach([
            'all' => 'Semua',
            'paid' => 'Lunas',
            'unpaid' => 'Menunggu Bayar',
            'refunded' => 'Refund',
            ] as $k => $lbl)
            <a href="{{ route('reseller.transactions', ['month' => $month, 'status' => $k, 'q' => $q]) }}"
                class="px-4 py-2 rounded-full transition {{ $status === $k ? 'bg-[#680B16] text-white font-bold shadow-sm' : 'bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#5C4A3E] font-semibold' }}">
                {{ $lbl }}
            </a>
            @endforeach
        </div>

        <!-- Kanan: Pilihan Bulan + Pencarian ID Transaksi / Customer + Tombol Export Excel -->
        <div class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto justify-end">
            <form method="GET" action="{{ route('reseller.transactions') }}" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <input type="hidden" name="status" value="{{ $status }}">

                <!-- Filter Bulan -->
                <div class="relative">
                    <select name="month" onchange="this.form.submit()"
                        class="appearance-none bg-[#FAF6F1] border border-[#E6DACF] focus:border-[#680B16] rounded-full pl-4 pr-8 py-2 text-xs font-semibold text-[#5C4A3E] focus:outline-none cursor-pointer transition">
                        <option value="all" @selected($month==='all' )>Semua Bulan</option>
                        @for($i = 0; $i < 12; $i++)
                            @php $mOpt=now()->subMonths($i); @endphp
                            <option value="{{ $mOpt->format('Y-m') }}" @selected($month===$mOpt->format('Y-m'))>
                                {{ $mOpt->translatedFormat('F Y') }}
                            </option>
                            @endfor
                    </select>
                    <i class="fa-solid fa-chevron-down text-[9px] text-[#8E7D78] pointer-events-none absolute right-3 top-1/2 -translate-y-1/2"></i>
                </div>

                <!-- Kolom Pencarian -->
                <div class="relative flex-1 sm:w-56">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-[#8E7D78] text-xs"></i>
                    <input type="text"
                        name="q"
                        value="{{ $q }}"
                        placeholder="Cari ID transaksi / customer..."
                        class="w-full bg-[#FAF6F1] border border-[#E6DACF] focus:border-[#680B16] rounded-full pl-9 pr-4 py-2 text-xs text-[#231012] placeholder:text-[#9A8B86] focus:outline-none transition">
                </div>
            </form>

            <!-- Tombol Export Excel Resmi -->
            <a href="{{ route('reseller.transactions.excel', ['month' => $month]) }}"
                title="Unduh Laporan Transaksi Excel"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#EBF5F0] hover:bg-[#216E4E] text-[#216E4E] hover:text-white border border-[#B7DEC9] font-bold transition shrink-0">
                <i class="fa-solid fa-file-excel text-xs"></i>
                <span class="hidden md:inline">Excel</span>
            </a>
        </div>

    </section>


    {{-- =====================================================================
         3. TABEL RIWAYAT TRANSAKSI REAL (7 KOLOM SESUAI DESAIN FIGMA)
         Kolom: ID Transaksi | No. Pesanan | Tanggal | Customer | Metode Bayar | Total | Status
    ===================================================================== --}}
    <section class="bg-white rounded-[22px] border border-[#EFE5DC] shadow-[0_12px_32px_rgba(58,5,12,0.07)] overflow-hidden">
        @if($realOrders->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse min-w-[760px]">
                <!-- Header Tabel Warna Blush Lembut -->
                <thead>
                    <tr class="bg-[#F5ECE7] text-[#5C4A3E] border-b border-[#EFE5DC]">
                        <th class="px-6 py-4 font-bold">ID Transaksi</th>
                        <th class="px-4 py-4 font-bold">No. Pesanan</th>
                        <th class="px-4 py-4 font-bold">Tanggal</th>
                        <th class="px-4 py-4 font-bold">Customer</th>
                        <th class="px-4 py-4 font-bold">Metode Bayar</th>
                        <th class="px-4 py-4 font-bold">Total</th>
                        <th class="px-6 py-4 font-bold text-center">Status</th>
                    </tr>
                </thead>

                <!-- Baris Transaksi Real -->
                <tbody class="divide-y divide-[#F0E6DE]">
                    @foreach($realOrders as $o)
                    @php
                    $isPaid = $o->payment_status === 'paid';
                    $isRefund = $o->payment_status === 'refunded' || $o->status === 'cancelled';
                    @endphp
                    <tr class="hover:bg-[#FDFBF9] transition align-middle">
                        <!-- Kolom 1: ID Transaksi -->
                        <td class="px-6 py-4 font-extrabold text-[#231012] whitespace-nowrap">
                            TRX-{{ $o->created_at->format('Ymd') }}-{{ str_pad($o->id, 2, '0', STR_PAD_LEFT) }}
                        </td>

                        <!-- Kolom 2: No. Pesanan -->
                        <td class="px-4 py-4 font-semibold text-[#5C4A3E] whitespace-nowrap">
                            #{{ $o->order_number }}
                        </td>

                        <!-- Kolom 3: Tanggal -->
                        <td class="px-4 py-4 text-[#7A6A65] whitespace-nowrap">
                            {{ $o->created_at->format('j M Y') }}
                        </td>

                        <!-- Kolom 4: Customer -->
                        <td class="px-4 py-4 font-semibold text-[#231012]">
                            {{ $o->user->name ?? 'Pembeli' }}
                        </td>

                        <!-- Kolom 5: Metode Bayar -->
                        <td class="px-4 py-4 text-[#5C4A3E] whitespace-nowrap">
                            {{ $formatPayment($o->payment_method) }}
                        </td>

                        <!-- Kolom 6: Total (Hijau untuk Lunas, Merah untuk Refund/Batal, Emas untuk Menunggu) -->
                        <td class="px-4 py-4 font-extrabold whitespace-nowrap {{ $isPaid ? 'text-[#216E4E]' : ($isRefund ? 'text-[#B91C1C]' : 'text-[#B8841B]') }}">
                            Rp {{ number_format($o->subtotal, 0, ',', '.') }}
                        </td>

                        <!-- Kolom 7: Badge Status Pill -->
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            @if($isPaid)
                            <span class="inline-block px-3.5 py-1 rounded-full bg-[#216E4E] text-white text-[10px] font-bold">
                                Lunas
                            </span>
                            @elseif($isRefund)
                            <span class="inline-block px-3.5 py-1 rounded-full bg-[#B91C1C] text-white text-[10px] font-bold">
                                Refund
                            </span>
                            @else
                            <span class="inline-block px-3.5 py-1 rounded-full bg-[#F7ECC8] text-[#7A5912] text-[10px] font-bold">
                                Menunggu
                            </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <!-- Tampilan Kosong Bersih Jika Belum Ada Transaksi Real -->
        <div class="py-14 px-6 text-center">
            <div class="w-14 h-14 mx-auto rounded-full bg-[#F4EAE4] text-[#680B16] flex items-center justify-center text-xl mb-3.5">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <p class="text-sm font-extrabold text-[#231012]">Belum ada transaksi pada periode ini</p>
            <p class="text-xs text-[#8E7D78] mt-1 max-w-sm mx-auto leading-relaxed">
                Riwayat pembayaran masuk dari pesanan produk toko Anda akan tercatat otomatis di sini.
            </p>
        </div>
        @endif
    </section>

</div>
@endsection