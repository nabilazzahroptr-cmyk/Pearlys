@extends('layouts.superadmin')
@section('page_title', 'Pusat Notifikasi Platform')
@section('page_subtitle', 'Pemberitahuan real-time pendaftaran reseller, penambahan produk, pengaduan, dan peringatan sistem')

@section('header_actions')
    @if($notifications->count() > 0)
        <form action="{{ route('superadmin.notifications.clear') }}" method="POST" onsubmit="return confirm('Hapus seluruh notifikasi?')">
            @csrf @method('DELETE')
            <button class="px-4 py-2 rounded-full bg-white border border-red-200 hover:bg-red-50 text-red-600 text-xs font-bold shadow-sm transition cursor-pointer">
                Hapus Semua
            </button>
        </form>
    @endif
    <form action="{{ route('superadmin.notifications.read') }}" method="POST">
        @csrf
        <button class="px-5 py-2 rounded-full bg-white border border-[#E5D7CA] hover:bg-[#FAF6F1] text-[#2B0A0F] text-xs font-bold shadow-sm transition cursor-pointer">
            Tandai Semua Dibaca
        </button>
    </form>
@endsection

@section('content')
<div class="space-y-3.5 max-w-4xl">
    @forelse($notifications as $n)
        @php
            $style = match($n->type) {
                'umkm'                 => ['border-l-[#640D19]', 'fa-solid fa-shield-halved text-[#640D19]', 'bg-[#640D19] text-white', 'Tinjau'],
                'product'              => ['border-l-[#C9A24B]', 'fa-solid fa-box-open text-[#B48422]', null, null],
                'complaint', 'warning' => ['border-l-[#B91C1C]', 'fa-solid fa-triangle-exclamation text-[#B91C1C]', 'bg-[#B91C1C] text-white', 'Tangani'],
                default                => ['border-l-stone-300', 'fa-solid fa-server text-stone-500', 'bg-[#F7F1EB] text-stone-700', 'Lihat'],
            };
        @endphp

        <div class="bg-white rounded-2xl border border-[#EFE5DC] border-l-4 {{ $style[0] }} px-5 py-4 shadow-sm card-hover flex flex-wrap items-center justify-between gap-4 {{ $n->is_read ? 'opacity-80' : '' }}">
            <div class="flex items-start gap-3.5 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-[#FAF6F1] flex items-center justify-center shrink-0 mt-0.5">
                    <i class="{{ $style[1] }}"></i>
                </div>
                <div class="min-w-0">
                    <div class="font-extrabold text-sm text-[#2B0A0F] flex items-center gap-2">
                        <span>{{ $n->title }}</span>
                        @if(!$n->is_read)<span class="w-2 h-2 rounded-full bg-[#640D19]"></span>@endif
                    </div>
                    <p class="text-xs text-stone-500 mt-0.5">{{ $n->message }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0 ml-auto">
                <span class="text-[11px] text-stone-400">{{ $n->created_at->diffForHumans() }}</span>

                {{-- Notif penambahan produk (type === 'product') ditampilkan TANPA tombol aksi --}}
                @if($n->type !== 'product' && $n->link && $style[3])
                    <a href="{{ $n->link }}" class="px-4 py-1.5 rounded-full text-xs font-bold transition hover:opacity-90 {{ $style[2] }}">
                        {{ $style[3] }}
                    </a>
                @endif

                <form action="{{ route('superadmin.notifications.delete', $n->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" title="Hapus notifikasi" class="w-7 h-7 rounded-full hover:bg-red-50 text-stone-400 hover:text-red-600 flex items-center justify-center transition cursor-pointer">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-[#EFE5DC] p-10 text-center text-xs text-stone-400">
            Belum ada notifikasi aktivitas platform.
        </div>
    @endforelse
</div>
@endsection
