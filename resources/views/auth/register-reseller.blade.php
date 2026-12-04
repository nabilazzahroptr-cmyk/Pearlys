@extends('layouts.customer')
@section('title', 'Daftar Menjadi Reseller UMKM — AuraGold')
@section('content')
<div class="max-w-3xl mx-auto my-8 bg-white p-8 rounded-2xl shadow-sm border border-stone-200">
    <h2 class="text-2xl font-bold mb-1">Pendaftaran Mitra Reseller UMKM Perhiasan</h2>
    <p class="text-sm text-stone-500 mb-6">Lengkapi data pemilik, profil usaha, dan unggah dokumen pendukung untuk verifikasi Super Admin.</p>

    @if($existingStore)
        <div class="p-4 rounded-xl mb-6 border {{ $existingStore->status === 'approved' ? 'bg-emerald-50 border-emerald-300' : ($existingStore->status === 'pending' ? 'bg-amber-50 border-amber-300' : 'bg-red-50 border-red-300') }}">
            <div class="font-bold text-sm">Status Pendaftaran Toko "{{ $existingStore->store_name }}":
                <span class="uppercase">{{ $existingStore->status }}</span>
            </div>
            @if($existingStore->status === 'pending')
                <p class="text-xs mt-1">Toko Anda sedang ditinjau oleh Super Admin. Mohon tunggu persetujuan.</p>
            @elseif($existingStore->status === 'approved')
                <p class="text-xs mt-1">Toko sudah disetujui! <a href="{{ route('reseller.dashboard') }}" class="underline font-bold">Buka Dashboard Reseller</a>.</p>
            @else
                <p class="text-xs mt-1 font-semibold text-red-700">Alasan dari Super Admin: {{ $existingStore->status_reason }}</p>
                <p class="text-xs mt-1">Silakan perbaiki data dan dokumen di bawah lalu kirim ulang.</p>
            @endif
        </div>
    @endif

    @if(!$existingStore || in_array($existingStore->status, ['revision', 'rejected']))
    <form action="{{ route('reseller.register.post') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        @guest
        <div>
            <h3 class="font-bold text-amber-700 border-b pb-1 mb-3">1. Data Pemilik Akun</h3>
            <div class="grid md:grid-cols-2 gap-4 text-sm">
                <div><label class="block mb-1">Nama Lengkap</label><input type="text" name="name" required class="w-full border rounded-lg px-3 py-2"></div>
                <div><label class="block mb-1">Email</label><input type="email" name="email" required class="w-full border rounded-lg px-3 py-2"></div>
                <div><label class="block mb-1">Nomor HP</label><input type="text" name="phone" required class="w-full border rounded-lg px-3 py-2"></div>
                <div></div>
                <div><label class="block mb-1">Password</label><input type="password" name="password" required class="w-full border rounded-lg px-3 py-2"></div>
                <div><label class="block mb-1">Konfirmasi Password</label><input type="password" name="password_confirmation" required class="w-full border rounded-lg px-3 py-2"></div>
            </div>
        </div>
        @endguest

        <div>
            <h3 class="font-bold text-amber-700 border-b pb-1 mb-3">2. Data Usaha & Toko</h3>
            <div class="grid md:grid-cols-2 gap-4 text-sm">
                <div><label class="block mb-1">Nama Usaha (CV/UD/Perorangan)</label><input type="text" name="business_name" value="{{ old('business_name', $existingStore->business_name ?? '') }}" required class="w-full border rounded-lg px-3 py-2"></div>
                <div><label class="block mb-1">Nama Toko</label><input type="text" name="store_name" value="{{ old('store_name', $existingStore->store_name ?? '') }}" required class="w-full border rounded-lg px-3 py-2"></div>
                <div><label class="block mb-1">Kategori Usaha</label><input type="text" name="category_name" value="{{ old('category_name', $existingStore->category_name ?? 'Perhiasan Emas & Berlian') }}" required class="w-full border rounded-lg px-3 py-2"></div>
                <div><label class="block mb-1">Nomor Telepon Toko</label><input type="text" name="store_phone" value="{{ old('store_phone', $existingStore->phone ?? '') }}" required class="w-full border rounded-lg px-3 py-2"></div>
                <div><label class="block mb-1">Provinsi</label><input type="text" name="province" value="{{ old('province', $existingStore->province ?? '') }}" required class="w-full border rounded-lg px-3 py-2"></div>
                <div><label class="block mb-1">Kota / Kabupaten</label><input type="text" name="city" value="{{ old('city', $existingStore->city ?? '') }}" required class="w-full border rounded-lg px-3 py-2"></div>
                <div class="md:col-span-2"><label class="block mb-1">Deskripsi Usaha</label><textarea name="description" rows="2" required class="w-full border rounded-lg px-3 py-2">{{ old('description', $existingStore->description ?? '') }}</textarea></div>
                <div class="md:col-span-2"><label class="block mb-1">Alamat Lengkap Usaha</label><textarea name="address" rows="2" required class="w-full border rounded-lg px-3 py-2">{{ old('address', $existingStore->address ?? '') }}</textarea></div>
            </div>
        </div>

        <div>
            <h3 class="font-bold text-amber-700 border-b pb-1 mb-3">3. Dokumen Pendukung</h3>
            <div class="grid md:grid-cols-2 gap-4 text-sm">
                <div><label class="block mb-1">Foto KTP Pemilik</label><input type="file" name="ktp_photo" class="w-full border rounded-lg p-1.5"></div>
                <div><label class="block mb-1">Foto Tempat Usaha / Butik</label><input type="file" name="store_photo" class="w-full border rounded-lg p-1.5"></div>
                <div><label class="block mb-1">Identitas Usaha (NIB/SIUP)</label><input type="file" name="business_doc" class="w-full border rounded-lg p-1.5"></div>
                <div><label class="block mb-1">Dokumen Pendukung Lainnya</label><input type="file" name="other_doc" class="w-full border rounded-lg p-1.5"></div>
            </div>
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="agree_docs" required class="rounded text-amber-600">
            <span>Saya menyatakan seluruh data dan dokumen pendukung yang diunggah adalah benar dan sah.</span>
        </label>

        <button class="w-full btn-gold text-white py-3 rounded-lg font-semibold">Kirim Pendaftaran Reseller</button>
    </form>
    @endif
</div>
@endsection
