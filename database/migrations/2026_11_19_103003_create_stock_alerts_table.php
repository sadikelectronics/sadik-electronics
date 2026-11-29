<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('variation_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('contact', 190);          // email or phone, as the customer typed it
            $table->string('contact_type', 10);      // email | phone
            $table->timestamp('notified_at')->nullable();
            $table->timestamps();

            $table->index(['product_id', 'variation_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_alerts');
    }
};
