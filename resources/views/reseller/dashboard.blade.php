@extends('layouts.dashboard')
@section('page_title', 'Dashboard Reseller & Toko Saya')
@section('content')
<div class="space-y-6">
    {{-- Ringkasan Statistik --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-xl border"><div class="text-xs text-stone-500">Total Penjualan (Lunas)</div><div class="text-xl font-bold text-amber-700 mt-1">Rp {{ number_format($totalSales,0,',','.') }}</div></div>
        <div class="bg-white p-5 rounded-xl border"><div class="text-xs text-stone-500">Total Produk</div><div class="text-xl font-bold mt-1">{{ $totalProducts }}</div></div>
        <div class="bg-white p-5 rounded-xl border"><div class="text-xs text-stone-500">Pesanan Baru</div><div class="text-xl font-bold text-blue-600 mt-1">{{ $newOrdersCount }}</div></div>
        <div class="bg-white p-5 rounded-xl border"><div class="text-xs text-stone-500">Pesanan Selesai</div><div class="text-xl font-bold text-emerald-600 mt-1">{{ $completedOrdersCount }}</div></div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Pesanan Terbaru --}}
        <div class="lg:col-span-2 bg-white p-5 rounded-xl border">
            <h2 class="font-bold mb-3">Pesanan Terbaru Masuk</h2>
            <table class="w-full text-sm">
                <thead class="text-left text-xs text-stone-500 border-b">
                    <tr><th class="py-2">No Pesanan</th><th>Customer</th><th>Subtotal</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $o)
                        <tr class="border-b last:border-0">
                            <td class="py-2 font-semibold">{{ $o->order_number }}</td>
                            <td>{{ $o->user->name }}</td>
                            <td>Rp {{ number_format($o->subtotal,0,',','.') }}</td>
                            <td><span class="text-xs px-2 py-0.5 rounded bg-amber-100 text-amber-800 uppercase">{{ $o->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-4 text-center text-stone-400">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Notifikasi Terbaru --}}
        <div class="bg-white p-5 rounded-xl border">
            <h2 class="font-bold mb-3">Notifikasi Terbaru</h2>
            <div class="space-y-2.5 text-xs">
                @forelse($notifications as $n)
                    <div class="p-2.5 bg-stone-50 rounded-lg border">
                        <div class="font-bold">{{ $n->title }}</div>
                        <div class="text-stone-600">{{ $n->message }}</div>
                    </div>
                @empty
                    <p class="text-stone-400">Belum ada notifikasi.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Toko Saya --}}
    <div class="bg-white p-5 rounded-xl border">
        <div class="flex justify-between items-center mb-3">
            <div>
                <h2 class="font-bold text-lg">Toko Saya: {{ $store->store_name }}</h2>
                <p class="text-xs text-stone-500">{{ $store->address }} • Rating ★ {{ $store->rating_avg }}</p>
            </div>
            <a href="{{ route('store.profile', $store->id) }}" target="_blank" class="text-xs text-amber-700 font-semibold underline">Lihat Halaman Publik →</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @foreach($products as $p)
                <div class="border rounded-lg p-3 text-xs">
                    <div class="font-bold truncate">{{ $p->name }}</div>
                    <div class="text-amber-700 font-semibold mt-1">Rp {{ number_format($p->price,0,',','.') }}</div>
                    <div class="text-stone-500">Stok: {{ $p->stock }} | {{ $p->weight_gram }}g</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
