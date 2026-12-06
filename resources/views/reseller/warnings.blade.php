{{-- Menggunakan kerangka Sidebar & Header Seller dari resources/views/layouts/reseller.blade.php --}}
@extends('layouts.reseller')

@php
/*
|--------------------------------------------------------------------------
| 1. MENYIAPKAN DATA REAL PERINGATAN SUPER ADMIN UNTUK TOKO INI
|--------------------------------------------------------------------------
| Seluruh peringatan bersumber langsung dari tabel warnings milik toko.
| Format kode teguran (#WRN-YYYY-XX) dan status dibentuk rapi sesuai desain.
*/
$realWarnings = collect($warnings ?? [])->values();
$pendingWarningsCount = $realWarnings->where('status', '!=', 'resolved')->count();

$warningsMap = $realWarnings->map(function ($w) {
    $createdDate  = $w->created_at ? $w->created_at->format('d M Y') : '-';
    $deadlineDate = $w->deadline_date ? $w->deadline_date->format('d M Y') : '-';
    $codeYear     = $w->created_at ? $w->created_at->format('Y') : date('Y');

    return [
        'id'                  => $w->id,
        'code'                => '#WRN-' . $codeYear . '-' . str_pad($w->id, 2, '0', STR_PAD_LEFT),
        'level'               => ucfirst($w->level ?? 'Aktif'),
        'title'               => $w->title,
        'detail'              => $w->detail,
        'deadline'            => $deadlineDate,
        'date'                => $createdDate,
        'status'              => $w->status,
        'clarification_text'  => $w->clarification_text,
        'clarification_photo' => $w->clarification_photo ? asset('storage/' . $w->clarification_photo) : null,
        'admin_action_note'   => $w->admin_action_note,
        'clarify_url'         => route('reseller.warnings.clarify', $w->id),
    ];
})->keyBy('id');

$warningsConfig = [
    'items'   => $warningsMap,
    'firstId' => $realWarnings->first()->id ?? null,
];
@endphp

{{-- Judul, subjudul, & badge jumlah peringatan perlu tindak lanjut di kanan header --}}
@section('page_title', 'Peringatan dari Super Admin')
@section('page_subtitle', 'Pantau teguran resmi, batas waktu perbaikan, dan kirim klarifikasi toko Anda')

@section('header_actions')
<span class="px-4 py-2 rounded-full bg-[#F3E7C6] text-[#6E5111] text-xs font-bold">
    {{ $pendingWarningsCount }} Peringatan Perlu Tindak Lanjut
</span>
@endsection

@section('content')

<!-- Data JSON peringatan real (aman dari auto-formatter editor) -->
<script id="warnings-data-json" type="application/json">@json($warningsConfig)</script>

