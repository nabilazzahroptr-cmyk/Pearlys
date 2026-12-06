@extends('layouts.reseller')
@section('page_title', 'Pengaturan Toko & Akun')
@section('page_subtitle', 'Kelola profil identitas toko, operasional ekspedisi, notifikasi, dan keamanan akun seller')

@php
    // =========================================================================
    // PERSIAPAN DATA NYATA PENGATURAN TOKO & VOUCHER (AMAN UNTUK JSON/ALPINE)
    // =========================================================================
    $registrationYear = optional($store->created_at)->format('Y') ?? date('Y');
    $registrationCode = '#RSL-' . $registrationYear . '-' . str_pad($store->id, 3, '0', STR_PAD_LEFT);

    $storeStatusText = match($store->status ?? 'approved') {
        'approved' => 'Aktif & Terverifikasi',
        'pending'  => 'Menunggu Verifikasi',
        'rejected' => 'Perlu Perbaikan',
        default    => 'Nonaktif',
    };
    $storeStatusClass = ($store->status ?? 'approved') === 'approved'
        ? 'bg-[#216E4E] text-white'
        : 'bg-[#8A6213] text-white';

    $fullAddressDisplay = collect([$store->address, $store->city, $store->province])
        ->filter(fn ($v) => !empty(trim((string) $v)))
        ->implode(', ');

    // Konfigurasi voucher nyata milik toko untuk Alpine.js (bebas Blade di dalam <script>)
    $voucherItems = collect($vouchers ?? [])->map(function ($v) {
        $endDateCarbon = $v->end_date ? \Carbon\Carbon::parse($v->end_date) : null;
        return [
            'id'             => $v->id,
            'code'           => $v->code,
            'name'           => $v->name,
            'discount_type'  => $v->discount_type,
            'discount_value' => (int) $v->discount_value,
            'min_purchase'   => (int) $v->min_purchase,
            'quota'          => (int) $v->quota,
            'end_date'       => $endDateCarbon ? $endDateCarbon->format('Y-m-d') : now()->addMonths(3)->format('Y-m-d'),
            'updateUrl'      => route('reseller.vouchers.update', $v->id),
        ];
    })->values()->all();

    $courierPresets = [
        'JNE Reguler',
        'J&T Express',
        'SiCepat REG',
        'AnterAja',
        'Pos Indonesia',
        'GoSend / GrabExpress',
    ];

    $settingsPayload = [
        'storeVoucherUrl' => route('reseller.vouchers.store'),
        'defaultEndDate'  => now()->addMonths(3)->format('Y-m-d'),
        'initialLogo'     => $store->logo ? asset('storage/' . $store->logo) : '',
        'activeCouriers'  => (string) ($store->active_couriers ?? ''),
        'courierPresets'  => $courierPresets,
        'vouchers'        => $voucherItems,
    ];
@endphp

@section('header_actions')
    {{-- BADGE STATUS VERIFIKASI TOKO --}}
    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold shadow-sm {{ $storeStatusClass }}">
        <i class="fa-solid fa-circle-check text-sm"></i>
        <span>Status Toko: {{ $storeStatusText }}</span>
    </span>
@endsection

