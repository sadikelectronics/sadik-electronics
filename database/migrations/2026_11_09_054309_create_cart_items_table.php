<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->index();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('variation_id')->default(0);
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedBigInteger('installation_id')->nullable();
            $table->timestamps();

            $table->unique(['customer_id', 'product_id', 'variation_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
