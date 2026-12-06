@extends('layouts.superadmin')
@section('page_title', 'Kelola Kategori')
@section('page_subtitle', 'Kelola Kategori Toko (saat seller mendaftar toko) dan Kategori Umum Produk (Gelang, Kalung, Cincin, dll.)')

@section('header_actions')
    <button type="button" @click="$dispatch('open-store-cat-modal')"
            class="px-4 py-2.5 rounded-full bg-white border border-[#640D19] hover:bg-[#FAF6F1] text-[#640D19] text-xs font-bold shadow-sm transition cursor-pointer">
        <i class="fa-solid fa-store mr-1.5"></i> + Kategori Toko
    </button>
    <button type="button" @click="$dispatch('open-general-cat-modal')"
            class="px-5 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white text-xs font-bold shadow transition cursor-pointer">
        <i class="fa-solid fa-plus mr-1.5"></i> Kategori Umum
    </button>
@endsection

@section('content')
<div x-data="categoryManager()"
     @open-store-cat-modal.window="openCreateStore()"
     @open-general-cat-modal.window="openCreateGeneral()"
     class="space-y-6">

    {{-- TAB SWITCHER: KATEGORI TOKO vs KATEGORI UMUM --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-2 shadow-sm inline-flex flex-wrap gap-1.5 text-xs font-bold">
        <button type="button" @click="activeTab = 'store'"
                :class="activeTab === 'store' ? 'bg-[#640D19] text-white shadow-sm' : 'text-[#5C4A3E] hover:bg-[#FAF6F1]'"
                class="px-5 py-2.5 rounded-xl transition flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-store"></i>
            <span>Kategori Toko ({{ $storeCategories->count() }})</span>
        </button>
        <button type="button" @click="activeTab = 'general'"
                :class="activeTab === 'general' ? 'bg-[#640D19] text-white shadow-sm' : 'text-[#5C4A3E] hover:bg-[#FAF6F1]'"
                class="px-5 py-2.5 rounded-xl transition flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-gem"></i>
            <span>Kategori Umum Produk ({{ $generalCategories->count() }})</span>
        </button>
    </div>

    {{-- TAB 1: KATEGORI TOKO --}}
    <div x-show="activeTab === 'store'" x-cloak class="space-y-4">
        <div class="bg-[#FDF8EA] border border-[#E8D299] rounded-2xl px-4 py-3 text-xs text-[#7A5E28] flex items-center gap-2.5">
            <i class="fa-solid fa-circle-info text-[#B48422]"></i>
            <span><strong>Kategori Toko</strong> menjadi pilihan <em>Kategori Usaha</em> saat calon Seller mendaftarkan tokonya di Pearlys.</span>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($storeCategories as $c)
                <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm card-hover flex flex-col justify-between">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-[#FAF6F1] border border-[#EFE5DC] flex items-center justify-center overflow-hidden shrink-0">
                            @if($c->image)
                                <img src="{{ asset('storage/'.$c->image) }}" class="w-full h-full object-cover">
                            @else
                                <i class="fa-solid fa-store text-[#640D19]/50 text-xl"></i>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-extrabold text-sm text-[#2B0A0F] truncate">{{ $c->name }}</h3>
                            <div class="text-xs text-stone-500 mt-0.5">
                                {{ $c->stores_count }} Toko terdaftar
                                @if($c->custom_commission) · Komisi {{ $c->custom_commission }}%@endif
                            </div>
                            <div class="mt-2 flex items-center gap-1.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $c->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-[#F9DDE1] text-[#9B1C31]' }}">
                                    {{ $c->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-[#F7F1EB] text-[#640D19]">Kategori Toko</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-[#F4EAE1] flex items-center justify-center gap-2 text-xs">
                        <button type="button"
                                @click="openEditStore({
                                    id: {{ $c->id }},
                                    name: @js($c->name),
                                    slug: @js($c->slug),
                                    commission: @js($c->custom_commission),
                                    description: @js($c->description),
                                    updateUrl: '{{ route('superadmin.categories.update', $c->id) }}'
                                })"
                                class="px-4 py-1.5 rounded-full bg-[#F7F1EB] hover:bg-[#640D19] hover:text-white text-[#640D19] font-bold transition cursor-pointer">
                            Edit
                        </button>
                        <form action="{{ route('superadmin.categories.toggle', $c->id) }}" method="POST">
                            @csrf
                            <button class="px-4 py-1.5 rounded-full border border-[#E5D7CA] hover:bg-[#FAF6F1] text-stone-700 font-semibold transition cursor-pointer">
                                {{ $c->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                        <form action="{{ route('superadmin.categories.delete', $c->id) }}" method="POST" onsubmit="return confirm('Yakin hapus kategori toko ini?')">
                            @csrf @method('DELETE')
                            <button class="px-4 py-1.5 rounded-full border border-[#F2C5CB] hover:bg-red-50 text-[#B91C1C] font-semibold transition cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-[#EFE5DC] p-10 text-center text-xs text-stone-400">
                    Belum ada <strong>Kategori Toko</strong>. Klik <strong>+ Kategori Toko</strong> di kanan atas.
                </div>
            @endforelse
        </div>
    </div>

    {{-- TAB 2: KATEGORI UMUM PRODUK --}}
    <div x-show="activeTab === 'general'" x-cloak class="space-y-4">
        <div class="bg-[#FDF8EA] border border-[#E8D299] rounded-2xl px-4 py-3 text-xs text-[#7A5E28] flex items-center gap-2.5">
            <i class="fa-solid fa-circle-info text-[#B48422]"></i>
            <span><strong>Kategori Umum Produk</strong> (misalnya: Kalung, Gelang, Cincin, Anting) menjadi acuan saat Seller menambah/edit produk dan tampil di Beranda &amp; Katalog Customer.</span>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($generalCategories as $c)
                <div class="bg-white rounded-2xl border border-[#EFE5DC] p-5 shadow-sm card-hover flex flex-col justify-between">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-[#FAF6F1] border border-[#EFE5DC] flex items-center justify-center overflow-hidden shrink-0">
                            @if($c->image)
                                <img src="{{ asset('storage/'.$c->image) }}" class="w-full h-full object-cover">
                            @else
                                <i class="fa-solid fa-gem text-[#640D19]/50 text-xl"></i>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-extrabold text-sm text-[#2B0A0F] truncate">{{ $c->name }}</h3>
                            <div class="text-xs text-stone-500 mt-0.5">
                                {{ $c->products_count }} Produk · {{ $c->stores_count }} Toko
                                @if($c->custom_commission) · Komisi {{ $c->custom_commission }}%@endif
                            </div>
                            <div class="mt-2 flex items-center gap-1.5 flex-wrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $c->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-[#F9DDE1] text-[#9B1C31]' }}">
                                    {{ $c->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                @if($c->show_in_catalog)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-[#F7F1EB] text-stone-600">Tampil Katalog</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-[#F4EAE1] flex items-center justify-center gap-2 text-xs">
                        <button type="button"
                                @click="openEditGeneral({
                                    id: {{ $c->id }},
                                    name: @js($c->name),
                                    commission: @js($c->custom_commission),
                                    show_in_catalog: {{ $c->show_in_catalog ? 'true' : 'false' }},
                                    updateUrl: '{{ route('superadmin.categories.update', $c->id) }}'
                                })"
                                class="px-4 py-1.5 rounded-full bg-[#F7F1EB] hover:bg-[#640D19] hover:text-white text-[#640D19] font-bold transition cursor-pointer">
                            Edit
                        </button>
                        <form action="{{ route('superadmin.categories.toggle', $c->id) }}" method="POST">
                            @csrf
                            <button class="px-4 py-1.5 rounded-full border border-[#E5D7CA] hover:bg-[#FAF6F1] text-stone-700 font-semibold transition cursor-pointer">
                                {{ $c->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                        <form action="{{ route('superadmin.categories.delete', $c->id) }}" method="POST" onsubmit="return confirm('Yakin hapus kategori umum ini?')">
                            @csrf @method('DELETE')
                            <button class="px-4 py-1.5 rounded-full border border-[#F2C5CB] hover:bg-red-50 text-[#B91C1C] font-semibold transition cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-[#EFE5DC] p-10 text-center text-xs text-stone-400">
                    Belum ada <strong>Kategori Umum Produk</strong>. Klik <strong>+ Kategori Umum</strong> di kanan atas (contoh: Gelang, Kalung, Cincin, Anting).
                </div>
            @endforelse
        </div>
    </div>

    {{-- ================= MODAL 1: TAMBAH / EDIT KATEGORI TOKO ================= --}}
    <div x-show="storeModalOpen" x-cloak
         x-transition.opacity.duration.250ms
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">

        <div @click.away="storeModalOpen = false"
             class="bg-white w-full max-w-lg rounded-[26px] shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">

            <div class="bg-[#640D19] text-white px-6 py-5 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-white/15 flex items-center justify-center text-[#F3D19C]">
                        <i class="fa-solid fa-store text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base leading-none"
                            x-text="isEditStore ? 'Edit Kategori Toko' : 'Tambah Kategori Toko'"></h3>
                        <p class="text-[11px] text-rose-200/80 mt-1">Dipilih sebagai Kategori Usaha saat Seller mendaftarkan toko</p>
                    </div>
                </div>
                <button type="button" @click="storeModalOpen = false" class="text-rose-200 hover:text-white text-lg cursor-pointer"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form :action="storeFormAction" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-xs overflow-y-auto">
                @csrf
                <template x-if="isEditStore"><input type="hidden" name="_method" value="PUT"></template>
                <input type="hidden" name="type" value="store">

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Nama Kategori Toko *</label>
                    <input type="text" name="name" x-model="storeForm.name" @input="autoStoreSlug()" required
                           placeholder="Contoh: Butik Perhiasan Emas & Mutiara"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Slug URL</label>
                        <input type="text" name="slug" x-model="storeForm.slug" placeholder="otomatis-dari-nama"
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Komisi Khusus (%)</label>
                        <input type="number" step="0.1" name="custom_commission" x-model="storeForm.commission" placeholder="5"
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Ikon / Thumbnail Kategori Toko</label>
                    <label class="flex items-center justify-between bg-[#FAF6F1] border border-dashed border-[#D8C7B8] rounded-2xl p-3.5 cursor-pointer hover:bg-[#F5ECE4] transition">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white border border-[#EAE0D5] flex items-center justify-center text-[#640D19]">
                                <i class="fa-regular fa-image"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-[#2B0A0F]" x-text="storeFileName || 'Pilih gambar kategori toko'"></div>
                                <div class="text-[11px] text-stone-400">PNG/JPG maksimal 2 MB</div>
                            </div>
                        </div>
                        <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#640D19]/40 text-[#640D19] font-bold">Pilih Gambar</span>
                        <input type="file" name="image" accept="image/*" class="hidden" @change="storeFileName = $event.target.files[0]?.name || ''">
                    </label>
                </div>

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Deskripsi Singkat</label>
                    <textarea name="description" x-model="storeForm.description" rows="2" placeholder="Deskripsi singkat kategori toko..."
                              class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 focus:outline-none focus:border-[#640D19]"></textarea>
                </div>

                <div class="flex justify-end gap-2.5 pt-2 border-t border-[#F4EAE1]">
                    <button type="button" @click="storeModalOpen = false"
                            class="px-5 py-2.5 rounded-full border border-[#EAE0D5] text-stone-600 font-semibold hover:bg-[#FAF6F1] cursor-pointer">Batal</button>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow transition cursor-pointer">
                        Simpan Kategori Toko
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= MODAL 2: TAMBAH / EDIT KATEGORI UMUM PRODUK (TANPA URL & DESKRIPSI) ================= --}}
    <div x-show="generalModalOpen" x-cloak
         x-transition.opacity.duration.250ms
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">

        <div @click.away="generalModalOpen = false"
             class="bg-white w-full max-w-lg rounded-[26px] shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">

            <div class="bg-[#640D19] text-white px-6 py-5 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-white/15 flex items-center justify-center text-[#F3D19C]">
                        <i class="fa-solid fa-gem text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base leading-none"
                            x-text="isEditGeneral ? 'Edit Kategori Umum Produk' : 'Tambah Kategori Umum Produk'"></h3>
                        <p class="text-[11px] text-rose-200/80 mt-1">Untuk filter katalog Customer &amp; pengelompokan produk oleh Seller</p>
                    </div>
                </div>
                <button type="button" @click="generalModalOpen = false" class="text-rose-200 hover:text-white text-lg cursor-pointer"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form :action="generalFormAction" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-xs overflow-y-auto">
                @csrf
                <template x-if="isEditGeneral"><input type="hidden" name="_method" value="PUT"></template>
                <input type="hidden" name="type" value="general">

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Nama Kategori Umum *</label>
                    <input type="text" name="name" x-model="generalForm.name" required
                           placeholder="Contoh: Kalung / Gelang / Cincin / Anting"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
                </div>

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Komisi Khusus (%)</label>
                    <input type="number" step="0.1" name="custom_commission" x-model="generalForm.commission" placeholder="5"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
                </div>

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Ikon / Thumbnail Kategori <span class="text-stone-400 font-normal">(Opsional)</span></label>
                    <label class="flex items-center justify-between bg-[#FAF6F1] border border-dashed border-[#D8C7B8] rounded-2xl p-3.5 cursor-pointer hover:bg-[#F5ECE4] transition">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white border border-[#EAE0D5] flex items-center justify-center text-[#640D19]">
                                <i class="fa-regular fa-image"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-[#2B0A0F]" x-text="generalFileName || 'Pilih gambar kategori'"></div>
                                <div class="text-[11px] text-stone-400">PNG/JPG maksimal 2 MB</div>
                            </div>
                        </div>
                        <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#640D19]/40 text-[#640D19] font-bold">Pilih Gambar</span>
                        <input type="file" name="image" accept="image/*" class="hidden" @change="generalFileName = $event.target.files[0]?.name || ''">
                    </label>
                </div>

                <div class="bg-[#F7F1EB] rounded-2xl px-4 py-3 flex items-center justify-between">
                    <div>
                        <div class="font-bold text-[#2B0A0F]">Tampilkan di Beranda &amp; Katalog Customer</div>
                        <div class="text-[11px] text-stone-500">Aktifkan agar muncul sebagai filter kategori di halaman customer</div>
                    </div>
                    <input type="hidden" name="show_in_catalog" :value="generalForm.show_in_catalog ? 1 : 0">
                    <button type="button" @click="generalForm.show_in_catalog = !generalForm.show_in_catalog"
                            class="w-11 h-6 rounded-full p-0.5 transition flex items-center cursor-pointer"
                            :class="generalForm.show_in_catalog ? 'bg-[#2E7D57] justify-end' : 'bg-[#D8C7B8] justify-start'">
                        <span class="w-5 h-5 rounded-full bg-white shadow"></span>
                    </button>
                </div>

                <div class="flex justify-end gap-2.5 pt-2 border-t border-[#F4EAE1]">
                    <button type="button" @click="generalModalOpen = false"
                            class="px-5 py-2.5 rounded-full border border-[#EAE0D5] text-stone-600 font-semibold hover:bg-[#FAF6F1] cursor-pointer">Batal</button>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow transition cursor-pointer">
                        Simpan Kategori Umum
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function categoryManager() {
    return {
        activeTab: '{{ request('tab', 'general') === 'store' ? 'store' : 'general' }}',

        // Modal Kategori Toko
        storeModalOpen: false,
        isEditStore: false,
        storeFormAction: '{{ route('superadmin.categories.store') }}',
        storeFileName: '',
        storeForm: { name: '', slug: '', commission: '5', description: '' },

        // Modal Kategori Umum Produk
        generalModalOpen: false,
        isEditGeneral: false,
        generalFormAction: '{{ route('superadmin.categories.store') }}',
        generalFileName: '',
        generalForm: { name: '', commission: '5', show_in_catalog: true },

        openCreateStore() {
            this.isEditStore = false;
            this.storeFormAction = '{{ route('superadmin.categories.store') }}';
            this.storeForm = { name: '', slug: '', commission: '5', description: '' };
            this.storeFileName = '';
            this.storeModalOpen = true;
        },
        openEditStore(item) {
            this.isEditStore = true;
            this.storeFormAction = item.updateUrl;
            this.storeForm = {
                name: item.name,
                slug: item.slug ?? '',
                commission: item.commission ?? '',
                description: item.description ?? ''
            };
            this.storeFileName = '';
            this.storeModalOpen = true;
        },
        autoStoreSlug() {
            if (!this.isEditStore) {
                this.storeForm.slug = this.storeForm.name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
            }
        },

        openCreateGeneral() {
            this.isEditGeneral = false;
            this.generalFormAction = '{{ route('superadmin.categories.store') }}';
            this.generalForm = { name: '', commission: '5', show_in_catalog: true };
            this.generalFileName = '';
            this.generalModalOpen = true;
        },
        openEditGeneral(item) {
            this.isEditGeneral = true;
            this.generalFormAction = item.updateUrl;
            this.generalForm = {
                name: item.name,
                commission: item.commission ?? '',
                show_in_catalog: item.show_in_catalog
            };
            this.generalFileName = '';
            this.generalModalOpen = true;
        }
    }
}
</script>
@endsection
