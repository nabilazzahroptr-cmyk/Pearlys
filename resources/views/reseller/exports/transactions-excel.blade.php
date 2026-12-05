<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">
<head><meta charset="UTF-8"><style>
    body { font-family: Arial, sans-serif; font-size: 12px; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #333; padding: 6px 8px; }
    .no-border td { border: none; }
    .header-title { font-size: 16px; font-weight: bold; color: #640D19; }
</style></head>
<body>
    {{-- KOP PERUSAHAAN / IDENTITAS TOKO --}}
    <table class="no-border">
        <tr><td colspan="7" class="header-title">{{ strtoupper($store->store_name) }} — {{ strtoupper($store->business_name) }}</td></tr>
        <tr><td colspan="7">Alamat: {{ $store->address }}, {{ $store->city }}, {{ $store->province }} | Telp: {{ $store->phone }}</td></tr>
        <tr><td colspan="7"><strong>LAPORAN TRANSAKSI TOKO BULANAN</strong> | Periode: {{ $periodLabel }} | Dicetak: {{ now()->format('d M Y H:i') }} WIB</td></tr>
        <tr><td colspan="7">&nbsp;</td></tr>
    </table>

    {{-- TABEL ISI TRANSAKSI --}}
    <table>
        <thead>
            <tr style="background:#640D19; color:#ffffff;">
                <th>No</th><th>ID Transaksi</th><th>No. Pesanan</th><th>Tanggal</th><th>Customer</th><th>Metode Bayar</th><th>Status</th><th>Nilai Transaksi (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $i => $o)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>TRX-{{ $o->created_at->format('Ymd') }}-{{ str_pad($o->id, 2, '0', STR_PAD_LEFT) }}</td>
                <td>#{{ $o->order_number }}</td>
                <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $o->user->name }}</td>
                <td>{{ $o->payment_method }}</td>
                <td>{{ strtoupper($o->payment_status) }}</td>
                <td align="right">{{ $o->subtotal }}</td>
            </tr>
            @endforeach
            <tr style="background:#F7F1EB; font-weight:bold;">
                <td colspan="7" align="right">TOTAL PEMASUKAN LUNAS</td>
                <td align="right">Rp {{ number_format($totalPaid, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- FOOTER TANDA TANGAN PENGESAHAN --}}
    <table class="no-border" style="margin-top: 24px;">
        <tr><td colspan="8">&nbsp;</td></tr>
        <tr>
            <td colspan="5">Catatan: Dokumen ini dihasilkan otomatis dari sistem Pearlys Marketplace UMKM.</td>
            <td colspan="3" align="center">{{ $store->city }}, {{ now()->translatedFormat('d F Y') }}<br>Mengetahui &amp; Mengesahkan,<br><br><br><br><strong><u>{{ auth()->user()->name }}</u></strong><br>Pemilik {{ $store->store_name }}</td>
        </tr>
    </table>
</body>
</html>