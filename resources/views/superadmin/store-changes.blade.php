@extends('layouts.superadmin')
@section('page_title', 'Tinjau Perbarui Data Seller')
@section('page_subtitle', 'Verifikasi pengajuan perubahan nama toko, nama usaha, kategori, pemilik, kontak, alamat, dan dokumen pendukung seller')

@section('header_actions')
    <span class="px-4 py-2 rounded-full bg-[#F5EDD6] text-[#8A6213] text-xs font-bold">
        {{ $counts['pending'] }} Menunggu Tinjauan
    </span>
@endsection

@section('content')
@php
    $requestsPayload = $requests->map(function ($r) {
        $store = $r->store;
        $user  = $r->user;
        $docPath = $r->supporting_doc;
        $docIsPdf = $docPath ? str_ends_with(strtolower($docPath), '.pdf') : false;

        return [
            'id'                => $r->id,
            'code'              => '#CHG-' . str_pad($r->id, 4, '0', STR_PAD_LEFT),
            'status'            => $r->status,
            'created_at'        => $r->created_at->format('d M Y · H:i') . ' WIB',
            'updated_at'        => $r->updated_at->format('d M Y · H:i') . ' WIB',
            'reason'            => $r->reason ?: '-',
            'admin_note'        => $r->admin_note,
            'doc_url'           => $docPath ? asset('storage/' . $docPath) : null,
            'doc_is_pdf'        => $docIsPdf,
            'review_url'        => route('superadmin.store_changes.review', $r->id),
            'email'             => $user?->email ?: '-',

            // Data Lama (saat ini di database)
            'old_store_name'    => $store?->store_name ?: '-',
            'old_business_name' => $store?->business_name ?: '-',
            'old_category_name' => $store?->category_name ?: '-',
            'old_owner_name'    => $user?->name ?: '-',
            'old_phone'         => $store?->phone ?: '-',
            'old_province'      => $store?->province ?: '-',
            'old_city'          => $store?->city ?: '-',
            'old_address'       => $store?->address ?: '-',

            // Data Baru (yang diajukan Seller)
            'new_store_name'    => $r->new_store_name ?: '-',
            'new_business_name' => $r->new_business_name ?: ($store?->business_name ?: '-'),
            'new_category_name' => $r->new_category_name ?: ($store?->category_name ?: '-'),
            'new_owner_name'    => $r->new_owner_name ?: '-',
            'new_phone'         => $r->new_phone ?: '-',
            'new_province'      => $r->new_province ?: ($store?->province ?: '-'),
            'new_city'          => $r->new_city ?: ($store?->city ?: '-'),
            'new_address'       => $r->new_address ?: '-',
        ];
    })->keyBy('id');
@endphp

