@extends('layouts.reseller')
@section('page_title', 'Kelola Pesanan & Pengiriman')
@section('page_subtitle', 'Proses pesanan masuk, terbitkan barcode resi, kemas siap kirim, hingga pantau pengiriman')

@section('header_actions')
    <span class="px-4 py-2 rounded-full bg-[#F5EDD6] text-[#8A6213] text-xs font-bold">Isolasi Toko: {{ $store->store_name }}</span>
@endsection

@section('content')
@php
    $ordersPayload = $orders->map(fn($o) => [
        'id'            => $o->id,
        'order_number'  => $o->order_number,
        'customer'      => $o->user->name,
        'phone'         => $o->address_snapshot['phone'] ?? $o->user->phone ?? '-',
        'address'       => trim(($o->address_snapshot['house_number'] ?? '').' '.($o->address_snapshot['village'] ?? '').', '.($o->address_snapshot['district'] ?? '').', '.($o->address_snapshot['city'] ?? '').' '.($o->address_snapshot['postal_code'] ?? ''), ', '),
        'courier'       => $o->courier,
        'resi'          => $o->tracking_number ?: ('PRL-RESI-' . date('Y') . str_pad($o->id, 4, '0', STR_PAD_LEFT)),
        'subtotal_fmt'  => 'Rp ' . number_format($o->subtotal, 0, ',', '.'),
        'payment_method'=> $o->payment_method,
        'status'        => $o->status,
        'created_at'    => $o->created_at->format('d M Y, H:i') . ' WIB',
        'shipped_at'    => $o->shipped_at?->format('d M Y, H:i') . ' WIB',
        'items_text'    => $o->items->map(fn($it) => $it->quantity.'× '.$it->product_name)->join(', '),
        'total_weight'  => $o->items->sum(fn($it) => ($it->product->weight_gram ?? 5) * $it->quantity) . ' gr',
        'accept_url'    => route('reseller.orders.accept', $o->id),
        'ready_url'     => route('reseller.orders.ready', $o->id),
        'ship_url'      => route('reseller.orders.ship', $o->id),
        'complete_url'  => route('reseller.orders.complete', $o->id),
        'label_url'     => route('reseller.orders.label', $o->id),
    ])->keyBy('id');
@endphp

<div x-data="ordersPage({{ Js::from($ordersPayload) }}, {{ $orders->first()->id ?? 'null' }})" class="space-y-5">

    {{-- Tab Status + Search --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2 text-xs">
            @foreach([
                'pending_payment' => 'Pesanan Masuk',
                'processing'      => 'Diproses',
                'ready_to_ship'   => 'Siap Kirim',
                'shipped'         => 'Dikirim',
                'completed'       => 'Selesai',
                'cancelled'       => 'Dibatalkan',
            ] as $stKey => $stLabel)
                <a href="{{ route('reseller.orders', ['status' => $stKey, 'q' => $q]) }}"
                   class="px-4 py-2 rounded-full font-semibold border transition {{ $status === $stKey ? 'bg-[#640D19] text-white border-[#640D19] shadow-sm' : 'bg-white text-stone-600 border-[#EFE5DC] hover:bg-[#F7F1EB]' }}">
                    {{ $stLabel }} ({{ $counts[$stKey] }})
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('reseller.orders') }}" class="relative w-full sm:w-64">
            <input type="hidden" name="status" value="{{ $status }}">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 text-xs"></i>
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari no. pesanan / resi..."
                   class="w-full bg-white border border-[#EAE0D5] rounded-full pl-9 pr-4 py-2 text-xs focus:outline-none focus:border-[#640D19]">
        </form>
    </div>

    {{-- Split Layout Tabel + Panel Detail Kanan (Gambar 6, 14, 15) --}}
    <div class="grid lg:grid-cols-12 gap-5 items-start">

        <div class="lg:col-span-7 bg-white rounded-2xl border border-[#EFE5DC] shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead class="bg-[#F7F1EB] text-stone-600 text-left">
                        <tr>
                            <th class="px-4 py-3.5 font-bold">Pesanan &amp; Customer</th>
                            <th class="px-4 py-3.5 font-bold">Produk</th>
                            <th class="px-4 py-3.5 font-bold">Total</th>
                            <th class="px-4 py-3.5 font-bold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F4EAE1]">
                        @forelse($orders as $o)
                            <tr @click="active = orders[{{ $o->id }}]"
                                :class="active && active.id === {{ $o->id }} ? 'bg-[#FDF5F6]' : 'hover:bg-[#FAF6F1]'"
                                class="cursor-pointer transition">
                                <td class="px-4 py-4">
                                    <div class="font-extrabold text-[#640D19]">#{{ $o->order_number }}</div>
                                    <div class="text-[11px] text-stone-500">{{ $o->user->name }} · {{ $o->created_at->format('d M Y') }}</div>
                                </td>
                                <td class="px-4 py-4 text-stone-600 max-w-[180px] truncate">{{ $o->items->map(fn($it) => $it->quantity.'× '.$it->product_name)->join(', ') }}</td>
                                <td class="px-4 py-4 font-extrabold">Rp {{ number_format($o->subtotal,0,',','.') }}</td>
                                <td class="px-4 py-4">
                                    <span class="px-2.5 py-1 rounded-full bg-[#F5EBD6] text-[#8A6213] text-[10px] font-bold uppercase">{{ str_replace('_',' ',$o->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-10 text-center text-stone-400">Tidak ada pesanan pada status ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Panel Detail Pesanan Kanan --}}
        <div class="lg:col-span-5 bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-md space-y-4">
            <template x-if="active">
                <div class="space-y-4 text-xs">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-[10px] font-extrabold tracking-widest text-[#9E424F] uppercase" x-text="active.status.replaceAll('_',' ')"></div>
                            <h3 class="text-lg font-extrabold text-[#2B0A0F] mt-0.5" x-text="`Detail #${active.order_number}`"></h3>
                        </div>
                        <div class="text-base font-extrabold text-[#640D19]" x-text="active.subtotal_fmt"></div>
                    </div>

                    <div class="bg-[#F7F1EB] rounded-2xl p-4">
                        <div class="font-extrabold text-[#2B0A0F]" x-text="`${active.customer} (${active.phone})`"></div>
                        <div class="text-stone-500 mt-1" x-text="active.address"></div>
                    </div>

                    <div class="border border-[#EFE5DC] rounded-2xl p-4">
                        <div class="font-bold text-[#2B0A0F]" x-text="active.items_text"></div>
                        <div class="text-stone-400 mt-0.5" x-text="`${active.courier} · ${active.total_weight}`"></div>
                    </div>

                    <div class="border border-[#EFE5DC] rounded-2xl p-3.5 flex justify-between items-center">
                        <span class="text-stone-500"><i class="fa-solid fa-barcode text-[#640D19] mr-1.5"></i>No. Resi &amp; Barcode:</span>
                        <strong class="text-[#640D19]" x-text="active.resi"></strong>
                    </div>

                    {{-- Timeline Pengiriman jika status Dikirim (Gambar 15) --}}
                    <template x-if="active.status === 'shipped'">
                        <div class="bg-[#F7F1EB] rounded-2xl p-4 space-y-2">
                            <div class="flex items-start gap-2"><span class="w-2.5 h-2.5 rounded-full bg-[#2E7D57] mt-1"></span><div><div class="font-bold">Paket dalam pengantaran kurir ke alamat tujuan</div><div class="text-[11px] text-stone-400" x-text="active.courier"></div></div></div>
                            <div class="flex items-start gap-2"><span class="w-2.5 h-2.5 rounded-full bg-stone-300 mt-1"></span><div><div class="text-stone-600">Diserahkan ke kurir</div><div class="text-[11px] text-stone-400" x-text="active.shipped_at || active.created_at"></div></div></div>
                        </div>
                    </template>

                    {{-- Checklist Pengemasan jika status Siap Kirim (Gambar 14) --}}
                    <template x-if="active.status === 'ready_to_ship'">
                        <div class="bg-[#F7F1EB] rounded-2xl p-4 space-y-1 text-[11px] text-stone-600">
                            <div class="font-bold text-[#2B0A0F] text-[10px] uppercase mb-1">STATUS PENGEMASAN</div>
                            <div><i class="fa-regular fa-circle-check text-[#2E7D57] mr-1"></i> Box perhiasan &amp; segel aman terpasang</div>
                            <div><i class="fa-regular fa-circle-check text-[#2E7D57] mr-1"></i> Label barcode 100×150mm sudah ditempel</div>
                        </div>
                    </template>

                    {{-- Tombol Barcode Pop-up & Packing Slip --}}
                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" @click="barcodeModal = true"
                                class="py-2.5 rounded-full bg-[#C9A24B] hover:bg-[#b58e3a] text-[#2B0A0F] font-bold transition">
                            <i class="fa-solid fa-barcode mr-1"></i> Tampilkan Barcode
                        </button>
                        <a :href="active.label_url" target="_blank"
                           class="py-2.5 rounded-full border border-[#EAE0D5] hover:bg-[#FAF6F1] text-center font-bold text-[#2B0A0F] transition">
                            Packing Slip
                        </a>
                    </div>

                    {{-- Tombol Aksi Alur Pesanan --}}
                    <template x-if="active.status === 'pending_payment'">
                        <form :action="active.accept_url" method="POST">@csrf
                            <button class="w-full py-3 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow">Terima &amp; Terbitkan Resi</button>
                        </form>
                    </template>
                    <template x-if="active.status === 'processing'">
                        <form :action="active.ready_url" method="POST">@csrf
                            <button class="w-full py-3 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow">Selesai Dikemas (Siap Kirim)</button>
                        </form>
                    </template>
                    <template x-if="active.status === 'ready_to_ship'">
                        <form :action="active.ship_url" method="POST">@csrf
                            <button class="w-full py-3 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow"><i class="fa-solid fa-truck-fast mr-1"></i> Serahkan ke Kurir (Dikirim)</button>
                        </form>
                    </template>
                    <template x-if="active.status === 'shipped'">
                        <form :action="active.complete_url" method="POST">@csrf
                            <button class="w-full py-3 rounded-full bg-[#2E7D57] hover:bg-[#236344] text-white font-bold shadow"><i class="fa-regular fa-circle-check mr-1"></i> Tandai Pesanan Selesai</button>
                        </form>
                    </template>
                </div>
            </template>

            <template x-if="!active">
                <p class="text-xs text-stone-400 text-center py-8">Pilih salah satu pesanan di sebelah kiri untuk melihat detail &amp; barcode pengiriman.</p>
            </template>
        </div>
    </div>

    {{-- POP-UP MODAL LABEL PENGIRIMAN & BARCODE 100×150mm (Gambar 13) --}}
    <div x-show="barcodeModal" x-cloak x-transition.opacity.duration.250ms
         class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="barcodeModal = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="bg-white w-full max-w-md rounded-[26px] shadow-2xl p-6 space-y-4">

            <template x-if="active">
                <div class="space-y-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-extrabold text-base text-[#2B0A0F]">Label Pengiriman &amp; Barcode</h3>
                            <p class="text-[11px] text-stone-400" x-text="`Format standar kurir 100 × 150 mm · #${active.order_number}`"></p>
                        </div>
                        <button type="button" @click="barcodeModal = false" class="text-stone-400 hover:text-[#640D19]"><i class="fa-solid fa-xmark"></i></button>
                    </div>

                    <div class="border-2 border-[#4B0811] rounded-2xl p-5 space-y-3 text-xs">
                        <div class="flex justify-between items-center border-b border-[#EFE5DC] pb-2.5">
                            <span class="font-extrabold text-base tracking-widest text-[#640D19]">PEARLYS</span>
                            <span class="px-2.5 py-0.5 border border-[#4B0811] rounded font-bold text-[10px]" x-text="active.courier"></span>
                        </div>
                        <div class="border-b border-[#EFE5DC] pb-2">
                            <strong>Pengirim:</strong> {{ $store->store_name }} · {{ $store->city }}
                        </div>
                        <div class="border-b border-[#EFE5DC] pb-2">
                            <strong>Penerima:</strong> <span x-text="`${active.customer} (${active.phone})`"></span><br>
                            <span class="text-stone-600" x-text="active.address"></span>
                        </div>
                        <div class="flex justify-between border-b border-[#EFE5DC] pb-2">
                            <span><strong>Isi:</strong> <span x-text="active.items_text"></span></span>
                            <span><strong>Berat:</strong> <span x-text="active.total_weight"></span></span>
                        </div>
                        <div class="text-center pt-1">
                            <div class="text-[10px] text-stone-400 tracking-widest">NO. RESI &amp; BARCODE PENGIRIMAN</div>
                            <div class="my-2 h-12 mx-auto w-56" style="background: repeating-linear-gradient(90deg, #2B0A0F 0 3px, transparent 3px 5px, #2B0A0F 5px 6px, transparent 6px 9px, #2B0A0F 9px 13px, transparent 13px 15px);"></div>
                            <div class="font-mono font-extrabold text-sm tracking-widest text-[#2B0A0F]" x-text="active.resi"></div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2.5">
                        <button type="button" @click="barcodeModal = false" class="px-5 py-2 rounded-full border border-[#EAE0D5] text-xs font-semibold">Tutup</button>
                        <a :href="active.label_url" target="_blank" class="px-5 py-2 rounded-full bg-[#640D19] text-white text-xs font-bold shadow">
                            <i class="fa-solid fa-print mr-1"></i> Cetak Label
                        </a>
                    </div>
                </div>
            </template>
        </div>
    </div>

</div>

<script>
function ordersPage(map, firstId) {
    return { orders: map, active: firstId ? map[firstId] : null, barcodeModal: false };
}
</script>
@endsection