@extends('layouts.dashboard')
@section('page_title', 'Kelola Pesanan, Transaksi & Laporan Penjualan')
@section('content')
<div class="space-y-6">
    {{-- Ringkasan Transaksi & Laporan Penjualan --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border"><div class="text-xs text-stone-500">Total Pemasukan Kotor</div><div class="text-lg font-bold">Rp {{ number_format($grossIncome,0,',','.') }}</div></div>
        <div class="bg-white p-4 rounded-xl border"><div class="text-xs text-stone-500">Pendapatan Bersih (Potong Komisi)</div><div class="text-lg font-bold text-emerald-700">Rp {{ number_format($netIncome,0,',','.') }}</div></div>
        <div class="bg-white p-4 rounded-xl border"><div class="text-xs text-stone-500">Menunggu Bayar / Refund</div><div class="text-lg font-bold">{{ $unpaidCount }} / <span class="text-red-600">{{ $refundCount }}</span></div></div>
        <div class="bg-white p-4 rounded-xl border flex flex-col justify-between">
            <div class="text-xs text-stone-500">Pesanan Selesai: <strong>{{ $completedCount }}</strong></div>
            <a href="{{ route('reseller.reports.export') }}" class="mt-2 text-center bg-stone-900 text-amber-300 py-1.5 rounded-lg text-xs font-semibold"><i class="fa-solid fa-file-csv mr-1"></i>Ekspor Laporan CSV</a>
        </div>
    </div>

    {{-- Daftar Pesanan & Proses Resi / Pengiriman --}}
    <div class="bg-white p-5 rounded-xl border overflow-x-auto">
        <h2 class="font-bold mb-4">Daftar Pesanan & Transaksi Toko</h2>
        <table class="w-full text-sm">
            <thead class="text-left text-xs text-stone-500 border-b">
                <tr><th class="py-2">Pesanan</th><th>Pembeli & Alamat</th><th>Rincian</th><th>Status Bayar</th><th>Status Pesanan</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $o)
                    <tr class="border-b align-top">
                        <td class="py-3">
                            <div class="font-bold">{{ $o->order_number }}</div>
                            <div class="text-xs text-stone-500">{{ $o->created_at->format('d M Y H:i') }}</div>
                            @if($o->tracking_number)<div class="text-xs text-amber-700 font-semibold">Resi: {{ $o->tracking_number }}</div>@endif
                        </td>
                        <td class="py-3 text-xs">
                            <strong>{{ $o->user->name }}</strong><br>
                            {{ $o->address_snapshot['city'] ?? '' }}, {{ $o->address_snapshot['province'] ?? '' }}<br>
                            Kurir: {{ $o->courier }}
                        </td>
                        <td class="py-3 text-xs">
                            @foreach($o->items as $it)<div>{{ $it->product_name }} (x{{ $it->quantity }})</div>@endforeach
                            <div class="font-bold mt-1">Subtotal: Rp {{ number_format($o->subtotal,0,',','.') }}</div>
                        </td>
                        <td class="py-3"><span class="text-xs px-2 py-0.5 rounded uppercase {{ $o->payment_status==='paid'?'bg-emerald-100 text-emerald-800':($o->payment_status==='refunded'?'bg-red-100 text-red-700':'bg-stone-100') }}">{{ $o->payment_status }}</span></td>
                        <td class="py-3"><span class="text-xs px-2 py-0.5 rounded uppercase bg-amber-100 text-amber-800">{{ str_replace('_',' ',$o->status) }}</span></td>
                        <td class="py-3 space-y-1">
                            @if($o->status === 'processing')
                                <form action="{{ route('reseller.orders.receipt', $o->id) }}" method="POST" target="_blank">@csrf
                                    <button class="bg-blue-600 text-white px-3 py-1 rounded text-xs">Cetak Resi (Siap Kirim)</button>
                                </form>
                            @elseif($o->status === 'ready_to_ship')
                                <a href="{{ route('reseller.orders.label', $o->id) }}" target="_blank" class="block text-center bg-stone-200 px-3 py-1 rounded text-xs">Lihat Resi</a>
                                <form action="{{ route('reseller.orders.ship', $o->id) }}" method="POST">@csrf
                                    <button class="w-full bg-emerald-600 text-white px-3 py-1 rounded text-xs">Serahkan Kurir (Dikirim)</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-6 text-center text-stone-400">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
