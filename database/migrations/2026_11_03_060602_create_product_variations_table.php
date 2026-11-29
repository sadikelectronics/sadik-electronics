<?php

use Awcodes\Curator\Models\Media;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $mediaTable = (new Media)->getTable();

        Schema::table('products', function (Blueprint $table) {
            $table->json('attribute_terms')->nullable()->after('gallery');
        });

        Schema::create('product_variations', function (Blueprint $table) use ($mediaTable) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->json('term_ids')->nullable();
            $table->string('sku')->nullable()->unique();
            $table->decimal('regular_price', 12, 2)->nullable();
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->string('stock_status')->default('in_stock');
            $table->unsignedInteger('stock_count')->default(0);
            $table->foreignId('image_id')->nullable()->constrained($mediaTable)->nullOnDelete();
            $table->boolean('is_default')->default(false);
            $table->string('color_name')->nullable();
            $table->string('color_code')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variations');

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('attribute_terms');
        });
    }
};
