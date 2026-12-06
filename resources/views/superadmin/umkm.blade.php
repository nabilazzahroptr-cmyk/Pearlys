@extends('layouts.dashboard')
@section('page_title', 'Verifikasi & Kelola Reseller')
@section('content')
<div class="space-y-5">
    {{-- Filter Tab Status --}}
    <div class="flex flex-wrap gap-2 text-xs">
        @foreach(['all'=>'Semua Reseller','pending'=>'Menunggu Verifikasi','revision'=>'Perlu Perbaikan','approved'=>'Disetujui','rejected'=>'Ditolak'] as $k => $label)
            <a href="{{ route('superadmin.umkm', ['status'=>$k]) }}" class="px-3 py-2 rounded-lg font-semibold {{ $status===$k ? 'bg-amber-600 text-white' : 'bg-white border' }}">
                {{ $label }} ({{ $counts[$k] ?? 0 }})
            </a>
        @endforeach
    </div>

    {{-- Daftar Reseller --}}
    <div class="space-y-4">
        @foreach($stores as $st)
            <div class="bg-white p-5 rounded-xl border space-y-3">
                <div class="flex flex-wrap justify-between items-start gap-3">
                    <div>
                        <h3 class="font-bold text-lg">{{ $st->store_name }} <span class="text-xs font-normal text-stone-500">({{ $st->business_name }})</span></h3>
                        <div class="text-xs text-stone-600">Pemilik: <strong>{{ $st->user->name }}</strong> ({{ $st->user->email }}) • Telp: {{ $st->phone }} • Terdaftar: {{ $st->created_at->format('d M Y') }}</div>
                        <div class="text-xs text-stone-600">Alamat: {{ $st->address }}, {{ $st->city }}, {{ $st->province }}</div>
                        <div class="text-xs text-amber-700 mt-1">Kategori: {{ $st->category_name }} • Produk: {{ $st->products_count }} • Rating ★ {{ $st->rating_avg }}</div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-stone-100">{{ $st->status }}</span>
                </div>

                {{-- Dokumen Pendukung --}}
                <div class="flex flex-wrap gap-3 text-xs">
                    @foreach(['ktp_photo'=>'Foto KTP','store_photo'=>'Foto Tempat Usaha','business_doc'=>'Dokumen Usaha','other_doc'=>'Dokumen Lain'] as $col=>$lbl)
                        @if($st->$col)
                            <a href="{{ asset('storage/'.$st->$col) }}" target="_blank" class="px-2.5 py-1 bg-blue-50 text-blue-700 rounded border border-blue-200">Lihat {{ $lbl }}</a>
                        @endif
                    @endforeach
                </div>

                {{-- Form Verifikasi & Nonaktifkan --}}
                <div class="flex flex-wrap gap-3 pt-2 border-t items-center justify-between">
                    <form action="{{ route('superadmin.umkm.verify', $st->id) }}" method="POST" class="flex flex-wrap gap-2 items-center text-xs">
                        @csrf
                        <select name="status" class="border rounded-lg p-1.5">
                            <option value="approved" @selected($st->status==='approved')>Setujui Reseller</option>
                            <option value="revision" @selected($st->status==='revision')>Perlu Perbaikan</option>
                            <option value="rejected" @selected($st->status==='rejected')>Tolak Pendaftaran</option>
                        </select>
                        <input type="text" name="status_reason" value="{{ $st->status_reason }}" placeholder="Alasan perbaikan/penolakan (jika tidak disetujui)" class="border rounded-lg p-1.5 w-72">
                        <button class="bg-amber-600 text-white px-3 py-1.5 rounded-lg font-semibold">Simpan Verifikasi</button>
                    </form>

                    @if(in_array($st->status, ['approved', 'inactive']))
                        <form action="{{ route('superadmin.umkm.toggle', $st->id) }}" method="POST">@csrf
                            <button class="text-xs px-3 py-1.5 rounded-lg {{ $st->status==='inactive' ? 'bg-emerald-600 text-white' : 'bg-red-100 text-red-700' }}">
                                {{ $st->status === 'inactive' ? 'Aktifkan Kembali Toko' : 'Nonaktifkan Toko' }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
