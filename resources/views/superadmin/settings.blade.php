@extends('layouts.superadmin')
@section('page_title', 'Pengaturan Akun, Voucher & Sistem')
@section('page_subtitle', 'Profil Super Admin, keamanan password, kelola voucher platform, backup/pemulihan data, dan audit log')

@section('header_actions')
    <form action="{{ route('superadmin.logout') }}" method="POST" onsubmit="return confirm('Keluar dari Konsol Super Admin?')">
        @csrf
        <button class="px-4 py-2 rounded-full bg-white border border-[#E5D7CA] hover:bg-red-50 hover:text-red-700 text-[#640D19] text-xs font-bold shadow-sm transition">
            <i class="fa-solid fa-right-from-bracket mr-1.5"></i> Logout
        </button>
    </form>
@endsection

@section('content')
<div x-data="settingsPage()" class="space-y-6">

    {{-- 1. PROFIL & PENGATURAN AKUN --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm card-hover">
        <h2 class="font-extrabold text-sm text-[#2B0A0F] mb-4">Profil & Pengaturan Akun</h2>
        <form action="{{ route('superadmin.profile.update') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-stone-600 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" required
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
                </div>
                <div>
                    <label class="block font-bold text-stone-600 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ auth()->user()->email }}" required
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
                </div>
            </div>
            <button class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow transition">
                Simpan Profil
            </button>
        </form>
    </div>

    {{-- 2. UBAH PASSWORD --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm card-hover">
        <h2 class="font-extrabold text-sm text-[#2B0A0F] mb-4">Ubah Password</h2>
        <form action="{{ route('superadmin.password.update') }}" method="POST" class="space-y-3.5 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-stone-600 mb-1.5">Password Saat Ini</label>
                <input type="password" name="current_password" required placeholder="••••••••"
                       class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-stone-600 mb-1.5">Password Baru</label>
                    <input type="password" name="password" required placeholder="Minimal 8 karakter"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
                </div>
                <div>
                    <label class="block font-bold text-stone-600 mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required placeholder="Ulangi password baru"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
                </div>
            </div>
            <button class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow transition">
                Perbarui Password
            </button>
        </form>
    </div>

    {{-- 3. KELOLA VOUCHER MARKETPLACE (SUPER ADMIN) --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center gap-2">
            <h2 class="font-extrabold text-base text-[#2B0A0F]">Kelola Voucher Marketplace (Super Admin)</h2>
            <span class="px-3 py-0.5 rounded-full bg-[#F9DDE1] text-[#9B1C31] text-[11px] font-bold">Skala Marketplace</span>
        </div>
        <p class="text-xs text-stone-500 -mt-2">Berlaku untuk seluruh marketplace atau kategori tertentu sesuai ketentuan — terpisah dari voucher toko seller.</p>

        <div>
            <button type="button" @click="openCreateVoucher()"
                    class="px-5 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white text-xs font-bold shadow transition transform hover:-translate-y-0.5">
                <i class="fa-solid fa-plus mr-1.5"></i> Buat Voucher Marketplace
            </button>
        </div>

        {{-- TABEL VOUCHER --}}
        <div class="overflow-x-auto pt-2">
            <table class="w-full text-xs">
                <thead class="bg-[#F7F1EB] text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-3.5 font-bold">Kode Voucher</th>
                        <th class="px-4 py-3.5 font-bold">Cakupan Berlaku</th>
                        <th class="px-4 py-3.5 font-bold">Jenis Diskon</th>
                        <th class="px-4 py-3.5 font-bold">Potongan</th>
                        <th class="px-4 py-3.5 font-bold">Min. Belanja</th>
                        <th class="px-4 py-3.5 font-bold">Kuota</th>
                        <th class="px-4 py-3.5 font-bold">Status</th>
                        <th class="px-4 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F4EAE1]">
                    @forelse($vouchers as $v)
                        @php $isExpired = $v->end_date->isPast(); @endphp
                        <tr class="hover:bg-[#FAF6F1] transition">
                            <td class="px-4 py-3.5">
                                <div class="font-extrabold text-[#2B0A0F]">{{ $v->code }}</div>
                                <div class="text-[11px] text-stone-400">{{ $v->name }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-block px-3 py-1 rounded-xl bg-[#FDF2F4] border border-[#F5DCE0] text-[#640D19] text-[11px] font-semibold whitespace-nowrap">
                                    {{ $v->scope }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">{{ $v->discount_type === 'percent' ? 'Persentase (%)' : 'Nominal (Rp)' }}</td>
                            <td class="px-4 py-3.5 font-extrabold text-[#2B0A0F] whitespace-nowrap">
                                {{ $v->discount_type === 'percent' ? $v->discount_value . '%' : 'Rp ' . number_format($v->discount_value, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">Rp {{ number_format($v->min_purchase, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 font-semibold whitespace-nowrap">{{ $v->claimed_count }} / {{ $v->quota }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold {{ (!$isExpired && $v->is_active) ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600' }}">
                                    {{ (!$isExpired && $v->is_active) ? 'Aktif' : 'Berakhir' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                                <button type="button"
                                        @click="openEditVoucher({
                                            code: @js($v->code),
                                            name: @js($v->name),
                                            discount_type: @js($v->discount_type),
                                            discount_value: {{ $v->discount_value }},
                                            min_purchase: {{ $v->min_purchase }},
                                            quota: {{ $v->quota }},
                                            scope: @js($v->scope),
                                            end_date: '{{ $v->end_date->format('Y-m-d') }}',
                                            updateUrl: '{{ route('superadmin.vouchers.update', $v->id) }}'
                                        })"
                                        class="text-stone-500 hover:text-[#640D19]" title="Edit Voucher">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form action="{{ route('superadmin.vouchers.delete', $v->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus voucher {{ $v->code }}?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700" title="Hapus Voucher"><i class="fa-regular fa-trash-can"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-8 text-center text-stone-400">Belum ada voucher marketplace.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 4. BACKUP & PEMULIHAN DATA (TANPA KOLOM CHECKSUM) --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm space-y-5">
        <div class="flex flex-wrap justify-between items-start gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-base text-[#2B0A0F]">Backup & Pemulihan Data (Integritas Sistem)</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Terverifikasi</span>
                </div>
                <p class="text-xs text-stone-500 mt-1">
                    Unduh salinan cadangan penuh database ke komputer Anda. Jika terjadi gangguan/kehilangan data, unggah kembali file backup terakhir untuk memulihkan seluruh sistem.
                </p>
            </div>

            <div class="flex flex-wrap gap-2.5 text-xs">
                <form action="{{ route('superadmin.backup.download') }}" method="POST">
                    @csrf
                    <button class="px-5 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow transition transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-cloud-arrow-down mr-1.5"></i> Backup & Download Data
                    </button>
                </form>

                <button type="button" @click="restoreModal = true; confirmText = ''; restoreFileName = ''"
                        class="px-5 py-2.5 rounded-full border border-[#640D19] text-[#640D19] hover:bg-[#FDF5F6] font-bold transition">
                    <i class="fa-solid fa-cloud-arrow-up mr-1.5"></i> Pulihkan Data (Upload)
                </button>
            </div>
        </div>

        {{-- TABEL RIWAYAT BACKUP & PEMULIHAN --}}
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-[#F7F1EB] text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-3 font-bold">Aktivitas</th>
                        <th class="px-4 py-3 font-bold">Waktu</th>
                        <th class="px-4 py-3 font-bold">Pelaksana & IP Address</th>
                        <th class="px-4 py-3 font-bold">File & Jumlah Data</th>
                        <th class="px-4 py-3 font-bold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F4EAE1]">
                    @forelse($backupLogs as $log)
                        <tr class="hover:bg-[#FAF6F1] transition">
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
                                <div class="text-[10px] text-stone-400 truncate max-w-[240px]" title="{{ $log->user_agent }}">{{ $log->user_agent }}</div>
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
                        <tr><td colspan="5" class="py-8 text-center text-stone-400">Belum ada riwayat backup atau pemulihan data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- POP-UP MODAL BUAT / EDIT VOUCHER --}}
    <div x-show="voucherModal" x-cloak x-transition.opacity.duration.250ms
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="voucherModal = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="bg-white w-full max-w-xl rounded-[26px] shadow-2xl p-7 space-y-5">

            <div class="flex items-start justify-between pb-3 border-b border-[#F4EAE1]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#FDF0F2] text-[#640D19] flex items-center justify-center"><i class="fa-solid fa-ticket"></i></div>
                    <div>
                        <div class="text-[10px] font-extrabold tracking-widest text-[#9E424F] uppercase">VOUCHER MARKETPLACE (SUPER ADMIN)</div>
                        <h3 class="text-lg font-extrabold text-[#2B0A0F]" x-text="isEditVoucher ? 'Edit Voucher Marketplace' : 'Buat Voucher Marketplace Baru'"></h3>
                    </div>
                </div>
                <button type="button" @click="voucherModal = false" class="text-stone-400 hover:text-[#640D19] text-lg"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form :action="voucherAction" method="POST" class="space-y-4 text-xs">
                @csrf
                <template x-if="isEditVoucher"><input type="hidden" name="_method" value="PUT"></template>

                <div class="grid sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Kode Voucher *</label>
                        <input type="text" name="code" x-model="vForm.code" required placeholder="PEARLYSLOVE"
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 font-extrabold uppercase text-[#640D19] focus:outline-none focus:border-[#640D19]">
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Keterangan Promo *</label>
                        <input type="text" name="name" x-model="vForm.name" required placeholder="Promo Spesial Koleksi Mutiara"
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 focus:outline-none focus:border-[#640D19]">
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Jenis Diskon</label>
                        <select name="discount_type" x-model="vForm.discount_type" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5">
                            <option value="fixed">Nominal (Rp)</option>
                            <option value="percent">Persentase (%)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Nilai Potongan *</label>
                        <input type="number" name="discount_value" x-model="vForm.discount_value" required placeholder="30000"
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 focus:outline-none focus:border-[#640D19]">
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Minimal Belanja (Rp)</label>
                        <input type="number" name="min_purchase" x-model="vForm.min_purchase" required placeholder="200000"
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 focus:outline-none focus:border-[#640D19]">
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Kuota Klaim</label>
                        <input type="number" name="quota" x-model="vForm.quota" required placeholder="500"
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 focus:outline-none focus:border-[#640D19]">
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Cakupan Berlaku</label>
                        <select name="scope" x-model="vForm.scope" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5">
                            <option value="Seluruh Marketplace">Seluruh Marketplace</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Berlaku Sampai</label>
                        <input type="date" name="end_date" x-model="vForm.end_date" required
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 focus:outline-none focus:border-[#640D19]">
                    </div>
                </div>

                <div class="bg-[#FDF4F5] border border-[#F2D5D9] rounded-xl p-3 text-[11px] text-[#7A202D] flex gap-2 items-start">
                    <i class="fa-solid fa-circle-info mt-0.5"></i>
                    <span>Voucher Super Admin berlaku di skala marketplace sesuai ketentuan di atas dan terpisah dari voucher toko milik Seller.</span>
                </div>

                <div class="flex justify-end gap-2.5 pt-2">
                    <button type="button" @click="voucherModal = false" class="px-5 py-2.5 rounded-full border border-[#EAE0D5] text-stone-600 font-semibold">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow transition">Simpan Voucher</button>
                </div>
            </form>
        </div>
    </div>

    {{-- POP-UP MODAL PEMULIHAN DATA --}}
    <div x-show="restoreModal" x-cloak x-transition.opacity.duration.250ms
         class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="restoreModal = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="bg-white w-full max-w-lg rounded-[26px] shadow-2xl overflow-hidden">

            <div class="bg-[#640D19] text-white px-6 py-5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-database text-[#F3D19C] text-lg"></i>
                    <div>
                        <h3 class="font-bold text-base leading-none">Pulihkan Data dari File Backup</h3>
                        <p class="text-[11px] text-rose-200/80 mt-1">Konfirmasi keamanan & verifikasi integritas otomatis</p>
                    </div>
                </div>
                <button type="button" @click="restoreModal = false" class="text-rose-200 hover:text-white text-lg"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form action="{{ route('superadmin.backup.restore') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
                @csrf
                <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-3.5 leading-relaxed">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                    <strong>Perhatian:</strong> Proses ini akan memulihkan seluruh data sistem sesuai isi file backup yang Anda unggah. Waktu & IP Address pemulihan otomatis tercatat.
                </div>

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Unggah File Backup (.json) *</label>
                    <label class="flex items-center justify-between bg-[#FAF6F1] border border-dashed border-[#640D19]/40 rounded-2xl p-3.5 cursor-pointer hover:bg-[#F4EAE1] transition">
                        <span class="font-semibold text-[#2B0A0F] truncate" x-text="restoreFileName || 'Pilih file pearlys_backup_xxxx.json'"></span>
                        <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#640D19]/40 text-[#640D19] font-bold shrink-0">Pilih File</span>
                        <input type="file" name="backup_file" accept=".json,application/json" required class="hidden"
                               @change="restoreFileName = $event.target.files[0]?.name || ''">
                    </label>
                </div>

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Ketik ulang kalimat konfirmasi secara persis:</label>
                    <div class="bg-[#F7F1EB] border border-[#EAE0D5] rounded-xl px-3.5 py-2 mb-2 font-mono font-bold text-[#640D19] select-all">
                        Ya, saya ingin memulihkan data
                    </div>
                    <input type="text" name="confirmation_text" x-model="confirmText" required
                           placeholder="Ketik: Ya, saya ingin memulihkan data"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
                    <div class="mt-1 text-[11px]"
                         :class="confirmText.trim() === 'Ya, saya ingin memulihkan data' ? 'text-emerald-700 font-bold' : 'text-stone-400'"
                         x-text="confirmText.trim() === 'Ya, saya ingin memulihkan data' ? '✓ Kalimat konfirmasi cocok. Siap memulihkan data.' : 'Tombol pemulihan aktif setelah kalimat ditulis dengan tepat.'"></div>
                </div>

                <div class="flex justify-end gap-2.5 pt-2 border-t border-[#F4EAE1]">
                    <button type="button" @click="restoreModal = false" class="px-5 py-2.5 rounded-full border border-[#EAE0D5] text-stone-600 font-semibold">Batal</button>
                    <button type="submit"
                            :disabled="confirmText.trim() !== 'Ya, saya ingin memulihkan data'"
                            :class="confirmText.trim() === 'Ya, saya ingin memulihkan data' ? 'bg-[#B91C1C] hover:bg-[#991B1B] cursor-pointer' : 'bg-stone-300 cursor-not-allowed'"
                            class="px-6 py-2.5 rounded-full text-white font-bold shadow transition">
                        <i class="fa-solid fa-rotate-left mr-1"></i> Pulihkan Seluruh Data
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function settingsPage() {
    return {
        voucherModal: false,
        isEditVoucher: false,
        voucherAction: '{{ route('superadmin.vouchers.store') }}',
        vForm: { code: '', name: '', discount_type: 'fixed', discount_value: 30000, min_purchase: 200000, quota: 100, scope: 'Seluruh Marketplace', end_date: '{{ now()->addMonths(3)->format('Y-m-d') }}' },
        restoreModal: false,
        restoreFileName: '',
        confirmText: '',
        openCreateVoucher() {
            this.isEditVoucher = false;
            this.voucherAction = '{{ route('superadmin.vouchers.store') }}';
            this.vForm = { code: '', name: '', discount_type: 'fixed', discount_value: 30000, min_purchase: 200000, quota: 100, scope: 'Seluruh Marketplace', end_date: '{{ now()->addMonths(3)->format('Y-m-d') }}' };
            this.voucherModal = true;
        },
        openEditVoucher(v) {
            this.isEditVoucher = true;
            this.voucherAction = v.updateUrl;
            this.vForm = { code: v.code, name: v.name, discount_type: v.discount_type, discount_value: v.discount_value, min_purchase: v.min_purchase, quota: v.quota, scope: v.scope, end_date: v.end_date };
            this.voucherModal = true;
        }
    }
}
</script>
@endsection