@section('content')
<div x-data="resellerSettings()" class="space-y-6">

    {{-- =====================================================================
         BAGIAN ATAS: PROFIL TOKO (KIRI) & OPERASIONAL + KEAMANAN (KANAN)
         ===================================================================== --}}
    <div class="grid lg:grid-cols-12 gap-6 items-start">

        {{-- KIRI: KARTU PROFIL IDENTITAS & DESKRIPSI TOKO --}}
        <div class="lg:col-span-7 bg-white rounded-[24px] border border-[#F0E6DC] shadow-[0_12px_32px_rgba(74,8,17,0.06)] p-6 sm:p-7">
            <form action="{{ route('reseller.store.description') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                {{-- HEADER FOTO PROFIL TOKO & ID REGISTRASI Reseller --}}
                <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-[#EFE5DC]">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 sm:w-[70px] sm:h-[70px] rounded-2xl bg-[#FAF6F1] border border-[#EAE0D5] overflow-hidden shrink-0 flex items-center justify-center font-extrabold text-xl text-[#640D19]">
                            <template x-if="logoPreview">
                                <img :src="logoPreview" alt="{{ $store->store_name }}" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!logoPreview">
                                <span>{{ strtoupper(substr($store->store_name, 0, 1)) }}</span>
                            </template>
                        </div>
                        <div class="space-y-1">
                            <h2 class="font-extrabold text-[17px] leading-tight text-[#1E1415]">{{ $store->store_name }}</h2>
                            <div class="text-[11px] font-medium text-[#8E7C74]">ID Registrasi Reseller: {{ $registrationCode }}</div>
                            <div class="pt-1 flex flex-wrap items-center gap-2">
                                <label class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white border border-[#C9BEB7] hover:border-[#640D19] hover:text-[#640D19] text-[#3A2825] text-[11px] font-semibold cursor-pointer transition">
                                    <span>Ubah foto profil Toko</span>
                                    <input type="file" name="logo" accept="image/*" class="hidden" @change="previewLogo($event)">
                                </label>
                                <span x-show="logoFileName" x-cloak class="text-[11px] text-[#216E4E] font-semibold" x-text="'Dipilih: ' + logoFileName"></span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FORM DATA PROFIL TOKO --}}
                <div class="space-y-4 text-xs">
                    {{-- Nama Toko (Readonly -> perubahan via persetujuan Super Admin) --}}
                    <div>
                        <label class="block text-[11px] font-bold text-[#1E1415] mb-1.5">Nama Toko</label>
                        <input type="text"
                               value="{{ $store->store_name }}"
                               readonly
                               @click="changeModal = true"
                               title="Klik untuk mengajukan perubahan nama toko ke Super Admin"
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl px-4 py-3 text-[13px] text-[#2B1F1E] cursor-pointer focus:outline-none focus:border-[#640D19]">
                    </div>

                    {{-- Nama Pemilik & Nomor Telepon Toko --}}
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-bold text-[#1E1415] mb-1.5">Nama Pemilik</label>
                            <input type="text"
                                   value="{{ auth()->user()->name }}"
                                   readonly
                                   @click="changeModal = true"
                                   title="Klik untuk mengajukan perubahan nama pemilik ke Super Admin"
                                   class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl px-4 py-3 text-[13px] text-[#2B1F1E] cursor-pointer focus:outline-none focus:border-[#640D19]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#1E1415] mb-1.5">Nomor Telepon Toko</label>
                            <input type="text"
                                   value="{{ $store->phone ?: '-' }}"
                                   readonly
                                   @click="changeModal = true"
                                   title="Klik untuk mengajukan perubahan nomor telepon toko ke Super Admin"
                                   class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl px-4 py-3 text-[13px] text-[#2B1F1E] cursor-pointer focus:outline-none focus:border-[#640D19]">
                        </div>
                    </div>

                    {{-- Deskripsi Toko (Langsung dapat diedit & disimpan) --}}
                    <div>
                        <label for="storeDescriptionInput" class="block text-[11px] font-bold text-[#1E1415] mb-1.5">Deskripsi Toko</label>
                        <textarea id="storeDescriptionInput"
                                  name="description"
                                  rows="3"
                                  required
                                  placeholder="Jelaskan cerita, keahlian pengrajin, dan keunggulan produk toko Anda..."
                                  class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl px-4 py-3 text-[13px] text-[#2B1F1E] leading-relaxed focus:outline-none focus:border-[#640D19] focus:bg-white transition">{{ old('description', $store->description) }}</textarea>
                    </div>

                    {{-- Alamat Lengkap Toko --}}
                    <div>
                        <label class="block text-[11px] font-bold text-[#1E1415] mb-1.5">Alamat Lengkap Toko</label>
                        <textarea rows="2"
                                  readonly
                                  @click="changeModal = true"
                                  title="Klik untuk mengajukan perubahan alamat toko ke Super Admin"
                                  class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl px-4 py-3 text-[13px] text-[#2B1F1E] leading-relaxed cursor-pointer focus:outline-none focus:border-[#640D19]">{{ $fullAddressDisplay ?: '-' }}</textarea>
                    </div>

                    {{-- TOMBOL SIMPAN PROFIL & AJUKAN PERUBAHAN IDENTITAS --}}
                    <div class="pt-1 flex flex-wrap items-center justify-between gap-3">
                        <button type="button"
                                @click="changeModal = true"
                                class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#8E7C74] hover:text-[#640D19] transition">
                            <i class="fa-solid fa-file-signature"></i>
                            <span>Ajukan Perubahan Identitas Toko</span>
                        </button>
                        <button type="submit"
                                class="px-7 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white text-xs font-bold shadow-[0_6px_16px_rgba(100,13,25,0.22)] transition">
                            Simpan Profil Toko
                        </button>
                    </div>
                </div>
            </form>

            {{-- RIWAYAT PENGAJUAN PERUBAHAN IDENTITAS TOKO (JIKA ADA) --}}
            @if(isset($changeRequests) && $changeRequests->count())
                <div class="mt-6 pt-5 border-t border-[#EFE5DC] space-y-2.5 text-xs">
                    <div class="font-bold text-[#1E1415]">Riwayat Pengajuan Perubahan Informasi Toko</div>
                    @foreach($changeRequests as $cr)
                        <div class="bg-[#FAF6F1] border border-[#EFE5DC] rounded-2xl px-4 py-2.5 flex flex-wrap justify-between items-center gap-2">
                            <div class="text-[#3A2825]">
                                <strong class="font-bold">{{ $cr->new_store_name }}</strong>
                                <span class="text-[#8E7C74]">({{ $cr->new_business_name ?? $store->business_name }}) · {{ $cr->created_at->format('d M Y') }}</span>
                            </div>
                            <span class="px-3 py-0.5 rounded-full font-bold uppercase text-[10px] {{ $cr->status === 'approved' ? 'bg-[#E3F4EC] text-[#216E4E]' : ($cr->status === 'rejected' ? 'bg-[#FBEAEA] text-[#B91C1C]' : 'bg-[#F5EBD4] text-[#8A6213]') }}">
                                {{ $cr->status === 'approved' ? 'Disetujui' : ($cr->status === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- KANAN: KARTU OPERASIONAL & EKSPEDISI + KARTU KEAMANAN AKUN --}}
        <div class="lg:col-span-5 space-y-6">

            {{-- KARTU 1: OPERASIONAL & EKSPEDISI --}}
            <div class="bg-white rounded-[24px] border border-[#F0E6DC] shadow-[0_12px_32px_rgba(74,8,17,0.06)] p-6 space-y-4">
                <h2 class="font-extrabold text-[15px] text-[#1E1415]">Operasional &amp; Ekspedisi</h2>

                {{-- Baris 1: Status Operasional Toko --}}
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold text-[#1E1415]">Status Operasional Toko</div>
                        <div class="text-[11px] text-[#8E7C74] mt-0.5">
                            {{ $store->is_open ? 'Tutup sementara saat libur produksi' : 'Toko sedang libur sementara' }}
                        </div>
                    </div>
                    <form action="{{ route('reseller.store.operational') }}" method="POST" class="shrink-0">
                        @csrf
                        <input type="hidden" name="is_open" value="{{ $store->is_open ? 0 : 1 }}">
                        <input type="hidden" name="active_couriers" value="{{ $store->active_couriers }}">
                        <button type="submit"
                                title="Klik untuk mengganti status buka/tutup toko"
                                class="px-4 py-1.5 rounded-full text-[11px] font-bold shadow-sm transition whitespace-nowrap {{ $store->is_open ? 'bg-[#216E4E] hover:bg-[#19563D] text-white' : 'bg-[#9E1C2B] hover:bg-[#7D1522] text-white' }}">
                            {{ $store->is_open ? 'Buka Normal' : 'Tutup Sementara' }}
                        </button>
                    </form>
                </div>

                {{-- Baris 2: Kurir Pengiriman Aktif --}}
                <div class="flex items-center justify-between gap-4 pt-4 border-t border-[#F4ECE4]">
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-[#1E1415]">Kurir Pengiriman Aktif</div>
                        <div class="text-[11px] text-[#8E7C74] mt-0.5 truncate" title="{{ $store->active_couriers }}">
                            {{ $store->active_couriers ?: 'Belum ada kurir diatur' }}
                        </div>
                    </div>
                    <button type="button"
                            @click="openCourierModal()"
                            class="shrink-0 px-4 py-1.5 rounded-full bg-white border border-[#C9BEB7] hover:border-[#640D19] hover:text-[#640D19] text-[#3A2825] text-[11px] font-semibold transition whitespace-nowrap">
                        Atur Kurir
                    </button>
                </div>
            </div>

            {{-- KARTU 2: KEAMANAN AKUN --}}
            <div class="bg-white rounded-[24px] border border-[#F0E6DC] shadow-[0_12px_32px_rgba(74,8,17,0.06)] p-6 space-y-4">
                <h2 class="font-extrabold text-[15px] text-[#1E1415]">Keamanan Akun</h2>

                {{-- Form Ubah Password --}}
                <form action="{{ route('reseller.password.update') }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <input type="password"
                           name="current_password"
                           required
                           placeholder="Password Lama"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl px-4 py-3 text-xs text-[#2B1F1E] placeholder-[#A3938B] focus:outline-none focus:border-[#640D19] focus:bg-white transition">
                    <input type="password"
                           name="password"
                           required
                           placeholder="Password Baru"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl px-4 py-3 text-xs text-[#2B1F1E] placeholder-[#A3938B] focus:outline-none focus:border-[#640D19] focus:bg-white transition">
                    <input type="password"
                           name="password_confirmation"
                           required
                           placeholder="Konfirmasi Password Baru"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl px-4 py-3 text-xs text-[#2B1F1E] placeholder-[#A3938B] focus:outline-none focus:border-[#640D19] focus:bg-white transition">
                    <button type="submit"
                            class="w-full py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white text-xs font-bold shadow-[0_6px_16px_rgba(100,13,25,0.20)] transition">
                        Simpan Password Baru
                    </button>
                </form>

                {{-- Tombol Keluar dari Akun Seller --}}
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Keluar dari akun Seller?')">
                    @csrf
                    <button type="submit"
                            class="w-full py-2.5 rounded-full bg-[#F9E6E9] hover:bg-[#F3D2D8] text-[#B91C1C] text-xs font-bold transition inline-flex items-center justify-center gap-2">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Keluar dari Akun Seller</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- =====================================================================
         BAGIAN TENGAH: KELOLA VOUCHER TOKO (DATA NYATA KHUSUS TOKO INI)
         ===================================================================== --}}
    <div class="bg-white rounded-[24px] border border-[#F0E6DC] shadow-[0_12px_32px_rgba(74,8,17,0.06)] p-6 sm:p-7 space-y-5">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="font-extrabold text-[16px] text-[#1E1415]">Kelola Voucher Toko — {{ $store->store_name }}</h2>
                    <span class="px-3 py-0.5 rounded-full bg-[#F5EBD4] text-[#7D5814] text-[10px] font-bold">Khusus Toko Ini</span>
                </div>
                <p class="text-xs text-[#8E7C74] mt-1">
                    Hanya berlaku untuk produk di toko {{ $store->store_name }} — tidak tercampur dengan Voucher Marketplace
                </p>
            </div>
            <button type="button"
                    @click="openCreateVoucher()"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white text-xs font-bold shadow-[0_6px_16px_rgba(100,13,25,0.20)] transition">
                <i class="fa-solid fa-plus"></i>
                <span>Buat Voucher Toko</span>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs border-collapse">
                <thead>
                    <tr class="bg-[#F7EFE8] text-[#5B4B44] text-left">
                        <th class="px-4 py-3.5 font-bold rounded-l-xl">Kode Voucher Toko</th>
                        <th class="px-4 py-3.5 font-bold">Cakupan Berlaku</th>
                        <th class="px-4 py-3.5 font-bold">Jenis Promo</th>
                        <th class="px-4 py-3.5 font-bold">Potongan</th>
                        <th class="px-4 py-3.5 font-bold">Min. Belanja</th>
                        <th class="px-4 py-3.5 font-bold">Kuota</th>
                        <th class="px-4 py-3.5 font-bold">Status</th>
                        <th class="px-4 py-3.5 font-bold text-right rounded-r-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3EAE2]">
                    @forelse($vouchers as $v)
                        @php
                            $endCarbon = $v->end_date ? \Carbon\Carbon::parse($v->end_date) : null;
                            $isExpired = $endCarbon && $endCarbon->isPast() && !$endCarbon->isToday();
                            $isQuotaFull = $v->claimed_count >= $v->quota;
                            $isVoucherActive = !$isExpired && !$isQuotaFull;
                        @endphp
                        <tr class="hover:bg-[#FDF9F5] transition">
                            <td class="px-4 py-4 align-top">
                                <div class="font-extrabold text-[#1E1415] tracking-wide">{{ $v->code }}</div>
                                <div class="text-[11px] text-[#8E7C74] mt-0.5 max-w-[180px] leading-snug">{{ $v->name }}</div>
                            </td>
                            <td class="px-4 py-4 align-middle">
                                <span class="inline-block px-3 py-1 rounded-xl bg-[#F5EBD4] text-[#7D5814] text-[11px] font-semibold leading-snug">
                                    {{ $v->scope ?: 'Khusus Toko ' . $store->store_name }}
                                </span>
                            </td>
                            <td class="px-4 py-4 align-middle text-[#4E3E39]">
                                {{ $v->discount_type === 'percent' ? 'Persentase (%)' : 'Potongan Harga (Rp)' }}
                            </td>
                            <td class="px-4 py-4 align-middle font-extrabold text-[#1E1415] whitespace-nowrap">
                                {{ $v->discount_type === 'percent' ? $v->discount_value . '%' : 'Rp ' . number_format($v->discount_value, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 align-middle text-[#4E3E39] whitespace-nowrap">
                                Rp {{ number_format($v->min_purchase, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 align-middle text-[#4E3E39] whitespace-nowrap">
                                {{ $v->claimed_count }} / {{ $v->quota }}
                            </td>
                            <td class="px-4 py-4 align-middle">
                                @if($isVoucherActive)
                                    <span class="inline-block px-3 py-1 rounded-full bg-[#E3F4EC] text-[#216E4E] font-bold text-[11px]">Aktif</span>
                                @elseif($isQuotaFull)
                                    <span class="inline-block px-3 py-1 rounded-full bg-[#FBEAEA] text-[#B91C1C] font-bold text-[11px]">Habis</span>
                                @else
                                    <span class="inline-block px-3 py-1 rounded-full bg-stone-100 text-stone-500 font-bold text-[11px]">Berakhir</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 align-middle text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-3">
                                    <button type="button"
                                            @click="openEditVoucherByIndex({{ $loop->index }})"
                                            title="Edit voucher toko"
                                            class="text-[#6E5C55] hover:text-[#640D19] transition">
                                        <i class="fa-solid fa-pen text-[13px]"></i>
                                    </button>
                                    <form action="{{ route('reseller.vouchers.delete', $v->id) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Hapus voucher toko {{ $v->code }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                title="Hapus voucher toko"
                                                class="text-[#C62828] hover:text-[#8E1515] transition">
                                            <i class="fa-regular fa-trash-can text-[13px]"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-[#8E7C74]">
                                <div class="w-11 h-11 rounded-full bg-[#FAF6F1] border border-[#EAE0D5] mx-auto flex items-center justify-center text-[#640D19] mb-2">
                                    <i class="fa-solid fa-ticket"></i>
                                </div>
                                <div class="font-bold text-[#1E1415]">Belum ada voucher toko</div>
                                <div class="text-[11px] mt-0.5">Klik <strong>+ Buat Voucher Toko</strong> untuk menambahkan promo khusus produk Anda.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- =====================================================================
         BAGIAN BAWAH: BACKUP & PEMULIHAN DATA TOKO
         ===================================================================== --}}
    <div class="bg-white rounded-[24px] border border-[#F0E6DC] shadow-[0_12px_32px_rgba(74,8,17,0.06)] p-6 sm:p-7 space-y-5">
        <div class="flex flex-wrap justify-between items-start gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-[16px] text-[#1E1415]">Backup &amp; Pemulihan Data Toko</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#E3F4EC] text-[#216E4E] text-[10px] font-bold">Terverifikasi</span>
                </div>
                <p class="text-xs text-[#8E7C74] mt-1">
                    Simpan salinan cadangan data toko Anda (produk, voucher toko, riwayat pesanan, ulasan) ke komputer, atau unggah kembali untuk memulihkannya.
                </p>
            </div>

            <div class="flex flex-wrap gap-2.5 text-xs">
                <form action="{{ route('reseller.backup.download') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="px-5 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow-sm transition">
                        <i class="fa-solid fa-cloud-arrow-down mr-1.5"></i> Backup &amp; Download Data
                    </button>
                </form>

                <button type="button"
                        @click="restoreModal = true; confirmRestore = ''; restoreFileName = ''"
                        class="px-5 py-2.5 rounded-full border border-[#640D19] text-[#640D19] hover:bg-[#FDF5F6] font-bold transition">
                    <i class="fa-solid fa-cloud-arrow-up mr-1.5"></i> Pulihkan Data (Upload)
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs border-collapse">
                <thead>
                    <tr class="bg-[#F7EFE8] text-[#5B4B44] text-left">
                        <th class="px-4 py-3 font-bold rounded-l-xl">Aktivitas</th>
                        <th class="px-4 py-3 font-bold">Waktu</th>
                        <th class="px-4 py-3 font-bold">Pelaksana &amp; IP Address</th>
                        <th class="px-4 py-3 font-bold">File &amp; Jumlah Data</th>
                        <th class="px-4 py-3 font-bold rounded-r-xl">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3EAE2]">
                    @forelse($backupLogs as $log)
                        <tr class="hover:bg-[#FDF9F5] transition">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if($log->action_type === 'backup')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F7F1EB] text-[#640D19] font-bold text-[11px]">
                                        <i class="fa-solid fa-download"></i> Backup
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F5EBD4] text-[#7D5814] font-bold text-[11px]">
                                        <i class="fa-solid fa-rotate-left"></i> Pemulihan
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="font-bold text-[#1E1415]">{{ $log->created_at->format('d M Y') }}</div>
                                <div class="text-[11px] text-[#8E7C74]">{{ $log->created_at->format('H:i:s') }} WIB</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-[#1E1415]">{{ $log->actor_name }}</div>
                                <div class="text-[11px] text-[#6E5C55]">IP: <code class="text-[#640D19] font-semibold">{{ $log->ip_address }}</code></div>
                                <div class="text-[10px] text-[#8E7C74] truncate max-w-[220px]" title="{{ $log->user_agent }}">{{ $log->user_agent }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-[#1E1415]">{{ $log->file_name }}</div>
                                <div class="text-[11px] text-[#6E5C55]">{{ number_format($log->file_size_bytes / 1024, 1) }} KB · {{ number_format($log->total_records) }} baris data</div>
                                @if($log->notes)<div class="text-[10px] text-[#8E7C74] mt-0.5">{{ $log->notes }}</div>@endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold {{ $log->status === 'success' ? 'bg-[#E3F4EC] text-[#216E4E]' : 'bg-[#FBEAEA] text-[#B91C1C]' }}">
                                    {{ $log->status === 'success' ? ($log->action_type === 'restore' ? 'Dipulihkan' : 'Berhasil') : 'Gagal' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[#8E7C74]">Belum ada riwayat backup atau pemulihan data toko.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- =====================================================================
         ZONA BERBAHAYA: HAPUS AKUN RESELLER / TUTUP TOKO PERMANEN
         ===================================================================== --}}
    <div class="bg-[#FDF4F5] rounded-[24px] border border-[#F2C5CB] p-6 flex flex-wrap items-center justify-between gap-4">
        <div class="max-w-2xl">
            <h2 class="font-extrabold text-[15px] text-[#B91C1C]">
                <i class="fa-solid fa-triangle-exclamation mr-1.5"></i> Hapus Akun Reseller / Tutup Toko Permanen
            </h2>
            <p class="text-xs text-[#7A202D] mt-1 leading-relaxed">
                Seluruh data toko (<strong>{{ $store->store_name }}</strong>), produk, voucher toko, dan etalase akan dihapus permanen serta tidak lagi tampil di halaman Customer.
                <strong>Akun Customer Anda ({{ auth()->user()->email }}) tetap aktif dan masih dapat digunakan untuk berbelanja.</strong>
            </p>
        </div>
        <button type="button"
                @click="deleteModal = true; confirmDelete = ''"
                class="px-5 py-2.5 rounded-full bg-[#B91C1C] hover:bg-[#991B1B] text-white text-xs font-bold shadow-sm transition">
            <i class="fa-regular fa-trash-can mr-1.5"></i> Hapus Akun Reseller
        </button>
    </div>

    {{-- =====================================================================
         MODAL 1: ATUR KURIR PENGIRIMAN AKTIF
         ===================================================================== --}}
    <div x-show="courierModal" x-cloak x-transition.opacity.duration.250ms class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="courierModal = false" class="bg-white w-full max-w-md rounded-[26px] shadow-2xl overflow-hidden">
            <div class="px-6 py-5 border-b border-[#EFE5DC] flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-base text-[#1E1415]">Atur Kurir Pengiriman Aktif</h3>
                    <p class="text-[11px] text-[#8E7C74] mt-0.5">Pilih ekspedisi yang didukung oleh toko Anda</p>
                </div>
                <button type="button" @click="courierModal = false" class="text-[#8E7C74] hover:text-[#640D19]">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>
            <form action="{{ route('reseller.store.operational') }}" method="POST" class="p-6 space-y-4 text-xs">
                @csrf
                <input type="hidden" name="is_open" value="{{ $store->is_open ? 1 : 0 }}">

                {{-- Pilihan Cepat Ekspedisi --}}
                <div class="grid grid-cols-2 gap-2.5">
                    <template x-for="preset in courierPresets" :key="preset">
                        <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border cursor-pointer transition"
                               :class="selectedCouriers.includes(preset) ? 'bg-[#FDF5F6] border-[#640D19] text-[#640D19] font-bold' : 'bg-[#FAF6F1] border-[#EAE0D5] text-[#4E3E39]'">
                            <input type="checkbox"
                                   :checked="selectedCouriers.includes(preset)"
                                   @change="toggleCourier(preset)"
                                   class="accent-[#640D19] rounded">
                            <span x-text="preset"></span>
                        </label>
                    </template>
                </div>

                {{-- Input Manual Daftar Kurir --}}
                <div>
                    <label class="block font-bold text-[#1E1415] mb-1.5">Daftar Kurir Aktif (Dipisahkan Koma)</label>
                    <input type="text"
                           name="active_couriers"
                           x-model="courierText"
                           required
                           placeholder="JNE Reguler, J&T Express, SiCepat REG"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl px-4 py-2.5 text-xs focus:outline-none focus:border-[#640D19] focus:bg-white">
                </div>

                <div class="flex justify-end gap-2.5 pt-2 border-t border-[#EFE5DC]">
                    <button type="button" @click="courierModal = false" class="px-5 py-2 rounded-full border border-[#EAE0D5] font-semibold text-[#4E3E39]">Batal</button>
                    <button type="submit" class="px-6 py-2 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow-sm">Simpan Kurir</button>
                </div>
            </form>
        </div>
    </div>

    {{-- =====================================================================
         MODAL 2: AJUKAN PERUBAHAN INFORMASI IDENTITAS TOKO
         ===================================================================== --}}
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
                    <div>
                        <label class="block font-bold mb-1">Nama Usaha *</label>
                        <input type="text" name="new_business_name" value="{{ $store->business_name }}" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Nama Toko *</label>
                        <input type="text" name="new_store_name" value="{{ $store->store_name }}" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Kategori Usaha *</label>
                        <select name="new_category_name" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->name }}" @selected($store->category_name == $cat->name)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Telepon Toko *</label>
                        <input type="text" name="new_phone" value="{{ $store->phone }}" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Nama Pemilik *</label>
                        <input type="text" name="new_owner_name" value="{{ auth()->user()->name }}" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Provinsi *</label>
                        <input type="text" name="new_province" value="{{ $store->province }}" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-bold mb-1">Kota / Kabupaten *</label>
                        <input type="text" name="new_city" value="{{ $store->city }}" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5">
                    </div>
                </div>
                <div>
                    <label class="block font-bold mb-1">Alamat Lengkap Usaha *</label>
                    <textarea name="new_address" rows="2" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2">{{ $store->address }}</textarea>
                </div>
                <div>
                    <label class="block font-bold mb-1">Dokumen Pendukung Perubahan (Opsional)</label>
                    <input type="file" name="supporting_doc" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl p-2 text-[11px]">
                </div>
                <div>
                    <label class="block font-bold mb-1">Alasan Perubahan *</label>
                    <textarea name="reason" rows="2" required placeholder="Jelaskan alasan perubahan data usaha/toko..." class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-[#F4EAE1]">
                    <button type="button" @click="changeModal = false" class="px-5 py-2.5 rounded-full border border-[#EAE0D5] font-semibold">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow">Kirim Pengajuan ke Super Admin</button>
                </div>
            </form>
        </div>
    </div>

    {{-- =====================================================================
         MODAL 3: BUAT / EDIT VOUCHER TOKO
         ===================================================================== --}}
    <div x-show="voucherModal" x-cloak x-transition.opacity.duration.250ms class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="voucherModal = false" class="bg-white w-full max-w-xl rounded-[26px] shadow-2xl p-7 space-y-5">
            <div class="flex justify-between items-start pb-3 border-b border-[#F4EAE1]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#FDF0F2] text-[#640D19] flex items-center justify-center"><i class="fa-solid fa-ticket"></i></div>
                    <div>
                        <div class="text-[10px] font-extrabold tracking-widest text-[#9E424F] uppercase">PENGATURAN PROMO TOKO</div>
                        <h3 class="text-lg font-extrabold text-[#1E1415]" x-text="isEditVoucher ? 'Edit Voucher Toko' : 'Buat Voucher Toko Baru'"></h3>
                    </div>
                </div>
                <button type="button" @click="voucherModal = false" class="text-stone-400 hover:text-[#640D19]"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form :action="voucherAction" method="POST" class="space-y-4 text-xs">
                @csrf
                <template x-if="isEditVoucher"><input type="hidden" name="_method" value="PUT"></template>
                <div class="grid sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block font-bold mb-1">Kode Voucher Toko *</label>
                        <input type="text" name="code" x-model="vForm.code" required placeholder="Contoh: NUSA25" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 font-extrabold uppercase text-[#640D19]">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Judul Promo Toko *</label>
                        <input type="text" name="name" x-model="vForm.name" required placeholder="Diskon Koleksi Toko" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Jenis Promo</label>
                        <select name="discount_type" x-model="vForm.discount_type" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5">
                            <option value="fixed">Potongan Harga (Rp)</option>
                            <option value="percent">Persentase (%)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Nilai Potongan *</label>
                        <input type="number" name="discount_value" x-model="vForm.discount_value" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Minimal Belanja (Rp)</label>
                        <input type="number" name="min_purchase" x-model="vForm.min_purchase" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Kuota Klaim</label>
                        <input type="number" name="quota" x-model="vForm.quota" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-bold mb-1">Berlaku Sampai</label>
                        <input type="date" name="end_date" x-model="vForm.end_date" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5">
                    </div>
                </div>
                <div class="flex justify-end gap-2.5 pt-2 border-t border-[#F4EAE1]">
                    <button type="button" @click="voucherModal = false" class="px-5 py-2.5 rounded-full border border-[#EAE0D5] font-semibold">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow">Simpan Voucher Toko</button>
                </div>
            </form>
        </div>
    </div>

    {{-- =====================================================================
         MODAL 4: PULIHKAN DATA TOKO DARI BACKUP
         ===================================================================== --}}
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

    {{-- =====================================================================
         MODAL 5: KONFIRMASI HAPUS AKUN RESELLER PERMANEN
         ===================================================================== --}}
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

{{-- PAYLOAD JSON AMAN UNTUK ALPINE.JS (ANTI ERROR AUTO-FORMATTER VS CODE) --}}
<script id="reseller-settings-config" type="application/json">@json($settingsPayload)</script>

<script>
// Pengelola state halaman Pengaturan Toko & Akun Seller
function resellerSettings() {
    const configEl = document.getElementById('reseller-settings-config');
    const config = configEl ? JSON.parse(configEl.textContent) : {};

    return {
        logoPreview: config.initialLogo || '',
        logoFileName: '',
        changeModal: false,
        courierModal: false,
        courierPresets: config.courierPresets || [],
        courierText: config.activeCouriers || '',
        selectedCouriers: [],
        voucherModal: false,
        isEditVoucher: false,
        voucherAction: config.storeVoucherUrl || '',
        vouchers: config.vouchers || [],
        vForm: {
            code: '',
            name: '',
            discount_type: 'fixed',
            discount_value: 25000,
            min_purchase: 200000,
            quota: 100,
            end_date: config.defaultEndDate || ''
        },
        restoreModal: false,
        restoreFileName: '',
        confirmRestore: '',
        deleteModal: false,
        confirmDelete: '',

        // Pratinjau langsung foto profil toko sebelum disimpan
        previewLogo(event) {
            const file = event.target.files && event.target.files[0];
            if (!file) return;
            this.logoFileName = file.name;
            const reader = new FileReader();
            reader.onload = (e) => {
                this.logoPreview = e.target.result;
            };
            reader.readAsDataURL(file);
        },

        // Buka modal pengaturan kurir & sinkronkan centang preset
        openCourierModal() {
            const parts = (this.courierText || '')
                .split(',')
                .map((item) => item.trim())
                .filter(Boolean);
            this.selectedCouriers = parts;
            this.courierModal = true;
        },

        // Tambah atau hapus kurir dari pilihan preset
        toggleCourier(name) {
            if (this.selectedCouriers.includes(name)) {
                this.selectedCouriers = this.selectedCouriers.filter((item) => item !== name);
            } else {
                this.selectedCouriers.push(name);
            }
            this.courierText = this.selectedCouriers.join(', ');
        },

        // Buka modal buat voucher toko baru
        openCreateVoucher() {
            this.isEditVoucher = false;
            this.voucherAction = config.storeVoucherUrl || '';
            this.vForm = {
                code: '',
                name: '',
                discount_type: 'fixed',
                discount_value: 25000,
                min_purchase: 200000,
                quota: 100,
                end_date: config.defaultEndDate || ''
            };
            this.voucherModal = true;
        },

        // Buka modal edit voucher toko berdasarkan indeks data nyata
        openEditVoucherByIndex(index) {
            const item = this.vouchers[index];
            if (!item) return;
            this.isEditVoucher = true;
            this.voucherAction = item.updateUrl;
            this.vForm = {
                code: item.code,
                name: item.name,
                discount_type: item.discount_type,
                discount_value: item.discount_value,
                min_purchase: item.min_purchase,
                quota: item.quota,
                end_date: item.end_date
            };
            this.voucherModal = true;
        }
    };
}
</script>
@endsection
