<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\{User, Store, Category, Product, Voucher, Blog, Address, MarketplaceSetting, AppNotification};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pengaturan Default Marketplace
        MarketplaceSetting::setVal('commission_rate', '5'); // 5%
        MarketplaceSetting::setVal('tax_rate', '11');       // 11% PPN
        MarketplaceSetting::setVal('about_us', 'AuraGold Marketplace adalah platform jual beli perhiasan UMKM terpercaya di Indonesia. Setiap toko telah melalui proses verifikasi dokumen resmi dan setiap perhiasan dilengkapi jaminan kadar serta asuransi pengiriman.');

        // 1. Akun Super Admin
        $admin = User::create([
            'name' => 'Super Admin AuraGold',
            'email' => 'admin@auragold.com',
            'phone' => '081100001111',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
            'notif_preferences' => ['umkm' => true, 'complaint' => true, 'voucher' => true],
        ]);

        // 2. Akun Reseller Aktif (Disetujui)
        $reseller = User::create([
            'name' => 'Rina Permata',
            'email' => 'reseller@auragold.com',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'role' => 'reseller',
        ]);

        $store = Store::create([
            'user_id' => $reseller->id,
            'business_name' => 'CV Permata Nusantara UMKM',
            'store_name' => 'Permata Nusantara Jewelry',
            'category_name' => 'Perhiasan Emas & Berlian',
            'phone' => '081234567890',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Selatan',
            'description' => 'Pengrajin perhiasan emas 18K, 24K, dan berlian bersertifikat resmi sejak 2018.',
            'address' => 'Jl. Kemang Raya No. 88, Jakarta Selatan',
            'status' => 'approved',
            'rating_avg' => 4.9,
        ]);

        // 3. Akun Calon Reseller (Menunggu Verifikasi untuk Demo SuperAdmin)
        $pendingUser = User::create([
            'name' => 'Budi Santoso',
            'email' => 'calonreseller@auragold.com',
            'phone' => '081998877665',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        Store::create([
            'user_id' => $pendingUser->id,
            'business_name' => 'UD Mutiara Lombok Asli',
            'store_name' => 'Lombok Pearl Boutique',
            'category_name' => 'Mutiara Laut',
            'phone' => '081998877665',
            'province' => 'Nusa Tenggara Barat',
            'city' => 'Mataram',
            'description' => 'Menjual mutiara laut asli budidaya pengrajin UMKM Lombok.',
            'address' => 'Jl. Pejanggik No. 12, Mataram',
            'status' => 'pending',
        ]);

        // 4. Akun Customer
        $customer = User::create([
            'name' => 'Siti Aisyah',
            'email' => 'customer@auragold.com',
            'phone' => '085678901234',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        Address::create([
            'user_id' => $customer->id,
            'recipient_name' => 'Siti Aisyah',
            'phone' => '085678901234',
            'province' => 'Jawa Barat',
            'city' => 'Kota Bandung',
            'district' => 'Coblong',
            'village' => 'Dago',
            'landmark' => 'Dekat Taman Dago',
            'house_number' => 'No. 24A',
            'postal_code' => '40135',
            'is_default' => true,
        ]);

        // 5. Kategori Perhiasan
        $categories = [
            ['name' => 'Cincin Emas & Berlian', 'custom_commission' => 5.0, 'description' => 'Cincin tunangan, pernikahan, dan harian kadar 18K-24K'],
            ['name' => 'Kalung & Liontin', 'custom_commission' => 4.5, 'description' => 'Kalung elegan rantai emas, mutiara, dan batu mulia'],
            ['name' => 'Gelang & Bangle', 'custom_commission' => 5.0, 'description' => 'Gelang serut, bangle, dan rantai emas modern'],
            ['name' => 'Anting & Giwang', 'custom_commission' => 4.0, 'description' => 'Anting gantung, stud berlian, dan perak 925'],
            ['name' => 'Logam Mulia & Set', 'custom_commission' => 2.5, 'description' => 'Emas batangan bersertifikat dan set seserahan'],
        ];

        $catModels = [];
        foreach ($categories as $c) {
            $catModels[] = Category::create([
                'name' => $c['name'],
                'slug' => Str::slug($c['name']),
                'custom_commission' => $c['custom_commission'],
                'description' => $c['description'],
                'is_active' => true,
                'show_in_catalog' => true,
            ]);
        }

        // 6. Produk Perhiasan Demo
        $products = [
            ['cat' => 0, 'name' => 'Cincin Solitaire Berlian Aurora 18K', 'material' => 'Emas Putih 18K & Berlian', 'purity' => '75% (18K)', 'weight' => 3.25, 'size' => 'Ring 12 / 14 / 16', 'cert' => 'GIA-AUR-202601', 'price' => 6850000, 'stock' => 8, 'sold' => 14],
            ['cat' => 1, 'name' => 'Kalung Liontin Mutiara South Sea Emas 22K', 'material' => 'Emas Kuning 22K & Mutiara', 'purity' => '91.6% (22K)', 'weight' => 5.40, 'size' => 'Panjang 45 cm', 'cert' => 'SNI-PMN-8821', 'price' => 8450000, 'stock' => 5, 'sold' => 9],
            ['cat' => 2, 'name' => 'Gelang Bangle Classic Rose Gold 18K', 'material' => 'Rose Gold 18K', 'purity' => '75% (18K)', 'weight' => 6.10, 'size' => 'Diameter 5.8 cm', 'cert' => 'SNI-PMN-7712', 'price' => 7200000, 'stock' => 3, 'sold' => 19],
            ['cat' => 3, 'name' => 'Anting Giwang Diamond Stud Minimalist', 'material' => 'Emas Putih 18K', 'purity' => '75% (18K)', 'weight' => 1.85, 'size' => '0.25 Carat', 'cert' => 'GIA-STD-4410', 'price' => 3450000, 'stock' => 12, 'sold' => 27],
            ['cat' => 4, 'name' => 'Set Perhiasan Seserahan Royal Gold 24K', 'material' => 'Emas Murni 24K', 'purity' => '99.9% (24K)', 'weight' => 15.00, 'size' => 'Full Set (Kalung+Cincin+Anting)', 'cert' => 'LM-ROY-9901', 'price' => 21500000, 'stock' => 2, 'sold' => 6],
            ['cat' => 0, 'name' => 'Cincin Perak 925 Lapis Emas Safir Biru', 'material' => 'Perak Sterling 925', 'purity' => '92.5% Silver', 'weight' => 4.20, 'size' => 'Ring 14', 'cert' => 'UMKM-SLV-312', 'price' => 950000, 'stock' => 18, 'sold' => 41],
        ];

        foreach ($products as $p) {
            Product::create([
                'store_id' => $store->id,
                'category_id' => $catModels[$p['cat']]->id,
                'name' => $p['name'],
                'slug' => Str::slug($p['name']) . '-' . rand(100, 999),
                'material' => $p['material'],
                'purity_karat' => $p['purity'],
                'weight_gram' => $p['weight'],
                'size_spec' => $p['size'],
                'certificate_code' => $p['cert'],
                'price' => $p['price'],
                'stock' => $p['stock'],
                'sold_count' => $p['sold'],
                'description' => "Perhiasan {$p['name']} buatan pengrajin UMKM terverifikasi. Dilengkapi kotak beludru mewah, nota resmi toko, dan sertifikat keaslian {$p['cert']}.",
            ]);
        }

        // 7. Voucher Marketplace (SuperAdmin) & Voucher Toko (Reseller)
        Voucher::create([
            'store_id' => null,
            'code' => 'AURAGOLD100',
            'name' => 'Promo Kemilau Marketplace Rp 100.000',
            'discount_type' => 'fixed',
            'discount_value' => 100000,
            'min_purchase' => 1500000,
            'quota' => 50,
            'scope' => 'Skala Marketplace (Semua Toko)',
            'start_date' => now()->subDays(1),
            'end_date' => now()->addMonths(3),
        ]);

        Voucher::create([
            'store_id' => $store->id,
            'code' => 'PERMATA5',
            'name' => 'Diskon 5% Khusus Permata Nusantara',
            'discount_type' => 'percent',
            'discount_value' => 5,
            'min_purchase' => 1000000,
            'quota' => 30,
            'scope' => 'Khusus Toko Permata Nusantara',
            'start_date' => now()->subDays(1),
            'end_date' => now()->addMonths(2),
        ]);

        // 8. Artikel Blog
        Blog::create([
            'title' => 'Tips Membedakan Emas 18K dan 24K Sebelum Membeli Perhiasan',
            'slug' => 'tips-membedakan-emas-18k-dan-24k',
            'excerpt' => 'Kenali perbedaan kadar, ketahanan, dan kecocokan emas 18K vs 24K untuk penggunaan harian maupun investasi.',
            'content' => "Emas 24K memiliki kemurnian hingga 99,9% sehingga berwarna kuning pekat dan sangat cocok untuk investasi. Namun sifatnya lebih lunak. Sementara emas 18K (kadar 75%) dicampur dengan logam lain agar jauh lebih kuat untuk mengikat berlian dan nyaman dipakai sehari-hari.\n\nPastikan selalu membeli dari toko UMKM terverifikasi di AuraGold Marketplace yang menyertakan kode sertifikat keaslian.",
            'author_id' => $admin->id,
        ]);

        Blog::create([
            'title' => 'Cara Merawat Perhiasan Berlian dan Mutiara Agar Tetap Berkilau',
            'slug' => 'cara-merawat-perhiasan-berlian-dan-mutiara',
            'excerpt' => 'Panduan praktis membersihkan dan menyimpan koleksi perhiasan kesayangan Anda di rumah.',
            'content' => "Hindari menyemprotkan parfum secara langsung ke permukaan mutiara dan emas. Setelah digunakan, lap lembut menggunakan kain microfiber kering dan simpan terpisah dalam kotak beludru agar tidak saling menggores.",
            'author_id' => $admin->id,
        ]);

        // Notifikasi Awal untuk SuperAdmin
        AppNotification::send($admin->id, 'Pendaftaran UMKM Baru', 'UD Mutiara Lombok Asli menunggu verifikasi dokumen.', 'umkm', '/superadmin/umkm');
    }
}