<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->boolean('is_open')->default(true)->after('status');
            $table->string('active_couriers')->default('JNE Reguler, J&T Express, SiCepat REG')->after('is_open');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('sku', 40)->nullable()->after('slug');
        });

        // Pengajuan Perubahan Informasi Toko dari Reseller ke SuperAdmin
        Schema::create('store_change_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('new_store_name');
            $table->string('new_owner_name');
            $table->string('new_phone', 25);
            $table->text('new_address');
            $table->text('reason')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_change_requests');
        Schema::table('products', fn(Blueprint $t) => $t->dropColumn('sku'));
        Schema::table('stores', fn(Blueprint $t) => $t->dropColumn(['is_open', 'active_couriers']));
    }
};