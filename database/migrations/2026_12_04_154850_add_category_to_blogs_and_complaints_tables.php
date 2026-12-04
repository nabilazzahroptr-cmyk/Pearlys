<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->string('category', 60)->default('Perawatan')->after('slug');
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->string('category', 80)->default('Sengketa Transaksi')->after('type');
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn('category');
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};