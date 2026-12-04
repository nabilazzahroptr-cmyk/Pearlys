@extends('layouts.dashboard')
@section('page_title', 'Pengaduan, Peringatan Reseller & Bantuan Customer')
@section('content')
<div class="grid lg:grid-cols-2 gap-6">
    {{-- Pengaduan & Bantuan Customer --}}
    <div class="bg-white p-5 rounded-xl border space-y-4">
        <h2 class="font-bold text-lg">Daftar Pengaduan & Pesan Bantuan Customer</h2>
        @forelse($complaints as $c)
            <div class="p-4 border rounded-xl space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-xs uppercase font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-800">{{ $c->type }}</span>
                    <span class="text-xs text-stone-500">{{ $c->status }}</span>
                </div>
                <div class="font-bold">{{ $c->subject }}</div>
                <div class="text-xs text-stone-600">Dari: {{ $c->user->name }} @if($c->store) • Toko Terlapor: <strong>{{ $c->store->store_name }}</strong>@endif</div>
                <p class="text-xs bg-stone-50 p-2 rounded">{{ $c->message }}</p>
                @if($c->media_path)<a href="{{ asset('storage/'.$c->media_path) }}" target="_blank" class="text-xs text-blue-600 underline">Lihat Bukti Lampiran</a>@endif

                <form action="{{ route('superadmin.complaints.reply', $c->id) }}" method="POST" class="flex gap-2 pt-2">
                    @csrf
                    <input type="text" name="admin_reply" value="{{ $c->admin_reply }}" required placeholder="Tulis balasan / solusi untuk customer..." class="flex-1 border rounded-lg px-2 py-1.5 text-xs">
                    <button class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-xs">Kirim Balasan</button>
                </form>
            </div>
        @empty
            <p class="text-xs text-stone-500">Belum ada pengaduan atau pesan bantuan.</p>
        @endforelse
    </div>

    {{-- Kirim Peringatan & Tinjau Klarifikasi Reseller --}}
    <div class="space-y-6">
        <div class="bg-white p-5 rounded-xl border">
            <h2 class="font-bold text-lg mb-3">Buat Peringatan untuk Reseller</h2>
            <form action="{{ route('superadmin.warnings.store') }}" method="POST" class="space-y-2 text-sm">
                @csrf
                <select name="store_id" required class="w-full border rounded-lg p-2">
                    <option value="">-- Pilih Toko Tujuan --</option>
                    @foreach($stores as $st)<option value="{{ $st->id }}">{{ $st->store_name }}</option>@endforeach
                </select>
                <div class="grid grid-cols-2 gap-2">
                    <select name="level" class="border rounded-lg p-2">
                        <option value="ringan">Ringan</option>
                        <option value="sedang">Sedang</option>
                        <option value="berat">Berat</option>
                    </select>
                    <input type="date" name="deadline_date" required class="border rounded-lg p-2">
                </div>
                <input type="text" name="category" required placeholder="Kategori Pelanggaran (mis: Pengiriman Terlambat)" class="w-full border rounded-lg p-2">
                <input type="text" name="title" required placeholder="Judul Peringatan" class="w-full border rounded-lg p-2">
                <textarea name="detail" rows="3" required placeholder="Detail pelanggaran..." class="w-full border rounded-lg p-2"></textarea>
                <button class="w-full bg-red-600 text-white py-2 rounded-lg font-semibold">Kirim Peringatan</button>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl border space-y-3">
            <h2 class="font-bold text-lg">Riwayat Peringatan & Tinjau Klarifikasi</h2>
            @foreach($warnings as $w)
                <div class="p-3 border rounded-xl text-xs space-y-1.5">
                    <div class="flex justify-between font-bold">
                        <span>{{ $w->store->store_name }} — {{ $w->title }}</span>
                        <span class="uppercase text-red-600">{{ $w->status }}</span>
                    </div>
                    <p class="text-stone-600">{{ $w->detail }}</p>
                    @if($w->clarification_text)
                        <div class="p-2 bg-amber-50 border border-amber-200 rounded">
                            <strong>Klarifikasi Reseller:</strong> {{ $w->clarification_text }}
                            @if($w->clarification_photo) • <a href="{{ asset('storage/'.$w->clarification_photo) }}" target="_blank" class="text-blue-600 underline">Lihat Bukti</a>@endif
                        </div>
                        <form action="{{ route('superadmin.warnings.review', $w->id) }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" name="admin_action_note" value="{{ $w->admin_action_note }}" required placeholder="Keputusan / tindak lanjut..." class="flex-1 border rounded p-1.5">
                            <button class="bg-stone-900 text-white px-3 py-1 rounded">Selesaikan</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
