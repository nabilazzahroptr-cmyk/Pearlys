{{-- Menggunakan kerangka Sidebar & Header Seller dari resources/views/layouts/reseller.blade.php --}}
@extends('layouts.reseller')

{{-- Foto profil bulat toko di sebelah kiri judul header (sesuai desain Figma) --}}
@section('header_left')
<div class="w-11 h-11 rounded-full bg-[#F4EAE4] border border-[#E6DACF] overflow-hidden flex items-center justify-center shrink-0 shadow-sm">
    @if(!empty($store->logo))
    <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->store_name }}" class="w-full h-full object-cover">
    @elseif(!empty($store->store_photo))
    <img src="{{ asset('storage/' . $store->store_photo) }}" alt="{{ $store->store_name }}" class="w-full h-full object-cover">
    @else
    <span class="font-extrabold text-sm text-[#680B16]">{{ strtoupper(substr($store->store_name ?? 'P', 0, 1)) }}</span>
    @endif
</div>
@endsection

{{-- Nama Toko & Lencana Centang Hijau Reseller Terverifikasi --}}
@section('page_title', $store->store_name)
@section('title_badge')
<i class="fa-solid fa-circle-check text-[#216E4E] text-sm" title="Reseller Terverifikasi"></i>
@endsection
@section('page_subtitle', 'Dashboard ringkasan toko, pesanan masuk, dan performa penjualan')

@section('content')

@php
/*
|--------------------------------------------------------------------------
| PEMETAAN LABEL & WARNA BADGE STATUS PESANAN (BAHASA INDONESIA)
|--------------------------------------------------------------------------
| Mengubah status database menjadi label ramah pengguna sesuai desain
| (contoh: shipped -> "Dalam Pengiriman" dengan warna pill blush lembut).
*/
$orderStatusBadge = function (string $status) {
return match ($status) {
'ready_to_ship' => ['label' => 'Sedang Dikemas', 'class' => 'bg-[#F3E8C8] text-[#7A5912]'],
'shipped' => ['label' => 'Dalam Pengiriman', 'class' => 'bg-[#F7E5E7] text-[#680B16]'],
'completed' => ['label' => 'Selesai', 'class' => 'bg-[#E6F4EC] text-[#216E4E]'],
'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-stone-200 text-stone-600'],
default => ['label' => ucfirst(str_replace('_', ' ', $status)), 'class' => 'bg-[#F7E5E7] text-[#680B16]'],
};
};
@endphp

