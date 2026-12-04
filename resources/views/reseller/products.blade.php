@extends('layouts.dashboard')
@section('page_title', 'Kelola Produk Perhiasan')
@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-xl border"><div class="text-xs text-stone-500">Total Produk</div><div class="text-xl font-bold">{{ $products->count() }}</div></div>
        <div class="bg-white p-4 rounded-xl border"><div class="text-xs text-stone-500">Produk Aktif Dijual</div><div class="text-xl font-bold text-emerald-600">{{ $activeCount }}</div></div>
        <div class="bg-white p-4 rounded-xl border"><div class="text-xs text-stone-500">Stok Menipis (≤ 5)</div><div class="text-xl font-bold text-red-600">{{ $lowStockCount }}</div></div>
    </div>

    {{-- Form Tambah Produk --}}
    <div class="bg-white p-5 rounded-xl border">
        <h2 class="font-bold mb-3">+ Tambah Produk Perhiasan Baru</h2>
        <form action="{{ route('reseller.products.store') }}" method="POST" enctype="multipart/form-data" class="grid md:grid-cols-3 gap-3 text-sm">
            @csrf
            <input type="text" name="name" placeholder="Nama Produk Perhiasan" required class="border rounded-lg p-2">
            <select name="category_id" required class="border rounded-lg p-2">
                @foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
            </select>
            <input type="text" name="material" placeholder="Material (mis: Emas 18K & Berlian)" required class="border rounded-lg p-2">
            <input type="text" name="purity_karat" placeholder="Kadar (mis: 75% / 18K)" class="border rounded-lg p-2">
            <input type="number" step="0.01" name="weight_gram" placeholder="Berat (gram)" required class="border rounded-lg p-2">
            <input type="text" name="size_spec" placeholder="Ukuran (mis: Ring 14 / 45cm)" class="border rounded-lg p-2">
            <input type="text" name="certificate_code" placeholder="Kode Sertifikat Keaslian" class="border rounded-lg p-2">
            <input type="number" name="price" placeholder="Harga (Rp)" required class="border rounded-lg p-2">
            <input type="number" name="stock" placeholder="Stok Awal" required class="border rounded-lg p-2">
            <input type="file" name="image" class="border rounded-lg p-1.5 text-xs">
            <textarea name="description" rows="2" placeholder="Deskripsi lengkap perhiasan..." required class="md:col-span-2 border rounded-lg p-2"></textarea>
            <button class="md:col-span-3 bg-amber-600 hover:bg-amber-700 text-white py-2.5 rounded-lg font-semibold">Simpan Produk</button>
        </form>
    </div>

    {{-- Daftar Produk + Edit Inline --}}
    <div class="bg-white p-5 rounded-xl border overflow-x-auto">
        <h2 class="font-bold mb-3">Daftar Produk Toko</h2>
        <table class="w-full text-sm">
            <thead class="text-left text-xs text-stone-500 border-b">
                <tr><th class="py-2">Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Berat</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                    <tr class="border-b" x-data="{ edit: false }">
                        <td class="py-2.5">
                            <div class="font-bold">{{ $p->name }}</div>
                            <div class="text-xs text-stone-500">{{ $p->material }} • Cert: {{ $p->certificate_code ?? '-' }}</div>
                            <form x-show="edit" action="{{ route('reseller.products.update', $p->id) }}" method="POST" enctype="multipart/form-data" class="mt-2 p-3 bg-stone-50 rounded-lg border grid grid-cols-2 gap-2 text-xs">
                                @csrf @method('PUT')
                                <input type="text" name="name" value="{{ $p->name }}" class="border rounded p-1">
                                <select name="category_id" class="border rounded p-1">
                                    @foreach($categories as $c)<option value="{{ $c->id }}" @selected($c->id==$p->category_id)>{{ $c->name }}</option>@endforeach
                                </select>
                                <input type="text" name="material" value="{{ $p->material }}" class="border rounded p-1">
                                <input type="text" name="purity_karat" value="{{ $p->purity_karat }}" class="border rounded p-1">
                                <input type="number" step="0.01" name="weight_gram" value="{{ $p->weight_gram }}" class="border rounded p-1">
                                <input type="number" name="price" value="{{ $p->price }}" class="border rounded p-1">
                                <input type="number" name="stock" value="{{ $p->stock }}" class="border rounded p-1">
                                <input type="file" name="image" class="border rounded p-1">
                                <textarea name="description" class="col-span-2 border rounded p-1">{{ $p->description }}</textarea>
                                <button class="col-span-2 bg-emerald-600 text-white py-1 rounded">Simpan Perubahan</button>
                            </form>
                        </td>
                        <td>{{ $p->category->name }}</td>
                        <td class="font-semibold">Rp {{ number_format($p->price,0,',','.') }}</td>
                        <td><span class="{{ $p->stock <= 5 ? 'text-red-600 font-bold' : '' }}">{{ $p->stock }}</span></td>
                        <td>{{ $p->weight_gram }}g</td>
                        <td class="space-x-2 whitespace-nowrap">
                            <button @click="edit = !edit" class="text-blue-600 text-xs underline">Edit</button>
                            <form action="{{ route('reseller.products.delete', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 text-xs underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
