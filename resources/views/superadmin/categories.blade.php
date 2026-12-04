@extends('layouts.superadmin')
@section('page_title', 'Kelola Kategori Marketplace')
@section('page_subtitle', 'Pengaturan master kategori UMKM, ikon/gambar kategori, dan status tampil di etalase')

@section('header_actions')
    <button type="button" @click="$dispatch('open-cat-modal')"
            class="px-5 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white text-xs font-bold shadow transition transform hover:-translate-y-0.5">
        <i class="fa-solid fa-plus mr-1.5"></i> Tambah Kategori
    </button>
@endsection

@section('content')
<div x-data="categoryManager()" @open-cat-modal.window="openCreate()">

    {{-- Grid Kartu Kategori (Gambar 1) --}}
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($categories as $c)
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
                        <div class="mt-2 flex items-center gap-1.5">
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
                            @click="openEdit({
                                id: {{ $c->id }},
                                name: @js($c->name),
                                slug: @js($c->slug),
                                commission: @js($c->custom_commission),
                                description: @js($c->description),
                                show_in_catalog: {{ $c->show_in_catalog ? 'true' : 'false' }},
                                updateUrl: '{{ route('superadmin.categories.update', $c->id) }}'
                            })"
                            class="px-4 py-1.5 rounded-full bg-[#F7F1EB] hover:bg-[#640D19] hover:text-white text-[#640D19] font-bold transition">
                        Edit
                    </button>

                    <form action="{{ route('superadmin.categories.toggle', $c->id) }}" method="POST">
                        @csrf
                        <button class="px-4 py-1.5 rounded-full border border-[#E5D7CA] hover:bg-[#FAF6F1] text-stone-700 font-semibold transition">
                            {{ $c->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>

                    <form action="{{ route('superadmin.categories.delete', $c->id) }}" method="POST" onsubmit="return confirm('Yakin hapus kategori ini?')">
                        @csrf @method('DELETE')
                        <button class="px-4 py-1.5 rounded-full border border-[#F2C5CB] hover:bg-red-50 text-[#B91C1C] font-semibold transition">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-[#EFE5DC] p-10 text-center text-xs text-stone-400">
                Belum ada kategori. Klik <strong>+ Tambah Kategori</strong> di kanan atas.
            </div>
        @endforelse
    </div>

    {{-- ================= POP-UP MODAL TAMBAH / EDIT KATEGORI (Gambar 2) ================= --}}
    <div x-show="modalOpen" x-cloak
         x-transition.opacity.duration.250ms
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">

        <div @click.away="modalOpen = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="bg-white w-full max-w-lg rounded-[26px] shadow-2xl overflow-hidden">

            {{-- Header Maroon Modal --}}
            <div class="bg-[#640D19] text-white px-6 py-5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center text-[#F3D19C]">
                        <i class="fa-solid fa-plus text-xs"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base leading-none" x-text="isEdit ? 'Edit Kategori Produk' : 'Tambah Kategori Baru'"></h3>
                        <p class="text-[11px] text-rose-200/80 mt-1">Kategori akan langsung tersedia untuk seller UMKM</p>
                    </div>
                </div>
                <button type="button" @click="modalOpen = false" class="text-rose-200 hover:text-white text-lg"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form :action="formAction" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
                @csrf
                <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Nama Kategori *</label>
                    <input type="text" name="name" x-model="form.name" @input="autoSlug()" required placeholder="Contoh: Brooch & Pin Mutiara"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Slug URL</label>
                        <input type="text" name="slug" x-model="form.slug" placeholder="brooch-pin-mutiara"
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Komisi Khusus (%)</label>
                        <input type="number" step="0.1" name="custom_commission" x-model="form.commission" placeholder="5"
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Ikon / Thumbnail Kategori</label>
                    <label class="flex items-center justify-between bg-[#FAF6F1] border border-dashed border-[#D8C7B8] rounded-2xl p-3.5 cursor-pointer hover:bg-[#F5ECE4] transition">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white border border-[#EAE0D5] flex items-center justify-center text-[#640D19]">
                                <i class="fa-regular fa-image"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-[#2B0A0F]" x-text="fileName || 'Pilih gambar kategori'"></div>
                                <div class="text-[11px] text-stone-400">PNG/JPG maksimal 2 MB (rasio 1:1)</div>
                            </div>
                        </div>
                        <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#640D19]/40 text-[#640D19] font-bold">Pilih Gambar</span>
                        <input type="file" name="image" accept="image/*" class="hidden" @change="fileName = $event.target.files[0]?.name || ''">
                    </label>
                </div>

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Deskripsi Singkat</label>
                    <textarea name="description" x-model="form.description" rows="2" placeholder="Koleksi perhiasan buatan pengrajin UMKM lokal..."
                              class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 focus:outline-none focus:border-[#640D19]"></textarea>
                </div>

                {{-- Toggle Switch Tampil di Katalog --}}
                <div class="bg-[#F7F1EB] rounded-2xl px-4 py-3 flex items-center justify-between">
                    <div>
                        <div class="font-bold text-[#2B0A0F]">Tampilkan di Katalog Marketplace</div>
                        <div class="text-[11px] text-stone-500">Aktifkan agar langsung muncul di beranda customer</div>
                    </div>
                    <input type="hidden" name="show_in_catalog" :value="form.show_in_catalog ? 1 : 0">
                    <button type="button" @click="form.show_in_catalog = !form.show_in_catalog"
                            class="w-11 h-6 rounded-full p-0.5 transition flex items-center"
                            :class="form.show_in_catalog ? 'bg-[#2E7D57] justify-end' : 'bg-[#D8C7B8] justify-start'">
                        <span class="w-5 h-5 rounded-full bg-white shadow"></span>
                    </button>
                </div>

                <div class="flex justify-end gap-2.5 pt-2 border-t border-[#F4EAE1]">
                    <button type="button" @click="modalOpen = false"
                            class="px-5 py-2.5 rounded-full border border-[#EAE0D5] text-stone-600 font-semibold hover:bg-[#FAF6F1]">Batal</button>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow transition">
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function categoryManager() {
    return {
        modalOpen: false,
        isEdit: false,
        formAction: '{{ route('superadmin.categories.store') }}',
        fileName: '',
        form: { name: '', slug: '', commission: '', description: '', show_in_catalog: true },
        openCreate() {
            this.isEdit = false;
            this.formAction = '{{ route('superadmin.categories.store') }}';
            this.form = { name: '', slug: '', commission: '5', description: '', show_in_catalog: true };
            this.fileName = '';
            this.modalOpen = true;
        },
        openEdit(item) {
            this.isEdit = true;
            this.formAction = item.updateUrl;
            this.form = {
                name: item.name,
                slug: item.slug,
                commission: item.commission ?? '',
                description: item.description ?? '',
                show_in_catalog: item.show_in_catalog
            };
            this.fileName = '';
            this.modalOpen = true;
        },
        autoSlug() {
            if (!this.isEdit) {
                this.form.slug = this.form.name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
            }
        }
    }
}
</script>
@endsection