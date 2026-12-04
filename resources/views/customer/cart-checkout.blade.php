@extends('layouts.customer')
@section('title', 'Keranjang & Checkout — AuraGold')
@section('content')
<div class="max-w-7xl mx-auto px-4 my-8">
    <h1 class="text-2xl font-bold mb-6">Keranjang Belanja & Checkout</h1>

    @if($carts->isEmpty())
        <div class="bg-white p-10 text-center rounded-2xl border">
            <i class="fa-solid fa-cart-shopping text-4xl text-stone-300 mb-3"></i>
            <p class="text-stone-500 mb-4">Keranjang Anda masih kosong.</p>
            <a href="{{ route('home') }}" class="btn-gold text-white px-5 py-2 rounded-lg text-sm">Mulai Belanja</a>
        </div>
    @else
    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Daftar Item Keranjang --}}
        <div class="lg:col-span-2 space-y-4">
            @php $subtotal = 0; @endphp
            @foreach($carts as $c)
                @php $subtotal += $c->product->price * $c->quantity; @endphp
                <div class="bg-white p-4 rounded-xl border flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="text-xs text-amber-700 font-semibold">{{ $c->product->store->store_name }}</div>
                        <div class="font-bold">{{ $c->product->name }}</div>
                        <div class="text-xs text-stone-500">{{ $c->product->material }} • {{ $c->product->weight_gram }}g</div>
                        <div class="text-amber-700 font-bold mt-1">Rp {{ number_format($c->product->price, 0, ',', '.') }}</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <form action="{{ route('customer.cart.update', $c->id) }}" method="POST" class="flex items-center gap-1">
                            @csrf @method('PUT')
                            <input type="number" name="quantity" value="{{ $c->quantity }}" min="1" max="{{ $c->product->stock }}" class="w-16 border rounded px-2 py-1 text-center text-sm">
                            <button class="bg-stone-200 px-2.5 py-1 rounded text-xs">Ubah</button>
                        </form>
                        <form action="{{ route('customer.cart.remove', $c->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="text-red-600 px-2 py-1 text-sm"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Form Checkout --}}
        <div class="bg-white p-6 rounded-2xl border h-fit space-y-4">
            <h2 class="font-bold text-lg border-b pb-2">Ringkasan Checkout</h2>
            <form action="{{ route('customer.checkout') }}" method="POST" class="space-y-4 text-sm">
                @csrf
                <div>
                    <div class="flex justify-between mb-1">
                        <label class="font-semibold">Alamat Pengiriman</label>
                        <a href="{{ route('customer.addresses') }}" class="text-xs text-amber-700 underline">+ Kelola Alamat</a>
                    </div>
                    @if($addresses->isEmpty())
                        <p class="text-xs text-red-600">Anda belum punya alamat. Silakan tambah alamat terlebih dahulu.</p>
                    @else
                        <select name="address_id" required class="w-full border rounded-lg p-2">
                            @foreach($addresses as $addr)
                                <option value="{{ $addr->id }}">{{ $addr->recipient_name }} - {{ $addr->city }}, {{ $addr->district }} ({{ $addr->postal_code }})</option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <div>
                    <label class="font-semibold block mb-1">Metode Pengiriman</label>
                    <select name="courier" class="w-full border rounded-lg p-2">
                        <option value="JNE YES (Asuransi Emas)">JNE YES Asuransi Emas (Rp 35.000)</option>
                        <option value="SiCepat BEST (Asuransi)">SiCepat BEST Asuransi (Rp 30.000)</option>
                        <option value="J&T Express Reguler">J&T Express Reguler (Rp 20.000)</option>
                    </select>
                </div>

                <div>
                    <label class="font-semibold block mb-1">Voucher Marketplace (Super Admin)</label>
                    <select name="marketplace_voucher_id" class="w-full border rounded-lg p-2">
                        <option value="">-- Tidak Pakai --</option>
                        @foreach($claimedVouchers->filter(fn($uv) => is_null($uv->voucher->store_id)) as $uv)
                            <option value="{{ $uv->id }}">{{ $uv->voucher->code }} - {{ $uv->voucher->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="font-semibold block mb-1">Voucher Toko (Reseller)</label>
                    <select name="store_voucher_id" class="w-full border rounded-lg p-2">
                        <option value="">-- Tidak Pakai --</option>
                        @foreach($claimedVouchers->filter(fn($uv) => !is_null($uv->voucher->store_id)) as $uv)
                            <option value="{{ $uv->id }}">{{ $uv->voucher->code }} - {{ $uv->voucher->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="font-semibold block mb-1">Metode Pembayaran</label>
                    <select name="payment_method" class="w-full border rounded-lg p-2">
                        <option>Transfer Bank Virtual Account (BCA/Mandiri/BRI)</option>
                        <option>QRIS / E-Wallet (GoPay, OVO, DANA)</option>
                        <option>Kartu Kredit Cicilan 0%</option>
                    </select>
                </div>

                <div class="bg-stone-50 p-3 rounded-lg space-y-1 text-xs">
                    <div class="flex justify-between"><span>Subtotal Produk</span><strong>Rp {{ number_format($subtotal,0,',','.') }}</strong></div>
                    <div class="flex justify-between"><span>Estimasi PPN ({{ $taxRate }}%)</span><span>Dihitung saat konfirmasi</span></div>
                    <div class="flex justify-between"><span>Asuransi Perhiasan (0.2%)</span><span>Otomatis dilindungi</span></div>
                </div>

                <button class="w-full btn-gold text-white py-3 rounded-lg font-bold" @disabled($addresses->isEmpty())>Buat Pesanan Sekarang</button>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
