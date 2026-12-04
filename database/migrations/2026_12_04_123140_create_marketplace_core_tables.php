<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Toko / UMKM Reseller
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('business_name');
            $table->string('store_name');
            $table->string('category_name');
            $table->string('phone', 20);
            $table->string('province');
            $table->string('city');
            $table->text('description')->nullable();
            $table->text('address');
            $table->string('logo')->nullable();
            $table->string('ktp_photo')->nullable();
            $table->string('store_photo')->nullable();
            $table->string('business_doc')->nullable();
            $table->string('other_doc')->nullable();
            $table->enum('status', ['pending', 'revision', 'approved', 'rejected', 'inactive'])->default('pending');
            $table->text('status_reason')->nullable();
            $table->decimal('rating_avg', 3, 2)->default(5.00);
            $table->timestamps();
        });

        // 2. Kategori Perhiasan
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->decimal('custom_commission', 5, 2)->nullable(); // % komisi khusus
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('show_in_catalog')->default(true);
            $table->timestamps();
        });

        // 3. Produk Perhiasan
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('material')->default('Emas 18K'); // Emas 24K, 18K, Perak 925, Berlian, Mutiara
            $table->string('purity_karat')->nullable();      // Misal: 75% / 18K
            $table->decimal('weight_gram', 8, 2)->default(1.00);
            $table->string('size_spec')->nullable();         // Misal: Ring 14 / Panjang 45cm
            $table->string('certificate_code')->nullable();  // Sertifikat Keaslian
            $table->unsignedBigInteger('price');
            $table->integer('stock')->default(0);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sold_count')->default(0);
            $table->timestamps();
        });

        // 4. Pengaturan Global Marketplace (Komisi, Pajak, Tentang Kami)
        Schema::create('marketplace_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketplace_settings');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('stores');
    }
};