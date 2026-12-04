@extends('layouts.dashboard')
@section('page_title', 'Kelola Kategori & Artikel Blog')
@section('content')
<div class="grid lg:grid-cols-2 gap-6">
    {{-- Kelola Kategori --}}
    <div class="bg-white p-5 rounded-xl border space-y-4">
        <h2 class="font-bold text-lg">Kelola Kategori Perhiasan</h2>
        <form action="{{ route('superadmin.categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-2 text-sm">
            @csrf
            <input type="text" name="name" required placeholder="Nama Kategori" class="w-full border rounded-lg p-2">
            <input type="number" step="0.1" name="custom_commission" placeholder="Komisi Khusus % (Opsional)" class="w-full border rounded-lg p-2">
            <textarea name="description" rows="2" placeholder="Deskripsi singkat" class="w-full border rounded-lg p-2"></textarea>
            <input type="file" name="image" class="w-full text-xs">
            <div class="flex gap-4 text-xs">
                <label><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
                <label><input type="checkbox" name="show_in_catalog" value="1" checked> Tampilkan di Katalog</label>
            </div>
            <button class="w-full bg-amber-600 text-white py-2 rounded-lg font-semibold">Simpan Kategori Baru</button>
        </form>

        <div class="space-y-2 pt-3 border-t text-xs">
            @foreach($categories as $c)
                <div class="p-3 border rounded-lg flex justify-between items-center">
                    <div>
                        <strong class="text-sm">{{ $c->name }}</strong> ({{ $c->products_count }} produk)
                        <div class="text-stone-500">Komisi: {{ $c->custom_commission ?? 'Default' }}% • {{ $c->is_active ? 'Aktif' : 'Nonaktif' }}</div>
                    </div>
                    <form action="{{ route('superadmin.categories.delete', $c->id) }}" method="POST">@csrf @method('DELETE')
                        <button class="text-red-600 underline">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Kelola Blog --}}
    <div class="bg-white p-5 rounded-xl border space-y-4">
        <h2 class="font-bold text-lg">Kelola Blog Marketplace</h2>
        <form action="{{ route('superadmin.blogs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-2 text-sm">
            @csrf
            <input type="text" name="title" required placeholder="Judul Artikel Blog" class="w-full border rounded-lg p-2">
            <textarea name="excerpt" rows="2" required placeholder="Ringkasan Artikel" class="w-full border rounded-lg p-2"></textarea>
            <textarea name="content" rows="4" required placeholder="Isi lengkap artikel..." class="w-full border rounded-lg p-2"></textarea>
            <input type="file" name="image" class="w-full text-xs">
            <button class="w-full bg-stone-900 text-white py-2 rounded-lg font-semibold">Publikasikan Artikel</button>
        </form>

        <div class="space-y-2 pt-3 border-t text-xs">
            @foreach($blogs as $b)
                <div class="p-3 border rounded-lg flex justify-between items-center">
                    <div>
                        <strong class="text-sm">{{ $b->title }}</strong>
                        <div class="text-stone-500">{{ $b->created_at->format('d M Y') }}</div>
                    </div>
                    <form action="{{ route('superadmin.blogs.delete', $b->id) }}" method="POST">@csrf @method('DELETE')
                        <button class="text-red-600 underline">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
