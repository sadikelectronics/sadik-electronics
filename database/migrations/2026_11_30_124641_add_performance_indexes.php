<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'orders_status_created_at_index');
            $table->index('created_at', 'orders_created_at_index');
        });

        Schema::table('order_histories', function (Blueprint $table) {
            $table->index(['order_id', 'created_at'], 'order_histories_order_id_created_at_index');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index(['status', 'id'], 'products_status_id_index');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_status_created_at_index');
            $table->dropIndex('orders_created_at_index');
        });

        Schema::table('order_histories', function (Blueprint $table) {
            $table->dropIndex('order_histories_order_id_created_at_index');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_status_id_index');
        });
    }
};
