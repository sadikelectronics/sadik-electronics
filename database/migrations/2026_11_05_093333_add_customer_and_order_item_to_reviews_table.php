<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('product_id')
                ->constrained('customers')->nullOnDelete();
            $table->foreignId('order_item_id')->nullable()->after('customer_id')
                ->constrained('order_items')->nullOnDelete();
            $table->unique('order_item_id');
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropUnique(['order_item_id']);
            $table->dropConstrainedForeignId('order_item_id');
            $table->dropConstrainedForeignId('customer_id');
        });
    }
};
