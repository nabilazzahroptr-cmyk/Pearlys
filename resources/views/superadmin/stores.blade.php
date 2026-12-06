@extends('layouts.superadmin')
@section('page_title', 'Kelola Reseller & Toko')
@section('page_subtitle', 'Pengawasan seluruh toko terdaftar, status operasional, riwayat aktivitas, dan tindak lanjut pelanggaran')

@section('header_actions')
    <span class="px-4 py-2 rounded-full bg-[#F5EDD6] text-[#8A6213] text-xs font-bold">
        {{ $counts['active'] }} Toko Aktif • {{ $counts['inactive'] }} Nonaktif
    </span>
@endsection

@section('content')
@php
    $storeDetails = $stores->map(fn($s) => [
        'id'               => $s->id,
        'code'             => '#RSL-2026-' . str_pad($s->id, 3, '0', STR_PAD_LEFT),
        'store_name'       => $s->store_name,
        'business_name'    => $s->business_name,
        'owner_name'       => $s->user->name,
        'city'             => $s->city,
        'phone'            => $s->phone,
        'address'          => $s->address . ', ' . $s->city,
        'category'         => $s->category_name,
        'products_count'   => $s->products_count,
        'completed_orders' => $s->completed_orders_count,
        'warnings_count'   => $s->warnings_count,
        'rating'           => number_format($s->rating_avg, 1),
        'status'           => $s->status,
        'created_at'       => $s->created_at->format('d M Y'),
        'logo'             => $s->logo ? asset('storage/' . $s->logo) : null,
        'toggle_url'       => route('superadmin.umkm.toggle', $s->id),
    ])->keyBy('id');
@endphp

