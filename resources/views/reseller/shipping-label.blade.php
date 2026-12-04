<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Resi Pengiriman — {{ $order->tracking_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8 bg-stone-100">
<div class="max-w-lg mx-auto bg-white border-2 border-black p-6 space-y-4">
    <div class="flex justify-between items-center border-b-2 border-black pb-3">
        <div>
            <div class="font-bold text-xl">AURAGOLD MARKETPLACE</div>
            <div class="text-xs">PAKET PERHIASAN BERNILAI TINGGI (ASURANSI AKTIF)</div>
        </div>
        <button onclick="window.print()" class="print:hidden bg-black text-white px-4 py-1.5 rounded text-xs">Print Resi</button>
    </div>
    <div class="text-center py-2 bg-stone-100 border">
        <div class="text-xs">NOMOR RESI PENGIRIMAN</div>
        <div class="text-2xl font-mono font-bold tracking-widest">{{ $order->tracking_number }}</div>
        <div class="text-xs font-semibold">{{ $order->courier }}</div>
    </div>
    <div class="grid grid-cols-2 gap-4 text-xs border-b pb-3">
        <div>
            <div class="font-bold uppercase">Pengirim:</div>
            <div>{{ $order->store->store_name }}</div>
            <div>{{ $order->store->phone }}</div>
            <div>{{ $order->store->city }}</div>
        </div>
        <div>
            <div class="font-bold uppercase">Penerima:</div>
            <div>{{ $order->address_snapshot['recipient_name'] ?? '-' }}</div>
            <div>{{ $order->address_snapshot['phone'] ?? '-' }}</div>
            <div>{{ $order->address_snapshot['house_number'] ?? '' }}, {{ $order->address_snapshot['village'] ?? '' }}, {{ $order->address_snapshot['district'] ?? '' }}, {{ $order->address_snapshot['city'] ?? '' }} {{ $order->address_snapshot['postal_code'] ?? '' }}</div>
        </div>
    </div>
    <div class="text-xs">
        <div class="font-bold mb-1">Isi Paket (No. {{ $order->order_number }}):</div>
        @foreach($order->items as $it)
            <div>- {{ $it->product_name }} (Qty: {{ $it->quantity }})</div>
        @endforeach
    </div>
</div>
</body>
</html>
