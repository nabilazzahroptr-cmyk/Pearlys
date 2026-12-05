<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $docNumber }} — Laporan Penjualan {{ $store->store_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>@media print { .no-print { display: none !important; } body { background: white !important; } }</style>
</head>
<body class="bg-[#FAF6F1] p-8 text-[#2B0A0F]">
    <div class="max-w-4xl mx-auto bg-white p-10 rounded-2xl shadow print:shadow-none space-y-6">
        <div class="no-print flex justify-end gap-2 mb-4">
            <button onclick="window.print()" class="px-5 py-2 rounded-full bg-[#640D19] text-white text-xs font-bold">Cetak / Simpan sebagai PDF</button>
        </div>

        <div class="flex justify-between items-start pb-4 border-b-2 border-[#640D19]">
            <div>
                <div class="text-xs font-bold text-[#640D19] tracking-widest">PEARLYS MARKETPLACE UMKM</div>
                <h1 class="text-xl font-extrabold mt-1">LAPORAN PENJUALAN TOKO — {{ strtoupper($store->store_name) }}</h1>
                <div class="text-xs text-stone-600 mt-1">{{ $store->business_name }} · {{ $store->address }}, {{ $store->city }} · Telp: {{ $store->phone }}</div>
                <div class="text-xs font-bold mt-1">Periode: {{ $periodLabel }}</div>
            </div>
            <div class="text-right text-xs">
                <div class="font-bold">{{ $docNumber }}</div>
                <div class="text-stone-500">Dicetak: {{ now()->format('d M Y, H:i') }} WIB</div>
            </div>
        </div>

        <table class="w-full text-xs border-collapse border border-stone-300">
            <thead class="bg-[#640D19] text-white">
                <tr>
                    <th class="border border-stone-300 px-3 py-2 text-left">No</th>
                    <th class="border border-stone-300 px-3 py-2 text-left">Nama Produk</th>
                    <th class="border border-stone-300 px-3 py-2 text-left">Kategori</th>
                    <th class="border border-stone-300 px-3 py-2 text-center">Terjual</th>
                    <th class="border border-stone-300 px-3 py-2 text-right">Harga Satuan</th>
                    <th class="border border-stone-300 px-3 py-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($productRows as $i => $r)
                <tr>
                    <td class="border border-stone-300 px-3 py-2">{{ $i+1 }}</td>
                    <td class="border border-stone-300 px-3 py-2 font-bold">{{ $r['name'] }}</td>
                    <td class="border border-stone-300 px-3 py-2">{{ $r['category'] }}</td>
                    <td class="border border-stone-300 px-3 py-2 text-center">{{ $r['qty'] }} pcs</td>
                    <td class="border border-stone-300 px-3 py-2 text-right">Rp {{ number_format($r['price'],0,',','.') }}</td>
                    <td class="border border-stone-300 px-3 py-2 text-right font-bold">Rp {{ number_format($r['subtotal'],0,',','.') }}</td>
                </tr>
                @endforeach
                <tr class="bg-stone-100 font-bold"><td colspan="5" class="border border-stone-300 px-3 py-2 text-right">Total Penjualan Kotor (Gross)</td><td class="border border-stone-300 px-3 py-2 text-right">Rp {{ number_format($grossSales,0,',','.') }}</td></tr>
                <tr class="bg-stone-100 font-bold text-[#640D19]"><td colspan="5" class="border border-stone-300 px-3 py-2 text-right">Total Pendapatan Bersih Seller</td><td class="border border-stone-300 px-3 py-2 text-right">Rp {{ number_format($netIncome,0,',','.') }}</td></tr>
            </tbody>
        </table>

        <div class="flex justify-between items-end pt-10 text-xs">
            <div class="text-stone-500">Disahkan secara resmi sebagai laporan penjualan periode {{ $periodLabel }}.</div>
            <div class="text-center w-56">
                <div>{{ $store->city }}, {{ now()->translatedFormat('d F Y') }}</div>
                <div class="text-stone-500">Mengetahui &amp; Mengesahkan,</div>
                <div class="h-16"></div>
                <div class="font-bold border-b border-black pb-0.5">{{ auth()->user()->name }}</div>
                <div class="text-[11px] text-stone-600 mt-0.5">Pemilik {{ $store->store_name }}</div>
            </div>
        </div>
    </div>
    <script>window.onload = () => setTimeout(() => window.print(), 400);</script>
</body>
</html>