<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, MarketplaceSetting};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pengaturan Default Marketplace
        MarketplaceSetting::setVal('commission_rate', '5');
        MarketplaceSetting::setVal('tax_rate', '11');
        MarketplaceSetting::setVal('about_us', 'Pearlys Marketplace adalah platform jual beli perhiasan UMKM terpercaya di Indonesia. Setiap toko telah melalui proses verifikasi dokumen resmi dan setiap perhiasan dilengkapi jaminan kadar serta asuransi pengiriman.');

        // Akun Super Admin Utama
        User::updateOrCreate(
            ['email' => 'admin@pearlys.com'],
            [
                'name'              => 'SuperAdmin Pearlys',
                'phone'             => '081100001111',
                'password'          => Hash::make('password'),
                'role'              => 'superadmin',
                'notif_preferences' => ['umkm' => true, 'complaint' => true, 'voucher' => true],
            ]
        );
    }
}