<div class="space-y-6">

    {{-- =====================================================================
         1. EMPAT KARTU KPI RINGKASAN TOKO (SESUAI DESAIN FIGMA)
         - Kartu 1 (Marun Pekat): Total Penjualan
         - Kartu 2 (Putih): Total Produk
         - Kartu 3 (Putih - Angka Emas): Pesanan Baru
         - Kartu 4 (Putih - Angka Hijau): Pesanan Selesai
    ===================================================================== --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <!-- Kartu 1: Total Penjualan (Marun Pekat PEARLYS) -->
        <div class="bg-gradient-to-br from-[#680B16] to-[#520812] text-white rounded-[20px] p-6 shadow-[0_12px_28px_rgba(92,10,20,0.22)] card-hover">
            <div class="text-xs font-medium text-[#F3D8DA]/90">Total Penjualan</div>
            <div class="text-2xl font-extrabold mt-2 tracking-tight">
                Rp {{ number_format($totalSales, 0, ',', '.') }}
            </div>
            <div class="text-[11px] text-[#E9B4B8] mt-1.5 font-medium">
                Terverifikasi lunas
            </div>
        </div>

        <!-- Kartu 2: Total Produk -->
        <div class="bg-white rounded-[20px] border border-[#EFE5DC] p-6 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover">
            <div class="text-xs font-medium text-[#7A6A65]">Total Produk</div>
            <div class="text-2xl sm:text-[26px] font-extrabold text-[#231012] mt-2 tracking-tight">
                {{ $totalProducts }}
            </div>
            <div class="text-[11px] text-[#8E7D78] mt-1.5 flex items-center justify-between gap-2">
                <span>{{ $activeProducts }} aktif dijual</span>
                @if(($lowStockCount ?? 0) > 0)
                    <a href="{{ route('reseller.products', ['card' => 'low_stock']) }}" class="text-[#B47A14] font-bold hover:underline">
                        {{ $lowStockCount }} menipis
                    </a>
                @endif
            </div>
        </div>

        <!-- Kartu 3: Pesanan Baru (Angka Emas) -->
        <div class="bg-white rounded-[20px] border border-[#EFE5DC] p-6 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover">
            <div class="text-xs font-medium text-[#7A6A65]">Pesanan Baru</div>
            <div class="text-2xl sm:text-[26px] font-extrabold text-[#B8841B] mt-2 tracking-tight">
                {{ $newOrdersCount }}
            </div>
            <div class="text-[11px] text-[#8E7D78] mt-1.5">
                Perlu dikonfirmasi
            </div>
        </div>

        <!-- Kartu 4: Pesanan Selesai (Angka Hijau) -->
        <div class="bg-white rounded-[20px] border border-[#EFE5DC] p-6 shadow-[0_10px_28px_rgba(58,5,12,0.06)] card-hover">
            <div class="text-xs font-medium text-[#7A6A65]">Pesanan Selesai</div>
            <div class="text-2xl sm:text-[26px] font-extrabold text-[#216E4E] mt-2 tracking-tight">
                {{ $completedCount }}
            </div>
            <div class="text-[11px] text-[#8E7D78] mt-1.5">
                Total {{ $totalOrders }} pesanan
            </div>
        </div>

    </section>


    {{-- =====================================================================
         2. PESANAN TERBARU MASUK (KIRI) & NOTIFIKASI TERBARU (KANAN)
    ===================================================================== --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KIRI (8 KOLOM): Kartu Daftar Pesanan Terbaru Masuk -->
        <div class="lg:col-span-8 bg-white rounded-[22px] border border-[#EFE5DC] p-6 sm:p-7 shadow-[0_12px_32px_rgba(58,5,12,0.07)]">
            <!-- Header Kartu -->
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <h2 class="font-extrabold text-base text-[#231012] tracking-tight">
                    Pesanan Terbaru Masuk
                </h2>
                <a href="{{ route('reseller.orders') }}"
                    class="text-xs font-bold text-[#680B16] hover:underline inline-flex items-center gap-1">
                    <span>Lihat Semua Pesanan</span>
                    <span>→</span>
                </a>
            </div>

            <!-- Daftar Baris Pesanan -->
            <div class="divide-y divide-[#F2E9E1]">
                @forelse($recentOrders as $o)
                @php
                $firstItem = $o->items->first();
                $badge = $orderStatusBadge($o->status);
                $paymentText = $o->payment_status === 'paid' ? 'Lunas' : 'Menunggu Bayar';
                $extraMeta = $o->tracking_number ?: $paymentText;
                @endphp
                <div class="py-4 first:pt-2 last:pb-1 flex flex-wrap items-center justify-between gap-4">

                    <!-- Kiri: Thumbnail Foto Produk + Nomor Pesanan + Pembeli + Ringkasan -->
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-12 h-12 rounded-[14px] bg-[#FAF5F0] border border-[#EFE5DC] overflow-hidden flex items-center justify-center shrink-0">
                            @if($firstItem && $firstItem->product && $firstItem->product->image)
                            <img src="{{ asset('storage/' . $firstItem->product->image) }}"
                                alt="{{ $firstItem->product_name }}"
                                class="w-full h-full object-cover">
                            @else
                            <i class="fa-solid fa-gem text-[#680B16]/35 text-sm"></i>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <div class="font-extrabold text-sm text-[#231012] truncate">
                                #{{ $o->order_number }} • {{ $o->user->name }}
                            </div>
                            <div class="text-xs text-[#7A6A65] truncate mt-0.5">
                                {{ $firstItem ? ($firstItem->quantity . '× ' . $firstItem->product_name) : 'Pesanan Perhiasan' }}
                                • Rp {{ number_format($o->subtotal, 0, ',', '.') }}
                                • {{ $extraMeta }}
                            </div>
                        </div>
                    </div>

                    <!-- Kanan: Tombol Aksi "Terima & Input Resi" atau Badge Status -->
                    <div class="shrink-0">
                        @if(in_array($o->status, ['pending_payment', 'processing']))
                        <a href="{{ route('reseller.orders', ['status' => $o->status]) }}"
                            class="inline-block px-5 py-2.5 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold shadow-[0_6px_14px_rgba(104,11,22,0.22)] transition">
                            Terima &amp; Input Resi
                        </a>
                        @else
                        <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold {{ $badge['class'] }}">
                            {{ $badge['label'] }}
                        </span>
                        @endif
                    </div>
                </div>
                @empty
                <!-- Tampilan Rapi Jika Belum Ada Pesanan Masuk -->
                <div class="py-10 text-center">
                    <div class="w-12 h-12 mx-auto rounded-full bg-[#FAF5F0] text-[#680B16]/60 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>
                    <p class="text-xs font-bold text-[#231012]">Belum ada pesanan masuk</p>
                    <p class="text-[11px] text-[#8E7D78] mt-1">Pesanan baru dari pembeli akan otomatis tampil di sini.</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- KANAN (4 KOLOM): Kartu Notifikasi Terbaru (Khusus Orderan) -->
        <div class="lg:col-span-4 bg-white rounded-[22px] border border-[#EFE5DC] p-6 shadow-[0_12px_32px_rgba(58,5,12,0.07)] space-y-4">
            <!-- Header Notifikasi + Tombol Hapus Semua -->
            <div class="flex items-center justify-between gap-2">
                <h2 class="font-extrabold text-base text-[#231012] tracking-tight">
                    Notifikasi Terbaru
                </h2>
                @if($orderNotifications->count())
                <form action="{{ route('reseller.notif.clear', 'order') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="text-[11px] font-bold text-[#680B16] hover:underline cursor-pointer">
                        Hapus Semua
                    </button>
                </form>
                @endif
            </div>

            <!-- Daftar Kartu Notifikasi (Item Pertama Krem-Emas, Berikutnya Blush Lembut) -->
            <div class="space-y-3 max-h-[360px] overflow-y-auto pr-1">
                @forelse($orderNotifications as $idx => $n)
                <div class="relative rounded-[16px] p-4 pr-9 border text-xs transition {{ $idx === 0 ? 'bg-[#F9F0D8] border-[#DFC484]' : 'bg-[#F6EDE7] border-[#ECE0D8]' }}">
                    <div class="font-extrabold text-[#231012] leading-snug">
                        {{ $n->title }}
                    </div>
                    <p class="text-[11px] text-[#5C4A3E] mt-1 leading-relaxed">
                        {{ $n->message }}
                    </p>
                    <div class="text-[10px] text-[#8E7D78] mt-1.5">
                        {{ $n->created_at->diffForHumans() }}
                    </div>

                    <!-- Tombol Hapus Satuan (×) -->
                    <form action="{{ route('reseller.notif.delete', $n->id) }}" method="POST" class="absolute top-3 right-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            title="Hapus notifikasi"
                            class="w-5 h-5 rounded-full hover:bg-black/10 text-[#8E7D78] hover:text-[#B91C1C] flex items-center justify-center transition cursor-pointer">
                            <i class="fa-solid fa-xmark text-[11px]"></i>
                        </button>
                    </form>
                </div>
                @empty
                <div class="py-8 text-center text-xs text-[#8E7D78]">
                    Belum ada notifikasi pesanan terbaru.
                </div>
                @endforelse
            </div>
        </div>

    </section>


    {{-- =====================================================================
         3. GRAFIK PENJUALAN & STOK SESUAI PRODUK YANG DIJUAL RESELLER
    ===================================================================== --}}
    <section x-data="{ chartTab: 'products' }" class="bg-white rounded-[22px] border border-[#EFE5DC] p-6 sm:p-7 shadow-[0_12px_32px_rgba(58,5,12,0.07)]">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
            <div>
                <h2 class="font-extrabold text-base text-[#231012] tracking-tight"
                    x-text="chartTab === 'products' ? 'Grafik Performa Produk Toko Anda' : 'Grafik Tren 3 Produk Terlaris (6 Bulan)'"></h2>
                <p class="text-xs text-[#8E7D78] mt-0.5"
                   x-text="chartTab === 'products' ? 'Data unit terjual dan sisa stok dari setiap produk yang Anda jual saat ini' : 'Perbandingan jumlah unit terjual dari 3 produk paling diminati (6 bulan terakhir)'"></p>
            </div>
            <div class="inline-flex bg-[#F6EDE7] p-1 rounded-full text-xs font-bold">
                <button type="button" @click="chartTab = 'products'"
                        :class="chartTab === 'products' ? 'bg-[#680B16] text-white shadow-sm' : 'text-[#680B16]'"
                        class="px-4 py-1.5 rounded-full transition cursor-pointer">
                    Per Produk Toko
                </button>
                <button type="button" @click="chartTab = 'trend'"
                        :class="chartTab === 'trend' ? 'bg-[#680B16] text-white shadow-sm' : 'text-[#680B16]'"
                        class="px-4 py-1.5 rounded-full transition cursor-pointer">
                    Tren 6 Bulan (Top 3)
                </button>
            </div>
        </div>

        @if(!empty($productPerformance))
            <div x-show="chartTab === 'products'" class="h-64">
                <canvas id="storeProductsBarChart"></canvas>
            </div>
            <div x-show="chartTab === 'trend'" x-cloak class="h-64">
                <canvas id="topProductsLineChart"></canvas>
            </div>

            <script id="chart-products-json" type="application/json">@json($productPerformance)</script>
            <script id="chart-series-json" type="application/json">@json($chartSeries)</script>
            <script id="chart-months-json" type="application/json">@json($chartMonths)</script>

            <script>
                (function() {
                    if (typeof Chart === 'undefined') return;

                    // 1. Bar Chart: Per Produk Toko (Terjual vs Sisa Stok)
                    const barCanvas = document.getElementById('storeProductsBarChart');
                    const prodPerf  = JSON.parse(document.getElementById('chart-products-json')?.textContent || '[]');
                    if (barCanvas && prodPerf.length) {
                        new Chart(barCanvas, {
                            type: 'bar',
                            data: {
                                labels: prodPerf.map(p => p.label),
                                datasets: [
                                    {
                                        label: 'Unit Terjual',
                                        data: prodPerf.map(p => p.sold),
                                        backgroundColor: '#680B16',
                                        borderRadius: 8,
                                        maxBarThickness: 36,
                                    },
                                    {
                                        label: 'Sisa Stok',
                                        data: prodPerf.map(p => p.stock),
                                        backgroundColor: '#C9A24B',
                                        borderRadius: 8,
                                        maxBarThickness: 36,
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { position: 'bottom', labels: { usePointStyle: true, font: { size: 11 } } }
                                },
                                scales: {
                                    y: { beginAtZero: true, ticks: { precision: 0 } }
                                }
                            }
                        });
                    }

                    // 2. Line Chart: Tren 6 Bulan Top 3 Produk Terlaris
                    const lineCanvas  = document.getElementById('topProductsLineChart');
                    const seriesData  = JSON.parse(document.getElementById('chart-series-json')?.textContent || '[]');
                    const monthLabels = JSON.parse(document.getElementById('chart-months-json')?.textContent || '[]');
                    if (lineCanvas && seriesData.length) {
                        new Chart(lineCanvas, {
                            type: 'line',
                            data: {
                                labels: monthLabels,
                                datasets: seriesData.map(function(s) {
                                    return {
                                        label: s.label,
                                        data: s.data,
                                        borderColor: s.color,
                                        backgroundColor: s.color + '20',
                                        borderWidth: 2.5,
                                        pointRadius: 4,
                                        pointHoverRadius: 6,
                                        tension: 0.35,
                                        fill: false
                                    };
                                })
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { position: 'bottom', labels: { usePointStyle: true, font: { size: 11 } } }
                                },
                                scales: {
                                    y: { beginAtZero: true, ticks: { precision: 0 } }
                                }
                            }
                        });
                    }
                })();
            </script>
        @else
            <div class="py-10 text-center text-xs text-[#8E7D78]">
                Belum ada produk di toko Anda. Tambahkan produk di menu <strong>Kelola Produk</strong> agar grafik performa tampil otomatis.
            </div>
        @endif
    </section>

</div>
@endsection