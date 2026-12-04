<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{Schema, DB};

return new class extends Migration {
    public function up(): void
    {
        Schema::create('blog_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();
            $table->string('slug', 100)->unique();
            $table->timestamps();
        });

        // Kategori awal otomatis terisi
        DB::table('blog_categories')->insert([
            ['name' => 'Perawatan', 'slug' => 'perawatan', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Panduan Ukuran', 'slug' => 'panduan-ukuran', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Inspirasi', 'slug' => 'inspirasi', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_categories');
    }
};