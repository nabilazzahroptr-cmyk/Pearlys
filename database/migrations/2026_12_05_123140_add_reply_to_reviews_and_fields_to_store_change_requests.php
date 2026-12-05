<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->text('seller_reply')->nullable()->after('media_type');
            $table->timestamp('replied_at')->nullable()->after('seller_reply');
        });

        Schema::table('store_change_requests', function (Blueprint $table) {
            $table->string('new_business_name')->nullable()->after('user_id');
            $table->string('new_category_name')->nullable()->after('new_store_name');
            $table->string('new_province')->nullable()->after('new_phone');
            $table->string('new_city')->nullable()->after('new_province');
            $table->string('supporting_doc')->nullable()->after('reason');
        });
    }

    public function down(): void
    {
        Schema::table('reviews', fn(Blueprint $t) => $t->dropColumn(['seller_reply', 'replied_at']));
        Schema::table('store_change_requests', fn(Blueprint $t) => $t->dropColumn([
            'new_business_name', 'new_category_name', 'new_province', 'new_city', 'supporting_doc'
        ]));
    }
};