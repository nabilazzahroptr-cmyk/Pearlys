@extends('layouts.customer')
@section('title', 'Pusat Bantuan, Pengaduan & Notifikasi — AuraGold')
@section('content')
<div class="max-w-6xl mx-auto px-4 my-8 grid md:grid-cols-2 gap-6">
    {{-- Form Pengaduan & Bantuan --}}
    <div class="space-y-6">
        <div class="bg-white p-6 rounded-2xl border">
            <h2 class="font-bold text-lg mb-4">Kirim Pengaduan / Pesan Bantuan</h2>
            <form action="{{ route('customer.help.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3 text-sm">
                @csrf
                <select name="type" class="w-full border rounded-lg p-2">
                    <option value="help">Pertanyaan Pusat Bantuan</option>
                    <option value="complaint">Pengaduan Produk / Toko / Transaksi</option>
                </select>
                <select name="store_id" class="w-full border rounded-lg p-2">
                    <option value="">-- Pilih Toko Terkait (Opsional) --</option>
                    @foreach($stores as $s)<option value="{{ $s->id }}">{{ $s->store_name }}</option>@endforeach
                </select>
                <select name="order_id" class="w-full border rounded-lg p-2">
                    <option value="">-- Pilih Pesanan Terkait (Opsional) --</option>
                    @foreach($orders as $o)<option value="{{ $o->id }}">{{ $o->order_number }}</option>@endforeach
                </select>
                <input type="text" name="subject" required placeholder="Judul Kendala / Pertanyaan" class="w-full border rounded-lg p-2">
                <textarea name="message" rows="3" required placeholder="Tuliskan kronologi atau pertanyaan Anda..." class="w-full border rounded-lg p-2"></textarea>
                <div><label class="text-xs text-stone-500">Lampiran Bukti Foto/Video (Opsional)</label><input type="file" name="media" class="w-full text-xs mt-1"></div>
                <button class="w-full btn-gold text-white py-2.5 rounded-lg font-semibold">Kirim ke Pusat Bantuan</button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-2xl border">
            <h3 class="font-bold mb-3">Riwayat Pengaduan & Balasan Super Admin</h3>
            @forelse($complaints as $c)
                <div class="border-b py-3 last:border-0 text-sm">
                    <div class="flex justify-between">
                        <strong>{{ $c->subject }}</strong>
                        <span class="text-xs px-2 py-0.5 rounded bg-stone-100 uppercase">{{ $c->status }}</span>
                    </div>
                    <p class="text-xs text-stone-600 mt-1">{{ $c->message }}</p>
                    @if($c->admin_reply)
                        <div class="mt-2 p-2.5 bg-emerald-50 border border-emerald-200 rounded-lg text-xs">
                            <strong class="text-emerald-800">Balasan Super Admin:</strong> {{ $c->admin_reply }}
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-xs text-stone-500">Belum ada riwayat bantuan.</p>
            @endforelse
        </div>
    </div>

    {{-- Notifikasi Customer --}}
    <div class="bg-white p-6 rounded-2xl border h-fit">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-bold text-lg">Notifikasi Anda</h2>
            <form action="{{ route('customer.notif.read') }}" method="POST">@csrf
                <button class="text-xs text-amber-700 underline">Tandai Semua Dibaca</button>
            </form>
        </div>
        <div class="space-y-3">
            @forelse($notifications as $n)
                <div class="p-3 rounded-xl border {{ $n->is_read ? 'bg-white' : 'bg-amber-50 border-amber-300' }} text-sm">
                    <div class="font-semibold">{{ $n->title }}</div>
                    <p class="text-xs text-stone-600 mt-0.5">{{ $n->message }}</p>
                    <div class="text-[10px] text-stone-400 mt-1">{{ $n->created_at->diffForHumans() }}</div>
                </div>
            @empty
                <p class="text-xs text-stone-500">Belum ada notifikasi.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
