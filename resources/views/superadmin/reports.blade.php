@extends('layouts.superadmin')
@section('page_title', 'Laporan Marketplace, Komisi & Pajak')
@section('page_subtitle', 'Rekapitulasi penjualan, komisi per transaksi, dan pengaturan tarif pajak platform')

@section('header_actions')
    <form method="GET" action="{{ route('superadmin.reports') }}">
        <select name="month" onchange="this.form.submit()"
                class="px-4 py-2 rounded-full bg-[#F5EDD6] text-[#6B4E16] text-xs font-bold focus:outline-none cursor-pointer">
            <option value="all" @selected($monthFilter === 'all')>Semua Periode</option>
            @for($i = 0; $i < 6; $i++)
                @php $d = now()->subMonths($i); @endphp
                <option value="{{ $d->format('Y-m') }}" @selected($monthFilter === $d->format('Y-m'))>
                    Laporan Bulanan — {{ $d->translatedFormat('M Y') }}
                </option>
            @endfor
        </select>
    </form>
@endsection

@section('content')
<div class="space-y-6">

    {{-- 3 Kartu Ringkasan KPI (Gambar 6 Atas) --}}
    <div class="grid md:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl border border-[#EFE5DC] border-l-4 border-l-[#C9A24B] p-5 shadow-sm card-hover">
            <div class="text-xs text-stone-500">Pendapatan Komisi ({{ $commissionRate }}%)</div>
            <div class="text-2xl font-extrabold text-[#640D19] mt-2">Rp {{ number_format($totalCommission, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-[#EFE5DC] border-l-4 border-l-[#640D19] p-5 shadow-sm card-hover">
            <div class="text-xs text-stone-500">Pajak Terkumpul ({{ $taxRate }}%)</div>
            <div class="text-2xl font-extrabold text-[#2B0A0F] mt-2">Rp {{ number_format($totalTax, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm card-hover">
            <div class="text-xs text-stone-500">Seller / Toko Aktif</div>
            <div class="text-2xl font-extrabold text-emerald-700 mt-2">{{ $totalSellers }} / {{ $activeStores }}</div>
        </div>
    </div>

    {{-- Pengaturan Komisi & Pajak per Transaksi (Gambar 6 Tengah) --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm">
        <h2 class="font-extrabold text-sm text-[#2B0A0F]">Pengaturan Komisi & Pajak per Transaksi</h2>
        <p class="text-xs text-stone-400 mt-0.5 mb-4">Atur persentase komisi marketplace dan tarif pajak yang dikenakan otomatis pada setiap transaksi checkout</p>

        <form action="{{ route('superadmin.commission.update') }}" method="POST" class="flex flex-wrap items-end gap-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-[#2B0A0F] mb-1.5">Komisi Platform (%)</label>
                <input type="number" step="0.1" name="commission_rate" value="{{ $commissionRate }}" required
                       class="w-36 bg-[#FAF6F1] border border-[#EAE0D5] rounded-full px-4 py-2 text-sm font-semibold focus:outline-none focus:border-[#640D19]">
            </div>
            <div>
                <label class="block font-bold text-[#2B0A0F] mb-1.5">Tarif Pajak (%)</label>
                <input type="number" step="0.1" name="tax_rate" value="{{ $taxRate }}" required
                       class="w-36 bg-[#FAF6F1] border border-[#EAE0D5] rounded-full px-4 py-2 text-sm font-semibold focus:outline-none focus:border-[#640D19]">
            </div>
            <button class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow transition">
                Terapkan Tarif
            </button>
        </form>
    </div>

    {{-- Tabel Rincian Transaksi Masuk (Gambar 6 Bawah) --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-4">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <div>
                <div class="text-[10px] font-extrabold tracking-widest text-[#9E424F] uppercase">LAPORAN TRANSAKSI MASUK</div>
                <h2 class="text-lg font-extrabold text-[#2B0A0F]">Rincian Komisi & Pajak Setiap Transaksi Masuk</h2>
            </div>
            <span class="px-3.5 py-1.5 rounded-full bg-[#F5EDD6] text-[#8A6213] text-xs font-bold">
                Komisi: {{ $commissionRate }}% · Pajak: {{ $taxRate }}%
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-[#F7F1EB] text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-3.5 font-bold">ID Transaksi</th>
                        <th class="px-4 py-3.5 font-bold">Tanggal</th>
                        <th class="px-4 py-3.5 font-bold">Toko Reseller</th>
                        <th class="px-4 py-3.5 font-bold">Produk</th>
                        <th class="px-4 py-3.5 font-bold text-right">Nilai Transaksi</th>
                        <th class="px-4 py-3.5 font-bold text-right">Komisi</th>
                        <th class="px-4 py-3.5 font-bold text-right">Pajak</th>
                        <th class="px-4 py-3.5 font-bold text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F4EAE1]">
                    @forelse($orders as $o)
                        <tr class="hover:bg-[#FAF6F1] transition">
                            <td class="px-4 py-3.5 font-extrabold text-[#640D19]">#{{ $o->order_number }}</td>
                            <td class="px-4 py-3.5 text-stone-500">{{ $o->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3.5 font-semibold">{{ $o->store->store_name }}</td>
                            <td class="px-4 py-3.5 text-stone-600">
                                @foreach($o->items as $it)
                                    <div>{{ $it->product_name }} ({{ $it->quantity }}x)</div>
                                @endforeach
                            </td>
                            <td class="px-4 py-3.5 text-right font-semibold">Rp {{ number_format($o->subtotal, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 text-right font-bold text-[#640D19]">+Rp {{ number_format($o->commission_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 text-right">Rp {{ number_format($o->tax_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 text-center">
                                @if($o->payment_status === 'paid')
                                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[11px]">Masuk</span>
                                @elseif($o->payment_status === 'refunded')
                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 font-bold text-[11px]">Refund</span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-[#F5EBD6] text-[#8A6213] font-bold text-[11px]">Menunggu</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-10 text-center text-stone-400">Belum ada transaksi masuk pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection