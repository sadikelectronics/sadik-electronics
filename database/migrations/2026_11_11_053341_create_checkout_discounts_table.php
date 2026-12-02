<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checkout_discounts', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('type', 20)->default('flat'); // flat | percentage
            $table->decimal('amount', 12, 2);
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->json('product_ids')->nullable();
            $table->json('category_ids')->nullable();
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'checkout_discount')) {
                $table->decimal('checkout_discount', 12, 2)->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checkout_discounts');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('checkout_discount');
        });
    }
};
