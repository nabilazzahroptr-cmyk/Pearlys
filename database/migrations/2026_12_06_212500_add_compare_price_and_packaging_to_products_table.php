<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'compare_price')) {
                $table->unsignedBigInteger('compare_price')->nullable()->after('price');
            }
            if (!Schema::hasColumn('products', 'packaging')) {
                $table->string('packaging', 160)->nullable()->after('certificate_code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $cols = array_filter(['compare_price', 'packaging'], fn($c) => Schema::hasColumn('products', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
