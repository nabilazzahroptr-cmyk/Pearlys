@extends('layouts.reseller')
@section('page_title', 'Pengaturan Toko & Akun')
@section('page_subtitle', 'Kelola profil & deskripsi toko, pengajuan perubahan data, voucher toko, backup/pemulihan data, dan akun reseller')

@section('header_actions')
    <span class="px-4 py-2 rounded-full bg-[#2E7D57] text-white text-xs font-bold">
        <i class="fa-solid fa-circle-check mr-1"></i> Status Toko: Aktif &amp; Terverifikasi
    </span>
@endsection

@section('content')
<div x-data="resellerSettings()" class="space-y-6">

    <div class="grid lg:grid-cols-12 gap-6 items-start">

        {{-- KIRI: PROFIL TOKO --}}
        <div class="lg:col-span-7 bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-[#F4EAE1]">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-[#FAF6F1] border border-[#EAE0D5] overflow-hidden flex items-center justify-center font-extrabold text-xl text-[#640D19]">
                        @if($store->logo)<img src="{{ asset('storage/'.$store->logo) }}" class="w-full h-full object-cover">@else{{ strtoupper(substr($store->store_name, 0, 1)) }}@endif
                    </div>
                    <div>
                        <div class="font-extrabold text-base text-[#2B0A0F]">{{ $store->store_name }}</div>
                        <div class="text-xs text-stone-400">ID Registrasi UMKM: #UMKM-2026-{{ str_pad($store->id, 3, '0', STR_PAD_LEFT) }}</div>
                    </div>
                </div>
                <button type="button" @click="changeModal = true"
                        class="px-4 py-2 rounded-full border border-[#640D19] text-[#640D19] hover:bg-[#FDF5F6] text-xs font-bold transition">
                    <i class="fa-solid fa-file-signature mr-1"></i> Ajukan Perubahan Info Toko
                </button>
            </div>

            <form action="{{ route('reseller.store.description') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-[#640D19] mb-1.5">Deskripsi Toko</label>
                    <textarea name="description" rows="4" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#640D19]">{{ $store->description }}</textarea>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <label class="px-4 py-2.5 rounded-full border border-[#EAE0D5] hover:bg-[#FAF6F1] font-semibold cursor-pointer">
                        <i class="fa-regular fa-image mr-1"></i> Ubah Foto Profil Toko
                        <input type="file" name="logo" accept="image/*" class="hidden">
                    </label>
                    <button class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow">Simpan Deskripsi Toko</button>
                </div>
            </form>

            @if($changeRequests->count())
            <div class="pt-4 border-t border-[#F4EAE1] space-y-2 text-xs">
                <div class="font-bold text-[#2B0A0F]">Riwayat Pengajuan Perubahan Informasi Toko:</div>
                @foreach($changeRequests as $cr)
                    <div class="bg-[#FAF6F1] rounded-xl px-3.5 py-2.5 flex justify-between items-center">
                        <div><strong>{{ $cr->new_store_name }}</strong> ({{ $cr->new_business_name ?? $store->business_name }}) · <span class="text-stone-400">{{ $cr->created_at->format('d M Y') }}</span></div>
                        <span class="px-2.5 py-0.5 rounded-full font-bold uppercase text-[10px] {{ $cr->status==='approved' ? 'bg-emerald-100 text-emerald-800' : ($cr->status==='rejected' ? 'bg-red-100 text-red-700' : 'bg-[#F5EBD6] text-[#8A6213]') }}">{{ $cr->status }}</span>
                    </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- KANAN: OPERASIONAL & KEAMANAN AKUN --}}
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-4 text-xs">
                <h2 class="font-extrabold text-sm text-[#2B0A0F]">Operasional &amp; Ekspedisi</h2>
                <form action="{{ route('reseller.store.operational') }}" method="POST" class="space-y-3">
                    @csrf
                    <div class="flex items-center justify-between">
                        <div><div class="font-bold">Status Operasional Toko</div><div class="text-[11px] text-stone-400">Buka normal atau libur sementara</div></div>
                        <select name="is_open" class="bg-[#2E7D57] text-white font-bold rounded-full px-3.5 py-1.5">
                            <option value="1" @selected($store->is_open)>Buka Normal</option>
                            <option value="0" @selected(!$store->is_open)>Tutup Sementara</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Kurir Pengiriman Aktif</label>
                        <input type="text" name="active_couriers" value="{{ $store->active_couriers }}" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2">
                    </div>
                    <button class="w-full py-2 rounded-full bg-[#F7F1EB] hover:bg-[#EFE3D8] text-[#640D19] font-bold">Simpan Operasional</button>
                </form>
            </div>

            <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-3 text-xs">
                <h2 class="font-extrabold text-sm text-[#2B0A0F]">Keamanan Akun</h2>
                <form action="{{ route('reseller.password.update') }}" method="POST" class="space-y-2.5">
                    @csrf
                    <input type="password" name="current_password" required placeholder="Password Lama" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5">
                    <input type="password" name="password" required placeholder="Password Baru" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5">
                    <input type="password" name="password_confirmation" required placeholder="Konfirmasi Password Baru" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5">
                    <button class="w-full py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow">Simpan Password Baru</button>
                </form>
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Keluar dari akun Seller?')">
                    @csrf
                    <button class="w-full py-2.5 rounded-full bg-[#FDF2F4] hover:bg-red-100 text-[#B91C1C] font-bold">
                        <i class="fa-solid fa-right-from-bracket mr-1"></i> Keluar dari Akun Seller
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- KELOLA VOUCHER TOKO --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-4">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-base text-[#2B0A0F]">Kelola Voucher Toko — {{ $store->store_name }}</h2>
                    <span class="px-3 py-0.5 rounded-full bg-[#F5EDD6] text-[#8A6213] text-[10px] font-bold">Khusus Toko Ini</span>
                </div>
                <p class="text-xs text-stone-400 mt-0.5">Hanya berlaku untuk produk di toko {{ $store->store_name }} — tidak tercampur dengan Voucher Marketplace.</p>
            </div>
            <button type="button" @click="openCreateVoucher()" class="px-5 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white text-xs font-bold shadow">
                <i class="fa-solid fa-plus mr-1"></i> Buat Voucher Toko
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-[#F7F1EB] text-stone-600 text-left">
                    <tr><th class="px-4 py-3">Kode Voucher</th><th class="px-4 py-3">Cakupan Berlaku</th><th class="px-4 py-3">Jenis Promo</th><th class="px-4 py-3">Potongan</th><th class="px-4 py-3">Min. Belanja</th><th class="px-4 py-3">Kuota</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-[#F4EAE1]">
                    @forelse($vouchers as $v)
                        <tr>
                            <td class="px-4 py-3.5"><div class="font-extrabold">{{ $v->code }}</div><div class="text-[11px] text-stone-400">{{ $v->name }}</div></td>
                            <td class="px-4 py-3.5"><span class="inline-block px-3 py-1 rounded-xl bg-[#F5EDD6] text-[#8A6213] text-[11px] font-semibold whitespace-nowrap">{{ $v->scope }}</span></td>
                            <td class="px-4 py-3.5">{{ $v->discount_type==='percent' ? 'Persentase (%)' : 'Potongan Harga (Rp)' }}</td>
                            <td class="px-4 py-3.5 font-extrabold">{{ $v->discount_type==='percent' ? $v->discount_value.'%' : 'Rp '.number_format($v->discount_value,0,',','.') }}</td>
                            <td class="px-4 py-3.5">Rp {{ number_format($v->min_purchase,0,',','.') }}</td>
                            <td class="px-4 py-3.5">{{ $v->claimed_count }} / {{ $v->quota }}</td>
                            <td class="px-4 py-3.5"><span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[11px]">Aktif</span></td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                                <button type="button" @click="openEditVoucher({ code:@js($v->code), name:@js($v->name), discount_type:@js($v->discount_type), discount_value:{{ $v->discount_value }}, min_purchase:{{ $v->min_purchase }}, quota:{{ $v->quota }}, end_date:'{{ $v->end_date->format('Y-m-d') }}', updateUrl:'{{ route('reseller.vouchers.update',$v->id) }}' })" class="text-stone-500 hover:text-[#640D19]"><i class="fa-solid fa-pen"></i></button>
                                <form action="{{ route('reseller.vouchers.delete',$v->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus voucher toko?')">@csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700"><i class="fa-regular fa-trash-can"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-8 text-center text-stone-400">Belum ada voucher toko.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- BACKUP & PEMULIHAN DATA TOKO --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-5">
        <div class="flex flex-wrap justify-between items-start gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-base text-[#2B0A0F]">Backup &amp; Pemulihan Data Toko</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Terverifikasi</span>
                </div>
                <p class="text-xs text-stone-500 mt-1">
                    Simpan salinan cadangan data toko Anda (produk, voucher toko, riwayat pesanan, ulasan) ke komputer, atau unggah kembali untuk memulihkannya.
                </p>
            </div>

            <div class="flex flex-wrap gap-2.5 text-xs">
                <form action="{{ route('reseller.backup.download') }}" method="POST">
                    @csrf
                    <button class="px-5 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow transition">
                        <i class="fa-solid fa-cloud-arrow-down mr-1.5"></i> Backup &amp; Download Data
                    </button>
                </form>

                <button type="button" @click="restoreModal = true; confirmRestore = ''; restoreFileName = ''"
                        class="px-5 py-2.5 rounded-full border border-[#640D19] text-[#640D19] hover:bg-[#FDF5F6] font-bold transition">
                    <i class="fa-solid fa-cloud-arrow-up mr-1.5"></i> Pulihkan Data (Upload)
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-[#F7F1EB] text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-3 font-bold">Aktivitas</th>
                        <th class="px-4 py-3 font-bold">Waktu</th>
                        <th class="px-4 py-3 font-bold">Pelaksana &amp; IP Address</th>
                        <th class="px-4 py-3 font-bold">File &amp; Jumlah Data</th>
                        <th class="px-4 py-3 font-bold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F4EAE1]">
                    @forelse($backupLogs as $log)
                        <tr class="hover:bg-[#FAF6F1]">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if($log->action_type === 'backup')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F7F1EB] text-[#640D19] font-bold text-[11px]">
                                        <i class="fa-solid fa-download"></i> Backup
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F5EDD6] text-[#8A6213] font-bold text-[11px]">
                                        <i class="fa-solid fa-rotate-left"></i> Pemulihan
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="font-bold text-[#2B0A0F]">{{ $log->created_at->format('d M Y') }}</div>
                                <div class="text-[11px] text-stone-400">{{ $log->created_at->format('H:i:s') }} WIB</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-[#2B0A0F]">{{ $log->actor_name }}</div>
                                <div class="text-[11px] text-stone-500">IP: <code class="text-[#640D19] font-semibold">{{ $log->ip_address }}</code></div>
                                <div class="text-[10px] text-stone-400 truncate max-w-[220px]" title="{{ $log->user_agent }}">{{ $log->user_agent }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-[#2B0A0F]">{{ $log->file_name }}</div>
                                <div class="text-[11px] text-stone-500">{{ number_format($log->file_size_bytes / 1024, 1) }} KB · {{ number_format($log->total_records) }} baris data</div>
                                @if($log->notes)<div class="text-[10px] text-stone-400 mt-0.5">{{ $log->notes }}</div>@endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold {{ $log->status === 'success' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                    {{ $log->status === 'success' ? ($log->action_type === 'restore' ? 'Dipulihkan' : 'Berhasil') : 'Gagal' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-stone-400">Belum ada riwayat backup atau pemulihan data toko.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ZONA BERBAHAYA: HAPUS AKUN RESELLER / TOKO PERMANEN (AKUN CUSTOMER TETAP AKTIF) --}}
    <div class="bg-[#FDF4F5] rounded-2xl border border-[#F2C5CB] p-6 flex flex-wrap items-center justify-between gap-4">
        <div class="max-w-2xl">
            <h2 class="font-extrabold text-base text-[#B91C1C]"><i class="fa-solid fa-triangle-exclamation mr-1.5"></i> Hapus Akun Reseller / Tutup Toko Permanen</h2>
            <p class="text-xs text-[#7A202D] mt-1 leading-relaxed">
                Seluruh data toko (<strong>{{ $store->store_name }}</strong>), produk, voucher toko, dan etalase akan dihapus permanen serta tidak lagi tampil di halaman Customer.
                <strong>Akun Customer Anda ({{ auth()->user()->email }}) tetap aktif dan masih dapat digunakan untuk berbelanja.</strong>
            </p>
        </div>
        <button type="button" @click="deleteModal = true; confirmDelete = ''"
                class="px-5 py-2.5 rounded-full bg-[#B91C1C] hover:bg-[#991B1B] text-white text-xs font-bold shadow transition">
            <i class="fa-regular fa-trash-can mr-1.5"></i> Hapus Akun Reseller
        </button>
    </div>

    {{-- POP-UP MODAL AJUKAN PERUBAHAN INFORMASI TOKO --}}
    <div x-show="changeModal" x-cloak x-transition.opacity.duration.250ms class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="changeModal = false" class="bg-white w-full max-w-xl rounded-[26px] shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
            <div class="bg-[#640D19] text-white px-6 py-5 flex justify-between items-center">
                <div>
                    <div class="text-[10px] font-bold tracking-widest text-[#F3D19C] uppercase">VERIFIKASI SUPER ADMIN</div>
                    <h3 class="font-extrabold text-base mt-0.5">Ajukan Perubahan Informasi Toko</h3>
                </div>
                <button type="button" @click="changeModal = false" class="text-rose-200 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form action="{{ route('reseller.store.change_request') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-3 text-xs overflow-y-auto">
                @csrf
                <div class="grid sm:grid-cols-2 gap-3">
                    <div><label class="block font-bold mb-1">Nama Usaha *</label><input type="text" name="new_business_name" value="{{ $store->business_name }}" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5"></div>
                    <div><label class="block font-bold mb-1">Nama Toko *</label><input type="text" name="new_store_name" value="{{ $store->store_name }}" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5"></div>
                    <div>
                        <label class="block font-bold mb-1">Kategori Usaha *</label>
                        <select name="new_category_name" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->name }}" @selected($store->category_name == $cat->name)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div><label class="block font-bold mb-1">Telepon Toko *</label><input type="text" name="new_phone" value="{{ $store->phone }}" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5"></div>
                    <div><label class="block font-bold mb-1">Nama Pemilik *</label><input type="text" name="new_owner_name" value="{{ auth()->user()->name }}" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5"></div>
                    <div><label class="block font-bold mb-1">Provinsi *</label><input type="text" name="new_province" value="{{ $store->province }}" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5"></div>
                    <div class="sm:col-span-2"><label class="block font-bold mb-1">Kota / Kabupaten *</label><input type="text" name="new_city" value="{{ $store->city }}" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5"></div>
                </div>
                <div><label class="block font-bold mb-1">Alamat Lengkap Usaha *</label><textarea name="new_address" rows="2" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2">{{ $store->address }}</textarea></div>
                <div><label class="block font-bold mb-1">Dokumen Pendukung Perubahan (Opsional)</label><input type="file" name="supporting_doc" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl p-2 text-[11px]"></div>
                <div><label class="block font-bold mb-1">Alasan Perubahan *</label><textarea name="reason" rows="2" required placeholder="Jelaskan alasan perubahan data usaha/toko..." class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2"></textarea></div>
                <div class="flex justify-end gap-2 pt-2 border-t border-[#F4EAE1]">
                    <button type="button" @click="changeModal = false" class="px-5 py-2.5 rounded-full border border-[#EAE0D5] font-semibold">Batal</button>
                    <button class="px-6 py-2.5 rounded-full bg-[#640D19] text-white font-bold shadow">Kirim Pengajuan ke Super Admin</button>
                </div>
            </form>
        </div>
    </div>

    {{-- POP-UP MODAL VOUCHER TOKO --}}
    <div x-show="voucherModal" x-cloak x-transition.opacity.duration.250ms class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="voucherModal = false" class="bg-white w-full max-w-xl rounded-[26px] shadow-2xl p-7 space-y-5">
            <div class="flex justify-between items-start pb-3 border-b border-[#F4EAE1]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#FDF0F2] text-[#640D19] flex items-center justify-center"><i class="fa-solid fa-ticket"></i></div>
                    <div>
                        <div class="text-[10px] font-extrabold tracking-widest text-[#9E424F] uppercase">PENGATURAN PROMO TOKO</div>
                        <h3 class="text-lg font-extrabold text-[#2B0A0F]" x-text="isEditVoucher ? 'Edit Voucher Toko' : 'Buat Voucher Toko Baru'"></h3>
                    </div>
                </div>
                <button type="button" @click="voucherModal = false" class="text-stone-400 hover:text-[#640D19]"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form :action="voucherAction" method="POST" class="space-y-4 text-xs">
                @csrf
                <template x-if="isEditVoucher"><input type="hidden" name="_method" value="PUT"></template>
                <div class="grid sm:grid-cols-2 gap-3.5">
                    <div><label class="block font-bold mb-1">Kode Voucher Toko *</label><input type="text" name="code" x-model="vForm.code" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 font-extrabold uppercase text-[#640D19]"></div>
                    <div><label class="block font-bold mb-1">Judul Promo Toko *</label><input type="text" name="name" x-model="vForm.name" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5"></div>
                    <div><label class="block font-bold mb-1">Jenis Promo</label><select name="discount_type" x-model="vForm.discount_type" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5"><option value="fixed">Potongan Harga (Rp)</option><option value="percent">Persentase (%)</option></select></div>
                    <div><label class="block font-bold mb-1">Nilai Potongan *</label><input type="number" name="discount_value" x-model="vForm.discount_value" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5"></div>
                    <div><label class="block font-bold mb-1">Minimal Belanja (Rp)</label><input type="number" name="min_purchase" x-model="vForm.min_purchase" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5"></div>
                    <div><label class="block font-bold mb-1">Kuota Klaim</label><input type="number" name="quota" x-model="vForm.quota" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5"></div>
                    <div class="sm:col-span-2"><label class="block font-bold mb-1">Berlaku Sampai</label><input type="date" name="end_date" x-model="vForm.end_date" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5"></div>
                </div>
                <div class="flex justify-end gap-2.5">
                    <button type="button" @click="voucherModal = false" class="px-5 py-2.5 rounded-full border border-[#EAE0D5] font-semibold">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-[#640D19] text-white font-bold shadow">Simpan Voucher Toko</button>
                </div>
            </form>
        </div>
    </div>

    {{-- POP-UP MODAL PULIHKAN DATA TOKO --}}
    <div x-show="restoreModal" x-cloak x-transition.opacity.duration.250ms class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="restoreModal = false" class="bg-white w-full max-w-lg rounded-[26px] shadow-2xl overflow-hidden">
            <div class="bg-[#640D19] text-white px-6 py-5 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-base">Pulihkan Data Toko dari Backup</h3>
                    <p class="text-[11px] text-rose-200/80 mt-0.5">Unggah file backup toko terakhir Anda (.json)</p>
                </div>
                <button type="button" @click="restoreModal = false" class="text-rose-200 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form action="{{ route('reseller.backup.restore') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold mb-1.5">Pilih File Backup Toko (.json) *</label>
                    <label class="flex items-center justify-between bg-[#FAF6F1] border border-dashed border-[#640D19]/40 rounded-2xl p-3.5 cursor-pointer hover:bg-[#F4EAE1]">
                        <span class="font-semibold truncate" x-text="restoreFileName || 'Pilih file pearlys_toko_xxxx.json'"></span>
                        <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#640D19]/40 text-[#640D19] font-bold">Pilih File</span>
                        <input type="file" name="backup_file" accept=".json,application/json" required class="hidden" @change="restoreFileName = $event.target.files[0]?.name || ''">
                    </label>
                </div>
                <div>
                    <label class="block font-bold mb-1.5">Ketik ulang kalimat konfirmasi secara persis:</label>
                    <div class="bg-[#F7F1EB] border border-[#EAE0D5] rounded-xl px-3.5 py-2 mb-2 font-mono font-bold text-[#640D19] select-all">Ya, saya ingin memulihkan data</div>
                    <input type="text" name="confirmation_text" x-model="confirmRestore" required placeholder="Ketik: Ya, saya ingin memulihkan data" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div class="flex justify-end gap-2.5 pt-2 border-t border-[#F4EAE1]">
                    <button type="button" @click="restoreModal = false" class="px-5 py-2.5 rounded-full border border-[#EAE0D5] font-semibold">Batal</button>
                    <button type="submit" :disabled="confirmRestore.trim() !== 'Ya, saya ingin memulihkan data'"
                            :class="confirmRestore.trim() === 'Ya, saya ingin memulihkan data' ? 'bg-[#B91C1C] hover:bg-[#991B1B]' : 'bg-stone-300 cursor-not-allowed'"
                            class="px-6 py-2.5 rounded-full text-white font-bold shadow">Pulihkan Data Toko</button>
                </div>
            </form>
        </div>
    </div>

    {{-- POP-UP MODAL KONFIRMASI HAPUS AKUN RESELLER --}}
    <div x-show="deleteModal" x-cloak x-transition.opacity.duration.250ms class="fixed inset-0 z-50 bg-black/55 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="deleteModal = false" class="bg-white w-full max-w-lg rounded-[26px] shadow-2xl overflow-hidden">
            <div class="bg-[#B91C1C] text-white px-6 py-5 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-base"><i class="fa-solid fa-triangle-exclamation mr-1.5"></i> Hapus Akun Reseller Permanen</h3>
                    <p class="text-[11px] text-red-100 mt-0.5">Toko &amp; produk akan dihapus total, akun Customer Anda tetap aktif</p>
                </div>
                <button type="button" @click="deleteModal = false" class="text-red-100 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form action="{{ route('reseller.account.delete') }}" method="POST" class="p-6 space-y-4 text-xs">
                @csrf @method('DELETE')
                <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-3.5 leading-relaxed">
                    Seluruh produk, voucher toko, etalase, dan profil <strong>{{ $store->store_name }}</strong> akan dihapus permanen dan tidak muncul lagi di halaman Customer. Pastikan Anda sudah melakukan <strong>Backup Data</strong> terlebih dahulu jika diperlukan.
                </div>
                <div>
                    <label class="block font-bold mb-1">Masukkan Password Akun Anda *</label>
                    <input type="password" name="current_password" required placeholder="Password saat ini" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block font-bold mb-1.5">Ketik ulang kalimat konfirmasi secara persis:</label>
                    <div class="bg-[#F7F1EB] border border-[#EAE0D5] rounded-xl px-3.5 py-2 mb-2 font-mono font-bold text-[#B91C1C] select-all">Ya, saya ingin menghapus toko</div>
                    <input type="text" name="confirmation_text" x-model="confirmDelete" required placeholder="Ketik: Ya, saya ingin menghapus toko" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div class="flex justify-end gap-2.5 pt-2 border-t border-[#F4EAE1]">
                    <button type="button" @click="deleteModal = false" class="px-5 py-2.5 rounded-full border border-[#EAE0D5] font-semibold">Batal</button>
                    <button type="submit" :disabled="confirmDelete.trim() !== 'Ya, saya ingin menghapus toko'"
                            :class="confirmDelete.trim() === 'Ya, saya ingin menghapus toko' ? 'bg-[#B91C1C] hover:bg-[#991B1B]' : 'bg-stone-300 cursor-not-allowed'"
                            class="px-6 py-2.5 rounded-full text-white font-bold shadow">Hapus Toko Permanen</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function resellerSettings() {
    return {
        changeModal: false,
        voucherModal: false,
        isEditVoucher: false,
        voucherAction: '{{ route('reseller.vouchers.store') }}',
        vForm: { code: '', name: '', discount_type: 'fixed', discount_value: 25000, min_purchase: 200000, quota: 100, end_date: '{{ now()->addMonths(3)->format('Y-m-d') }}' },
        restoreModal: false,
        restoreFileName: '',
        confirmRestore: '',
        deleteModal: false,
        confirmDelete: '',
        openCreateVoucher() {
            this.isEditVoucher = false;
            this.voucherAction = '{{ route('reseller.vouchers.store') }}';
            this.vForm = { code: '', name: '', discount_type: 'fixed', discount_value: 25000, min_purchase: 200000, quota: 100, end_date: '{{ now()->addMonths(3)->format('Y-m-d') }}' };
            this.voucherModal = true;
        },
        openEditVoucher(v) {
            this.isEditVoucher = true;
            this.voucherAction = v.updateUrl;
            this.vForm = { ...v };
            this.voucherModal = true;
        }
    }
}
</script>
@endsection