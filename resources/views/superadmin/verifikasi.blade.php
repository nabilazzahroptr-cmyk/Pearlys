@extends('layouts.superadmin')
@section('page_title', 'Verifikasi Pendaftaran Reseller')
@section('page_subtitle', 'Pemeriksaan kelengkapan identitas pemilik, data usaha, dokumen pendukung, dan persetujuan pembukaan toko')

@section('header_actions')
    <span class="px-4 py-2 rounded-full bg-[#F5EDD6] text-[#8A6213] text-xs font-bold">
        {{ $counts['pending'] }} Menunggu Verifikasi
    </span>
@endsection

@section('content')
@php
    $storesPayload = $stores->map(fn($s) => [
        'id'            => $s->id,
        'code'          => '#RSL-' . str_pad($s->id, 4, '0', STR_PAD_LEFT),
        'store_name'    => $s->store_name,
        'business_name' => $s->business_name,
        'owner_name'    => $s->user->name,
        'email'         => $s->user->email,
        'owner_phone'   => $s->user->phone ?: '-',
        'phone'         => $s->phone ?: '-',
        'category'      => $s->category_name,
        'province'      => $s->province ?: '-',
        'city'          => $s->city ?: '-',
        'description'   => $s->description ?: '-',
        'address'       => $s->address ?: '-',
        'created_at'    => $s->created_at->format('d M Y · H:i') . ' WIB',
        'status'        => $s->status,
        'status_reason' => $s->status_reason,
        'ktp_url'       => $s->ktp_photo ? asset('storage/' . $s->ktp_photo) : null,
        'store_url'     => $s->store_photo ? asset('storage/' . $s->store_photo) : null,
        'doc_url'       => $s->business_doc ? asset('storage/' . $s->business_doc) : null,
        'other_url'     => $s->other_doc ? asset('storage/' . $s->other_doc) : null,
        'verify_url'    => route('superadmin.umkm.verify', $s->id),
    ])->keyBy('id');
@endphp

