@extends('layouts.reseller')
@section('page_title', 'Laporan Penjualan Toko')
@section('page_subtitle', 'Ringkasan omzet, grafik penjualan, dan pratinjau dokumen laporan resmi milik ' . $store->store_name)

@section('header_actions')
    <div class="flex flex-wrap items-center gap-2 text-xs">
        @foreach(['daily'=>'Harian','weekly'=>'Mingguan','monthly'=>'Bulanan'] as $k=>$lbl)
            <a href="{{ route('reseller.reports', ['period'=>$k]) }}"
               class="px-3.5 py-2 rounded-full font-bold {{ $period===$k ? 'bg-[#640D19] text-white' : 'bg-[#F7F1EB] text-stone-600' }}">{{ $lbl }}</a>
        @endforeach
        <a href="{{ route('reseller.reports.pdf', ['period'=>$period]) }}" target="_blank"
           class="px-4 py-2 rounded-full bg-white border border-[#640D19] text-[#640D19] font-bold hover:bg-[#FDF5F6]">
            <i class="fa-regular fa-file-pdf mr-1"></i> PDF Resmi
        </a>
        <a href="{{ route('reseller.reports.excel', ['period'=>$period]) }}"
           class="px-4 py-2 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow">
            <i class="fa-solid fa-file-excel mr-1"></i> Export Excel
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-6">
    {{-- 4 Kartu KPI --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-[#640D19] text-white rounded-2xl p-5 shadow-md card-hover">
            <div class="text-xs text-rose-200/85">Total Penjualan (Gross)</div>
            <div class="text-2xl font-extrabold mt-2">Rp {{ number_format($grossSales,0,',','.') }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm card-hover">
            <div class="text-xs text-stone-500">Pendapatan Bersih</div>
            <div class="text-2xl font-extrabold text-[#2E7D57] mt-2">Rp {{ number_format($netIncome,0,',','.') }}</div>
            <div class="text-[11px] text-stone-400 mt-1">Setelah komisi &amp; diskon</div>
        </div>
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm card-hover">
            <div class="text-xs text-stone-500">Jumlah Produk Terjual</div>
            <div class="text-2xl font-extrabold text-[#2B0A0F] mt-2">{{ $totalQtySold }} pcs</div>
        </div>
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm card-hover">
            <div class="text-xs text-stone-500">Jumlah Pesanan Selesai</div>
            <div class="text-2xl font-extrabold text-[#2B0A0F] mt-2">{{ $completedCount }} pesanan</div>
            <div class="text-[11px] text-stone-400 mt-1">Tingkat selesai {{ $completionRate }}%</div>
        </div>
    </div>

    {{-- Grafik Tren Pendapatan & Produk Terlaris --}}
    @php $barCols = ['#F2E2E4', '#E8D1D5', '#96545D', '#640D19']; @endphp
    <div class="grid lg:grid-cols-12 gap-5">
        <div class="lg:col-span-8 bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm" x-data="{ ok: false }" x-init="setTimeout(()=>ok=true,120)">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-extrabold text-sm text-[#2B0A0F]">Grafik Tren Pendapatan</h2>
                <span class="text-xs text-stone-400">{{ $periodLabel }}</span>
            </div>
            <div class="grid grid-cols-4 gap-4 items-end h-44 pt-4 border-b border-[#EFE5DC]">
                @foreach($weeks as $i => $w)
                    @php $pct = $w['value'] > 0 ? max(22, round(($w['value']/$maxWeek)*100)) : 15; @endphp
                    <div class="flex flex-col items-center h-full justify-end">
                        <div class="w-full rounded-t-xl transition-all duration-700" style="background:{{ $barCols[$i] }}" :style="ok ? 'height:{{ $pct }}%' : 'height:5%'"></div>
                    </div>
                @endforeach
            </div>
            <div class="grid grid-cols-4 gap-4 text-center text-xs text-stone-500 pt-2">
                @foreach($weeks as $i => $w)<span class="{{ $i===3 ? 'font-extrabold text-[#640D19]' : '' }}">{{ $w['label'] }}</span>@endforeach
            </div>
        </div>

        <div class="lg:col-span-4 bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm space-y-3">
            <h2 class="font-extrabold text-sm text-[#2B0A0F]">Produk Terlaris</h2>
            @forelse(array_slice($productRows, 0, 3) as $row)
                <div class="bg-[#F7F1EB] rounded-2xl p-3 flex items-center gap-3 text-xs">
                    <div class="w-10 h-10 rounded-xl bg-white border border-[#EFE5DC] flex items-center justify-center overflow-hidden shrink-0">
                        @if($row['image'])<img src="{{ asset('storage/'.$row['image']) }}" class="w-full h-full object-cover">@else<i class="fa-solid fa-gem text-[#640D19]/40"></i>@endif
                    </div>
                    <div class="min-w-0">
                        <div class="font-bold text-[#2B0A0F] truncate">{{ $row['name'] }}</div>
                        <div class="text-[11px] text-stone-500">{{ $row['qty'] }} terjual · Rp {{ number_format($row['subtotal'],0,',','.') }}</div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-stone-400">Belum ada produk terjual pada periode ini.</p>
            @endforelse
        </div>
    </div>

    {{-- PREVIEW DOKUMEN LAPORAN PENJUALAN RESMI (Gambar 8 Bawah) --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-7 shadow-sm space-y-5">
        <div class="flex flex-wrap justify-between items-start gap-4 pb-4 border-b-2 border-[#640D19]">
            <div>
                <div class="text-[10px] font-extrabold tracking-widest text-[#9E424F] uppercase">PREVIEW DOKUMEN LAPORAN PENJUALAN</div>
                <h2 class="text-lg font-extrabold text-[#2B0A0F] mt-0.5">LAPORAN PENJUALAN TOKO — {{ strtoupper($store->store_name) }}</h2>
                <div class="text-xs text-stone-500 mt-0.5">{{ $store->business_name }} · {{ $store->address }}, {{ $store->city }} · Periode: {{ $periodLabel }}</div>
            </div>
            <div class="text-right text-xs">
                <div class="font-bold text-[#2B0A0F]">No. Dokumen: {{ $docNumber }}</div>
                <div class="text-stone-400">Dicetak: {{ now()->format('d M Y, H:i') }} WIB</div>
            </div>
        </div>

        <table class="w-full text-xs">
            <thead class="bg-[#F7F1EB] text-left">
                <tr><th class="px-4 py-3">No</th><th class="px-4 py-3">Nama Produk</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Terjual</th><th class="px-4 py-3 text-right">Harga Satuan</th><th class="px-4 py-3 text-right">Subtotal Penjualan</th></tr>
            </thead>
            <tbody class="divide-y divide-[#F4EAE1]">
                @forelse($productRows as $idx => $r)
                    <tr>
                        <td class="px-4 py-3">{{ $idx+1 }}</td>
                        <td class="px-4 py-3 font-bold">{{ $r['name'] }}</td>
                        <td class="px-4 py-3 text-stone-500">{{ $r['category'] }}</td>
                        <td class="px-4 py-3">{{ $r['qty'] }} pcs</td>
                        <td class="px-4 py-3 text-right">Rp {{ number_format($r['price'],0,',','.') }}</td>
                        <td class="px-4 py-3 text-right font-bold">Rp {{ number_format($r['subtotal'],0,',','.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-6 text-center text-stone-400">Belum ada penjualan pada periode ini.</td></tr>
                @endforelse
                <tr class="bg-[#F7F1EB] font-bold">
                    <td colspan="5" class="px-4 py-3 text-right">Total Penjualan Kotor (Gross)</td>
                    <td class="px-4 py-3 text-right">Rp {{ number_format($grossSales,0,',','.') }}</td>
                </tr>
                <tr class="bg-[#F7F1EB] font-extrabold text-[#640D19]">
                    <td colspan="5" class="px-4 py-3 text-right">Total Pendapatan Bersih Seller</td>
                    <td class="px-4 py-3 text-right">Rp {{ number_format($netIncome,0,',','.') }}</td>
                </tr>
            </tbody>
        </table>

        {{-- Footer Pengesahan --}}
        <div class="flex flex-wrap justify-between items-end pt-6 text-xs">
            <div class="text-stone-400">Catatan: Data bersumber langsung dari transaksi lunas milik toko di sistem Pearlys.</div>
            <div class="text-center min-w-[200px]">
                <div class="text-stone-500">{{ $store->city }}, {{ now()->translatedFormat('d F Y') }}</div>
                <div class="h-14"></div>
                <div class="font-extrabold text-[#2B0A0F] border-b border-stone-400 pb-0.5">{{ auth()->user()->name }}</div>
                <div class="text-[11px] text-stone-500 mt-0.5">Pemilik {{ $store->store_name }}</div>
            </div>
        </div>
    </div>
</div>
@endsection