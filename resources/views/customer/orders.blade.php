@extends('layouts.customer')
@section('title', 'Pesanan Saya — AuraGold')
@section('content')
<div class="max-w-5xl mx-auto px-4 my-8 space-y-5">
    <h1 class="text-2xl font-bold">Riwayat & Pemantauan Pesanan</h1>

    @forelse($orders as $o)
        <div class="bg-white rounded-2xl border p-5 space-y-4">
            <div class="flex flex-wrap justify-between items-center border-b pb-3 gap-2">
                <div>
                    <span class="font-bold">{{ $o->order_number }}</span>
                    <span class="text-xs text-stone-500 ml-2">Toko: {{ $o->store->store_name }}</span>
                </div>
                <div class="flex gap-2 text-xs">
                    <span class="px-2.5 py-1 rounded-full font-semibold bg-amber-100 text-amber-800 uppercase">{{ str_replace('_', ' ', $o->status) }}</span>
                    <span class="px-2.5 py-1 rounded-full font-semibold {{ $o->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-100 text-stone-700' }} uppercase">{{ $o->payment_status }}</span>
                </div>
            </div>

            @foreach($o->items as $item)
                <div class="flex justify-between text-sm">
                    <span>{{ $item->product_name }} (x{{ $item->quantity }})</span>
                    <strong>Rp {{ number_format($item->subtotal,0,',','.') }}</strong>
                </div>
            @endforeach

            <div class="bg-stone-50 p-3 rounded-lg text-xs flex flex-wrap justify-between gap-2">
                <div>Kurir: <strong>{{ $o->courier }}</strong> | Resi: <strong>{{ $o->tracking_number ?? 'Belum dicetak' }}</strong></div>
                <div>Total Bayar (Termasuk Pajak, Ongkir & Asuransi): <strong class="text-amber-700 text-sm">Rp {{ number_format($o->total_amount,0,',','.') }}</strong></div>
            </div>

            {{-- Tombol Aksi Sesuai Status --}}
            <div class="flex flex-wrap gap-2">
                @if($o->status === 'pending_payment')
                    <form action="{{ route('customer.orders.pay', $o->id) }}" method="POST">@csrf
                        <button class="btn-gold text-white px-4 py-2 rounded-lg text-xs font-semibold">Bayar Sekarang (Simulasi Lunas)</button>
                    </form>
                @endif

                @if(in_array($o->status, ['pending_payment', 'processing']))
                    <form action="{{ route('customer.orders.cancel', $o->id) }}" method="POST" onsubmit="return confirm('Ajukan pembatalan pesanan ini?')">@csrf
                        <button class="bg-red-100 text-red-700 px-4 py-2 rounded-lg text-xs font-semibold">Ajukan Pembatalan</button>
                    </form>
                @endif

                @if($o->status === 'shipped')
                    <form action="{{ route('customer.orders.complete', $o->id) }}" method="POST">@csrf
                        <button class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-xs font-semibold">Konfirmasi Pesanan Diterima</button>
                    </form>
                @endif
            </div>

            {{-- Form Ulasan & Pengajuan Retur setelah selesai --}}
            @if($o->status === 'completed')
                <div class="grid md:grid-cols-2 gap-4 pt-3 border-t text-xs">
                    <form action="{{ route('customer.orders.review', $o->id) }}" method="POST" enctype="multipart/form-data" class="space-y-2 bg-amber-50/50 p-3 rounded-xl border">
                        @csrf
                        <div class="font-bold">Beri Rating & Ulasan Produk</div>
                        <select name="product_id" class="w-full border rounded p-1.5 bg-white">
                            @foreach($o->items as $it)<option value="{{ $it->product_id }}">{{ $it->product_name }}</option>@endforeach
                        </select>
                        <select name="rating" class="w-full border rounded p-1.5 bg-white">
                            <option value="5">★★★★★ (5 - Sangat Memuaskan)</option>
                            <option value="4">★★★★ (4 - Bagus)</option>
                            <option value="3">★★★ (3 - Cukup)</option>
                            <option value="2">★★ (2 - Kurang)</option>
                            <option value="1">★ (1 - Buruk)</option>
                        </select>
                        <textarea name="comment" required placeholder="Ceritakan kualitas perhiasan..." class="w-full border rounded p-1.5"></textarea>
                        <input type="file" name="media" class="w-full text-[11px]">
                        <button class="btn-gold text-white px-3 py-1.5 rounded font-semibold">Kirim Ulasan</button>
                    </form>

                    <form action="{{ route('customer.orders.claim', $o->id) }}" method="POST" enctype="multipart/form-data" class="space-y-2 bg-stone-50 p-3 rounded-xl border">
                        @csrf
                        <div class="font-bold">Pengajuan Terkait Pesanan (Retur/Komplain)</div>
                        <select name="type" class="w-full border rounded p-1.5 bg-white">
                            <option value="return">Retur / Tukar Barang</option>
                            <option value="refund">Pengembalian Dana</option>
                            <option value="damage">Barang Rusak / Tidak Sesuai</option>
                        </select>
                        <textarea name="reason" required placeholder="Jelaskan kendala produk..." class="w-full border rounded p-1.5"></textarea>
                        <input type="file" name="media" class="w-full text-[11px]">
                        <button class="bg-stone-800 text-white px-3 py-1.5 rounded font-semibold">Kirim Pengajuan</button>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <div class="bg-white p-8 rounded-2xl border text-center text-stone-500">Belum ada riwayat pesanan.</div>
    @endforelse
</div>
@endsection