<div x-data="{ stores: {{ Js::from($storeDetails) }}, activeStore: null }" class="space-y-5">

    {{-- Filter Tab + Search --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-3.5 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2 text-xs">
            @foreach([
                'all'      => 'Semua Toko',
                'active'   => 'Aktif',
                'inactive' => 'Dinonaktifkan',
                'warning'  => 'Dalam Peringatan',
            ] as $key => $label)
                <a href="{{ route('superadmin.stores', ['filter' => $key, 'q' => $search]) }}"
                   class="px-4 py-2 rounded-full font-semibold transition {{ $filter === $key ? 'bg-[#640D19] text-white shadow-sm' : 'bg-[#F7F1EB] text-stone-600 hover:bg-[#EFE3D8]' }}">
                    {{ $label }} ({{ $counts[$key] }})
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('superadmin.stores') }}" class="relative w-full sm:w-64">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 text-xs"></i>
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama toko, pemilik, kota..."
                   class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-full pl-9 pr-4 py-2 text-xs focus:outline-none focus:border-[#640D19]">
        </form>
    </div>

    {{-- Tabel Kelola Toko (Gambar 6) --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-[#F7F1EB] text-stone-600 text-left">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">Nama Toko & Pemilik</th>
                        <th class="px-4 py-3.5 font-bold">Kategori</th>
                        <th class="px-4 py-3.5 font-bold">Produk</th>
                        <th class="px-4 py-3.5 font-bold">Penjualan</th>
                        <th class="px-4 py-3.5 font-bold">Status Toko</th>
                        <th class="px-5 py-3.5 font-bold text-right">Aksi Pengawasan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F4EAE1]">
                    @forelse($stores as $st)
                        <tr class="hover:bg-[#FAF6F1] transition">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-[#F4EAE1] text-[#640D19] font-extrabold flex items-center justify-center overflow-hidden shrink-0">
                                        @if($st->logo)
                                            <img src="{{ asset('storage/'.$st->logo) }}" class="w-full h-full object-cover">
                                        @else
                                            {{ strtoupper(substr($st->store_name, 0, 1)) }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-bold text-[#2B0A0F]">{{ $st->store_name }}</div>
                                        <div class="text-[11px] text-stone-400">{{ $st->user->name }} • {{ $st->city }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-stone-600">{{ $st->category_name }}</td>
                            <td class="px-4 py-4 font-bold">{{ $st->products_count }}</td>
                            <td class="px-4 py-4 font-bold text-[#2B0A0F]">Rp {{ number_format($st->total_sales ?? 0, 0, ',', '.') }}</td>
                            <td class="px-4 py-4">
                                @if($st->status === 'inactive')
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-[#F9DDE1] text-[#9B1C31]">Nonaktif</span>
                                @elseif($st->warnings_count > 0)
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-[#F5EBD6] text-[#8A6213]">Peringatan ({{ $st->warnings_count }})</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">Aktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-3">
                                    <button type="button" @click="activeStore = stores[{{ $st->id }}]"
                                            class="px-3.5 py-1.5 rounded-full bg-[#F7F1EB] hover:bg-[#640D19] hover:text-white text-[#640D19] font-bold transition">
                                        Detail
                                    </button>
                                    {{-- Toggle Switch Aktif/Nonaktif --}}
                                    <form action="{{ route('superadmin.umkm.toggle', $st->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" title="Aktifkan / Nonaktifkan Toko"
                                                class="w-11 h-6 rounded-full p-0.5 transition flex items-center {{ $st->status === 'approved' ? 'bg-[#2E7D57] justify-end' : 'bg-[#E5D7CA] justify-start' }}">
                                            <span class="w-5 h-5 rounded-full bg-white shadow"></span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-stone-400">Belum ada toko yang disetujui.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ================= POP-UP MODAL DETAIL TOKO (Gambar 7) ================= --}}
    <div x-show="activeStore" x-cloak
         x-transition.opacity.duration.250ms
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">

        <div @click.away="activeStore = null"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="bg-white w-full max-w-2xl rounded-[26px] shadow-2xl p-7 space-y-5">

            <template x-if="activeStore">
                <div class="space-y-5">
                    {{-- Header Toko --}}
                    <div class="flex justify-between items-start gap-3">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-[#F4EAE1] text-[#640D19] font-extrabold text-lg flex items-center justify-center overflow-hidden">
                                <template x-if="activeStore.logo"><img :src="activeStore.logo" class="w-full h-full object-cover"></template>
                                <template x-if="!activeStore.logo"><span x-text="activeStore.store_name.charAt(0).toUpperCase()"></span></template>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-lg font-extrabold text-[#2B0A0F]" x-text="activeStore.store_name"></h3>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold"
                                          :class="activeStore.status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700'"
                                          x-text="activeStore.status === 'approved' ? 'Aktif' : 'Nonaktif'"></span>
                                </div>
                                <div class="text-xs text-stone-400 mt-0.5" x-text="`${activeStore.owner_name} • ${activeStore.city} • ID ${activeStore.code}`"></div>
                            </div>
                        </div>
                        <button type="button" @click="activeStore = null" class="text-stone-400 hover:text-[#640D19] text-lg"><i class="fa-solid fa-xmark"></i></button>
                    </div>

                    {{-- 3 Metrik Ringkas --}}
                    <div class="grid grid-cols-3 gap-3 text-xs">
                        <div class="bg-[#F7F1EB] rounded-2xl p-4">
                            <div class="text-[11px] text-stone-400">Kategori</div>
                            <div class="font-extrabold text-[#2B0A0F] mt-1" x-text="activeStore.category"></div>
                        </div>
                        <div class="bg-[#F7F1EB] rounded-2xl p-4">
                            <div class="text-[11px] text-stone-400">Total Produk</div>
                            <div class="font-extrabold text-base text-[#2B0A0F] mt-1" x-text="`${activeStore.products_count} Produk`"></div>
                        </div>
                        <div class="bg-[#F7F1EB] rounded-2xl p-4">
                            <div class="text-[11px] text-stone-400">Rating & SLA</div>
                            <div class="font-extrabold text-base text-[#2B0A0F] mt-1" x-text="`${activeStore.rating} · 99%`"></div>
                        </div>
                    </div>

                    {{-- Legalitas & Alamat --}}
                    <div class="grid sm:grid-cols-2 gap-3 text-xs">
                        <div class="border border-[#EFE5DC] rounded-2xl p-4 space-y-1">
                            <div class="text-[11px] text-stone-400">Data Pemilik & Legalitas</div>
                            <div>Pemilik: <strong x-text="activeStore.owner_name"></strong></div>
                            <div class="text-stone-500" x-text="`${activeStore.business_name} · Terdaftar ${activeStore.created_at}`"></div>
                        </div>
                        <div class="border border-[#EFE5DC] rounded-2xl p-4 space-y-1">
                            <div class="text-[11px] text-stone-400">Kontak & Alamat Toko</div>
                            <div>Telepon: <strong x-text="activeStore.phone"></strong></div>
                            <div class="text-stone-500" x-text="activeStore.address"></div>
                        </div>
                    </div>

                    {{-- Riwayat Aktivitas & Pengawasan --}}
                    <div>
                        <div class="text-xs font-extrabold text-[#2B0A0F] mb-2">Riwayat Aktivitas & Pengawasan</div>
                        <div class="bg-[#F7F1EB] rounded-2xl p-4 text-xs text-stone-700 space-y-1.5">
                            <div>• <strong x-text="`${activeStore.completed_orders} pesanan selesai`"></strong> tercatat dengan performa pengiriman baik.</div>
                            <div>• <strong x-text="`${activeStore.products_count} produk perhiasan`"></strong> telah terpublikasi pada katalog Pearlys.</div>
                            <div>• Catatan peringatan aktif: <strong x-text="`${activeStore.warnings_count} peringatan`"></strong> • Verifikasi dokumen resmi valid.</div>
                        </div>
                    </div>

                    {{-- Footer Modal --}}
                    <div class="flex items-center justify-between pt-2 border-t border-[#F4EAE1]">
                        <form :action="activeStore.toggle_url" method="POST" class="flex items-center gap-2.5 text-xs">
                            @csrf
                            <button type="submit"
                                    class="w-11 h-6 rounded-full p-0.5 transition flex items-center"
                                    :class="activeStore.status === 'approved' ? 'bg-[#2E7D57] justify-end' : 'bg-[#E5D7CA] justify-start'">
                                <span class="w-5 h-5 rounded-full bg-white shadow"></span>
                            </button>
                            <span>Status toko: <strong :class="activeStore.status === 'approved' ? 'text-emerald-700' : 'text-red-700'" x-text="activeStore.status === 'approved' ? 'Aktif' : 'Nonaktif'"></strong></span>
                        </form>

                        <button type="button" @click="activeStore = null"
                                class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white text-xs font-bold shadow transition">
                            Tutup
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

</div>
@endsection