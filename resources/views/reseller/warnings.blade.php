@extends('layouts.dashboard')
@section('page_title', 'Halaman Peringatan & Klarifikasi')
@section('content')
<div class="space-y-4">
    @forelse($warnings as $w)
        <div class="bg-white p-5 rounded-xl border border-red-200 space-y-3">
            <div class="flex justify-between items-center">
                <div>
                    <span class="text-xs uppercase font-bold px-2 py-0.5 rounded bg-red-100 text-red-700">Tingkat: {{ $w->level }}</span>
                    <span class="text-xs ml-2 text-stone-500">Kategori: {{ $w->category }}</span>
                </div>
                <span class="text-xs font-semibold">Batas Perbaikan: {{ $w->deadline_date->format('d M Y') }}</span>
            </div>
            <h3 class="font-bold text-base">{{ $w->title }}</h3>
            <p class="text-sm text-stone-700">{{ $w->detail }}</p>

            @if($w->status === 'sent')
                <form action="{{ route('reseller.warnings.clarify', $w->id) }}" method="POST" enctype="multipart/form-data" class="bg-stone-50 p-4 rounded-xl border space-y-3 text-sm">
                    @csrf
                    <div class="font-bold">Ajukan Klarifikasi ke Super Admin</div>
                    <textarea name="clarification_text" rows="3" required placeholder="Tuliskan penjelasan atau tindak lanjut perbaikan..." class="w-full border rounded-lg p-2"></textarea>
                    <div><label class="text-xs">Unggah Foto Bukti Pendukung</label><input type="file" name="clarification_photo" class="w-full text-xs mt-1"></div>
                    <button class="bg-amber-600 text-white px-4 py-2 rounded-lg text-xs font-semibold">Kirim Klarifikasi</button>
                </form>
            @else
                <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg text-xs space-y-1">
                    <div><strong>Status:</strong> {{ strtoupper($w->status) }}</div>
                    <div><strong>Klarifikasi Anda:</strong> {{ $w->clarification_text }}</div>
                    @if($w->admin_action_note)<div class="text-emerald-700"><strong>Tindak Lanjut Super Admin:</strong> {{ $w->admin_action_note }}</div>@endif
                </div>
            @endif
        </div>
    @empty
        <div class="bg-white p-8 rounded-xl border text-center text-stone-500">Toko Anda dalam kondisi baik. Tidak ada peringatan dari Super Admin.</div>
    @endforelse
</div>
@endsection
