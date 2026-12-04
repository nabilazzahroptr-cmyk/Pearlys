@extends('layouts.customer')
@section('title', 'Kelola Alamat Pengiriman — AuraGold')
@section('content')
<div class="max-w-5xl mx-auto px-4 my-8 grid md:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-2xl border">
        <h2 class="font-bold text-lg mb-4">Tambah Alamat Pengiriman</h2>
        <form action="{{ route('customer.addresses.store') }}" method="POST" class="space-y-3 text-sm">
            @csrf
            <input type="text" name="recipient_name" placeholder="Nama Lengkap Penerima" required class="w-full border rounded-lg px-3 py-2">
            <input type="text" name="phone" placeholder="Nomor Telepon Penerima" required class="w-full border rounded-lg px-3 py-2">
            <div class="grid grid-cols-2 gap-2">
                <input type="text" name="province" placeholder="Provinsi" required class="border rounded-lg px-3 py-2">
                <input type="text" name="city" placeholder="Kabupaten / Kota" required class="border rounded-lg px-3 py-2">
                <input type="text" name="district" placeholder="Kecamatan" required class="border rounded-lg px-3 py-2">
                <input type="text" name="village" placeholder="Desa / Kelurahan" required class="border rounded-lg px-3 py-2">
            </div>
            <input type="text" name="landmark" placeholder="Patokan Alamat (mis: Depan Masjid)" class="w-full border rounded-lg px-3 py-2">
            <div class="grid grid-cols-2 gap-2">
                <input type="text" name="house_number" placeholder="Nomor Rumah" class="border rounded-lg px-3 py-2">
                <input type="text" name="postal_code" placeholder="Kode Pos" required class="border rounded-lg px-3 py-2">
            </div>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_default" value="1"> Jadikan Alamat Utama</label>
            <button class="w-full btn-gold text-white py-2.5 rounded-lg font-semibold">Simpan Alamat</button>
        </form>
    </div>

    <div class="space-y-3">
        <h2 class="font-bold text-lg">Daftar Alamat Tersimpan</h2>
        @foreach($addresses as $a)
            <div class="bg-white p-4 rounded-xl border {{ $a->is_default ? 'border-amber-500 bg-amber-50/30' : '' }} text-sm">
                <div class="flex justify-between items-start">
                    <div>
                        <strong>{{ $a->recipient_name }}</strong> ({{ $a->phone }})
                        @if($a->is_default)<span class="ml-2 text-[10px] bg-amber-600 text-white px-2 py-0.5 rounded">Utama</span>@endif
                        <p class="text-stone-600 text-xs mt-1">{{ $a->house_number }}, {{ $a->village }}, Kec. {{ $a->district }}, {{ $a->city }}, {{ $a->province }} {{ $a->postal_code }}</p>
                        @if($a->landmark)<p class="text-xs text-stone-400">Patokan: {{ $a->landmark }}</p>@endif
                    </div>
                    <form action="{{ route('customer.addresses.delete', $a->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="text-red-600 text-xs">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
