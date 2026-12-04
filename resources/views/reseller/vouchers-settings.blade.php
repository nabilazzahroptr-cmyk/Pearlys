@extends('layouts.dashboard')
@section('page_title', 'Voucher Toko, Pengaturan Toko & Ganti Password')
@section('content')
<div class="grid lg:grid-cols-2 gap-6">
    {{-- Kelola Voucher Toko --}}
    <div class="bg-white p-5 rounded-xl border space-y-4">
        <h2 class="font-bold text-lg">Kelola Voucher Khusus Toko</h2>
        <form action="{{ route('reseller.vouchers.store') }}" method="POST" class="grid grid-cols-2 gap-2 text-sm">
            @csrf
            <input type="text" name="code" placeholder="Kode Voucher (mis: EMAS10)" required class="border rounded-lg p-2 uppercase">
            <input type="text" name="name" placeholder="Judul Promo Toko" required class="border rounded-lg p-2">
            <select name="discount_type" class="border rounded-lg p-2">
                <option value="fixed">Nominal (Rp)</option>
                <option value="percent">Persentase (%)</option>
            </select>
            <input type="number" name="discount_value" placeholder="Nilai Potongan" required class="border rounded-lg p-2">
            <input type="number" name="min_purchase" placeholder="Min. Belanja (Rp)" required class="border rounded-lg p-2">
            <input type="number" name="quota" placeholder="Kuota Klaim" required class="border rounded-lg p-2">
            <input type="date" name="start_date" required class="border rounded-lg p-2">
            <input type="date" name="end_date" required class="border rounded-lg p-2">
            <button class="col-span-2 bg-amber-600 text-white py-2 rounded-lg font-semibold">Simpan Voucher Toko</button>
        </form>

        <div class="space-y-2 text-xs pt-2 border-t">
            @foreach($vouchers as $v)
                <div class="p-3 border rounded-lg flex justify-between items-center">
                    <div>
                        <strong class="text-sm">{{ $v->code }}</strong> — {{ $v->name }}
                        <div class="text-stone-500">Min Rp {{ number_format($v->min_purchase,0,',','.') }} • Kuota {{ $v->claimed_count }}/{{ $v->quota }} • s/d {{ $v->end_date->format('d M Y') }}</div>
                    </div>
                    <form action="{{ route('reseller.vouchers.delete', $v->id) }}" method="POST">@csrf @method('DELETE')
                        <button class="text-red-600 underline">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Pengaturan Toko & Ganti Password --}}
    <div class="space-y-6">
        <div class="bg-white p-5 rounded-xl border">
            <h2 class="font-bold text-lg mb-3">Pengaturan Toko</h2>
            <form action="{{ route('reseller.store.update') }}" method="POST" enctype="multipart/form-data" class="space-y-3 text-sm">
                @csrf
                <input type="text" name="store_name" value="{{ $store->store_name }}" required class="w-full border rounded-lg p-2" placeholder="Nama Toko">
                <input type="text" name="owner_name" value="{{ auth()->user()->name }}" required class="w-full border rounded-lg p-2" placeholder="Nama Pemilik">
                <input type="text" name="phone" value="{{ $store->phone }}" required class="w-full border rounded-lg p-2" placeholder="Nomor Telepon">
                <textarea name="description" rows="2" class="w-full border rounded-lg p-2" placeholder="Deskripsi Toko">{{ $store->description }}</textarea>
                <textarea name="address" rows="2" required class="w-full border rounded-lg p-2" placeholder="Alamat Toko">{{ $store->address }}</textarea>
                <div><label class="text-xs">Foto / Logo Toko</label><input type="file" name="logo" class="w-full text-xs mt-1"></div>
                <button class="w-full bg-stone-900 text-white py-2 rounded-lg font-semibold">Simpan Informasi Toko</button>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl border">
            <h2 class="font-bold text-lg mb-3">Ganti Password</h2>
            <form action="{{ route('reseller.password.update') }}" method="POST" class="space-y-3 text-sm">
                @csrf
                <input type="password" name="current_password" required placeholder="Password Lama" class="w-full border rounded-lg p-2">
                <input type="password" name="password" required placeholder="Password Baru" class="w-full border rounded-lg p-2">
                <input type="password" name="password_confirmation" required placeholder="Konfirmasi Password Baru" class="w-full border rounded-lg p-2">
                <button class="w-full bg-amber-600 text-white py-2 rounded-lg font-semibold">Perbarui Password</button>
            </form>
        </div>
    </div>
</div>
@endsection
