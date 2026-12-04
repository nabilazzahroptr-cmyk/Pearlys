@extends('layouts.dashboard')
@section('page_title', 'Dashboard Super Admin')
@section('content')
<div class="space-y-6">
    <div class="grid md:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl border"><div class="text-xs text-stone-500">UMKM Menunggu Verifikasi</div><div class="text-2xl font-bold text-amber-600 mt-1">{{ $pendingUmkmCount }}</div></div>
        <div class="bg-white p-5 rounded-xl border"><div class="text-xs text-stone-500">Total Reseller Terdaftar</div><div class="text-2xl font-bold mt-1">{{ $totalResellers }}</div></div>
        <div class="bg-white p-5 rounded-xl border"><div class="text-xs text-stone-500">Total Toko Aktif</div><div class="text-2xl font-bold text-emerald-600 mt-1">{{ $activeStores }}</div></div>
    </div>

    {{-- Grafik Komisi Marketplace --}}
    <div class="bg-white p-5 rounded-xl border">
        <h2 class="font-bold mb-3">Grafik Pendapatan Komisi Marketplace (6 Bulan Terakhir)</h2>
        <canvas id="commissionChart" height="90"></canvas>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        {{-- Pendaftaran UMKM Terbaru --}}
        <div class="bg-white p-5 rounded-xl border">
            <div class="flex justify-between items-center mb-3">
                <h2 class="font-bold">Pendaftaran UMKM Terbaru</h2>
                <a href="{{ route('superadmin.umkm') }}" class="text-xs text-amber-700 underline">Lihat Semua</a>
            </div>
            <div class="space-y-2 text-sm">
                @foreach($latestStores as $st)
                    <div class="p-3 border rounded-lg flex justify-between items-center">
                        <div>
                            <div class="font-bold">{{ $st->store_name }}</div>
                            <div class="text-xs text-stone-500">{{ $st->user->name }} • {{ $st->city }}</div>
                        </div>
                        <a href="{{ route('superadmin.umkm', ['status' => $st->status]) }}" class="text-xs px-2.5 py-1 rounded bg-amber-100 text-amber-800 uppercase font-semibold">{{ $st->status }}</a>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Notifikasi Sistem --}}
        <div class="bg-white p-5 rounded-xl border">
            <h2 class="font-bold mb-3">Notifikasi Aktivitas Marketplace</h2>
            <div class="space-y-2 text-xs">
                @forelse($notifications as $n)
                    <div class="p-3 bg-stone-50 rounded-lg border">
                        <div class="font-bold">{{ $n->title }}</div>
                        <div class="text-stone-600">{{ $n->message }}</div>
                        <div class="text-[10px] text-stone-400 mt-1">{{ $n->created_at->diffForHumans() }}</div>
                    </div>
                @empty
                    <p class="text-stone-400">Belum ada notifikasi.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
new Chart(document.getElementById('commissionChart'), {
    type: 'bar',
    data: {
        labels: @json($months),
        datasets: [{
            label: 'Komisi Marketplace (Rp)',
            data: @json($commissions),
            backgroundColor: '#d97706',
            borderRadius: 6
        }]
    }
});
</script>
@endsection