<div x-data="warningsPage()" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    {{-- =====================================================================
         1. KOLOM KIRI (5 KOLOM): DAFTAR KARTU PERINGATAN SUPER ADMIN
         Border kiri merah (#B91C1C) untuk peringatan aktif, hijau (#216E4E)
         untuk peringatan yang sudah selesai / diverifikasi.
    ===================================================================== --}}
    <section class="lg:col-span-5 space-y-4">
        @forelse($realWarnings as $idx => $w)
        @php
        $isResolved = $w->status === 'resolved';
        $isClarified = $w->status === 'clarified';
        $badgeLabel = $isResolved
            ? 'Selesai'
            : ($isClarified ? 'Menunggu Tinjauan' : 'Peringatan ' . ($idx + 1) . ' • Aktif');
        $badgeClass = $isResolved
            ? 'bg-[#E3F3EA] text-[#216E4E]'
            : ($isClarified ? 'bg-[#F7ECC8] text-[#7A5912]' : 'bg-[#F9DDE1] text-[#9B1C31]');
        @endphp

        <article @click="selectWarning({{ $w->id }})"
            :class="active && active.id === {{ $w->id }} ? 'ring-2 ring-[#680B16]/20 bg-[#FDF9F8]' : 'bg-white'"
            class="rounded-[20px] border border-[#EFE5DC] border-l-4 {{ $isResolved ? 'border-l-[#216E4E]' : 'border-l-[#B91C1C]' }} p-5 shadow-[0_10px_28px_rgba(58,5,12,0.06)] cursor-pointer card-hover transition">

            <!-- Baris Atas Kartu: Badge Status & Tanggal -->
            <div class="flex items-center justify-between gap-2 text-[11px]">
                <span class="px-3 py-0.5 rounded-full font-bold {{ $badgeClass }}">
                    {{ $badgeLabel }}
                </span>
                <span class="text-[#8E7D78] font-medium">
                    {{ $w->created_at ? $w->created_at->format('d M Y') : '-' }}
                </span>
            </div>

            <!-- Judul Peringatan -->
            <h3 class="font-extrabold text-sm text-[#231012] mt-2.5 leading-snug">
                {{ $w->title }}
            </h3>

            <!-- Keterangan Bawah Kartu -->
            @if($isResolved)
            <p class="text-[11px] text-[#7A6A65] mt-1.5 leading-relaxed">
                Klarifikasi diterima &amp; diverifikasi oleh Super Admin.
            </p>
            @else
            <p class="text-[11px] text-[#7A6A65] mt-1.5 leading-relaxed">
                Batas perbaikan: <strong class="text-[#231012]">{{ $w->deadline_date ? $w->deadline_date->format('d M Y') : '-' }}</strong>
                • Dikirim oleh: Super Admin
            </p>
            @endif
        </article>
        @empty
        <!-- Tampilan Bersih Jika Toko Tidak Memiliki Peringatan -->
        <div class="bg-white rounded-[22px] border border-[#EFE5DC] p-10 text-center shadow-[0_10px_28px_rgba(58,5,12,0.06)]">
            <div class="w-14 h-14 mx-auto rounded-full bg-[#E6F4EC] text-[#216E4E] flex items-center justify-center text-xl mb-3.5">
                <i class="fa-solid fa-shield-check"></i>
            </div>
            <h3 class="text-sm font-extrabold text-[#231012]">Toko Anda Bebas Peringatan</h3>
            <p class="text-xs text-[#8E7D78] mt-1 leading-relaxed">
                Pertahankan kualitas layanan dan ketepatan pengiriman toko Anda di PEARLYS.
            </p>
        </div>
        @endforelse
    </section>


    {{-- =====================================================================
         2. KOLOM KANAN (7 KOLOM): DETAIL TEGURAN & FORM KLARIFIKASI TOKO
    ===================================================================== --}}
    <section class="lg:col-span-7 bg-white rounded-[22px] border border-[#EFE5DC] p-6 sm:p-7 shadow-[0_14px_34px_rgba(58,5,12,0.08)]">
        <template x-if="active">
            <div class="space-y-5 text-xs">

                <!-- Header Detail Teguran: Kode #WRN, Judul, & Badge Status -->
                <div class="flex flex-wrap justify-between items-start gap-3">
                    <div class="min-w-0">
                        <div class="text-[10px] font-extrabold tracking-[0.08em] text-[#B91C1C] uppercase"
                            x-text="'DETAIL TEGURAN ' + active.code"></div>
                        <h2 class="text-lg sm:text-[19px] font-extrabold text-[#231012] mt-1 leading-snug"
                            x-text="active.title"></h2>
                    </div>

                    <span class="px-3.5 py-1 rounded-full text-[11px] font-bold shrink-0"
                        :class="active.status === 'resolved' ? 'bg-[#E3F3EA] text-[#216E4E]' : 'bg-[#F5EBD6] text-[#7A5912]'"
                        x-text="active.status === 'resolved' ? 'Selesai' : (active.status === 'clarified' ? 'Menunggu Tinjauan' : 'Perlu Respons')"></span>
                </div>

                <!-- Kotak Blush Instruksi dari Super Admin -->
                <div class="bg-[#F4EAE4] rounded-[16px] p-5 space-y-1.5">
                    <div class="font-extrabold text-[#231012]">Instruksi dari Super Admin:</div>
                    <p class="text-[#4A3B38] leading-relaxed whitespace-pre-line" x-text="active.detail"></p>
                </div>

                <!-- Form Klarifikasi (tampil jika status masih 'sent' / perlu respons) -->
                <template x-if="active.status === 'sent'">
                    <form :action="active.clarify_url" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <!-- Input Textarea: Tindakan Perbaikan yang Sudah Dilakukan -->
                        <div>
                            <label class="block text-[11px] font-bold text-[#231012] mb-1.5">
                                Tindakan Perbaikan yang Sudah Dilakukan
                            </label>
                            <textarea name="clarification_text"
                                rows="3"
                                required
                                placeholder="Contoh: Pesanan #ORD-8824 sudah diserahkan ke kurir JNE Express dengan nomor resi JNE991283912..."
                                class="w-full bg-[#FAF6F0] border border-[#E6DACF] focus:border-[#680B16] rounded-[16px] px-4 py-3 text-xs sm:text-sm text-[#231012] placeholder:text-[#A69790] focus:outline-none transition resize-none leading-relaxed"></textarea>
                        </div>

                        <!-- Kotak Upload Dashed: Unggah Bukti Resi / Foto Paket (Opsional) -->
                        <div>
                            <label class="block text-[11px] font-bold text-[#231012] mb-1.5">
                                Unggah Bukti Resi / Foto Paket (Opsional)
                            </label>
                            <label class="flex items-center justify-between gap-3 bg-[#FAF6F0] hover:bg-[#F5EBE6] border border-dashed border-[#D8C5BC] rounded-[16px] px-4 py-3.5 cursor-pointer transition">
                                <span class="text-xs text-[#7A6A65] truncate"
                                    x-text="fileName || 'Format JPG, PNG, atau PDF (maks. 5 MB)'"></span>
                                <span class="px-4 py-1.5 rounded-full bg-white border border-[#DFC7C9] text-[#231012] text-[11px] font-bold shadow-sm shrink-0">
                                    Pilih File
                                </span>
                                <input type="file"
                                    name="clarification_photo"
                                    accept=".jpg,.jpeg,.png,.pdf"
                                    class="hidden"
                                    @change="fileName = ($event.target.files && $event.target.files[0]) ? $event.target.files[0].name : ''">
                            </label>
                        </div>

                        <!-- Tombol Kirim Klarifikasi ke Admin (Kanan Bawah) -->
                        <div class="pt-1 flex justify-end">
                            <button type="submit"
                                class="px-6 py-2.5 rounded-full bg-[#680B16] hover:bg-[#4F0811] text-white text-xs font-bold shadow-[0_8px_18px_rgba(104,11,22,0.28)] transition cursor-pointer">
                                Kirim Klarifikasi ke Admin
                            </button>
                        </div>
                    </form>
                </template>

                <!-- Ringkasan Klarifikasi & Keputusan Admin (jika sudah diklarifikasi / selesai) -->
                <template x-if="active.status !== 'sent'">
                    <div class="bg-[#EAF5EF] border border-[#B7DEC9] rounded-[16px] p-5 space-y-2.5">
                        <div>
                            <div class="font-extrabold text-[#216E4E]">Klarifikasi Toko Anda:</div>
                            <p class="text-[#2B3E35] mt-1 leading-relaxed whitespace-pre-line" x-text="active.clarification_text || '-'"></p>
                        </div>

                        <template x-if="active.clarification_photo">
                            <div>
                                <a :href="active.clarification_photo" target="_blank"
                                    class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[#680B16] hover:underline">
                                    <i class="fa-solid fa-paperclip"></i>
                                    <span>Lihat Lampiran Bukti Klarifikasi</span>
                                </a>
                            </div>
                        </template>

                        <template x-if="active.admin_action_note">
                            <div class="pt-2.5 border-t border-[#C5E5D4]">
                                <div class="font-extrabold text-[#216E4E]">Keputusan Super Admin:</div>
                                <p class="text-[#2B3E35] mt-0.5 leading-relaxed" x-text="active.admin_action_note"></p>
                            </div>
                        </template>
                    </div>
                </template>

            </div>
        </template>

        <!-- Tampilan Kanan Jika Belum Ada Peringatan yang Dipilih -->
        <template x-if="!active">
            <div class="py-14 text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-[#FAF5F0] text-[#8E7D78] flex items-center justify-center mb-3">
                    <i class="fa-regular fa-bell"></i>
                </div>
                <p class="text-xs text-[#8E7D78] leading-relaxed">
                    Pilih salah satu peringatan di sebelah kiri untuk melihat detail instruksi dan mengirim klarifikasi.
                </p>
            </div>
        </template>
    </section>

</div>

<!-- Script Alpine.js untuk memilih peringatan & menampilkan nama file lampiran -->
<script>
    function warningsPage() {
        const el = document.getElementById('warnings-data-json');
        let cfg = { items: {}, firstId: null };
        try {
            if (el) cfg = JSON.parse(el.textContent || '{}');
        } catch (e) {}

        const map = cfg.items || {};
        const first = cfg.firstId && map[cfg.firstId] ? map[cfg.firstId] : null;

        return {
            items: map,
            active: first,
            fileName: '',
            selectWarning(id) {
                if (this.items[id]) {
                    this.active = this.items[id];
                    this.fileName = '';
                }
            }
        };
    }
</script>
@endsection
