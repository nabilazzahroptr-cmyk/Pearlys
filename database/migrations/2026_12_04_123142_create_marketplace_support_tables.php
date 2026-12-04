<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 12. Ulasan Produk (Foto/Video)
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->tinyInteger('rating')->default(5);
            $table->text('comment');
            $table->string('media_path')->nullable();
            $table->string('media_type')->nullable(); // image / video
            $table->timestamps();
        });

        // 13. Pengajuan Retur / Komplain Produk
        Schema::create('order_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['return', 'refund', 'damage'])->default('return');
            $table->text('reason');
            $table->string('media_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        // 14. Pengaduan & Pusat Bantuan Customer
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('store_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('type', ['complaint', 'help'])->default('help');
            $table->string('subject');
            $table->text('message');
            $table->string('media_path')->nullable();
            $table->enum('status', ['open', 'in_progress', 'resolved'])->default('open');
            $table->text('admin_reply')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
        });

        // 15. Peringatan Super Admin ke Reseller + Klarifikasi
        Schema::create('warnings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('complaint_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('level', ['ringan', 'sedang', 'berat'])->default('ringan');
            $table->string('category');
            $table->string('title');
            $table->text('detail');
            $table->date('deadline_date');
            $table->text('clarification_text')->nullable();
            $table->string('clarification_photo')->nullable();
            $table->enum('status', ['sent', 'clarified', 'resolved'])->default('sent');
            $table->text('admin_action_note')->nullable();
            $table->timestamps();
        });

        // 16. Blog Artikel
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->text('excerpt');
            $table->longText('content');
            $table->boolean('is_published')->default(true);
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        // 17. Notifikasi Sistem
        Schema::create('app_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type')->default('info');
            $table->string('title');
            $table->text('message');
            $table->string('link')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_notifications');
        Schema::dropIfExists('blogs');
        Schema::dropIfExists('warnings');
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('order_claims');
        Schema::dropIfExists('reviews');
    }
};