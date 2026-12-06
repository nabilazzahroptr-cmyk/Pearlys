@extends('layouts.superadmin')
@section('page_title', 'Dashboard Super Admin')
@section('page_subtitle', 'Ringkasan aktivitas marketplace, pertumbuhan reseller, dan antrean moderasi platform')

@section('header_actions')
    <span class="px-3.5 py-2 rounded-full bg-[#F5EDD6] text-[#6B4E16] text-xs font-semibold flex items-center gap-1.5">
        <i class="fa-solid fa-clock-rotate-left"></i> Audit Log Aktif
    </span>
    <a href="{{ route('superadmin.verifikasi', ['status' => 'pending']) }}"
       class="px-4 py-2 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white text-xs font-bold shadow transition">
        Tinjau {{ $pendingUmkmCount }} Reseller Baru
    </a>
@endsection

@section('content')
<div class="space-y-6">

    {{-- 3 Kartu Statistik KPI --}}
    <div class="grid md:grid-cols-3 gap-5 max-w-4xl">
        <div class="bg-white rounded-2xl border border-[#EFE5DC] border-l-4 border-l-[#C9A24B] p-5 shadow-sm card-hover">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold text-stone-500">Menunggu Verifikasi</span>
                <i class="fa-regular fa-file-lines text-[#B48422]"></i>
            </div>
            <div class="text-3xl font-extrabold text-[#B48422] mt-2">{{ $pendingUmkmCount }}</div>
            <div class="text-[11px] text-stone-400 mt-1">Pendaftaran Reseller baru</div>
        </div>

        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm card-hover">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold text-stone-500">Total Seller Terdaftar</span>
                <i class="fa-regular fa-id-badge text-[#640D19]"></i>
            </div>
            <div class="text-3xl font-extrabold text-[#2B0A0F] mt-2">{{ $totalSellers }}</div>
            <div class="text-[11px] text-stone-400 mt-1">{{ $verifiedSellers }} terverifikasi • {{ $otherSellers }} proses/nonaktif</div>
        </div>

        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm card-hover">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold text-stone-500">Total Toko Aktif</span>
                <i class="fa-solid fa-store text-emerald-700"></i>
            </div>
            <div class="text-3xl font-extrabold text-emerald-700 mt-2">{{ $activeStores }}</div>
            <div class="text-[11px] text-stone-400 mt-1">{{ $inactiveStores }} toko dinonaktifkan sementara</div>
        </div>
    </div>

    {{-- Pendaftaran Reseller Terbaru --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-bold text-base text-[#2B0A0F]">Pendaftaran Reseller Terbaru</h2>
            <a href="{{ route('superadmin.verifikasi') }}" class="text-xs font-bold text-[#640D19] hover:underline">Verifikasi</a>
        </div>

        <div class="space-y-3">
            @forelse($latestStores as $st)
                <a href="{{ route('superadmin.verifikasi', ['status' => $st->status]) }}"
                   class="flex items-center justify-between bg-[#F7F1EB] hover:bg-[#F1E6DC] rounded-xl px-5 py-3.5 transition group">
                    <div>
                        <div class="font-bold text-sm text-[#2B0A0F] group-hover:text-[#640D19]">{{ $st->store_name }}</div>
                        <div class="text-xs text-stone-500 mt-0.5">{{ $st->category_name }} • {{ $st->city }}</div>
                    </div>
                    @php
                        $badge = match($st->status) {
                            'pending'  => ['bg-[#EFE3CA] text-[#8A6213]', 'Menunggu'],
                            'revision' => ['bg-[#F7DCE0] text-[#9B1C31]', 'Perlu Perbaikan'],
                            'approved' => ['bg-emerald-100 text-emerald-800', 'Disetujui'],
                            default    => ['bg-red-100 text-red-700', 'Ditolak'],
                        };
                    @endphp
                    <span class="px-3.5 py-1 rounded-full text-[11px] font-bold {{ $badge[0] }}">{{ $badge[1] }}</span>
                </a>
            @empty
                <p class="text-xs text-stone-400 py-4 text-center">Belum ada pendaftaran reseller terbaru.</p>
            @endforelse
        </div>
    </div>

    {{-- Grafik Komisi Marketplace (Animated Gradient Maroon Bars) --}}
    @php
        $barColors = ['#DEC3C6', '#C89EA3', '#B07980', '#96545D', '#7E3540', '#640D19'];
    @endphp
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm max-w-2xl"
         x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 120)">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="font-bold text-base text-[#2B0A0F]">Grafik Komisi Marketplace</h2>
                <p class="text-xs text-stone-400 mt-0.5">Nilai komisi & volume pesanan 6 bulan terakhir</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-[#F7F1EB] text-[#640D19] text-[11px] font-semibold">
                {{ $months[0] }} – {{ end($months) }} {{ date('Y') }}
            </span>
        </div>

        <div class="grid grid-cols-6 gap-4 items-end h-52 pt-6 px-2 border-b border-[#EFE5DC]">
            @foreach($commissions as $i => $val)
                @php
                    $pct = $val > 0 ? max(18, round(($val / $maxCommission) * 100)) : 14;
                    $labelVal = $val >= 1000000 ? round($val / 1000000, 1).' jt' : ($val >= 1000 ? round($val / 1000).' rb' : 'Rp 0');
                @endphp
                <div class="flex flex-col items-center h-full justify-end group">
                    <span class="text-[11px] font-bold mb-2 {{ $i === 5 ? 'text-[#640D19]' : 'text-stone-500' }}">{{ $labelVal }}</span>
                    <div class="w-10 rounded-t-xl transition-all duration-700 ease-out group-hover:opacity-90"
                         style="background-color: {{ $barColors[$i] }};"
                         :style="loaded ? 'height: {{ $pct }}%' : 'height: 4%'"></div>
                </div>
            @endforeach
        </div>
        <div class="grid grid-cols-6 gap-4 text-center pt-2.5 px-2 text-xs">
            @foreach($months as $i => $m)
                <span class="{{ $i === 5 ? 'font-extrabold text-[#640D19]' : 'text-stone-500' }}">{{ $m }}</span>
            @endforeach
        </div>
    </div>

</div>
@endsection