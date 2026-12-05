@extends('layouts.reseller')
@section('page_title', 'Peringatan dari Super Admin')
@section('page_subtitle', 'Pantau teguran resmi, batas waktu perbaikan, dan kirim klarifikasi toko Anda')

@section('header_actions')
    <span class="px-4 py-2 rounded-full bg-[#F5EDD6] text-[#8A6213] text-xs font-bold">
        {{ $warnings->where('status', '!=', 'resolved')->count() }} Peringatan Perlu Tindak Lanjut
    </span>
@endsection

@section('content')
@php
    $warningsMap = $warnings->map(fn($w) => [
        'id'                  => $w->id,
        'code'                => '#WRN-' . $w->created_at->format('Y') . '-' . str_pad($w->id, 2, '0', STR_PAD_LEFT),
        'level'               => ucfirst($w->level),
        'title'               => $w->title,
        'detail'              => $w->detail,
        'deadline'            => $w->deadline_date->format('d M Y'),
        'date'                => $w->created_at->format('d M Y'),
        'status'              => $w->status,
        'clarification_text'  => $w->clarification_text,
        'admin_action_note'   => $w->admin_action_note,
        'clarify_url'         => route('reseller.warnings.clarify', $w->id),
    ])->keyBy('id');
@endphp

<div x-data="{ items: {{ Js::from($warningsMap) }}, active: {{ $warnings->first()->id ?? 'null' }} ? {{ Js::from($warningsMap) }}[{{ $warnings->first()->id ?? 0 }}] : null, fileName: '' }"
     class="grid lg:grid-cols-12 gap-5 items-start">

    <div class="lg:col-span-5 space-y-3.5">
        @forelse($warnings as $w)
            <div @click="active = items[{{ $w->id }}]; fileName = ''"
                 :class="active && active.id === {{ $w->id }} ? 'ring-2 ring-[#640D19]/25 bg-[#FDF9F8]' : 'bg-white'"
                 class="rounded-2xl border border-[#EFE5DC] border-l-4 {{ $w->status==='resolved' ? 'border-l-[#2E7D57]' : 'border-l-[#B91C1C]' }} p-5 shadow-sm cursor-pointer card-hover">
                <div class="flex justify-between items-center text-[11px]">
                    <span class="px-2.5 py-0.5 rounded-full font-bold {{ $w->status==='resolved' ? 'bg-emerald-100 text-emerald-800' : 'bg-[#F9DDE1] text-[#9B1C31]' }}">
                        {{ $w->status==='resolved' ? 'Selesai' : 'Peringatan · ' . ucfirst($w->level) }}
                    </span>
                    <span class="text-stone-400">{{ $w->created_at->format('d M Y') }}</span>
                </div>
                <h3 class="font-extrabold text-sm text-[#2B0A0F] mt-2">{{ $w->title }}</h3>
                <div class="text-xs text-stone-500 mt-1">Batas perbaikan: <strong>{{ $w->deadline_date->format('d M Y') }}</strong></div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-[#EFE5DC] p-8 text-center text-xs text-stone-400">
                Toko Anda tidak memiliki peringatan dari Super Admin.
            </div>
        @endforelse
    </div>

    <div class="lg:col-span-7 bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-md">
        <template x-if="active">
            <div class="space-y-4 text-xs">
                <div class="flex justify-between items-start">
                    <div>
                        <div class="text-[10px] font-extrabold tracking-widest text-[#B91C1C] uppercase" x-text="`DETAIL TEGURAN ${active.code}`"></div>
                        <h3 class="text-lg font-extrabold text-[#2B0A0F] mt-0.5" x-text="active.title"></h3>
                    </div>
                    <span class="px-3 py-1 rounded-full font-bold"
                          :class="active.status === 'resolved' ? 'bg-emerald-100 text-emerald-800' : 'bg-[#F5EBD6] text-[#8A6213]'"
                          x-text="active.status === 'resolved' ? 'Selesai' : (active.status === 'clarified' ? 'Menunggu Tinjauan' : 'Perlu Respons')"></span>
                </div>

                <div class="bg-[#F7F1EB] rounded-2xl p-4 space-y-1">
                    <div class="font-bold text-[#2B0A0F]">Instruksi dari Super Admin:</div>
                    <p class="text-stone-600 leading-relaxed" x-text="active.detail"></p>
                </div>

                <template x-if="active.status === 'sent'">
                    <form :action="active.clarify_url" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                        @csrf
                        <div>
                            <label class="block font-bold text-[#2B0A0F] mb-1.5">Tindakan Perbaikan yang Sudah Dilakukan *</label>
                            <textarea name="clarification_text" rows="3" required placeholder="Jelaskan tindak lanjut perbaikan dan nomor resi / bukti pendukung..."
                                      class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl p-3.5 text-sm"></textarea>
                        </div>

                        <div>
                            <label class="block font-bold text-[#2B0A0F] mb-1.5">Unggah Bukti Resi / Foto Paket (Opsional)</label>
                            <label class="flex items-center justify-between bg-[#FAF6F1] border border-dashed border-[#D8C7B8] rounded-2xl p-3.5 cursor-pointer hover:bg-[#F4EAE1]">
                                <span class="text-stone-500" x-text="fileName || 'Format JPG, PNG, atau PDF (maks. 5 MB)'"></span>
                                <span class="px-3.5 py-1 rounded-full bg-white border border-[#640D19]/40 text-[#640D19] font-bold">Pilih File</span>
                                <input type="file" name="clarification_photo" class="hidden" @change="fileName = $event.target.files[0]?.name || ''">
                            </label>
                        </div>

                        <div class="text-right">
                            <button class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow">Kirim Klarifikasi ke Admin</button>
                        </div>
                    </form>
                </template>

                <template x-if="active.status !== 'sent'">
                    <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 space-y-1.5">
                        <div><strong>Klarifikasi Anda:</strong> <span x-text="active.clarification_text"></span></div>
                        <template x-if="active.admin_action_note">
                            <div class="text-emerald-800"><strong>Keputusan Super Admin:</strong> <span x-text="active.admin_action_note"></span></div>
                        </template>
                    </div>
                </template>
            </div>
        </template>

        <template x-if="!active">
            <p class="text-xs text-stone-400 text-center py-8">Pilih peringatan di kiri untuk membaca detail &amp; mengirim klarifikasi.</p>
        </template>
    </div>
</div>
@endsection