<div x-data="storeChangePage({{ Js::from($requestsPayload) }}, {{ $focusId ? (int) $focusId : 'null' }})" class="space-y-5">

    {{-- Filter Tab + Search --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-3.5 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2 text-xs">
            @foreach([
                'all'      => 'Semua',
                'pending'  => 'Menunggu',
                'approved' => 'Disetujui',
                'rejected' => 'Ditolak',
            ] as $key => $label)
                <a href="{{ route('superadmin.store_changes', ['status' => $key, 'q' => $search]) }}"
                   class="px-4 py-2 rounded-full font-semibold transition {{ $status === $key ? 'bg-[#640D19] text-white shadow-sm' : 'bg-[#F7F1EB] text-stone-600 hover:bg-[#EFE3D8]' }}">
                    {{ $label }} ({{ $counts[$key] }})
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('superadmin.store_changes') }}" class="relative w-full sm:w-64">
            <input type="hidden" name="status" value="{{ $status }}">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 text-xs"></i>
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama toko / pemilik / alasan..."
                   class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-full pl-9 pr-4 py-2 text-xs focus:outline-none focus:border-[#640D19]">
        </form>
    </div>

    {{-- GRID DINAMIS: Full Tabel -> Split dengan Panel Detail Slide-In --}}
    <div class="grid grid-cols-12 gap-5 items-start">

        {{-- TABEL DAFTAR PENGAJUAN PERUBAHAN DATA SELLER --}}
        <div class="bg-white rounded-2xl border border-[#EFE5DC] shadow-sm overflow-hidden transition-all duration-300"
             :class="selected ? 'col-span-12 lg:col-span-7' : 'col-span-12'">
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead class="bg-[#F7F1EB] text-stone-600 text-left">
                        <tr>
                            <th class="px-5 py-3.5 font-bold">Toko Saat Ini &amp; Diajukan</th>
                            <th class="px-4 py-3.5 font-bold">Pemilik</th>
                            <th class="px-4 py-3.5 font-bold" x-show="!selected">Alasan Perubahan</th>
                            <th class="px-4 py-3.5 font-bold" x-show="!selected">Tanggal</th>
                            <th class="px-4 py-3.5 font-bold">Status</th>
                            <th class="px-5 py-3.5 font-bold text-right" x-text="selected ? 'Detail' : 'Aksi'"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F4EAE1]">
                        @forelse($requests as $req)
                            @php
                                $badge = match($req->status) {
                                    'pending'  => ['bg-[#F5EBD6] text-[#8A6213]', 'Menunggu Tinjauan'],
                                    'approved' => ['bg-emerald-100 text-emerald-800', 'Disetujui'],
                                    default    => ['bg-red-100 text-red-700', 'Ditolak'],
                                };
                            @endphp
                            <tr class="transition cursor-pointer"
                                :class="selected && selected.id === {{ $req->id }} ? 'bg-[#FDF5F6]' : 'hover:bg-[#FAF6F1]'"
                                @click="openDetail({{ $req->id }})">
                                <td class="px-5 py-4">
                                    <div class="font-bold text-[#2B0A0F]">{{ $req->store?->store_name ?? '-' }}</div>
                                    <div class="text-[11px] text-[#640D19] font-semibold mt-0.5 flex items-center gap-1">
                                        <i class="fa-solid fa-arrow-right text-[9px] opacity-70"></i>
                                        <span>{{ $req->new_store_name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="font-medium text-[#2B0A0F]">{{ $req->user?->name ?? '-' }}</div>
                                    @if($req->new_owner_name && $req->new_owner_name !== ($req->user?->name))
                                        <div class="text-[10px] text-stone-400">→ {{ $req->new_owner_name }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-stone-600 max-w-[220px]" x-show="!selected">
                                    <p class="truncate" title="{{ $req->reason }}">{{ $req->reason ?: '-' }}</p>
                                </td>
                                <td class="px-4 py-4 text-stone-500 whitespace-nowrap" x-show="!selected">
                                    {{ $req->created_at->format('d M Y · H:i') }} WIB
                                </td>
                                <td class="px-4 py-4">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold whitespace-nowrap {{ $badge[0] }}">{{ $badge[1] }}</span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <template x-if="selected && selected.id === {{ $req->id }}">
                                        <span class="font-bold text-[#640D19]">Dipilih</span>
                                    </template>
                                    <template x-if="!selected || selected.id !== {{ $req->id }}">
                                        @if($req->status === 'pending')
                                            <button type="button" class="px-4 py-1.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold transition cursor-pointer">Tinjau</button>
                                        @else
                                            <button type="button" class="px-4 py-1.5 rounded-full border border-[#E5D7CA] text-stone-600 hover:bg-[#FAF6F1] font-semibold transition cursor-pointer">Lihat</button>
                                        @endif
                                    </template>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-stone-400">
                                    <i class="fa-regular fa-folder-open text-2xl mb-2 block opacity-40"></i>
                                    Belum ada pengajuan pembaruan data seller.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PANEL DETAIL PERBANDINGAN SLIDE-IN KANAN --}}
        <div x-show="selected" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-6"
             x-transition:enter-end="opacity-100 translate-x-0"
             class="col-span-12 lg:col-span-5 bg-white rounded-2xl border border-[#EFE5DC] shadow-lg p-6 space-y-5">

            <template x-if="selected">
                <div class="space-y-5">
                    {{-- Header Detail --}}
                    <div class="flex justify-between items-start gap-2">
                        <div>
                            <div class="text-[10px] font-extrabold tracking-widest text-[#9E424F] uppercase" x-text="`PENGAJUAN PERUBAHAN ${selected.code}`"></div>
                            <h3 class="text-lg font-extrabold text-[#2B0A0F] mt-0.5" x-text="selected.old_store_name"></h3>
                            <div class="text-[11px] text-stone-400 mt-0.5" x-text="`Diajukan ${selected.created_at} · ${selected.email}`"></div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase"
                                  :class="statusBadgeClass(selected.status)"
                                  x-text="statusLabel(selected.status)"></span>
                            <button type="button" @click="selected = null" class="text-stone-400 hover:text-[#640D19] cursor-pointer">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Alasan Pengajuan Seller --}}
                    <div class="bg-[#FDF8EA] border border-[#E8D299] rounded-xl p-3.5 text-xs">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#8A6213] mb-1">
                            <i class="fa-solid fa-comment-dots mr-1"></i> Alasan Perubahan dari Seller
                        </div>
                        <p class="text-[#3A280A] font-medium leading-relaxed" x-text="selected.reason"></p>
                    </div>

                    {{-- Perbandingan Data Lama vs Data Baru --}}
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between">
                            <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#640D19]">Perbandingan Data Toko</div>
                            <span class="text-[10px] text-stone-400" x-show="selected.status === 'pending'">Bidang yang berubah ditandai warna emas</span>
                        </div>

                        <div class="space-y-2 text-xs">
                            <template x-for="row in comparisonRows(selected)" :key="row.label">
                                <div class="rounded-xl p-3 border transition"
                                     :class="row.changed && selected.status === 'pending'
                                        ? 'bg-[#FDF9F0] border-[#E5C989]'
                                        : 'bg-[#FAF6F1] border-[#EFE5DC]'">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-stone-500" x-text="row.label"></span>
                                        <span x-show="row.changed && selected.status === 'pending'"
                                              class="text-[9px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-[#F5EBD6] text-[#8A6213]">
                                            Diubah
                                        </span>
                                    </div>

                                    <template x-if="selected.status === 'pending'">
                                        <div class="grid grid-cols-2 gap-2.5 pt-0.5">
                                            <div>
                                                <div class="text-[10px] text-stone-400">Saat Ini</div>
                                                <div class="font-medium text-stone-600 break-words" x-text="row.oldVal"></div>
                                            </div>
                                            <div>
                                                <div class="text-[10px] text-[#640D19] font-semibold">Diajukan Baru</div>
                                                <div class="font-bold text-[#2B0A0F] break-words" x-text="row.newVal"></div>
                                            </div>
                                        </div>
                                    </template>

                                    <template x-if="selected.status !== 'pending'">
                                        <div class="font-bold text-[#2B0A0F] break-words" x-text="row.newVal"></div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Dokumen Pendukung --}}
                    <div class="space-y-2">
                        <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#640D19]">Dokumen Pendukung</div>
                        <template x-if="selected.doc_url">
                            <div class="flex items-center justify-between bg-[#FAF6F1] border border-[#EFE5DC] rounded-xl px-4 py-3 text-xs">
                                <div class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-file-shield text-[#640D19]"></i>
                                    <span class="font-semibold text-[#2B0A0F]">Lampiran Bukti / Dokumen Usaha</span>
                                </div>
                                <template x-if="selected.doc_is_pdf">
                                    <a :href="selected.doc_url" target="_blank"
                                       class="text-[#640D19] font-bold hover:underline">Buka PDF</a>
                                </template>
                                <template x-if="!selected.doc_is_pdf">
                                    <button type="button" @click="previewDocUrl = selected.doc_url"
                                            class="text-[#640D19] font-bold hover:underline cursor-pointer">Lihat Foto</button>
                                </template>
                            </div>
                        </template>
                        <template x-if="!selected.doc_url">
                            <div class="bg-[#FAF6F1] border border-dashed border-[#E5D7CA] rounded-xl px-4 py-3 text-[11px] text-stone-400">
                                Seller tidak melampirkan dokumen pendukung tambahan.
                            </div>
                        </template>
                    </div>

                    {{-- TOMBOL AKSI (HANYA MUNCUL JIKA STATUS MASIH PENDING) --}}
                    <template x-if="selected.status === 'pending'">
                        <div class="pt-4 border-t border-[#F4EAE1] space-y-3">
                            <form :action="selected.review_url" method="POST" class="space-y-3">
                                @csrf
                                <input type="hidden" name="decision" value="approved">
                                <div>
                                    <label class="block text-[11px] font-bold text-stone-600 mb-1">Catatan Persetujuan (Opsional)</label>
                                    <input type="text" name="admin_note" placeholder="Contoh: Perubahan nama toko telah diverifikasi."
                                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2 text-xs focus:outline-none focus:border-[#640D19]">
                                </div>
                                <div class="grid grid-cols-2 gap-2.5">
                                    <button type="submit"
                                            onclick="return confirm('Setujui dan langsung terapkan perubahan data toko ini?')"
                                            class="py-2.5 px-4 rounded-full bg-[#2E7D57] hover:bg-[#236344] text-white text-xs font-bold shadow transition cursor-pointer">
                                        <i class="fa-regular fa-circle-check mr-1"></i> Setujui &amp; Terapkan
                                    </button>
                                    <button type="button" @click="rejectModal = true; rejectNote = ''"
                                            class="py-2.5 px-4 rounded-full bg-[#B91C1C] hover:bg-[#991B1B] text-white text-xs font-bold shadow transition cursor-pointer">
                                        <i class="fa-regular fa-circle-xmark mr-1"></i> Tolak
                                    </button>
                                </div>
                            </form>
                        </div>
                    </template>

                    {{-- RINGKASAN KEPUTUSAN (JIKA SUDAH DISETUJUI / DITOLAK — TANPA TOMBOL AKSI) --}}
                    <template x-if="selected.status === 'approved'">
                        <div class="pt-3 border-t border-[#F4EAE1]">
                            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3.5 text-xs">
                                <div class="font-extrabold text-emerald-800 flex items-center gap-1.5">
                                    <i class="fa-solid fa-circle-check"></i> Perubahan Disetujui &amp; Diterapkan
                                </div>
                                <p class="text-[11px] text-emerald-700 mt-1" x-text="`Diproses pada ${selected.updated_at}.`"></p>
                                <p x-show="selected.admin_note" class="text-[11px] text-emerald-900 mt-1.5">
                                    <strong>Catatan Admin:</strong> <span x-text="selected.admin_note"></span>
                                </p>
                            </div>
                        </div>
                    </template>

                    <template x-if="selected.status === 'rejected'">
                        <div class="pt-3 border-t border-[#F4EAE1]">
                            <div class="bg-red-50 border border-red-200 rounded-xl p-3.5 text-xs">
                                <div class="font-extrabold text-red-800 flex items-center gap-1.5">
                                    <i class="fa-solid fa-circle-xmark"></i> Pengajuan Ditolak
                                </div>
                                <p class="text-[11px] text-red-700 mt-1" x-text="`Diproses pada ${selected.updated_at}.`"></p>
                                <p x-show="selected.admin_note" class="text-[11px] text-red-900 mt-1.5">
                                    <strong>Alasan Penolakan:</strong> <span x-text="selected.admin_note"></span>
                                </p>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>

    {{-- MODAL TOLAK PENGAJUAN --}}
    <div x-show="rejectModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="rejectModal = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">
            <div class="bg-[#640D19] text-white px-6 py-4 flex items-center justify-between">
                <h3 class="font-bold text-sm">Tolak Pengajuan Perubahan Data</h3>
                <button type="button" @click="rejectModal = false" class="text-rose-200 hover:text-white cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form x-show="selected" :action="selected?.review_url" method="POST" class="p-6 space-y-4 text-xs">
                @csrf
                <input type="hidden" name="decision" value="rejected">
                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Alasan Penolakan *</label>
                    <textarea name="admin_note" x-model="rejectNote" rows="3" required
                              placeholder="Jelaskan mengapa perubahan data toko ditolak agar seller dapat memperbaikinya..."
                              class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 focus:outline-none focus:border-[#640D19]"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-[#F4EAE1]">
                    <button type="button" @click="rejectModal = false"
                            class="px-4 py-2 rounded-full border border-[#EAE0D5] text-stone-600 font-semibold hover:bg-[#FAF6F1] cursor-pointer">Batal</button>
                    <button type="submit"
                            class="px-5 py-2 rounded-full bg-[#B91C1C] hover:bg-[#991B1B] text-white font-bold shadow cursor-pointer">
                        Konfirmasi Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- LIGHTBOX PRATINJAU DOKUMEN PENDUKUNG --}}
    <div x-show="previewDocUrl" x-cloak x-transition.opacity
         @click="previewDocUrl = null"
         class="fixed inset-0 z-50 bg-black/75 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.stop class="relative max-w-3xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl">
            <div class="bg-[#640D19] text-white px-5 py-3 flex items-center justify-between text-xs font-bold">
                <span>Dokumen Pendukung Perubahan Data Toko</span>
                <div class="flex items-center gap-3">
                    <a :href="previewDocUrl" target="_blank" class="text-[#F3D19C] hover:underline">Buka Tab Baru</a>
                    <button type="button" @click="previewDocUrl = null" class="text-rose-200 hover:text-white text-base cursor-pointer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
            <div class="p-4 bg-[#FAF6F1] flex items-center justify-center max-h-[80vh] overflow-auto">
                <img :src="previewDocUrl" alt="Dokumen Pendukung" class="max-h-[72vh] rounded-xl shadow">
            </div>
        </div>
    </div>

</div>

<script>
function storeChangePage(payload, focusId) {
    return {
        items: payload || {},
        selected: null,
        rejectModal: false,
        rejectNote: '',
        previewDocUrl: null,

        init() {
            if (focusId && this.items[focusId]) {
                this.selected = this.items[focusId];
            }
        },

        openDetail(id) {
            this.selected = this.items[id] || null;
        },

        comparisonRows(item) {
            if (!item) return [];
            const fields = [
                { label: 'Nama Toko',      oldVal: item.old_store_name,    newVal: item.new_store_name },
                { label: 'Nama Usaha',     oldVal: item.old_business_name, newVal: item.new_business_name },
                { label: 'Kategori Usaha', oldVal: item.old_category_name, newVal: item.new_category_name },
                { label: 'Nama Pemilik',   oldVal: item.old_owner_name,    newVal: item.new_owner_name },
                { label: 'No. Telepon',    oldVal: item.old_phone,         newVal: item.new_phone },
                { label: 'Provinsi',       oldVal: item.old_province,      newVal: item.new_province },
                { label: 'Kota / Kab.',    oldVal: item.old_city,          newVal: item.new_city },
                { label: 'Alamat Lengkap', oldVal: item.old_address,       newVal: item.new_address },
            ];
            return fields.map(f => ({
                ...f,
                changed: String(f.oldVal || '').trim() !== String(f.newVal || '').trim(),
            }));
        },

        statusLabel(st) {
            if (st === 'approved') return 'Disetujui';
            if (st === 'rejected') return 'Ditolak';
            return 'Menunggu';
        },

        statusBadgeClass(st) {
            if (st === 'approved') return 'bg-emerald-100 text-emerald-800';
            if (st === 'rejected') return 'bg-red-100 text-red-700';
            return 'bg-[#F5EBD6] text-[#8A6213]';
        }
    };
}
</script>
@endsection
