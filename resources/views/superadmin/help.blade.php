@extends('layouts.superadmin')
@section('page_title', 'Bantuan dari Customer')
@section('page_subtitle', 'Daftar pertanyaan dan permintaan bantuan customer yang perlu ditanggapi Super Admin')

@section('header_actions')
    <span class="px-4 py-2 rounded-full bg-[#F5EDD6] text-[#8A6213] text-xs font-bold">
        {{ $counts['open'] }} Menunggu Balasan
    </span>
@endsection

@section('content')
@php
    $ticketsPayload = $tickets->map(fn($t) => [
        'id'         => $t->id,
        'code'       => '#HLP-' . $t->created_at->format('Y') . '-' . str_pad($t->id, 2, '0', STR_PAD_LEFT),
        'customer'   => $t->user->name,
        'phone'      => $t->user->phone ?? '-',
        'category'   => $t->category ?? 'Pusat Bantuan',
        'subject'    => $t->subject,
        'message'    => $t->message,
        'reply'      => $t->admin_reply ?? '',
        'status'     => $t->status,
        'date'       => $t->created_at->format('d M Y'),
        'media_url'  => $t->media_path ? asset('storage/' . $t->media_path) : null,
        'reply_url'  => route('superadmin.complaints.reply', $t->id),
    ])->keyBy('id');
@endphp

