@extends('layouts.reseller')
@section('page_title', $store->store_name)
@section('title_badge')
    <i class="fa-solid fa-circle-check text-[#2E7D57] text-sm" title="UMKM Terverifikasi"></i>
@endsection
@section('page_subtitle', 'Dashboard ringkasan toko, pesanan masuk, dan performa penjualan')

@section('content')
<div class="space-y-6">

    {{-- 4 Kartu KPI (Gambar 1) --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-[#640D19] text-white rounded-2xl p-5 shadow-md card-hover">
            <div class="text-xs text-rose-200/85">Total Penjualan</div>
            <div class="text-2xl font-extrabold mt-2">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
            <div class="text-[11px] text-[#F3D19C] mt-1.5">Terverifikasi lunas</div>
        </div>
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm card-hover">
            <div class="text-xs text-stone-500">Total Produk</div>
            <div class="text-2xl font-extrabold text-[#2B0A0F] mt-2">{{ $totalProducts }}</div>
            <div class="text-[11px] text-stone-400 mt-1.5">{{ $activeProducts }} aktif dijual</div>
        </div>
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm card-hover">
            <div class="text-xs text-stone-500">Pesanan Baru</div>
            <div class="text-2xl font-extrabold text-[#B48422] mt-2">{{ $newOrdersCount }}</div>
            <div class="text-[11px] text-stone-400 mt-1.5">Perlu dikonfirmasi</div>
        </div>
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm card-hover">
            <div class="text-xs text-stone-500">Pesanan Selesai</div>
            <div class="text-2xl font-extrabold text-[#2E7D57] mt-2">{{ $completedCount }}</div>
            <div class="text-[11px] text-stone-400 mt-1.5">Total {{ $totalOrders }} pesanan</div>
        </div>
    </div>

    {{-- Pesanan Terbaru Masuk & Notifikasi Terbaru (Khusus Orderan) --}}
    <div class="grid lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-8 bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-extrabold text-base text-[#2B0A0F]">Pesanan Terbaru Masuk</h2>
                <a href="{{ route('reseller.orders') }}" class="text-xs font-bold text-[#640D19] hover:underline">Lihat Semua Pesanan →</a>
            </div>

            <div class="divide-y divide-[#F4EAE1]">
                @forelse($recentOrders as $o)
                    @php $firstItem = $o->items->first(); @endphp
                    <div class="py-3.5 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="w-12 h-12 rounded-xl bg-[#FAF6F1] border border-[#EFE5DC] overflow-hidden flex items-center justify-center shrink-0">
                                @if($firstItem?->product?->image)
                                    <img src="{{ asset('storage/'.$firstItem->product->image) }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fa-solid fa-gem text-[#640D19]/40"></i>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <div class="font-extrabold text-sm text-[#2B0A0F]">#{{ $o->order_number }} · {{ $o->user->name }}</div>
                                <div class="text-xs text-stone-500 truncate mt-0.5">
                                    {{ $firstItem ? $firstItem->quantity.'× '.$firstItem->product_name : '-' }} · Rp {{ number_format($o->subtotal,0,',','.') }} · {{ ucfirst($o->payment_status) }}
                                </div>
                            </div>
                        </div>

                        <div>
                            @if(in_array($o->status, ['pending_payment', 'processing']))
                                <a href="{{ route('reseller.orders', ['status' => $o->status]) }}"
                                   class="px-4 py-2 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white text-xs font-bold shadow-sm transition">
                                    Terima &amp; Input Resi
                                </a>
                            @else
                                <span class="px-3.5 py-1.5 rounded-full bg-[#FDF2F4] text-[#640D19] text-xs font-bold capitalize">
                                    {{ str_replace('_', ' ', $o->status) }}
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-stone-400">Belum ada pesanan masuk.</div>
                @endforelse
            </div>
        </div>

        {{-- Notifikasi Terbaru (Khusus Orderan + Tombol × Hapus & Hapus Semua) --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="font-extrabold text-base text-[#2B0A0F]">Notifikasi Terbaru</h2>
                @if($orderNotifications->count())
                    <form action="{{ route('reseller.notif.clear', 'order') }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="text-[11px] text-[#640D19] font-bold hover:underline">Hapus Notifikasi</button>
                    </form>
                @endif
            </div>

            <div class="space-y-2.5 max-h-[360px] overflow-y-auto pr-1">
                @forelse($orderNotifications as $idx => $n)
                    <div class="relative rounded-2xl p-3.5 pr-8 border text-xs {{ $idx === 0 ? 'bg-[#FDF8EA] border-[#E8D299]' : 'bg-[#F7F1EB] border-[#EFE5DC]' }}">
                        <div class="font-extrabold text-[#2B0A0F]">{{ $n->title }}</div>
                        <p class="text-[11px] text-stone-600 mt-0.5">{{ $n->message }}</p>
                        <div class="text-[10px] text-stone-400 mt-1">{{ $n->created_at->diffForHumans() }}</div>
                        <form action="{{ route('reseller.notif.delete', $n->id) }}" method="POST" class="absolute top-2.5 right-2.5">
                            @csrf @method('DELETE')
                            <button class="w-5 h-5 rounded-full hover:bg-black/10 text-stone-500 hover:text-red-600 flex items-center justify-center" title="Hapus">
                                <i class="fa-solid fa-xmark text-[11px]"></i>
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-stone-400 text-center py-6">Belum ada notifikasi pesanan.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Grafik Garis: 3 Produk Penjualan Paling Banyak --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm">
        <div class="flex flex-wrap justify-between items-center gap-2 mb-4">
            <div>
                <h2 class="font-extrabold text-base text-[#2B0A0F]">Grafik Tren 3 Produk Terlaris</h2>
                <p class="text-xs text-stone-400">Perbandingan jumlah unit terjual dari 3 produk paling diminati (6 bulan terakhir)</p>
            </div>
            <span class="px-3.5 py-1 rounded-full bg-[#F7F1EB] text-[#640D19] text-xs font-bold">Top 3 Best Seller</span>
        </div>
        <div class="h-64">
            <canvas id="topProductsLineChart"></canvas>
        </div>
    </div>

</div>

<script>
const seriesData = @json($chartSeries);
new Chart(document.getElementById('topProductsLineChart'), {
    type: 'line',
    data: {
        labels: @json($chartMonths),
        datasets: seriesData.map(s => ({
            label: s.label,
            data: s.data,
            borderColor: s.color,
            backgroundColor: s.color + '20',
            borderWidth: 2.5,
            pointRadius: 4,
            pointHoverRadius: 6,
            tension: 0.35,
            fill: false
        }))
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, font: { size: 11 } } } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
});
</script>
@endsection