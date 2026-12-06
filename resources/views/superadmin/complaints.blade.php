@extends('layouts.superadmin')
@section('page_title', 'Pengaduan & Laporan Bermasalah')
@section('page_subtitle', 'Penanganan keluhan customer/seller, laporan produk bermasalah, dan sengketa transaksi')

@section('header_actions')
    <span class="px-4 py-2 rounded-full bg-[#F9DDE1] text-[#9B1C31] text-xs font-bold">
        {{ $counts['priority'] }} Tiket Prioritas
    </span>
@endsection

@section('content')
@php
    $complaintsPayload = $complaints->map(fn($c) => [
        'id'          => $c->id,
        'code'        => '#CMP-' . str_pad($c->id, 3, '0', STR_PAD_LEFT),
        'category'    => $c->category ?? 'Sengketa Transaksi',
        'subject'     => $c->subject,
        'message'     => $c->message,
        'reporter'    => $c->user->name . ' (' . ($c->user->role === 'reseller' ? 'Seller' : ucfirst($c->user->role)) . ')',
        'store_id'    => $c->store_id,
        'store_name'  => $c->store?->store_name ?? 'Platform / Umum',
        'order_no'    => $c->order?->order_number,
        'status'      => $c->status,
        'media_url'   => $c->media_path ? asset('storage/' . $c->media_path) : null,
        'resolve_url' => route('superadmin.complaints.resolve', $c->id),
    ])->keyBy('id');
@endphp

