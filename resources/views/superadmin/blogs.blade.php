@extends('layouts.superadmin')
@section('page_title', 'Kelola & Inputan Blog PEARLYS')
@section('page_subtitle', 'Tambah, edit, kelola kategori blog, dan atur penayangan artikel di halaman Blog Customer')

@section('header_actions')
    <button type="button" @click="$dispatch('open-blog-cat-modal')"
            class="px-4 py-2.5 rounded-full bg-white border border-[#640D19] text-[#640D19] hover:bg-[#FDF5F6] text-xs font-bold shadow-sm transition">
        <i class="fa-solid fa-tags mr-1.5"></i> + Kategori Blog
    </button>
    <button type="button" @click="$dispatch('open-blog-modal')"
            class="px-5 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white text-xs font-bold shadow transition transform hover:-translate-y-0.5">
        <i class="fa-solid fa-plus mr-1.5"></i> Tambah Blog Baru
    </button>
@endsection

@section('content')
@php
    $blogFallbacks = [
        'https://images.unsplash.com/photo-1611085583191-a3b181a88401?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1630019852942-f89202989a59?auto=format&fit=crop&w=700&q=80',
    ];
    $defaultCat = $blogCategories->first()->name ?? 'Perawatan';
@endphp

<div x-data="blogManager('{{ addslashes($defaultCat) }}')"
     @open-blog-modal.window="openCreate()"
     @open-blog-cat-modal.window="catModalOpen = true">

    {{-- Grid 3 Kolom Kartu Blog --}}
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($blogs as $i => $b)
            <div class="bg-white rounded-2xl border border-[#EFE5DC] shadow-sm overflow-hidden card-hover flex flex-col {{ $b->is_published ? '' : 'opacity-75' }}">
                <div class="relative h-48 bg-[#FAF6F1] overflow-hidden">
                    <img src="{{ $b->image ? asset('storage/'.$b->image) : $blogFallbacks[$i % 3] }}"
                         class="w-full h-full object-cover hover:scale-105 transition duration-500 {{ $b->is_published ? '' : 'grayscale-[40%]' }}">
                    <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#640D19] text-white text-[10px] font-bold shadow">
                        {{ $b->category ?? $defaultCat }}
                    </span>
                </div>

                <div class="p-5 flex-1 flex flex-col">
                    <h3 class="font-extrabold text-sm text-[#2B0A0F] leading-snug">{{ $b->title }}</h3>
                    <p class="text-xs text-stone-500 mt-2 line-clamp-2 flex-1">{{ $b->excerpt }}</p>

                    <div class="mt-4 pt-3.5 border-t border-[#F4EAE1] flex items-center justify-between gap-2 text-xs">
                        <form action="{{ route('superadmin.blogs.toggle', $b->id) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <button type="submit" title="Aktifkan / Nonaktifkan di halaman Customer"
                                    class="w-10 h-5 rounded-full p-0.5 transition flex items-center {{ $b->is_published ? 'bg-[#2E7D57] justify-end' : 'bg-[#D8C7B8] justify-start' }}">
                                <span class="w-4 h-4 rounded-full bg-white shadow"></span>
                            </button>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $b->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600' }}">
                                {{ $b->is_published ? 'Tayang' : 'Nonaktif' }}
                            </span>
                        </form>

                        <div class="flex items-center gap-1.5">
                            <button type="button"
                                    @click="openEdit({
                                        title: @js($b->title),
                                        category: @js($b->category ?? $defaultCat),
                                        content: @js($b->content),
                                        is_published: {{ $b->is_published ? 'true' : 'false' }},
                                        updateUrl: '{{ route('superadmin.blogs.update', $b->id) }}'
                                    })"
                                    class="px-4 py-1.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold transition">
                                Edit
                            </button>
                            <form action="{{ route('superadmin.blogs.delete', $b->id) }}" method="POST" onsubmit="return confirm('Hapus artikel blog ini?')">
                                @csrf @method('DELETE')
                                <button class="px-3.5 py-1.5 rounded-full border border-[#F2C5CB] hover:bg-red-50 text-[#B91C1C] font-semibold transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-[#EFE5DC] p-10 text-center text-xs text-stone-400">
                Belum ada artikel blog. Klik <strong>+ Tambah Blog Baru</strong> di kanan atas.
            </div>
        @endforelse
    </div>

    {{-- POP-UP MODAL TAMBAH / EDIT ARTIKEL BLOG --}}
    <div x-show="modalOpen" x-cloak x-transition.opacity.duration.250ms
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">

        <div @click.away="modalOpen = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="bg-white w-full max-w-2xl rounded-[26px] shadow-2xl overflow-hidden">

            <div class="bg-[#640D19] text-white px-6 py-5 flex items-center justify-between">
                <div>
                    <div class="text-[10px] font-bold tracking-widest text-[#F3D19C] uppercase">FORM INPUTAN BLOG</div>
                    <h3 class="font-extrabold text-lg leading-snug mt-0.5" x-text="isEdit ? 'Edit Artikel Blog' : 'Tambah Artikel Blog Baru'"></h3>
                </div>
                <button type="button" @click="modalOpen = false" class="text-rose-200 hover:text-white text-lg">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form :action="formAction" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
                @csrf
                <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>

                <div class="grid sm:grid-cols-12 gap-3.5">
                    <div class="sm:col-span-6">
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Judul Artikel Blog *</label>
                        <input type="text" name="title" x-model="form.title" required
                               placeholder="Contoh: Padu Padan Gelang Mutiara untuk Acara Formal"
                               class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Kategori Blog</label>
                        <select name="category" x-model="form.category" required
                                class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#640D19]">
                            @foreach($blogCategories as $bc)
                                <option value="{{ $bc->name }}">{{ $bc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block font-bold text-[#2B0A0F] mb-1.5">Gambar Cover</label>
                        <label class="flex items-center justify-center bg-[#FAF6F1] border border-dashed border-[#640D19]/40 rounded-full py-2.5 px-3 cursor-pointer hover:bg-[#F4EAE1] text-[#640D19] font-bold transition truncate">
                            <span class="truncate" x-text="fileName || 'Pilih Foto Cover'"></span>
                            <input type="file" name="image" accept="image/*" class="hidden" @change="fileName = $event.target.files[0]?.name || ''">
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-[#2B0A0F] mb-1.5">Isi / Ringkasan Artikel *</label>
                    <textarea name="content" x-model="form.content" rows="5" required
                              placeholder="Tulis konten atau ringkasan artikel blog yang akan tampil di halaman Blog Customer..."
                              class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-[#640D19]"></textarea>
                </div>

                <div class="bg-[#F7F1EB] rounded-2xl px-4 py-3 flex items-center justify-between">
                    <div>
                        <div class="font-bold text-[#2B0A0F]">Tampilkan di Halaman Blog Customer</div>
                        <div class="text-[11px] text-stone-500">Nonaktifkan jika artikel masih berupa draf</div>
                    </div>
                    <input type="hidden" name="is_published" :value="form.is_published ? 1 : 0">
                    <button type="button" @click="form.is_published = !form.is_published"
                            class="w-11 h-6 rounded-full p-0.5 transition flex items-center"
                            :class="form.is_published ? 'bg-[#2E7D57] justify-end' : 'bg-[#D8C7B8] justify-start'">
                        <span class="w-5 h-5 rounded-full bg-white shadow"></span>
                    </button>
                </div>

                <div class="flex justify-end gap-2.5 pt-2 border-t border-[#F4EAE1]">
                    <button type="button" @click="modalOpen = false" class="px-5 py-2.5 rounded-full border border-[#EAE0D5] text-stone-600 font-semibold">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shadow transition">
                        <span x-text="isEdit ? 'Perbarui Artikel Blog' : 'Simpan Artikel Blog'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- POP-UP MODAL KELOLA KATEGORI BLOG --}}
    <div x-show="catModalOpen" x-cloak x-transition.opacity.duration.250ms
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm flex items-center justify-center p-4">

        <div @click.away="catModalOpen = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="bg-white w-full max-w-md rounded-[26px] shadow-2xl overflow-hidden">

            <div class="bg-[#640D19] text-white px-6 py-5 flex items-center justify-between">
                <div>
                    <div class="text-[10px] font-bold tracking-widest text-[#F3D19C] uppercase">KATEGORI BLOG</div>
                    <h3 class="font-extrabold text-base mt-0.5">Kelola Kategori Artikel Blog</h3>
                </div>
                <button type="button" @click="catModalOpen = false" class="text-rose-200 hover:text-white text-lg">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-6 space-y-5 text-xs">
                <form action="{{ route('superadmin.blog_categories.store') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="text" name="name" required placeholder="Nama kategori blog baru (mis: Tips Emas)"
                           class="flex-1 bg-[#FAF6F1] border border-[#EAE0D5] rounded-full px-4 py-2.5 focus:outline-none focus:border-[#640D19]">
                    <button class="px-5 py-2.5 rounded-full bg-[#640D19] hover:bg-[#4A0811] text-white font-bold shrink-0">
                        Tambah
                    </button>
                </form>

                <div class="space-y-2 max-h-60 overflow-y-auto">
                    <div class="font-bold text-stone-500">Daftar Kategori Blog Tersedia:</div>
                    @forelse($blogCategories as $bc)
                        <div class="bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-2.5 flex items-center justify-between">
                            <span class="font-bold text-[#2B0A0F]">{{ $bc->name }}</span>
                            <form action="{{ route('superadmin.blog_categories.delete', $bc->id) }}" method="POST" onsubmit="return confirm('Hapus kategori blog {{ $bc->name }}?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline font-semibold">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-stone-400 text-center py-3">Belum ada kategori blog.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>

<script>
function blogManager(defaultCategory) {
    return {
        modalOpen: false,
        catModalOpen: false,
        isEdit: false,
        formAction: '{{ route('superadmin.blogs.store') }}',
        fileName: '',
        form: { title: '', category: defaultCategory, content: '', is_published: true },
        openCreate() {
            this.isEdit = false;
            this.formAction = '{{ route('superadmin.blogs.store') }}';
            this.form = { title: '', category: defaultCategory, content: '', is_published: true };
            this.fileName = '';
            this.modalOpen = true;
        },
        openEdit(b) {
            this.isEdit = true;
            this.formAction = b.updateUrl;
            this.form = { title: b.title, category: b.category, content: b.content, is_published: b.is_published };
            this.fileName = '';
            this.modalOpen = true;
        }
    }
}
</script>
@endsection