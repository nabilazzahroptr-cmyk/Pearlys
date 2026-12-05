@extends('layouts.reseller')
@section('page_title', 'Kelola Produk Toko')
@section('page_subtitle', 'Klik kartu metrik di atas untuk menyaring produk, atau gunakan tombol Tambah / Edit / Switcher')

@section('header_actions')
    <button type="button" @click="$dispatch('open-prod-create')"
            class="px-5 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white text-xs font-bold shadow transition transform hover:-translate-y-0.5">
        <i class="fa-solid fa-plus mr-1.5"></i> Tambah Produk
    </button>
@endsection

@section('content')
<div x-data="productManager()" @open-prod-create.window="openCreate()" class="space-y-5">

    {{-- 4 Kartu Filter Interaktif: [Total Produk] [Stok Menipis] [Stok Habis] [Produk Paling Laris] --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('reseller.products', ['card' => 'all']) }}"
           class="bg-white rounded-2xl border p-5 shadow-sm card-hover block {{ $card === 'all' ? 'border-[#640D19] ring-2 ring-[#640D19]/15' : 'border-[#EFE5DC]' }}">
            <div class="text-xs text-stone-500">Total Produk</div>
            <div class="text-3xl font-extrabold text-[#2B0A0F] mt-1.5">{{ $counts['total'] }}</div>
        </a>

        <a href="{{ route('reseller.products', ['card' => 'low_stock']) }}"
           class="bg-white rounded-2xl border p-5 shadow-sm card-hover block {{ $card === 'low_stock' ? 'border-[#B48422] ring-2 ring-[#B48422]/20' : 'border-[#EFE5DC]' }}">
            <div class="text-xs text-stone-500">Stok Menipis (1–5)</div>
            <div class="text-3xl font-extrabold text-[#B48422] mt-1.5">{{ $counts['low_stock'] }}</div>
        </a>

        <a href="{{ route('reseller.products', ['card' => 'out_of_stock']) }}"
           class="bg-white rounded-2xl border p-5 shadow-sm card-hover block {{ $card === 'out_of_stock' ? 'border-[#B91C1C] ring-2 ring-[#B91C1C]/20' : 'border-[#EFE5DC]' }}">
            <div class="text-xs text-stone-500">Stok Habis</div>
            <div class="text-3xl font-extrabold text-[#B91C1C] mt-1.5">{{ $counts['out_of_stock'] }}</div>
        </a>

        <a href="{{ route('reseller.products', ['card' => 'best_seller']) }}"
           class="bg-white rounded-2xl border p-5 shadow-sm card-hover block {{ $card === 'best_seller' ? 'border-[#2E7D57] ring-2 ring-[#2E7D57]/20' : 'border-[#EFE5DC]' }}">
            <div class="text-xs text-stone-500">Produk Paling Laris</div>
            <div class="text-3xl font-extrabold text-[#2E7D57] mt-1.5">{{ $counts['best_seller'] }}</div>
        </a>
    </div>

    {{-- Filter Status & Search --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-3.5 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2 text-xs">
            <a href="{{ route('reseller.products', ['card' => $card, 'status' => 'all', 'q' => $q]) }}"
               class="px-4 py-2 rounded-full font-semibold {{ $status === 'all' ? 'bg-[#640D19] text-white' : 'bg-[#F7F1EB] text-stone-600' }}">Semua ({{ $products->count() }})</a>
            <a href="{{ route('reseller.products', ['card' => $card, 'status' => 'active', 'q' => $q]) }}"
               class="px-4 py-2 rounded-full font-semibold {{ $status === 'active' ? 'bg-[#640D19] text-white' : 'bg-[#F7F1EB] text-stone-600' }}">Aktif</a>
            <a href="{{ route('reseller.products', ['card' => $card, 'status' => 'inactive', 'q' => $q]) }}"
               class="px-4 py-2 rounded-full font-semibold {{ $status === 'inactive' ? 'bg-[#640D19] text-white' : 'bg-[#F7F1EB] text-stone-600' }}">Tidak Aktif</a>
        </div>

        <form method="GET" action="{{ route('reseller.products') }}" class="relative w-full sm:w-64">
            <input type="hidden" name="card" value="{{ $card }}">
            <input type="hidden" name="status" value="{{ $status }}">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 text-xs"></i>
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama produk atau SKU..."
                   class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-full pl-9 pr-4 py-2 text-xs focus:outline-none focus:border-[#640D19]">
        </form>
    </div>

    {{-- Tabel Produk --}}
    <div class="bg-white rounded-2xl border border-[#EFE5DC] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-[#F7F1EB] text-stone-600 text-left">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">Produk</th>
                        <th class="px-4 py-3.5 font-bold">Kategori</th>
                        <th class="px-4 py-3.5 font-bold">Harga</th>
                        <th class="px-4 py-3.5 font-bold">Stok</th>
                        <th class="px-4 py-3.5 font-bold">Terjual</th>
                        <th class="px-4 py-3.5 font-bold">Berat</th>
                        <th class="px-4 py-3.5 font-bold">Aktif</th>
                        <th class="px-5 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F4EAE1]">
                    @forelse($products as $p)
                        <tr class="hover:bg-[#FAF6F1] transition">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-[#FAF6F1] border border-[#EFE5DC] overflow-hidden flex items-center justify-center shrink-0">
                                        @if($p->image)<img src="{{ asset('storage/'.$p->image) }}" class="w-full h-full object-cover">@else<i class="fa-solid fa-gem text-[#640D19]/35"></i>@endif
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-[#2B0A0F]">{{ $p->name }}</div>
                                        <div class="text-[11px] text-stone-400">SKU: {{ $p->sku ?? 'PRL-'.str_pad($p->id,3,'0',STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-stone-600">{{ $p->category->name }}</td>
                            <td class="px-4 py-4 font-extrabold text-[#2B0A0F]">Rp {{ number_format($p->price,0,',','.') }}</td>
                            <td class="px-4 py-4 font-bold {{ $p->stock <= 0 ? 'text-red-600' : ($p->stock <= 5 ? 'text-[#B48422]' : '') }}">{{ $p->stock }} pcs</td>
                            <td class="px-4 py-4 font-semibold text-[#2E7D57]">{{ $p->sold_count }} pcs</td>
                            <td class="px-4 py-4">{{ $p->weight_gram }} gr</td>
                            <td class="px-4 py-4">
                                <form action="{{ route('reseller.products.toggle', $p->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" title="Aktifkan / Nonaktifkan Produk"
                                            class="w-10 h-5 rounded-full p-0.5 transition flex items-center {{ $p->is_active ? 'bg-[#2E7D57] justify-end' : 'bg-[#D8C7B8] justify-start' }}">
                                        <span class="w-4 h-4 rounded-full bg-white shadow"></span>
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                <button type="button"
                                        @click="openEdit({
                                            name: @js($p->name),
                                            sku: @js($p->sku ?? 'PRL-'.$p->id),
                                            category_id: {{ $p->category_id }},
                                            price: {{ $p->price }},
                                            stock: {{ $p->stock }},
                                            weight_gram: {{ $p->weight_gram }},
                                            material: @js($p->material),
                                            purity_karat: @js($p->purity_karat),
                                            certificate_code: @js($p->certificate_code),
                                            description: @js($p->description),
                                            image: @js($p->image ? basename($p->image) : 'Belum ada foto'),
                                            updateUrl: '{{ route('reseller.products.update', $p->id) }}'
                                        })"
                                        class="text-stone-500 hover:text-[#640D19]" title="Edit"><i class="fa-solid fa-pen"></i></button>
                                <form action="{{ route('reseller.products.delete', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700" title="Hapus"><i class="fa-regular fa-trash-can"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-10 text-center text-stone-400">Tidak ada produk yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- POP-UP MODAL TAMBAH / EDIT PRODUK (Gambar 4 & 5) --}}
    <div x-show="modalOpen" x-cloak x-transition.opacity.duration.250ms
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="modalOpen = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="bg-white w-full max-w-lg rounded-[26px] shadow-2xl p-7 space-y-4 max-h-[90vh] overflow-y-auto">

            <div class="flex justify-between items-start pb-2 border-b border-[#F4EAE1]">
                <div>
                    <h3 class="text-lg font-extrabold text-[#2B0A0F]" x-text="isEdit ? 'Edit Produk' : 'Tambah Produk Baru'"></h3>
                    <p class="text-[11px] text-stone-400 mt-0.5" x-text="isEdit ? `SKU: ${form.sku}` : 'Produk baru langsung tersinkron ke katalog Pearlys'"></p>
                </div>
                <button type="button" @click="modalOpen = false" class="text-stone-400 hover:text-[#640D19] text-lg"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form :action="formAction" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
                @csrf
                <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Foto Produk</label>
                    <label class="flex items-center justify-between bg-[#FAF6F1] border border-dashed border-[#D8C7B8] rounded-2xl p-3.5 cursor-pointer hover:bg-[#F4EAE1] transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-[#FDF0F2] text-[#640D19] flex items-center justify-center shrink-0"><i class="fa-regular fa-image"></i></div>
                            <div class="min-w-0">
                                <div class="font-bold text-[#2B0A0F] truncate" x-text="fileName || (isEdit ? 'Foto Saat Ini: ' + form.image : 'Unggah Foto Produk Utama')"></div>
                                <div class="text-[10px] text-stone-400">Format JPG/PNG (maks. 4 MB)</div>
                            </div>
                        </div>
                        <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#640D19]/40 text-[#640D19] font-bold shrink-0" x-text="isEdit ? 'Ganti Foto' : 'Pilih File'"></span>
                        <input type="file" name="image" accept="image/*" class="hidden" @change="fileName = $event.target.files[0]?.name || ''">
                    </label>
                </div>

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1">Nama Produk *</label>
                    <input type="text" name="name" x-model="form.name" required placeholder="Contoh: Gelang Mutiara Klasik"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1">Kategori</label>
                        <select name="category_id" x-model="form.category_id" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5 text-sm">
                            @foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1">Harga (Rp) *</label>
                        <input type="number" name="price" x-model="form.price" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1">Stok *</label>
                        <input type="number" name="stock" x-model="form.stock" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1">Berat (gram) *</label>
                        <input type="number" step="0.1" name="weight_gram" x-model="form.weight_gram" required class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1">Material / Kadar</label>
                        <input type="text" name="material" x-model="form.material" placeholder="Emas 18K & Mutiara" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block font-bold text-[#2B0A0F] mb-1">Kode Sertifikat</label>
                        <input type="text" name="certificate_code" x-model="form.certificate_code" placeholder="SNI-PRL-001" class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2 text-xs">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1">Deskripsi Produk *</label>
                    <textarea name="description" x-model="form.description" rows="3" required placeholder="Jelaskan bahan, ukuran, dan keunggulan produk UMKM Anda..."
                              class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm"></textarea>
                </div>

                <div class="flex justify-end gap-2.5 pt-2 border-t border-[#F4EAE1]">
                    <button type="button" @click="modalOpen = false" class="px-5 py-2.5 rounded-full border border-[#EAE0D5] text-stone-600 font-semibold">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow">
                        <span x-text="isEdit ? 'Simpan Perubahan' : 'Simpan'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function productManager() {
    const firstCat = {{ $categories->first()->id ?? 1 }};
    return {
        modalOpen: false, isEdit: false, fileName: '',
        formAction: '{{ route('reseller.products.store') }}',
        form: { name: '', sku: '', category_id: firstCat, price: 250000, stock: 10, weight_gram: 5, material: 'Emas 18K & Mutiara', purity_karat: '18K', certificate_code: '', description: '', image: '' },
        openCreate() {
            this.isEdit = false; this.fileName = '';
            this.formAction = '{{ route('reseller.products.store') }}';
            this.form = { name: '', sku: '', category_id: firstCat, price: 250000, stock: 10, weight_gram: 5, material: 'Emas 18K & Mutiara', purity_karat: '18K', certificate_code: '', description: '', image: '' };
            this.modalOpen = true;
        },
        openEdit(p) {
            this.isEdit = true; this.fileName = '';
            this.formAction = p.updateUrl;
            this.form = { ...p };
            this.modalOpen = true;
        }
    }
}
</script>
@endsection