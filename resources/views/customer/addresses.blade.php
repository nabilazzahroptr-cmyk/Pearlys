@extends('layouts.customer')

@section('title', 'Alamat Pengiriman — PEARLYS')

@section('content')

{{-- Leaflet CSS & JS (OpenStreetMap Gratis & Realtime GPS) --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    .leaflet-container { z-index: 10; font-family: 'Plus Jakarta Sans', sans-serif; }
</style>

@php
    $addressesPayload = $addresses->map(fn($a) => [
        'id'             => $a->id,
        'recipient_name' => $a->recipient_name,
        'phone'          => $a->phone,
        'province'       => $a->province,
        'city'           => $a->city,
        'district'       => $a->district,
        'village'        => $a->village,
        'landmark'       => $a->landmark ?? '',
        'house_number'   => $a->house_number ?? '',
        'postal_code'    => $a->postal_code,
        'latitude'       => $a->latitude,
        'longitude'      => $a->longitude,
        'is_default'     => (bool) $a->is_default,
        'update_url'     => route('customer.addresses.update', $a->id),
    ])->keyBy('id');
@endphp

<script id="addresses-data-json" type="application/json">@json($addressesPayload)</script>

<div x-data="addressBookApp('{{ route('customer.addresses.store') }}', {{ $addresses->isEmpty() ? 'true' : 'false' }})"
     class="max-w-7xl mx-auto px-4 md:px-6 pt-5 pb-16">

    {{-- Tombol Kembali --}}
    <div class="mb-6 flex items-center justify-between gap-3">
        <a href="{{ route('customer.cart') }}"
            class="inline-flex items-center gap-2 bg-[#EFE0D8] hover:bg-[#E5CFC3] text-[#680B16] text-xs font-semibold px-4 py-1.5 rounded-full transition">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali</span>
        </a>

        <button type="button" x-show="isEdit" x-cloak @click="resetForm()"
            class="inline-flex items-center gap-1.5 bg-white border border-[#680B16] text-[#680B16] hover:bg-[#FAF6F1] text-xs font-bold px-4 py-1.5 rounded-full transition cursor-pointer">
            <i class="fa-solid fa-plus text-[10px]"></i>
            <span>Tambah Alamat Baru</span>
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- =================================================================
             KOLOM KIRI (7 KOLOM): FORM ALAMAT + DROPDOWN INDONESIA + MAPS REALTIME
        ================================================================= --}}
        <div class="lg:col-span-7">
            <section class="bg-white rounded-[26px] p-6 sm:p-8 border border-[#EFE5DC] shadow-[0_10px_30px_rgba(58,5,12,0.08)]">

                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-[#E8DED4]">
                    <div>
                        <h1 class="text-lg sm:text-xl font-extrabold text-[#231012]"
                            x-text="isEdit ? 'Edit Alamat Pengiriman' : 'Tambah Alamat Pengiriman'"></h1>
                        <p class="text-[11px] text-[#8E7D78] mt-0.5">Pilih wilayah Indonesia atau deteksi lokasi saat ini secara realtime lewat peta</p>
                    </div>
                </div>

                {{-- PETA REALTIME DETEKSI LOKASI --}}
                <div class="mt-5 space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label class="text-[11px] font-bold text-[#5C3A30] flex items-center gap-1.5">
                            <i class="fa-solid fa-map-location-dot text-[#680B16]"></i>
                            <span>Pin Lokasi Peta (Deteksi Alamat Realtime)</span>
                        </label>
                        <button type="button" @click="detectMyLocation()" :disabled="detectingLocation"
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#680B16] hover:bg-[#4F0811] disabled:opacity-60 text-white text-[11px] font-bold shadow-sm transition cursor-pointer">
                            <i class="fa-solid" :class="detectingLocation ? 'fa-spinner fa-spin' : 'fa-location-crosshairs'"></i>
                            <span x-text="detectingLocation ? 'Mendeteksi GPS...' : 'Deteksi Lokasi Saya'"></span>
                        </button>
                    </div>

                    <div id="addressMap" class="w-full h-56 rounded-2xl border border-[#E2D6CC] overflow-hidden bg-[#FAF6F1]"></div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-[11px]">
                        <span class="text-[#7A6A65]" x-text="mapStatus"></span>
                        <span x-show="form.latitude && form.longitude" x-cloak class="font-mono text-[10px] text-[#680B16] bg-[#FAF6F1] px-2.5 py-0.5 rounded-full border border-[#EAE0D5]"
                              x-text="`${Number(form.latitude).toFixed(5)}, ${Number(form.longitude).toFixed(5)}`"></span>
                    </div>
                </div>

                {{-- FORM ALAMAT --}}
                <form id="addressForm" :action="formAction" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>
                    <input type="hidden" name="latitude" :value="form.latitude || ''">
                    <input type="hidden" name="longitude" :value="form.longitude || ''">

                    <!-- Nama Lengkap & No. Telp -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">Nama Lengkap Penerima *</label>
                            <input type="text" name="recipient_name" x-model="form.recipient_name" placeholder="Nama penerima paket" required
                                   class="w-full bg-[#F7F1EB] border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] placeholder:text-[#8E7D78] focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">No. Telp / WhatsApp *</label>
                            <input type="text" name="phone" x-model="form.phone" placeholder="0812xxxxxxxx" required
                                   class="w-full bg-[#F7F1EB] border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] placeholder:text-[#8E7D78] focus:outline-none transition">
                        </div>
                    </div>

                    <!-- DROPDOWN BERTINGKAT INDONESIA: Provinsi & Kabupaten/Kota -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">Provinsi *</label>
                            <select x-model="selectedProvinceId" @change="onProvinceChange()" required
                                    class="w-full bg-[#F7F1EB] border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] focus:outline-none transition cursor-pointer">
                                <option value="" x-text="loadingProvinces ? 'Memuat provinsi...' : '-- Pilih Provinsi --'"></option>
                                <template x-for="p in provinces" :key="p.id">
                                    <option :value="p.id" x-text="formatRegionName(p.name)"></option>
                                </template>
                            </select>
                            <input type="hidden" name="province" :value="form.province">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">Kabupaten / Kota *</label>
                            <select x-model="selectedRegencyId" @change="onRegencyChange()" :disabled="!selectedProvinceId || loadingRegencies" required
                                    class="w-full bg-[#F7F1EB] disabled:opacity-60 border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] focus:outline-none transition cursor-pointer">
                                <option value="" x-text="loadingRegencies ? 'Memuat kab/kota...' : (!selectedProvinceId ? 'Pilih provinsi dahulu' : '-- Pilih Kabupaten / Kota --')"></option>
                                <template x-for="r in regencies" :key="r.id">
                                    <option :value="r.id" x-text="formatRegionName(r.name)"></option>
                                </template>
                            </select>
                            <input type="hidden" name="city" :value="form.city">
                        </div>
                    </div>

                    <!-- DROPDOWN BERTINGKAT INDONESIA: Kecamatan & Desa/Kelurahan -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">Kecamatan *</label>
                            <select x-model="selectedDistrictId" @change="onDistrictChange()" :disabled="!selectedRegencyId || loadingDistricts" required
                                    class="w-full bg-[#F7F1EB] disabled:opacity-60 border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] focus:outline-none transition cursor-pointer">
                                <option value="" x-text="loadingDistricts ? 'Memuat kecamatan...' : (!selectedRegencyId ? 'Pilih kab/kota dahulu' : '-- Pilih Kecamatan --')"></option>
                                <template x-for="d in districts" :key="d.id">
                                    <option :value="d.id" x-text="formatRegionName(d.name)"></option>
                                </template>
                            </select>
                            <input type="hidden" name="district" :value="form.district">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">Desa / Kelurahan *</label>
                            <select x-model="selectedVillageId" @change="onVillageChange()" :disabled="!selectedDistrictId || loadingVillages" required
                                    class="w-full bg-[#F7F1EB] disabled:opacity-60 border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] focus:outline-none transition cursor-pointer">
                                <option value="" x-text="loadingVillages ? 'Memuat desa/kelurahan...' : (!selectedDistrictId ? 'Pilih kecamatan dahulu' : '-- Pilih Desa / Kelurahan --')"></option>
                                <template x-for="v in villages" :key="v.id">
                                    <option :value="v.id" x-text="formatRegionName(v.name)"></option>
                                </template>
                            </select>
                            <input type="hidden" name="village" :value="form.village">
                        </div>
                    </div>

                    <!-- Patokan / Nama Jalan -->
                    <div>
                        <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">Nama Jalan / Patokan</label>
                        <input type="text" name="landmark" x-model="form.landmark" placeholder="Contoh: Jl. Sudirman, Depan Masjid / Pagar Putih"
                               class="w-full bg-[#F7F1EB] border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] placeholder:text-[#8E7D78] focus:outline-none transition">
                    </div>

                    <!-- No. Rumah & Kode Pos -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">No. Rumah / Blok / RT-RW</label>
                            <input type="text" name="house_number" x-model="form.house_number" placeholder="Contoh: No. 24 RT 02/RW 05"
                                   class="w-full bg-[#F7F1EB] border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] placeholder:text-[#8E7D78] focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#5C3A30] mb-1.5">Kode Pos *</label>
                            <input type="text" name="postal_code" x-model="form.postal_code" placeholder="Contoh: 20111" required
                                   class="w-full bg-[#F7F1EB] border border-[#E2D6CC] focus:border-[#680B16] rounded-full px-4 py-2.5 text-xs text-[#231012] placeholder:text-[#8E7D78] focus:outline-none transition">
                        </div>
                    </div>

                    <!-- Checkbox Jadikan Alamat Utama (hanya 1 alamat yang bisa jadi utama) -->
                    <label class="inline-flex items-center gap-2 pt-1 text-xs font-medium text-[#5C4E4A] cursor-pointer">
                        <input type="checkbox" name="is_default" value="1" x-model="form.is_default"
                               class="rounded border-[#D5C5B8] accent-[#680B16]">
                        <span>Jadikan sebagai <strong>Alamat Utama</strong> (menggantikan alamat utama sebelumnya)</span>
                    </label>

                    <!-- Tombol Simpan Langsung di Form Alamat -->
                    <div class="pt-3 flex flex-wrap items-center gap-3">
                        <button type="submit"
                                class="flex-1 bg-[#680B16] hover:bg-[#4F0811] text-white py-3.5 rounded-full text-xs sm:text-sm font-bold shadow-[0_6px_18px_rgba(104,11,22,0.25)] transition cursor-pointer">
                            <i class="fa-solid fa-floppy-disk mr-1.5"></i>
                            <span x-text="isEdit ? 'Simpan Perubahan Alamat' : 'Simpan Alamat'"></span>
                        </button>
                        <button type="button" x-show="isEdit" x-cloak @click="resetForm()"
                                class="px-5 py-3.5 rounded-full border border-[#DFD2C9] hover:bg-[#FAF6F1] text-xs font-semibold text-[#5C4A3E] cursor-pointer">
                            Batal Edit
                        </button>
                    </div>
                </form>
            </section>
        </div>

        {{-- =================================================================
             KOLOM KANAN (5 KOLOM): DAFTAR ALAMAT TERSIMPAN (MULTI ALAMAT, 1 UTAMA)
        ================================================================= --}}
        <aside class="lg:col-span-5 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[10px] font-bold tracking-[0.12em] text-[#7A1320] uppercase">BUKU ALAMAT ({{ $addresses->count() }})</p>
                    <h2 class="text-lg font-extrabold text-[#231012]">Daftar Alamat Tersimpan</h2>
                </div>
                @if($addresses->isNotEmpty())
                <a href="{{ route('customer.cart') }}" class="text-xs font-bold text-[#680B16] hover:underline shrink-0">
                    Ke Keranjang →
                </a>
                @endif
            </div>

            @forelse($addresses as $a)
            <div class="bg-white rounded-[20px] p-5 border {{ $a->is_default ? 'border-[#C8A14B] ring-2 ring-[#C8A14B]/25' : 'border-[#EFE5DC]' }} shadow-[0_8px_24px_rgba(58,5,12,0.06)] space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <strong class="text-sm font-bold text-[#231012]">{{ $a->recipient_name }}</strong>
                            @if($a->is_default)
                                <span class="bg-[#C8A14B] text-[#2A1517] text-[10px] font-extrabold px-2.5 py-0.5 rounded-full">
                                    <i class="fa-solid fa-star text-[9px] mr-0.5"></i> Alamat Utama
                                </span>
                            @endif
                        </div>

                        <p class="text-xs text-[#680B16] font-semibold mt-1">
                            <i class="fa-solid fa-phone text-[10px] mr-1"></i>{{ $a->phone }}
                        </p>

                        <p class="text-xs text-[#5C4E4A] mt-2 leading-relaxed">
                            {{ $a->house_number ? $a->house_number . ', ' : '' }}{{ $a->village }}, Kec. {{ $a->district }}, {{ $a->city }}, {{ $a->province }} {{ $a->postal_code }}
                        </p>

                        @if($a->landmark)
                        <p class="text-[11px] text-[#8E7D78] mt-1">
                            <i class="fa-solid fa-location-dot text-[#C8A14B] mr-1"></i>Patokan: {{ $a->landmark }}
                        </p>
                        @endif

                        @if($a->latitude && $a->longitude)
                        <a href="https://www.openstreetmap.org/?mlat={{ $a->latitude }}&mlon={{ $a->longitude }}#map=16/{{ $a->latitude }}/{{ $a->longitude }}"
                           target="_blank"
                           class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#216E4E] hover:underline mt-1.5">
                            <i class="fa-solid fa-map-pin text-[10px]"></i>
                            <span>Lihat Titik Peta</span>
                        </a>
                        @endif
                    </div>
                </div>

                {{-- Aksi Kartu Alamat: Jadikan Utama (khusus non-utama), Edit, Hapus --}}
                <div class="pt-3 border-t border-[#F4EAE1] flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div>
                        @if(!$a->is_default)
                        <form action="{{ route('customer.addresses.default', $a->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                    class="px-3.5 py-1.5 rounded-full bg-[#FAF6F1] hover:bg-[#680B16] text-[#680B16] hover:text-white border border-[#680B16]/40 text-[11px] font-bold transition cursor-pointer">
                                Jadikan Utama
                            </button>
                        </form>
                        @else
                        <span class="text-[11px] font-semibold text-[#216E4E]">
                            <i class="fa-solid fa-circle-check mr-1"></i>Dipakai untuk checkout
                        </span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" @click="editAddress({{ $a->id }})"
                                class="px-3 py-1.5 rounded-full bg-[#F5EBE6] hover:bg-[#EFE0D9] text-[#5C4A3E] text-[11px] font-bold transition cursor-pointer">
                            <i class="fa-solid fa-pen text-[10px] mr-1"></i>Edit
                        </button>
                        <form action="{{ route('customer.addresses.delete', $a->id) }}" method="POST"
                              onsubmit="return confirm('Hapus alamat ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-full bg-red-50 hover:bg-red-100 text-red-600 text-[11px] font-bold transition cursor-pointer">
                                <i class="fa-regular fa-trash-can text-[10px] mr-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-[20px] border border-[#EFE5DC] p-6 text-center shadow-sm">
                <div class="w-12 h-12 mx-auto rounded-full bg-[#F4E9E3] text-[#680B16] flex items-center justify-center mb-3">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <p class="text-xs font-bold text-[#231012]">Belum ada alamat tersimpan</p>
                <p class="text-[11px] text-[#8E7D78] mt-1">
                    Lengkapi formulir di sebelah kiri atau klik <strong>Deteksi Lokasi Saya</strong> lalu klik <strong>Simpan Alamat</strong>.
                </p>
            </div>
            @endforelse
        </aside>

    </div>
</div>

<script>
function addressBookApp(storeUrl, defaultChecked) {
    const savedAddresses = JSON.parse(document.getElementById('addresses-data-json')?.textContent || '{}');
    const API_BASE = 'https://www.emsifa.com/api-wilayah-indonesia/api';

    return {
        storeUrl: storeUrl,
        formAction: storeUrl,
        isEdit: false,
        provinces: [],
        regencies: [],
        districts: [],
        villages: [],
        selectedProvinceId: '',
        selectedRegencyId: '',
        selectedDistrictId: '',
        selectedVillageId: '',
        loadingProvinces: false,
        loadingRegencies: false,
        loadingDistricts: false,
        loadingVillages: false,
        detectingLocation: false,
        mapStatus: 'Klik peta, geser pin, atau klik "Deteksi Lokasi Saya" untuk mengisi alamat otomatis.',
        map: null,
        marker: null,
        form: {
            recipient_name: '',
            phone: '',
            province: '',
            city: '',
            district: '',
            village: '',
            landmark: '',
            house_number: '',
            postal_code: '',
            latitude: '',
            longitude: '',
            is_default: defaultChecked,
        },

        async init() {
            this.initMap();
            await this.loadProvinces();
        },

        initMap() {
            const el = document.getElementById('addressMap');
            if (!el || typeof L === 'undefined') return;

            // Default pusat peta Indonesia (Medan / Sumatera Utara)
            const defaultLat = 3.5952;
            const defaultLng = 98.6722;

            this.map = L.map(el).setView([defaultLat, defaultLng], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(this.map);

            this.marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(this.map);

            this.marker.on('dragend', () => {
                const pos = this.marker.getLatLng();
                this.reverseGeocode(pos.lat, pos.lng);
            });

            this.map.on('click', (e) => {
                this.marker.setLatLng(e.latlng);
                this.reverseGeocode(e.latlng.lat, e.latlng.lng);
            });
        },

        formatRegionName(str) {
            if (!str) return '';
            return str.toLowerCase().replace(/\b\w/g, c => c.toUpperCase())
                .replace(/\bDki\b/g, 'DKI')
                .replace(/\bDi\b/g, 'DI');
        },

        normalizeForMatch(str) {
            return (str || '')
                .toLowerCase()
                .replace(/^(kabupaten|kab\.?|kota|provinsi|daerah khusus ibukota|daerah istimewa|kecamatan|kec\.?|kelurahan|desa)\s+/i, '')
                .replace(/north sumatra/i, 'sumatera utara')
                .replace(/west sumatra/i, 'sumatera barat')
                .replace(/south sumatra/i, 'sumatera selatan')
                .replace(/west java/i, 'jawa barat')
                .replace(/central java/i, 'jawa tengah')
                .replace(/east java/i, 'jawa timur')
                .replace(/special capital region of jakarta/i, 'dki jakarta')
                .replace(/special region of yogyakarta/i, 'di yogyakarta')
                .replace(/[^a-z0-9]/g, '');
        },

        findBestMatch(list, rawName) {
            if (!rawName || !list.length) return null;
            const target = this.normalizeForMatch(rawName);
            if (!target) return null;
            return list.find(item => this.normalizeForMatch(item.name) === target)
                || list.find(item => this.normalizeForMatch(item.name).includes(target) || target.includes(this.normalizeForMatch(item.name)))
                || null;
        },

        async loadProvinces() {
            this.loadingProvinces = true;
            try {
                const res = await fetch(`${API_BASE}/provinces.json`);
                this.provinces = await res.json();
            } catch (e) {
                this.mapStatus = 'Gagal memuat daftar provinsi Indonesia. Periksa koneksi internet.';
            }
            this.loadingProvinces = false;
        },

        async onProvinceChange(autoSkipMap = false) {
            const found = this.provinces.find(p => String(p.id) === String(this.selectedProvinceId));
            this.form.province = found ? this.formatRegionName(found.name) : '';
            this.selectedRegencyId = '';
            this.selectedDistrictId = '';
            this.selectedVillageId = '';
            this.form.city = '';
            this.form.district = '';
            this.form.village = '';
            this.regencies = [];
            this.districts = [];
            this.villages = [];

            if (!this.selectedProvinceId) return;
            this.loadingRegencies = true;
            try {
                const res = await fetch(`${API_BASE}/regencies/${this.selectedProvinceId}.json`);
                this.regencies = await res.json();
            } catch (e) {}
            this.loadingRegencies = false;
            if (!autoSkipMap && this.form.province) this.focusMapByQuery(this.form.province + ', Indonesia', 8);
        },

        async onRegencyChange(autoSkipMap = false) {
            const found = this.regencies.find(r => String(r.id) === String(this.selectedRegencyId));
            this.form.city = found ? this.formatRegionName(found.name) : '';
            this.selectedDistrictId = '';
            this.selectedVillageId = '';
            this.form.district = '';
            this.form.village = '';
            this.districts = [];
            this.villages = [];

            if (!this.selectedRegencyId) return;
            this.loadingDistricts = true;
            try {
                const res = await fetch(`${API_BASE}/districts/${this.selectedRegencyId}.json`);
                this.districts = await res.json();
            } catch (e) {}
            this.loadingDistricts = false;
            if (!autoSkipMap && this.form.city) this.focusMapByQuery(`${this.form.city}, ${this.form.province}, Indonesia`, 11);
        },

        async onDistrictChange(autoSkipMap = false) {
            const found = this.districts.find(d => String(d.id) === String(this.selectedDistrictId));
            this.form.district = found ? this.formatRegionName(found.name) : '';
            this.selectedVillageId = '';
            this.form.village = '';
            this.villages = [];

            if (!this.selectedDistrictId) return;
            this.loadingVillages = true;
            try {
                const res = await fetch(`${API_BASE}/villages/${this.selectedDistrictId}.json`);
                this.villages = await res.json();
            } catch (e) {}
            this.loadingVillages = false;
            if (!autoSkipMap && this.form.district) this.focusMapByQuery(`Kecamatan ${this.form.district}, ${this.form.city}, Indonesia`, 13);
        },

        onVillageChange(autoSkipMap = false) {
            const found = this.villages.find(v => String(v.id) === String(this.selectedVillageId));
            this.form.village = found ? this.formatRegionName(found.name) : '';
            if (!autoSkipMap && this.form.village) {
                this.focusMapByQuery(`${this.form.village}, ${this.form.district}, ${this.form.city}, Indonesia`, 15);
            }
        },

        async focusMapByQuery(query, zoomLevel) {
            try {
                const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(query)}`);
                const items = await res.json();
                if (items && items[0] && this.map && this.marker) {
                    const lat = parseFloat(items[0].lat);
                    const lon = parseFloat(items[0].lon);
                    this.map.setView([lat, lon], zoomLevel);
                    this.marker.setLatLng([lat, lon]);
                    this.form.latitude = lat;
                    this.form.longitude = lon;
                }
            } catch (e) {}
        },

        detectMyLocation() {
            if (!navigator.geolocation) {
                this.mapStatus = 'Browser Anda tidak mendukung deteksi lokasi GPS.';
                return;
            }
            this.detectingLocation = true;
            this.mapStatus = 'Mengambil koordinat GPS realtime...';

            navigator.geolocation.getCurrentPosition(
                async (pos) => {
                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;
                    if (this.map && this.marker) {
                        this.map.setView([lat, lng], 16);
                        this.marker.setLatLng([lat, lng]);
                    }
                    await this.reverseGeocode(lat, lng);
                    this.detectingLocation = false;
                },
                (err) => {
                    this.detectingLocation = false;
                    this.mapStatus = 'Izin lokasi ditolak atau GPS tidak aktif. Silakan klik titik rumah Anda langsung di peta.';
                },
                { enableHighAccuracy: true, timeout: 12000, maximumAge: 0 }
            );
        },

        async reverseGeocode(lat, lng) {
            this.form.latitude = lat;
            this.form.longitude = lng;
            this.mapStatus = 'Membaca alamat dari titik peta...';

            try {
                const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&accept-language=id`);
                const data = await res.json();
                const addr = data.address || {};

                if (addr.postcode) this.form.postal_code = addr.postcode;
                const road = addr.road || addr.neighbourhood || addr.hamlet || '';
                if (road && !this.form.landmark) this.form.landmark = road;

                this.mapStatus = data.display_name
                    ? 'Terdeteksi: ' + data.display_name
                    : 'Koordinat berhasil diperbarui.';

                // Cocokkan bertingkat ke dropdown resmi wilayah Indonesia
                const provCandidate = addr.state || addr.region || '';
                const cityCandidate = addr.city || addr.county || addr.regency || addr.municipality || '';
                const distCandidate = addr.city_district || addr.suburb || addr.district || addr.town || '';
                const villCandidate = addr.village || addr.neighbourhood || addr.quarter || addr.suburb || '';

                await this.selectRegionByNames(provCandidate, cityCandidate, distCandidate, villCandidate);
            } catch (e) {
                this.mapStatus = 'Koordinat tersimpan. Silakan lengkapi dropdown wilayah di bawah.';
            }
        },

        async selectRegionByNames(provName, cityName, distName, villName) {
            if (!this.provinces.length) await this.loadProvinces();

            const pMatch = this.findBestMatch(this.provinces, provName);
            if (!pMatch) return;
            this.selectedProvinceId = pMatch.id;
            await this.onProvinceChange(true);

            const rMatch = this.findBestMatch(this.regencies, cityName);
            if (!rMatch) return;
            this.selectedRegencyId = rMatch.id;
            await this.onRegencyChange(true);

            const dMatch = this.findBestMatch(this.districts, distName);
            if (!dMatch) return;
            this.selectedDistrictId = dMatch.id;
            await this.onDistrictChange(true);

            const vMatch = this.findBestMatch(this.villages, villName);
            if (vMatch) {
                this.selectedVillageId = vMatch.id;
                this.onVillageChange(true);
            }
        },

        async editAddress(id) {
            const a = savedAddresses[id];
            if (!a) return;
            this.isEdit = true;
            this.formAction = a.update_url;
            this.form = {
                recipient_name: a.recipient_name,
                phone: a.phone,
                province: a.province,
                city: a.city,
                district: a.district,
                village: a.village,
                landmark: a.landmark || '',
                house_number: a.house_number || '',
                postal_code: a.postal_code,
                latitude: a.latitude || '',
                longitude: a.longitude || '',
                is_default: a.is_default,
            };

            if (a.latitude && a.longitude && this.map && this.marker) {
                const lat = parseFloat(a.latitude);
                const lng = parseFloat(a.longitude);
                this.map.setView([lat, lng], 16);
                this.marker.setLatLng([lat, lng]);
            }

            await this.selectRegionByNames(a.province, a.city, a.district, a.village);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        resetForm() {
            this.isEdit = false;
            this.formAction = this.storeUrl;
            this.selectedProvinceId = '';
            this.selectedRegencyId = '';
            this.selectedDistrictId = '';
            this.selectedVillageId = '';
            this.regencies = [];
            this.districts = [];
            this.villages = [];
            this.form = {
                recipient_name: '',
                phone: '',
                province: '',
                city: '',
                district: '',
                village: '',
                landmark: '',
                house_number: '',
                postal_code: '',
                latitude: '',
                longitude: '',
                is_default: false,
            };
        }
    };
}
</script>
@endsection