<div x-data="complaintsPage({{ Js::from($complaintsPayload) }}, {{ $complaints->first()->id ?? 'null' }})" class="space-y-5">

    {{-- Filter Tabs --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-3.5 shadow-sm flex flex-wrap gap-2 text-xs">
        <a href="{{ route('superadmin.complaints', ['filter' => 'all']) }}"
           class="px-4 py-2 rounded-full font-semibold transition {{ $filter === 'all' ? 'bg-[#640D19] text-white' : 'bg-[#F7F1EB] text-stone-600' }}">
            Semua ({{ $counts['all'] }})
        </a>
        <a href="{{ route('superadmin.complaints', ['filter' => 'Sengketa Transaksi']) }}"
           class="px-4 py-2 rounded-full font-semibold transition {{ $filter === 'Sengketa Transaksi' ? 'bg-[#640D19] text-white' : 'bg-[#F7F1EB] text-stone-600' }}">
            Sengketa Transaksi ({{ $counts['sengketa'] }})
        </a>
        <a href="{{ route('superadmin.complaints', ['filter' => 'Produk Bermasalah']) }}"
           class="px-4 py-2 rounded-full font-semibold transition {{ $filter === 'Produk Bermasalah' ? 'bg-[#640D19] text-white' : 'bg-[#F7F1EB] text-stone-600' }}">
            Produk Bermasalah ({{ $counts['produk'] }})
        </a>
        <a href="{{ route('superadmin.complaints', ['filter' => 'Toko Bermasalah']) }}"
           class="px-4 py-2 rounded-full font-semibold transition {{ $filter === 'Toko Bermasalah' ? 'bg-[#640D19] text-white' : 'bg-[#F7F1EB] text-stone-600' }}">
            Toko Bermasalah ({{ $counts['toko'] }})
        </a>
        <a href="{{ route('superadmin.complaints', ['filter' => 'resolved']) }}"
           class="px-4 py-2 rounded-full font-semibold transition {{ $filter === 'resolved' ? 'bg-[#640D19] text-white' : 'bg-[#F7F1EB] text-stone-600' }}">
            Selesai ({{ $counts['resolved'] }})
        </a>
    </div>

    {{-- Split Layout Pengaduan (Gambar 4) --}}
    <div class="grid lg:grid-cols-12 gap-5 items-start">

        {{-- List Kartu Kiri --}}
        <div class="lg:col-span-7 space-y-3.5">
            @forelse($complaints as $c)
                @php
                    $borderCol = $c->status === 'resolved' ? 'border-l-[#2E7D57]' : ($c->status === 'in_progress' ? 'border-l-[#C9A24B]' : 'border-l-[#B91C1C]');
                    $tagCol    = $c->status === 'resolved' ? 'text-[#2E7D57]' : ($c->status === 'in_progress' ? 'text-[#B48422]' : 'text-[#B91C1C]');
                    $badge     = match($c->status) {
                        'resolved'    => ['bg-emerald-100 text-emerald-800', 'Selesai'],
                        'in_progress' => ['bg-[#F5EBD6] text-[#8A6213]', 'Dalam Investigasi'],
                        default       => ['bg-[#F9DDE1] text-[#9B1C31]', 'Perlu Tindak Lanjut'],
                    };
                @endphp
                <div @click="select({{ $c->id }})"
                     :class="active && active.id === {{ $c->id }} ? 'ring-2 ring-[#640D19]/30 bg-[#FDF9F8]' : 'bg-white'"
                     class="rounded-2xl border border-[#EFE5DC] border-l-4 {{ $borderCol }} p-5 shadow-sm cursor-pointer card-hover">
                    <div class="flex justify-between items-center gap-2 text-xs">
                        <span class="font-extrabold {{ $tagCol }}">#CMP-{{ str_pad($c->id, 3, '0', STR_PAD_LEFT) }} · {{ $c->category ?? 'Sengketa Transaksi' }}</span>
                        <span class="px-3 py-0.5 rounded-full text-[11px] font-bold {{ $badge[0] }}">{{ $badge[1] }}</span>
                    </div>
                    <h3 class="font-extrabold text-sm text-[#2B0A0F] mt-2">{{ $c->subject }}</h3>
                    <div class="text-xs text-stone-500 mt-1.5">
                        Pelapor: {{ $c->user->name }} ({{ $c->user->role === 'reseller' ? 'Seller' : ucfirst($c->user->role) }})
                        @if($c->store) · Terlapor: <strong class="text-stone-700">{{ $c->store->store_name }}</strong>@endif
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-[#EFE5DC] p-10 text-center text-xs text-stone-400">
                    Belum ada pengaduan atau laporan yang masuk dari Customer.
                </div>
            @endforelse
        </div>

        {{-- Panel Detail Kanan --}}
        <div class="lg:col-span-5 bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-md space-y-5">
            <template x-if="active">
                <div class="space-y-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-[10px] font-extrabold tracking-widest text-[#B91C1C] uppercase" x-text="`DETAIL ${active.code}`"></div>
                            <h3 class="text-lg font-extrabold text-[#2B0A0F] mt-0.5" x-text="active.order_no ? `Sengketa #${active.order_no}` : active.subject"></h3>
                        </div>
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold"
                              :class="active.status === 'resolved' ? 'bg-emerald-100 text-emerald-800' : 'bg-[#F9DDE1] text-[#9B1C31]'"
                              x-text="active.status === 'resolved' ? 'Selesai' : (active.status === 'in_progress' ? 'Investigasi' : 'Terbuka')"></span>
                    </div>

                    <p class="text-xs text-stone-600 leading-relaxed" x-text="active.message"></p>

                    {{-- Bukti Lampiran dari Customer --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div class="h-28 rounded-xl border border-[#EFE5DC] bg-[#FAF6F1] overflow-hidden flex items-center justify-center">
                            <template x-if="active.media_url">
                                <a :href="active.media_url" target="_blank" class="w-full h-full">
                                    <img :src="active.media_url" class="w-full h-full object-cover">
                                </a>
                            </template>
                            <template x-if="!active.media_url">
                                <span class="text-[11px] text-stone-400">Tanpa foto bukti</span>
                            </template>
                        </div>
                        <div class="rounded-xl bg-[#F7F1EB] p-3.5 text-xs flex flex-col justify-center">
                            <div class="font-bold text-[#2B0A0F]">Bukti Lampiran</div>
                            <div class="text-[11px] text-stone-500 mt-1" x-text="active.media_url ? 'Klik gambar di samping untuk memperbesar bukti dari pelapor.' : 'Pelapor tidak melampirkan foto/video.'"></div>
                        </div>
                    </div>

                    <div class="space-y-2.5 pt-2">
                        <button type="button" @click="openWarningModal()"
                                class="w-full py-2.5 rounded-full border border-[#B48422] text-[#8A6213] hover:bg-[#FDF6E3] text-xs font-bold transition">
                            Kirim Peringatan ke Toko / Seller
                        </button>

                        <form :action="active.resolve_url" method="POST">
                            @csrf
                            <button class="w-full py-2.5 rounded-full bg-[#2E7D57] hover:bg-[#236344] text-white text-xs font-bold shadow transition">
                                Tandai Pengaduan Selesai
                            </button>
                        </form>
                    </div>
                </div>
            </template>

            <template x-if="!active">
                <div class="text-center py-8 space-y-3">
                    <p class="text-xs text-stone-400">Pilih laporan di kiri, atau kirim peringatan langsung ke toko seller.</p>
                    <button type="button" @click="openWarningModal()"
                            class="px-5 py-2.5 rounded-full bg-[#640D19] text-white text-xs font-bold">
                        + Kirim Peringatan ke Seller
                    </button>
                </div>
            </template>
        </div>
    </div>

    {{-- Riwayat Peringatan & Klarifikasi dari Reseller (Sinkron 2 Arah) --}}
    @if($warnings->count())
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-3">
        <h2 class="font-extrabold text-sm text-[#2B0A0F]">Tinjauan Klarifikasi Peringatan dari Seller</h2>
        <div class="grid md:grid-cols-2 gap-3.5 text-xs">
            @foreach($warnings as $w)
                <div class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl p-4 space-y-2">
                    <div class="flex justify-between font-bold">
                        <span>{{ $w->store->store_name }} — {{ $w->title }}</span>
                        <span class="uppercase px-2.5 py-0.5 rounded-full text-[10px] {{ $w->status==='resolved' ? 'bg-emerald-100 text-emerald-800' : 'bg-[#F5EBD6] text-[#8A6213]' }}">{{ $w->status }}</span>
                    </div>
                    <div class="text-stone-500">Batas: {{ $w->deadline_date->format('d M Y') }} • Tingkat: {{ ucfirst($w->level) }}</div>
                    @if($w->clarification_text)
                        <div class="bg-white p-3 rounded-xl border border-[#EFE5DC]">
                            <strong>Klarifikasi Seller:</strong> {{ $w->clarification_text }}
                            @if($w->clarification_photo)
                                · <a href="{{ asset('storage/'.$w->clarification_photo) }}" target="_blank" class="text-[#640D19] font-bold underline">Lihat Bukti</a>
                            @endif
                        </div>
                        @if($w->status !== 'resolved')
                        <form action="{{ route('superadmin.warnings.review', $w->id) }}" method="POST" class="flex gap-2">@csrf
                            <input type="text" name="admin_action_note" required placeholder="Keputusan tindak lanjut..." class="flex-1 bg-white border border-[#EAE0D5] rounded-full px-3.5 py-1.5">
                            <button class="bg-[#640D19] text-white px-4 py-1.5 rounded-full font-bold">Selesaikan</button>
                        </form>
                        @endif
                    @else
                        <div class="text-[11px] text-stone-400 italic">Menunggu klarifikasi dari Seller...</div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ================= POP-UP MODAL KIRIM PERINGATAN RESMI KE SELLER (Gambar 5) ================= --}}
    <div x-show="warningModal" x-cloak
         x-transition.opacity.duration.250ms
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">

        <div @click.away="warningModal = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="bg-white w-full max-w-xl rounded-[26px] shadow-2xl overflow-hidden">

            <div class="bg-[#640D19] text-white px-6 py-5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <i class="fa-regular fa-bell text-[#F3D19C] text-lg"></i>
                    <div>
                        <h3 class="font-bold text-base leading-none">Kirim Peringatan Resmi ke Seller</h3>
                        <p class="text-[11px] text-rose-200/80 mt-1">Peringatan akan masuk ke pusat notifikasi & halaman Peringatan Seller</p>
                    </div>
                </div>
                <button type="button" @click="warningModal = false" class="text-rose-200 hover:text-white text-lg"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form action="{{ route('superadmin.warnings.store') }}" method="POST" class="p-6 space-y-4 text-xs">
                @csrf
                <input type="hidden" name="complaint_id" :value="active ? active.id : ''">

                <div class="grid sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Toko Tujuan</label>
                        <select name="store_id" x-model="warnForm.store_id" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5">
                            <option value="">-- Pilih Toko --</option>
                            @foreach($stores as $st)
                                <option value="{{ $st->id }}">{{ $st->store_name }} ({{ $st->city }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Tingkat Peringatan</label>
                        <select name="level" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5">
                            <option value="ringan">Peringatan 1 — Teguran Ringan</option>
                            <option value="sedang">Peringatan 2 — Teguran Sedang</option>
                            <option value="berat">Peringatan 3 — Sanksi Berat</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Kategori Pelanggaran</label>
                        <select name="category" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5">
                            <option>Keterlambatan Pengiriman (SLA)</option>
                            <option>Produk Tidak Sesuai Deskripsi</option>
                            <option>Pelanggaran Hak Foto / Katalog</option>
                            <option>Pelayanan & Sengketa Transaksi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Batas Waktu Perbaikan</label>
                        <input type="date" name="deadline_date" value="{{ now()->addDays(5)->format('Y-m-d') }}" required
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Judul Peringatan *</label>
                    <input type="text" name="title" x-model="warnForm.title" required placeholder="Contoh: Keterlambatan Pengiriman Pesanan Melebihi Batas SLA"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5">
                </div>

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Detail Pelanggaran & Instruksi Perbaikan *</label>
                    <textarea name="detail" rows="3" required placeholder="Jelaskan rincian pelanggaran dan instruksi perbaikan yang wajib dilakukan seller..."
                              class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5"></textarea>
                </div>

                <div class="bg-[#FAF3E8] border border-[#EFE1BE] rounded-xl p-3 text-[11px] text-[#6B4E16] flex gap-2 items-start">
                    <i class="fa-solid fa-circle-info mt-0.5 text-[#A57A25]"></i>
                    <span>Seller dapat mengirimkan klarifikasi dan bukti perbaikan langsung dari halaman <strong>Peringatan Super Admin</strong> di dashboard Seller.</span>
                </div>

                <div class="flex justify-end gap-2.5 pt-2 border-t border-[#F4EAE1]">
                    <button type="button" @click="warningModal = false" class="px-5 py-2.5 rounded-full border border-[#EAE0D5] text-stone-600 font-semibold">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow transition">
                        <i class="fa-regular fa-paper-plane mr-1"></i> Kirim Peringatan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function complaintsPage(map, firstId) {
    return {
        items: map,
        active: firstId ? map[firstId] : null,
        warningModal: false,
        warnForm: { store_id: '', title: '' },
        select(id) {
            this.active = this.items[id];
        },
        openWarningModal() {
            this.warnForm.store_id = this.active?.store_id || '';
            this.warnForm.title = this.active ? ('Tindak Lanjut Laporan: ' + this.active.subject) : '';
            this.warningModal = true;
        }
    }
}
</script>
@endsection