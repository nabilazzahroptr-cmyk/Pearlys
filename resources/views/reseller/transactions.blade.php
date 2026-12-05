@extends('layouts.reseller')
@section('page_title', 'Transaksi Toko')
@section('page_subtitle', 'Riwayat pembayaran masuk bulanan, metode bayar customer, dan ekspor laporan Excel resmi toko')

@section('header_actions')
    <a href="{{ route('reseller.transactions.excel', ['month' => $month]) }}"
       class="px-5 py-2.5 rounded-full bg-[#2E7D57] hover:bg-[#236344] text-white text-xs font-bold shadow transition">
        <i class="fa-solid fa-file-excel mr-1.5"></i> Export Excel Resmi
    </a>
@endsection

@section('content')
<div class="space-y-5">
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-[#640D19] text-white rounded-2xl p-5 shadow-md card-hover">
            <div class="text-xs text-rose-200/85">Total Pemasukan Sukses</div>
            <div class="text-2xl font-extrabold mt-2">Rp {{ number_format($totalIncome,0,',','.') }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm card-hover">
            <div class="text-xs text-stone-500">Transaksi Lunas</div>
            <div class="text-2xl font-extrabold text-[#2E7D57] mt-2">{{ $paidCount }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm card-hover">
            <div class="text-xs text-stone-500">Menunggu Pelunasan</div>
            <div class="text-2xl font-extrabold text-[#B48422] mt-2">{{ $unpaidCount }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm card-hover">
            <div class="text-xs text-stone-500">Dibatalkan / Refund</div>
            <div class="text-2xl font-extrabold text-[#B91C1C] mt-2">{{ $refundCount }}</div>
        </div>
    </div>

    {{-- Filter Bulanan + Status + Search --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-3.5 shadow-sm flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-2">
            @foreach(['all'=>'Semua','paid'=>'Lunas','unpaid'=>'Menunggu Bayar','refunded'=>'Refund'] as $k => $lbl)
                <a href="{{ route('reseller.transactions', ['month'=>$month, 'status'=>$k, 'q'=>$q]) }}"
                   class="px-4 py-2 rounded-full font-semibold {{ $status === $k ? 'bg-[#640D19] text-white' : 'bg-[#F7F1EB] text-stone-600' }}">{{ $lbl }}</a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('reseller.transactions') }}" class="flex flex-wrap gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <select name="month" onchange="this.form.submit()" class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-full px-3.5 py-2 font-semibold">
                <option value="all" @selected($month==='all')>Semua Bulan</option>
                @for($i=0; $i<12; $i++)
                    @php $m = now()->subMonths($i); @endphp
                    <option value="{{ $m->format('Y-m') }}" @selected($month===$m->format('Y-m'))>{{ $m->translatedFormat('F Y') }}</option>
                @endfor
            </select>
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari ID transaksi / customer..."
                   class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-full px-4 py-2 focus:outline-none focus:border-[#640D19]">
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-[#EFE5DC] shadow-sm overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-[#F7F1EB] text-stone-600 text-left">
                <tr>
                    <th class="px-5 py-3.5 font-bold">ID Transaksi</th>
                    <th class="px-4 py-3.5 font-bold">No. Pesanan</th>
                    <th class="px-4 py-3.5 font-bold">Tanggal</th>
                    <th class="px-4 py-3.5 font-bold">Customer</th>
                    <th class="px-4 py-3.5 font-bold">Metode Bayar</th>
                    <th class="px-4 py-3.5 font-bold">Total</th>
                    <th class="px-5 py-3.5 font-bold text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F4EAE1]">
                @forelse($orders as $o)
                    <tr class="hover:bg-[#FAF6F1]">
                        <td class="px-5 py-4 font-extrabold text-[#2B0A0F]">TRX-{{ $o->created_at->format('Ymd') }}-{{ str_pad($o->id, 2, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-4 py-4 font-semibold text-[#640D19]">#{{ $o->order_number }}</td>
                        <td class="px-4 py-4 text-stone-500">{{ $o->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-4 font-semibold">{{ $o->user->name }}</td>
                        <td class="px-4 py-4 text-stone-600">{{ $o->payment_method }}</td>
                        <td class="px-4 py-4 font-extrabold {{ $o->payment_status==='paid' ? 'text-[#2E7D57]' : 'text-[#B91C1C]' }}">Rp {{ number_format($o->subtotal,0,',','.') }}</td>
                        <td class="px-5 py-4 text-center">
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold {{ $o->payment_status==='paid' ? 'bg-[#2E7D57] text-white' : ($o->payment_status==='refunded' ? 'bg-[#B91C1C] text-white' : 'bg-[#F5EBD6] text-[#8A6213]') }}">
                                {{ $o->payment_status==='paid' ? 'Lunas' : ($o->payment_status==='refunded' ? 'Refund' : 'Menunggu') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-10 text-center text-stone-400">Belum ada transaksi pada bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection