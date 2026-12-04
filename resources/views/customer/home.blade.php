@extends('layouts.customer')
@section('content')

@php
    // Foto editorial fallback elegan (digunakan jika produk/kategori belum mengunggah gambar)
    $catFallbacks = [
        'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=600&q=80',
    ];
    $prodFallbacks = [
        'https://images.unsplash.com/photo-1611085583191-a3b181a88401?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1630019852942-f89202989a59?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1603561591411-07134e71a2a9?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=600&q=80',
    ];
@endphp

<div class="max-w-7xl mx-auto px-4 md:px-6 pt-5 space-y-12">

    {{-- 1. HERO EDITORIAL MAROON --}}
    <section class="rounded-[28px] overflow-hidden shadow-lg grid md:grid-cols-12 bg-[#520914] text-white">
        <div class="md:col-span-7 p-8 md:p-12 flex flex-col justify-center">
            <div>
                <span class="inline-block bg-[#C9A24B] text-[#3A050C] text-[11px] font-bold px-3.5 py-1 rounded-full tracking-wide">
                    Koleksi Musim Terbaru
                </span>
            </div>
            <h1 class="text-3xl md:text-5xl font-bold mt-5 leading-[1.15]">
                Kilau Feminin<br>dalam<br>Setiap Detail
            </h1>
            <p class="text-xs md:text-sm text-[#EBDAD0]/85 mt-4 max-w-md leading-relaxed">
                Aksesoris wanita berkarakter dengan sentuhan mutiara air tawar dan lapisan emas 18K. Dirancang untuk menemani gaya harian hingga momen istimewa.
            </p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="#katalog" class="btn-gold px-6 py-2.5 rounded-full text-xs font-bold shadow transition">
                    Shop Now <i class="fa-solid fa-arrow-right ml-1.5"></i>
                </a>
                <a href="#katalog" class="border border-white/30 hover:bg-white/10 text-white px-6 py-2.5 rounded-full text-xs font-semibold transition">
                    Produk Terbaru
                </a>
            </div>

            <div class="mt-8 pt-6 border-t border-white/15 grid grid-cols-3 gap-4 max-w-md">
                <div>
                    <div class="font-bold text-sm text-[#C9A24B]">4.9 / 5</div>
                    <div class="text-[11px] text-[#EBDAD0]/70">12.400+ Ulasan</div>
                </div>
                <div>
                    <div class="font-bold text-sm text-white">18K Gold</div>
                    <div class="text-[11px] text-[#EBDAD0]/70">Anti Karat & Alergi</div>
                </div>
                <div>
                    <div class="font-bold text-sm text-white">Gratis Ongkir</div>
                    <div class="text-[11px] text-[#EBDAD0]/70">Min. Rp 250.000</div>
                </div>
            </div>
        </div>

        <div class="md:col-span-5 relative min-h-[280px] bg-[#3B0610]">
            <img src="https://images.unsplash.com/photo-1599643477877-530eb83abc8e?auto=format&fit=crop&w=900&q=80"
                 alt="Koleksi Perhiasan Pearlys" class="w-full h-full object-cover opacity-90">
            <div class="absolute inset-0 bg-gradient-to-r from-[#520914] via-transparent to-transparent"></div>
        </div>
    </section>

    {{-- 2. SEARCH BAR PILL --}}
    <form action="{{ route('home') }}#katalog" method="GET"
          class="bg-white rounded-full border border-[#EAE0D5] shadow-sm p-1.5 pl-5 flex items-center gap-3">
        <i class="fa-solid fa-magnifying-glass text-stone-400 text-sm"></i>
        <input type="text" name="q" value="{{ request('q') }}"
               placeholder="Cari kalung, gelang, anting, cincin..."
               class="flex-1 text-sm bg-transparent focus:outline-none text-stone-700 placeholder:text-stone-400">
        <button class="btn-maroon px-6 py-2 rounded-full text-xs font-semibold">Cari</button>
    </form>

    {{-- 3. KURASI KATEGORI — EMPAT KATEGORI PILIHAN --}}
    <section>
        <div class="flex items-end justify-between mb-5">
            <div>
                <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">KURASI KATEGORI</div>
                <h2 class="text-xl md:text-2xl font-bold text-[#3A050C] mt-0.5">Empat Kategori Pilihan</h2>
            </div>
            <a href="{{ route('home') }}#katalog" class="text-xs font-semibold text-[#6D0F1B] hover:underline">Lihat Semua Produk →</a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($categories->take(4) as $idx => $cat)
                <a href="{{ route('home', ['category' => $cat->id]) }}#katalog"
                   class="group bg-white rounded-2xl overflow-hidden border border-[#EFE5DC] shadow-sm hover:shadow-md transition">
                    <div class="h-44 overflow-hidden bg-[#520914]">
                        <img src="{{ $cat->image ? asset('storage/'.$cat->image) : $catFallbacks[$idx % 4] }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-4 flex items-center justify-between">
                        <div>
                            <div class="font-bold text-sm text-[#3A050C]">{{ $cat->name }}</div>
                            <div class="text-[11px] text-stone-400 mt-0.5">{{ $cat->products_count }} Model</div>
                        </div>
                        <span class="text-[#6D0F1B] group-hover:translate-x-1 transition"><i class="fa-solid fa-arrow-right text-xs"></i></span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 4. BARU TIBA — PRODUK TERBARU --}}
    <section id="katalog">
        <div class="flex flex-wrap items-end justify-between gap-3 mb-5">
            <div>
                <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">BARU TIBA</div>
                <h2 class="text-xl md:text-2xl font-bold text-[#3A050C] mt-0.5">Produk Terbaru</h2>
            </div>
            <form method="GET" action="{{ route('home') }}#katalog" class="flex flex-wrap items-center gap-2 text-xs">
                <input type="hidden" name="q" value="{{ request('q') }}">
                <input type="hidden" name="category" value="{{ request('category') }}">
                <select name="material" onchange="this.form.submit()" class="border border-[#EAE0D5] rounded-full px-3.5 py-1.5 bg-white">
                    <option value="">Semua Material</option>
                    <option value="Emas" @selected(request('material')=='Emas')>Emas 18K–24K</option>
                    <option value="Mutiara" @selected(request('material')=='Mutiara')>Mutiara</option>
                    <option value="Berlian" @selected(request('material')=='Berlian')>Berlian</option>
                    <option value="Perak" @selected(request('material')=='Perak')>Perak 925</option>
                </select>
                <select name="sort" onchange="this.form.submit()" class="border border-[#EAE0D5] rounded-full px-3.5 py-1.5 bg-white">
                    <option value="">Terbaru</option>
                    <option value="popular" @selected(request('sort')=='popular')>Terlaris</option>
                    <option value="price_asc" @selected(request('sort')=='price_asc')>Harga Terendah</option>
                    <option value="price_desc" @selected(request('sort')=='price_desc')>Harga Tertinggi</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse($products as $i => $p)
                <div class="bg-white rounded-2xl p-3.5 border border-[#EFE5DC] shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="relative h-56 rounded-xl overflow-hidden bg-[#FAF6F1]">
                        <a href="{{ route('product.detail', $p->slug) }}">
                            <img src="{{ $p->image ? asset('storage/'.$p->image) : $prodFallbacks[$i % 4] }}"
                                 class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        </a>
                        <span class="absolute top-2.5 left-2.5 bg-[#C9A24B] text-[#3A050C] text-[10px] font-bold px-2.5 py-0.5 rounded-full">
                            New Arrival
                        </span>
                        @auth
                        <form action="{{ route('customer.wishlist.toggle', $p->id) }}" method="POST" class="absolute top-2.5 right-2.5">
                            @csrf
                            <button class="w-7 h-7 rounded-full bg-white/90 shadow flex items-center justify-center {{ in_array($p->id, $wishlistIds) ? 'text-[#6D0F1B]' : 'text-stone-400' }}">
                                <i class="fa-solid fa-heart text-xs"></i>
                            </button>
                        </form>
                        @endauth
                    </div>

                    <div class="pt-3.5 flex-1 flex flex-col">
                        <a href="{{ route('product.detail', $p->slug) }}" class="font-bold text-sm text-[#3A050C] hover:text-[#6D0F1B] line-clamp-1">
                            {{ $p->name }}
                        </a>
                        <div class="text-[11px] text-stone-400 mt-0.5 truncate">{{ $p->category->name }} • {{ $p->material }}</div>

                        <div class="flex items-center justify-between mt-3 mb-3">
                            <div class="font-bold text-sm text-[#6D0F1B]">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                            <div class="text-[11px] font-semibold text-stone-600"><span class="text-[#6D0F1B]">★</span> {{ $p->avgRating() }}</div>
                        </div>

                        @auth
                            <form action="{{ route('customer.cart.add', $p->id) }}" method="POST" class="mt-auto">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button class="w-full btn-maroon py-2.5 rounded-full text-xs font-semibold transition" @disabled($p->stock < 1)>
                                    {{ $p->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="mt-auto block text-center btn-maroon py-2.5 rounded-full text-xs font-semibold">
                                Tambah ke Keranjang
                            </a>
                        @endauth
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-[#EFE5DC] text-stone-400 text-sm">
                    Produk perhiasan tidak ditemukan.
                </div>
            @endforelse
        </div>
        <div class="mt-6">{{ $products->links() }}</div>
    </section>

    {{-- 5. EDITORIAL LOOKBOOK — KOLEKSI PILIHAN & PRODUK TERLARIS --}}
    <section>
        <div class="mb-5">
            <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">EDITORIAL LOOKBOOK</div>
            <h2 class="text-xl md:text-2xl font-bold text-[#3A050C] mt-0.5">Koleksi Pilihan & Produk Terlaris</h2>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-[#F2E4DC] rounded-2xl overflow-hidden grid grid-cols-12 min-h-[200px]">
                <div class="col-span-7 p-6 flex flex-col justify-center">
                    <span class="text-[10px] font-bold tracking-widest text-[#9E424F] uppercase">BEST SELLER</span>
                    <h3 class="text-xl font-bold text-[#3A050C] mt-1">Golden Layering</h3>
                    <p class="text-xs text-stone-600 mt-2 leading-relaxed">Paduan kalung rantai tipis dan liontin mutiara untuk tampilan leher yang jenjang.</p>
                    <a href="{{ route('home', ['sort' => 'popular']) }}#katalog" class="text-xs font-bold text-[#6D0F1B] mt-4 inline-block hover:underline">Lihat Koleksi →</a>
                </div>
                <div class="col-span-5">
                    <img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=500&q=80" class="w-full h-full object-cover">
                </div>
            </div>

            <div class="bg-[#F2E4DC] rounded-2xl overflow-hidden grid grid-cols-12 min-h-[200px]">
                <div class="col-span-7 p-6 flex flex-col justify-center">
                    <span class="text-[10px] font-bold tracking-widest text-[#9E424F] uppercase">SIGNATURE</span>
                    <h3 class="text-xl font-bold text-[#3A050C] mt-1">Baroque Drops</h3>
                    <p class="text-xs text-stone-600 mt-2 leading-relaxed">Anting hoop berlapis emas dengan mutiara barok organik yang ringan dipakai seharian.</p>
                    <a href="{{ route('home', ['material' => 'Mutiara']) }}#katalog" class="text-xs font-bold text-[#6D0F1B] mt-4 inline-block hover:underline">Lihat Koleksi →</a>
                </div>
                <div class="col-span-5">
                    <img src="https://images.unsplash.com/photo-1611085583191-a3b181a88401?auto=format&fit=crop&w=500&q=80" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    {{-- 6. BANNER PROMO KHUSUS ATELIER MAROON --}}
    <section class="bg-[#6D0F1B] text-white rounded-[28px] p-8 md:p-12 shadow-lg">
        <span class="inline-block bg-[#C9A24B] text-[#3A050C] text-[11px] font-bold px-3.5 py-1 rounded-full">
            Penawaran Khusus Atelier
        </span>
        <h2 class="text-2xl md:text-4xl font-bold mt-4 max-w-xl leading-tight">
            Kemasan Hadiah Eksklusif & Potongan Rp 100.000
        </h2>
        <p class="text-xs md:text-sm text-[#EBDAD0]/85 mt-3 max-w-lg leading-relaxed">
            Gunakan kode voucher <strong class="text-white">PEARLYS100</strong> saat checkout untuk pembelian perhiasan UMKM terverifikasi. Termasuk kotak beludru maroon & kartu ucapan.
        </p>
        <div class="mt-6">
            <a href="{{ route('customer.vouchers.info') }}" class="inline-block btn-gold px-6 py-2.5 rounded-full text-xs font-bold shadow">
                Klaim & Belanja Sekarang <i class="fa-solid fa-arrow-right ml-1.5"></i>
            </a>
        </div>
    </section>

    {{-- 7. TOKO UMKM TERVERIFIKASI --}}
    <section>
        <div class="flex items-end justify-between mb-4">
            <div>
                <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">MITRA PENGRAJIN</div>
                <h2 class="text-xl font-bold text-[#3A050C]">Toko UMKM Terverifikasi</h2>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($stores as $st)
                <a href="{{ route('store.profile', $st->id) }}" class="bg-white p-4 rounded-2xl border border-[#EFE5DC] hover:border-[#6D0F1B] transition flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full bg-[#F4EAE1] text-[#6D0F1B] flex items-center justify-center font-bold shrink-0">
                        {{ strtoupper(substr($st->store_name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="font-bold text-xs text-[#3A050C] truncate">{{ $st->store_name }}</div>
                        <div class="text-[11px] text-stone-400">{{ $st->city }} • ★ {{ $st->rating_avg }}</div>
                        <div class="text-[11px] text-[#6D0F1B] font-semibold">{{ $st->products_count }} Produk</div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 8. CERITA PELANGGAN — DIPERCAYA PECINTA AKSESORIS --}}
    <section>
        <div class="mb-5">
            <div class="text-[10px] font-bold tracking-[0.2em] text-[#9E424F] uppercase">CERITA PELANGGAN</div>
            <h2 class="text-xl md:text-2xl font-bold text-[#3A050C] mt-0.5">Dipercaya Pecinta Aksesoris</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-5">
            @if($latestReviews->count() >= 3)
                @foreach($latestReviews as $rev)
                    <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="text-[#6D0F1B] text-xs mb-3">{{ str_repeat('★', $rev->rating) }}</div>
                            <p class="text-xs text-stone-600 italic leading-relaxed">"{{ $rev->comment }}"</p>
                        </div>
                        <div class="mt-5 pt-3 border-t border-[#F4EAE1]">
                            <div class="font-bold text-xs text-[#3A050C]">{{ $rev->user->name }}</div>
                            <div class="text-[11px] text-stone-400">{{ $rev->product->name }}</div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm">
                    <div class="text-[#6D0F1B] text-xs mb-3">★★★★★</div>
                    <p class="text-xs text-stone-600 italic leading-relaxed">"Kalung mutiara 18K-nya terlihat sangat mahal di leher. Sudah tiga kali dipakai ke acara malam dan warnanya tetap berkilau."</p>
                    <div class="mt-5 pt-3 border-t border-[#F4EAE1]">
                        <div class="font-bold text-xs text-[#3A050C]">Nadia Putri</div>
                        <div class="text-[11px] text-stone-400">Jakarta Selatan • Kalung Liontin Mutiara</div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm">
                    <div class="text-[#6D0F1B] text-xs mb-3">★★★★★</div>
                    <p class="text-xs text-stone-600 italic leading-relaxed">"Pengiriman cepat dan kotak beludrunya rapi sekali. Cocok untuk kado sahabat tanpa perlu bungkus kado lagi!"</p>
                    <div class="mt-5 pt-3 border-t border-[#F4EAE1]">
                        <div class="font-bold text-xs text-[#3A050C]">Clarissa Wijaya</div>
                        <div class="text-[11px] text-stone-400">Bandung • Cincin Solitaire Berlian</div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-[#EFE5DC] p-6 shadow-sm">
                    <div class="text-[#6D0F1B] text-xs mb-3">★★★★★</div>
                    <p class="text-xs text-stone-600 italic leading-relaxed">"Kualitas perhiasan UMKM di Pearlys luar biasa! Sertifikat keaslian lengkap dan penjualnya ramah saat di-chat."</p>
                    <div class="mt-5 pt-3 border-t border-[#F4EAE1]">
                        <div class="font-bold text-xs text-[#3A050C]">Amara Kusuma</div>
                        <div class="text-[11px] text-stone-400">Surabaya • Gelang Bangle Rose Gold</div>
                    </div>
                </div>
            @endif
        </div>
    </section>

</div>
@endsection