<div x-data="verifikasiPage({{ Js::from($storesPayload) }})" class="space-y-5">

    {{-- Filter Tab + Search --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-3.5 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2 text-xs">
            @foreach([
                'all'      => 'Semua',
                'pending'  => 'Menunggu',
                'revision' => 'Perlu Perbaikan',
                'approved' => 'Disetujui',
                'rejected' => 'Ditolak',
            ] as $key => $label)
                <a href="{{ route('superadmin.verifikasi', ['status' => $key, 'q' => $search]) }}"
                   class="px-4 py-2 rounded-full font-semibold transition {{ $status === $key ? 'bg-[#640D19] text-white shadow-sm' : 'bg-[#F7F1EB] text-stone-600 hover:bg-[#EFE3D8]' }}">
                    {{ $label }} ({{ $counts[$key] }})
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('superadmin.verifikasi') }}" class="relative w-full sm:w-64">
            <input type="hidden" name="status" value="{{ $status }}">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 text-xs"></i>
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama toko / pemilik..."
                   class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-full pl-9 pr-4 py-2 text-xs focus:outline-none focus:border-[#640D19]">
        </form>
    </div>

    {{-- GRID DINAMIS: Full Tabel -> Split dengan Panel Detail Slide-In --}}
    <div class="grid grid-cols-12 gap-5 items-start">

        {{-- TABEL DAFTAR PENDAFTAR RESELLER --}}
        <div class="bg-white rounded-2xl border border-[#EFE5DC] shadow-sm overflow-hidden transition-all duration-300"
             :class="selected ? 'col-span-12 lg:col-span-7' : 'col-span-12'">
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead class="bg-[#F7F1EB] text-stone-600 text-left">
                        <tr>
                            <th class="px-5 py-3.5 font-bold">Usaha &amp; Toko</th>
                            <th class="px-4 py-3.5 font-bold">Pemilik</th>
                            <th class="px-4 py-3.5 font-bold">Kategori</th>
                            <th class="px-4 py-3.5 font-bold" x-show="!selected">Tanggal Pengajuan</th>
                            <th class="px-4 py-3.5 font-bold">Status</th>
                            <th class="px-5 py-3.5 font-bold text-right" x-text="selected ? 'Detail' : 'Aksi'"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F4EAE1]">
                        @forelse($stores as $st)
                            @php
                                $badge = match($st->status) {
                                    'pending'  => ['bg-[#F5EBD6] text-[#8A6213]', 'Menunggu Verifikasi'],
                                    'revision' => ['bg-[#F9DDE1] text-[#9B1C31]', 'Perlu Perbaikan'],
                                    'approved' => ['bg-emerald-100 text-emerald-800', 'Disetujui'],
                                    default    => ['bg-red-100 text-red-700', 'Ditolak'],
                                };
                            @endphp
                            <tr class="transition cursor-pointer"
                                :class="selected && selected.id === {{ $st->id }} ? 'bg-[#FDF5F6]' : 'hover:bg-[#FAF6F1]'"
                                @click="openDetail({{ $st->id }})">
                                <td class="px-5 py-4">
                                    <div class="font-bold text-[#2B0A0F]">{{ $st->store_name }}</div>
                                    <div class="text-[11px] text-stone-400">{{ $st->business_name }}</div>
                                </td>
                                <td class="px-4 py-4 font-medium">{{ $st->user->name }}</td>
                                <td class="px-4 py-4 text-stone-600">{{ $st->category_name }}</td>
                                <td class="px-4 py-4 text-stone-500" x-show="!selected">{{ $st->created_at->format('d M Y · H:i') }} WIB</td>
                                <td class="px-4 py-4">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold whitespace-nowrap {{ $badge[0] }}">{{ $badge[1] }}</span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <template x-if="selected && selected.id === {{ $st->id }}">
                                        <span class="font-bold text-[#640D19]">Dipilih</span>
                                    </template>
                                    <template x-if="!selected || selected.id !== {{ $st->id }}">
                                        @if($st->status === 'pending')
                                            <button type="button" class="px-4 py-1.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold transition">Tinjau</button>
                                        @else
                                            <button type="button" class="px-4 py-1.5 rounded-full border border-[#E5D7CA] text-stone-600 hover:bg-[#FAF6F1] font-semibold transition">Lihat</button>
                                        @endif
                                    </template>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-10 text-center text-stone-400">Tidak ada data pendaftaran reseller.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PANEL DETAIL PENDAFTAR SLIDE-IN KANAN (LENGKAP SESUAI DATA PENDAFTARAN RESELLER) --}}
        <div x-show="selected" x-cloak
             x-transition:enter="transition ease-out duration-350"
             x-transition:enter-start="opacity-0 translate-x-6"
             x-transition:enter-end="opacity-100 translate-x-0"
             class="col-span-12 lg:col-span-5 bg-white rounded-2xl border border-[#EFE5DC] shadow-lg p-6 space-y-5">

            <template x-if="selected">
                <div class="space-y-5">
                    <div class="flex justify-between items-start gap-2">
                        <div>
                            <div class="text-[10px] font-extrabold tracking-widest text-[#9E424F] uppercase" x-text="`DETAIL PENDAFTAR ${selected.code}`"></div>
                            <h3 class="text-xl font-extrabold text-[#2B0A0F] mt-0.5" x-text="selected.store_name"></h3>
                            <div class="text-[11px] text-stone-400 mt-0.5" x-text="`Diajukan ${selected.created_at}`"></div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase"
                                  :class="statusBadgeClass(selected.status)"
                                  x-text="statusLabel(selected.status)"></span>
                            <button type="button" @click="selected = null" class="text-stone-400 hover:text-[#640D19]"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                    </div>

                    {{-- 1. DATA PEMILIK --}}
                    <div class="pt-3 border-t border-[#F4EAE1] space-y-2.5">
                        <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#640D19]">1. Data Pemilik</div>
                        <div class="grid grid-cols-2 gap-3 text-xs bg-[#FAF6F1] rounded-xl p-3.5 border border-[#EFE5DC]">
                            <div>
                                <div class="text-[11px] text-stone-400">Nama Lengkap Pemilik</div>
                                <div class="font-bold text-[#2B0A0F] mt-0.5" x-text="selected.owner_name"></div>
                            </div>
                            <div>
                                <div class="text-[11px] text-stone-400">No. HP Pemilik</div>
                                <div class="font-bold text-[#2B0A0F] mt-0.5" x-text="selected.owner_phone"></div>
                            </div>
                            <div class="col-span-2">
                                <div class="text-[11px] text-stone-400">Email Akun</div>
                                <div class="font-bold text-[#2B0A0F] mt-0.5 break-all" x-text="selected.email"></div>
                            </div>
                        </div>
                    </div>

                    {{-- 2. DATA USAHA & TOKO --}}
                    <div class="space-y-2.5">
                        <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#640D19]">2. Data Usaha &amp; Toko</div>
                        <div class="grid grid-cols-2 gap-3 text-xs bg-[#FAF6F1] rounded-xl p-3.5 border border-[#EFE5DC]">
                            <div>
                                <div class="text-[11px] text-stone-400">Nama Usaha</div>
                                <div class="font-bold text-[#2B0A0F] mt-0.5" x-text="selected.business_name"></div>
                            </div>
                            <div>
                                <div class="text-[11px] text-stone-400">Nama Toko</div>
                                <div class="font-bold text-[#2B0A0F] mt-0.5" x-text="selected.store_name"></div>
                            </div>
                            <div>
                                <div class="text-[11px] text-stone-400">Kategori Usaha</div>
                                <div class="font-bold text-[#2B0A0F] mt-0.5" x-text="selected.category"></div>
                            </div>
                            <div>
                                <div class="text-[11px] text-stone-400">Telepon Toko</div>
                                <div class="font-bold text-[#2B0A0F] mt-0.5" x-text="selected.phone"></div>
                            </div>
                            <div>
                                <div class="text-[11px] text-stone-400">Provinsi</div>
                                <div class="font-bold text-[#2B0A0F] mt-0.5" x-text="selected.province"></div>
                            </div>
                            <div>
                                <div class="text-[11px] text-stone-400">Kota / Kabupaten</div>
                                <div class="font-bold text-[#2B0A0F] mt-0.5" x-text="selected.city"></div>
                            </div>
                            <div class="col-span-2">
                                <div class="text-[11px] text-stone-400">Deskripsi Usaha</div>
                                <div class="font-medium text-[#2B0A0F] mt-0.5 leading-relaxed whitespace-pre-line" x-text="selected.description"></div>
                            </div>
                            <div class="col-span-2">
                                <div class="text-[11px] text-stone-400">Alamat Lengkap Usaha</div>
                                <div class="font-bold text-[#2B0A0F] mt-0.5 leading-relaxed whitespace-pre-line" x-text="selected.address"></div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. DOKUMEN PENDUKUNG (4 DOKUMEN LENGKAP) --}}
                    <div class="space-y-2">
                        <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#640D19]">3. Dokumen Pendukung</div>

                        <div class="bg-[#F7F1EB] rounded-xl px-4 py-3 flex justify-between items-center text-xs">
                            <span class="flex items-center gap-2.5">
                                <i class="fa-solid" :class="selected.ktp_url ? 'fa-circle-check text-[#2E7D57]' : 'fa-circle-minus text-stone-400'"></i>
                                <span>Foto KTP Pemilik</span>
                            </span>
                            <template x-if="selected.ktp_url"><a :href="selected.ktp_url" target="_blank" class="font-bold text-[#640D19] hover:underline">Lihat Foto</a></template>
                            <template x-if="!selected.ktp_url"><span class="text-stone-400">Belum diunggah</span></template>
                        </div>

                        <div class="bg-[#F7F1EB] rounded-xl px-4 py-3 flex justify-between items-center text-xs">
                            <span class="flex items-center gap-2.5">
                                <i class="fa-solid" :class="selected.store_url ? 'fa-circle-check text-[#2E7D57]' : 'fa-circle-minus text-stone-400'"></i>
                                <span>Foto Tempat Usaha</span>
                            </span>
                            <template x-if="selected.store_url"><a :href="selected.store_url" target="_blank" class="font-bold text-[#640D19] hover:underline">Lihat Foto</a></template>
                            <template x-if="!selected.store_url"><span class="text-stone-400">Belum diunggah</span></template>
                        </div>

                        <div class="bg-[#F7F1EB] rounded-xl px-4 py-3 flex justify-between items-center text-xs">
                            <span class="flex items-center gap-2.5">
                                <i class="fa-solid" :class="selected.doc_url ? 'fa-circle-check text-[#2E7D57]' : 'fa-circle-minus text-stone-400'"></i>
                                <span>Identitas Usaha (NIB)</span>
                            </span>
                            <template x-if="selected.doc_url"><a :href="selected.doc_url" target="_blank" class="font-bold text-[#640D19] hover:underline">Lihat File</a></template>
                            <template x-if="!selected.doc_url"><span class="text-stone-400">Belum diunggah</span></template>
                        </div>

                        <div class="bg-[#F7F1EB] rounded-xl px-4 py-3 flex justify-between items-center text-xs">
                            <span class="flex items-center gap-2.5">
                                <i class="fa-solid" :class="selected.other_url ? 'fa-circle-check text-[#2E7D57]' : 'fa-circle-minus text-stone-400'"></i>
                                <span>Dokumen Lainnya</span>
                            </span>
                            <template x-if="selected.other_url"><a :href="selected.other_url" target="_blank" class="font-bold text-[#640D19] hover:underline">Lihat File</a></template>
                            <template x-if="!selected.other_url"><span class="text-stone-400">Tidak dilampirkan</span></template>
                        </div>
                    </div>

                    {{-- TOMBOL AKSI: HANYA MUNCUL JIKA STATUS MASIH PENDING (BELUM DILAKUKAN AKSI) --}}
                    <template x-if="selected.status === 'pending'">
                        <div class="space-y-2.5 pt-2 border-t border-[#F4EAE1]">
                            <div class="grid grid-cols-2 gap-3">
                                <form :action="selected.verify_url" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button class="w-full py-3 rounded-full bg-[#2E7D57] hover:bg-[#236344] text-white text-xs font-bold shadow transition cursor-pointer">
                                        <i class="fa-regular fa-circle-check mr-1"></i> Setujui Reseller
                                    </button>
                                </form>
                                <button type="button" @click="openRejectModal('rejected')"
                                        class="w-full py-3 rounded-full bg-[#B91C1C] hover:bg-[#991B1B] text-white text-xs font-bold shadow transition cursor-pointer">
                                    <i class="fa-regular fa-circle-xmark mr-1"></i> Tolak
                                </button>
                            </div>
                            <button type="button" @click="openRejectModal('revision')"
                                    class="w-full py-2.5 rounded-full bg-[#F7F1EB] hover:bg-[#EFE3D8] text-[#640D19] text-xs font-bold transition cursor-pointer">
                                <i class="fa-regular fa-file-lines mr-1"></i> Minta Perbaikan Dokumen
                            </button>
                        </div>
                    </template>

                    {{-- RINGKASAN KEPUTUSAN JIKA SUDAH DILAKUKAN AKSI (SELURUH BUTTON AKSI HILANG) --}}
                    <template x-if="selected.status !== 'pending'">
                        <div class="pt-2 border-t border-[#F4EAE1]">
                            <template x-if="selected.status === 'approved'">
                                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-3.5 text-xs flex items-start gap-2.5">
                                    <i class="fa-solid fa-circle-check text-emerald-600 mt-0.5"></i>
                                    <div>
                                        <div class="font-bold">Pendaftaran Telah Disetujui</div>
                                        <p class="text-[11px] text-emerald-700 mt-0.5">Toko reseller ini sudah aktif. Pengelolaan lanjutan tersedia di menu Kelola Reseller &amp; Toko.</p>
                                    </div>
                                </div>
                            </template>
                            <template x-if="selected.status === 'revision' || selected.status === 'rejected'">
                                <div class="bg-[#FDF4F5] border border-[#F2D5D9] text-[#7A202D] rounded-xl p-3.5 text-xs space-y-1">
                                    <div class="font-bold flex items-center gap-1.5">
                                        <i class="fa-solid fa-circle-exclamation text-[#B91C1C]"></i>
                                        <span x-text="selected.status === 'revision' ? 'Menunggu Perbaikan dari Pendaftar' : 'Pendaftaran Telah Ditolak'"></span>
                                    </div>
                                    <p class="text-[11px] leading-relaxed" x-text="selected.status_reason || 'Tidak ada catatan tambahan.'"></p>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>

    {{-- ================= POP-UP MODAL TOLAK / PERBAIKAN ================= --}}
    <div x-show="rejectModal" x-cloak
         x-transition.opacity.duration.250ms
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">

        <div @click.away="rejectModal = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="bg-white w-full max-w-lg rounded-[26px] shadow-2xl p-7 space-y-5">

            <template x-if="selected">
                <form :action="selected.verify_url" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="status" :value="decisionType">

                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-[10px] font-extrabold tracking-widest text-[#B91C1C] uppercase" x-text="`TINDAKAN VERIFIKASI • ${selected.code}`"></div>
                            <h3 class="text-xl font-extrabold text-[#2B0A0F] mt-0.5"
                                x-text="decisionType === 'rejected' ? 'Tolak Pendaftaran Reseller' : 'Minta Perbaikan Dokumen'"></h3>
                            <p class="text-xs text-stone-400" x-text="`${selected.store_name} • Pemilik: ${selected.owner_name}`"></p>
                        </div>
                        <button type="button" @click="rejectModal = false" class="text-stone-400 hover:text-[#640D19] text-lg"><i class="fa-solid fa-xmark"></i></button>
                    </div>

                    {{-- Jenis Keputusan --}}
                    <div>
                        <label class="block text-xs font-bold text-[#2B0A0F] mb-2">Jenis Keputusan</label>
                        <div class="grid grid-cols-2 gap-2.5 text-xs">
                            <button type="button" @click="decisionType = 'rejected'"
                                    :class="decisionType === 'rejected' ? 'border-[#B91C1C] bg-red-50 text-[#B91C1C] font-bold' : 'border-[#EAE0D5] bg-[#FAF6F1] text-stone-600'"
                                    class="py-2.5 px-3 rounded-full border transition">
                                <i class="fa-regular fa-circle-xmark mr-1"></i> Tolak Pendaftaran
                            </button>
                            <button type="button" @click="decisionType = 'revision'"
                                    :class="decisionType === 'revision' ? 'border-[#640D19] bg-[#FDF5F6] text-[#640D19] font-bold' : 'border-[#EAE0D5] bg-[#FAF6F1] text-stone-600'"
                                    class="py-2.5 px-3 rounded-full border transition">
                                <i class="fa-regular fa-file-lines mr-1"></i> Minta Perbaikan Dokumen
                            </button>
                        </div>
                    </div>

                    {{-- Checklist Alasan Cepat --}}
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-[#2B0A0F]">Dokumen / Data yang Bermasalah</label>
                        @foreach([
                            'KTP Pemilik — Foto buram / NIK tidak terbaca',
                            'NIB / Identitas Usaha — Tidak sesuai nama usaha',
                            'Foto Tempat Usaha — Belum melampirkan foto yang jelas',
                        ] as $preset)
                            <button type="button" @click="toggleReason('{{ $preset }}')"
                                    :class="selectedReasons.includes('{{ $preset }}') ? 'bg-[#F7EAEB] border-[#640D19] text-[#2B0A0F] font-semibold' : 'bg-[#F7F1EB] border-transparent text-stone-600'"
                                    class="w-full text-left px-4 py-2.5 rounded-xl border text-xs flex items-center gap-2.5 transition">
                                <i class="fa-solid" :class="selectedReasons.includes('{{ $preset }}') ? 'fa-circle-check text-[#640D19]' : 'fa-circle text-white'"></i>
                                <span>{{ $preset }}</span>
                            </button>
                        @endforeach
                    </div>

                    {{-- Alasan Penolakan / Catatan --}}
                    <div>
                        <label class="block text-xs font-bold text-[#2B0A0F] mb-1.5">Alasan Penolakan / Catatan untuk Seller *</label>
                        <textarea name="status_reason" x-model="reasonText" rows="3" required
                                  placeholder="Tuliskan alasan perbaikan atau penolakan agar seller dapat memperbaikinya..."
                                  class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl p-3 text-xs focus:outline-none focus:border-[#640D19]"></textarea>
                    </div>

                    <div class="bg-[#FDF4F5] border border-[#F2D5D9] rounded-xl p-3 text-[11px] text-[#7A202D] flex gap-2 items-start">
                        <i class="fa-solid fa-circle-info mt-0.5"></i>
                        <span>Catatan ini akan dikirimkan langsung ke notifikasi pendaftar dan tampil di halaman status verifikasi Reseller.</span>
                    </div>

                    <div class="flex justify-end gap-2.5 pt-2">
                        <button type="button" @click="rejectModal = false"
                                class="px-5 py-2.5 rounded-full border border-[#EAE0D5] text-stone-600 text-xs font-semibold hover:bg-[#FAF6F1]">Batal</button>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-full bg-[#B91C1C] hover:bg-[#991B1B] text-white text-xs font-bold shadow transition">
                            <i class="fa-regular fa-paper-plane mr-1"></i>
                            <span x-text="decisionType === 'rejected' ? 'Simpan & Kirim Penolakan' : 'Simpan & Minta Perbaikan'"></span>
                        </button>
                    </div>
                </form>
            </template>
        </div>
    </div>

</div>

<script>
function verifikasiPage(storesMap) {
    return {
        stores: storesMap,
        selected: null,
        rejectModal: false,
        decisionType: 'rejected',
        selectedReasons: [],
        reasonText: '',
        openDetail(id) {
            this.selected = this.stores[id];
        },
        openRejectModal(type) {
            this.decisionType = type;
            this.selectedReasons = [];
            this.reasonText = this.selected.status_reason || '';
            this.rejectModal = true;
        },
        toggleReason(text) {
            if (this.selectedReasons.includes(text)) {
                this.selectedReasons = this.selectedReasons.filter(r => r !== text);
            } else {
                this.selectedReasons.push(text);
            }
            this.reasonText = this.selectedReasons.join('. ') + (this.selectedReasons.length ? '. Silakan unggah ulang dokumen yang jelas untuk pengajuan ulang.' : '');
        },
        statusLabel(s) {
            return { pending: 'Menunggu Verifikasi', revision: 'Perlu Perbaikan', approved: 'Disetujui', rejected: 'Ditolak' }[s] || s;
        },
        statusBadgeClass(s) {
            return {
                pending:  'bg-[#F5EBD6] text-[#8A6213]',
                revision: 'bg-[#F9DDE1] text-[#9B1C31]',
                approved: 'bg-emerald-100 text-emerald-800',
                rejected: 'bg-red-100 text-red-700',
            }[s] || 'bg-stone-100 text-stone-600';
        }
    }
}
</script>
@endsection