<div x-data="helpPage({{ Js::from($ticketsPayload) }})" class="space-y-5">

    {{-- Filter Tab + Search --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-3.5 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2 text-xs">
            <a href="{{ route('superadmin.help', ['status' => 'all', 'q' => $search]) }}"
               class="px-4 py-2 rounded-full font-semibold transition {{ $status === 'all' ? 'bg-[#640D19] text-white shadow-sm' : 'bg-[#F7F1EB] text-stone-600' }}">
                Semua ({{ $counts['all'] }})
            </a>
            <a href="{{ route('superadmin.help', ['status' => 'open', 'q' => $search]) }}"
               class="px-4 py-2 rounded-full font-semibold transition {{ $status === 'open' ? 'bg-[#640D19] text-white shadow-sm' : 'bg-[#F7F1EB] text-stone-600' }}">
                Menunggu Balasan ({{ $counts['open'] }})
            </a>
            <a href="{{ route('superadmin.help', ['status' => 'resolved', 'q' => $search]) }}"
               class="px-4 py-2 rounded-full font-semibold transition {{ $status === 'resolved' ? 'bg-[#640D19] text-white shadow-sm' : 'bg-[#F7F1EB] text-stone-600' }}">
                Selesai ({{ $counts['resolved'] }})
            </a>
        </div>

        <form method="GET" action="{{ route('superadmin.help') }}" class="relative w-full sm:w-64">
            <input type="hidden" name="status" value="{{ $status }}">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 text-xs"></i>
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama customer, tiket..."
                   class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-full pl-9 pr-4 py-2 text-xs focus:outline-none focus:border-[#640D19]">
        </form>
    </div>

    {{-- Tabel Tiket Bantuan (Gambar 3) --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-[#F7F1EB] text-stone-600 text-left">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">ID Tiket</th>
                        <th class="px-4 py-3.5 font-bold">Customer</th>
                        <th class="px-4 py-3.5 font-bold">Kategori</th>
                        <th class="px-4 py-3.5 font-bold">Pertanyaan / Permintaan</th>
                        <th class="px-4 py-3.5 font-bold">Tanggal</th>
                        <th class="px-4 py-3.5 font-bold">Status</th>
                        <th class="px-5 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F4EAE1]">
                    @forelse($tickets as $t)
                        <tr class="hover:bg-[#FAF6F1] transition">
                            <td class="px-5 py-4 font-extrabold text-[#640D19] whitespace-nowrap">
                                #HLP-{{ $t->created_at->format('Y') }}-{{ str_pad($t->id, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-bold text-[#2B0A0F]">{{ $t->user->name }}</div>
                                <div class="text-[11px] text-stone-400">{{ $t->user->phone ?? $t->user->email }}</div>
                            </td>
                            <td class="px-4 py-4 text-stone-600">{{ $t->category ?? 'Pusat Bantuan' }}</td>
                            <td class="px-4 py-4 font-medium text-[#2B0A0F] max-w-xs">{{ $t->subject }}</td>
                            <td class="px-4 py-4 text-stone-500 whitespace-nowrap">{{ $t->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-4">
                                @if($t->status === 'resolved')
                                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">Selesai</span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-[#F5EBD6] text-[#8A6213] text-[11px] font-bold">Menunggu</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <button type="button" @click="openReply({{ $t->id }})"
                                        class="px-4 py-1.5 rounded-full font-bold transition {{ $t->status === 'resolved' ? 'bg-[#F7F1EB] text-[#640D19] hover:bg-[#EFE3D8]' : 'bg-[#640D19] hover:bg-[#4A0811] text-white shadow-sm' }}">
                                    {{ $t->status === 'resolved' ? 'Lihat' : 'Balas' }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-10 text-center text-stone-400">Belum ada pertanyaan bantuan dari customer.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ================= POP-UP MODAL BALAS BANTUAN CUSTOMER (Gambar 4) ================= --}}
    <div x-show="replyModal" x-cloak
         x-transition.opacity.duration.250ms
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">

        <div @click.away="replyModal = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="bg-white w-full max-w-xl rounded-[26px] shadow-2xl overflow-hidden">

            <template x-if="selected">
                <div>
                    {{-- Header Maroon --}}
                    <div class="bg-[#640D19] text-white px-6 py-5 flex items-start justify-between">
                        <div>
                            <div class="flex items-center gap-2 text-[10px] font-bold">
                                <span class="text-[#F3D19C]" x-text="selected.code"></span>
                                <span class="px-2.5 py-0.5 rounded-full bg-white/15 text-rose-100" x-text="selected.category"></span>
                            </div>
                            <h3 class="text-lg font-extrabold mt-1" x-text="`Balas Bantuan — ${selected.customer}`"></h3>
                            <div class="text-[11px] text-rose-200/80 mt-0.5" x-text="`${selected.phone} · ${selected.date}`"></div>
                        </div>
                        <button type="button" @click="replyModal = false" class="text-rose-200 hover:text-white text-lg"><i class="fa-solid fa-xmark"></i></button>
                    </div>

                    <form :action="selected.reply_url" method="POST" class="p-6 space-y-4 text-xs">
                        @csrf

                        {{-- Kotak Pertanyaan Customer --}}
                        <div class="bg-[#F7F1EB] rounded-2xl p-4 space-y-1.5">
                            <div class="text-[10px] font-bold text-[#9E424F] uppercase">Pertanyaan Customer</div>
                            <div class="font-extrabold text-sm text-[#2B0A0F]" x-text="selected.subject"></div>
                            <p class="text-stone-600 leading-relaxed" x-text="selected.message"></p>
                            <template x-if="selected.media_url">
                                <a :href="selected.media_url" target="_blank" class="inline-block mt-1 text-[#640D19] font-bold underline">
                                    <i class="fa-solid fa-paperclip mr-1"></i>Lihat Bukti Lampiran
                                </a>
                            </template>
                        </div>

                        {{-- Template Balasan Cepat --}}
                        <div>
                            <div class="font-bold text-[#2B0A0F] mb-2">Template Balasan Cepat</div>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" @click="applyTemplate('voucher')"
                                        class="px-3.5 py-1.5 rounded-full bg-[#FAF6F1] border border-[#EAE0D5] hover:border-[#640D19] text-[#640D19] font-semibold transition">
                                    Panduan Syarat Voucher
                                </button>
                                <button type="button" @click="applyTemplate('refresh')"
                                        class="px-3.5 py-1.5 rounded-full bg-[#FAF6F1] border border-[#EAE0D5] hover:border-[#640D19] text-[#640D19] font-semibold transition">
                                    Minta Refresh Checkout
                                </button>
                                <button type="button" @click="applyTemplate('process')"
                                        class="px-3.5 py-1.5 rounded-full bg-[#FAF6F1] border border-[#EAE0D5] hover:border-[#640D19] text-[#640D19] font-semibold transition">
                                    Konfirmasi Diproses
                                </button>
                            </div>
                        </div>

                        {{-- Input Balasan --}}
                        <div>
                            <label class="block font-bold text-[#2B0A0F] mb-1.5">Input Balasan Super Admin *</label>
                            <textarea name="admin_reply" x-model="replyText" rows="4" required
                                      placeholder="Tulis solusi atau jawaban untuk customer..."
                                      class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl p-3.5 text-sm focus:outline-none focus:border-[#640D19]"></textarea>
                        </div>

                        <div class="flex justify-end gap-2.5 pt-2 border-t border-[#F4EAE1]">
                            <button type="button" @click="replyModal = false"
                                    class="px-5 py-2.5 rounded-full border border-[#EAE0D5] text-stone-600 font-semibold">Batal</button>
                            <button type="submit"
                                    class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow transition">
                                <i class="fa-regular fa-paper-plane mr-1"></i> Kirim Balasan
                            </button>
                        </div>
                    </form>
                </div>
            </template>
        </div>
    </div>

</div>

<script>
function helpPage(map) {
    return {
        tickets: map,
        selected: null,
        replyModal: false,
        replyText: '',
        openReply(id) {
            this.selected = this.tickets[id];
            this.replyText = this.selected.reply || '';
            this.replyModal = true;
        },
        applyTemplate(type) {
            const name = this.selected?.customer || 'Kak';
            const templates = {
                voucher: `Halo Kak ${name}, pastikan minimal belanja telah terpenuhi dan voucher sudah diklaim di menu Voucher & Blog sebelum memilihnya saat checkout ya.`,
                refresh: `Halo Kak ${name}, mohon coba muat ulang (refresh) halaman Keranjang & Checkout Anda, lalu pilih kembali alamat dan metode pembayaran.`,
                process: `Halo Kak ${name}, terima kasih telah menghubungi Pearlys. Laporan Anda sudah kami terima dan sedang kami tindak lanjuti bersama tim terkait.`
            };
            this.replyText = templates[type];
        }
    }
}
</script>
@endsection