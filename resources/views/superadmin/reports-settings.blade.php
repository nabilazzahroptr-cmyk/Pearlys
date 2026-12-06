@extends('layouts.dashboard')
@section('page_title', 'Laporan Marketplace, Voucher & Pengaturan')
@section('content')
<div class="space-y-6">
    {{-- Ringkasan Laporan Marketplace --}}
    <div class="grid md:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl border"><div class="text-xs text-stone-500">Total Pendapatan Komisi</div><div class="text-2xl font-bold text-amber-700 mt-1">Rp {{ number_format($totalCommission,0,',','.') }}</div></div>
        <div class="bg-white p-5 rounded-xl border"><div class="text-xs text-stone-500">Total Pajak Terkumpul</div><div class="text-2xl font-bold text-blue-700 mt-1">Rp {{ number_format($totalTax,0,',','.') }}</div></div>
        <div class="bg-white p-5 rounded-xl border"><div class="text-xs text-stone-500">Total Toko Aktif</div><div class="text-2xl font-bold text-emerald-700 mt-1">{{ $activeStores }}</div></div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        {{-- Atur Komisi & Pajak --}}
        <div class="bg-white p-5 rounded-xl border">
            <h2 class="font-bold text-lg mb-3">Pengaturan Komisi & Pajak Transaksi</h2>
            <form action="{{ route('superadmin.commission.update') }}" method="POST" class="space-y-3 text-sm">
                @csrf
                <div><label class="block mb-1">Komisi Transaksi Default (%)</label><input type="number" step="0.1" name="commission_rate" value="{{ $commissionRate }}" required class="w-full border rounded-lg p-2"></div>
                <div><label class="block mb-1">Pajak Transaksi / PPN (%)</label><input type="number" step="0.1" name="tax_rate" value="{{ $taxRate }}" required class="w-full border rounded-lg p-2"></div>
                <button class="w-full bg-amber-600 text-white py-2 rounded-lg font-semibold">Simpan Pengaturan Komisi & Pajak</button>
            </form>
        </div>

        {{-- Pengaturan Profil, Password & Notifikasi Super Admin --}}
        <div class="bg-white p-5 rounded-xl border">
            <h2 class="font-bold text-lg mb-3">Pengaturan Akun Super Admin</h2>
            <form action="{{ route('superadmin.profile.update') }}" method="POST" class="space-y-2.5 text-sm">
                @csrf
                <input type="text" name="name" value="{{ auth()->user()->name }}" required class="w-full border rounded-lg p-2" placeholder="Nama Lengkap">
                <input type="email" name="email" value="{{ auth()->user()->email }}" required class="w-full border rounded-lg p-2" placeholder="Email">
                <input type="password" name="current_password" class="w-full border rounded-lg p-2" placeholder="Password Lama (isi jika ingin ganti)">
                <div class="grid grid-cols-2 gap-2">
                    <input type="password" name="password" class="border rounded-lg p-2" placeholder="Password Baru">
                    <input type="password" name="password_confirmation" class="border rounded-lg p-2" placeholder="Konfirmasi Baru">
                </div>
                <div class="flex gap-4 text-xs pt-1">
                    @php $prefs = auth()->user()->notif_preferences ?? []; @endphp
                    <label><input type="checkbox" name="notif_umkm" value="1" @checked($prefs['umkm'] ?? true)> Notif Reseller</label>
                    <label><input type="checkbox" name="notif_complaint" value="1" @checked($prefs['complaint'] ?? true)> Notif Pengaduan</label>
                    <label><input type="checkbox" name="notif_voucher" value="1" @checked($prefs['voucher'] ?? true)> Notif Voucher</label>
                </div>
                <button class="w-full bg-stone-900 text-white py-2 rounded-lg font-semibold">Simpan Profil</button>
            </form>
        </div>
    </div>

    {{-- Kelola Voucher Skala Marketplace --}}
    <div class="bg-white p-5 rounded-xl border space-y-4">
        <div>
            <h2 class="font-bold text-lg">Kelola Voucher Marketplace (Super Admin)</h2>
            <p class="text-xs text-amber-700 bg-amber-50 p-2 rounded mt-1 border border-amber-200">
                <i class="fa-solid fa-circle-info mr-1"></i> Voucher yang dibuat Super Admin berlaku pada <strong>skala marketplace</strong> dan terpisah dari voucher toko milik reseller.
            </p>
        </div>

        <form action="{{ route('superadmin.vouchers.store') }}" method="POST" class="grid md:grid-cols-4 gap-2 text-sm">
            @csrf
            <input type="text" name="code" placeholder="Kode Voucher" required class="border rounded-lg p-2 uppercase">
            <input type="text" name="name" placeholder="Nama Voucher" required class="border rounded-lg p-2">
            <select name="discount_type" class="border rounded-lg p-2"><option value="fixed">Nominal (Rp)</option><option value="percent">Persentase (%)</option></select>
            <input type="number" name="discount_value" placeholder="Nilai Potongan" required class="border rounded-lg p-2">
            <input type="number" name="min_purchase" placeholder="Min. Belanja" required class="border rounded-lg p-2">
            <input type="number" name="quota" placeholder="Kuota Klaim" required class="border rounded-lg p-2">
            <input type="text" name="scope" value="Skala Marketplace (Semua Toko)" required class="border rounded-lg p-2">
            <div class="grid grid-cols-2 gap-1">
                <input type="date" name="start_date" required class="border rounded-lg p-1.5 text-xs">
                <input type="date" name="end_date" required class="border rounded-lg p-1.5 text-xs">
            </div>
            <button class="md:col-span-4 bg-amber-600 text-white py-2 rounded-lg font-semibold">Buat Voucher Marketplace</button>
        </form>

        <div class="grid md:grid-cols-2 gap-3 text-xs">
            @foreach($vouchers as $v)
                <div class="p-3 border rounded-lg flex justify-between items-center">
                    <div>
                        <strong class="text-sm">{{ $v->code }}</strong> — {{ $v->name }}
                        <div class="text-stone-500">{{ $v->scope }} • Min Rp {{ number_format($v->min_purchase,0,',','.') }} • Kuota {{ $v->claimed_count }}/{{ $v->quota }}</div>
                    </div>
                    <form action="{{ route('superadmin.vouchers.delete', $v->id) }}" method="POST">@csrf @method('DELETE')
                        <button class="text-red-600 underline">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Rincian Transaksi Marketplace --}}
    <div class="bg-white p-5 rounded-xl border overflow-x-auto">
        <h2 class="font-bold mb-3">Rincian Transaksi Marketplace</h2>
        <table class="w-full text-xs">
            <thead class="text-left text-stone-500 border-b">
                <tr><th class="py-2">No Pesanan</th><th>Toko</th><th>Customer</th><th>Subtotal</th><th>Komisi</th><th>Pajak</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach($orders as $o)
                    <tr class="border-b">
                        <td class="py-2 font-bold">{{ $o->order_number }}</td>
                        <td>{{ $o->store->store_name }}</td>
                        <td>{{ $o->user->name }}</td>
                        <td>Rp {{ number_format($o->subtotal,0,',','.') }}</td>
                        <td class="text-amber-700 font-semibold">Rp {{ number_format($o->commission_amount,0,',','.') }}</td>
                        <td>Rp {{ number_format($o->tax_amount,0,',','.') }}</td>
                        <td class="uppercase">{{ $o->status }} ({{ $o->payment_status }})</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
