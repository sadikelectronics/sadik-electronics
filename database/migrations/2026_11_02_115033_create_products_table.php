<?php

use Awcodes\Curator\Models\Media;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $mediaTable = (new Media)->getTable();

        Schema::create('products', function (Blueprint $table) use ($mediaTable) {
            $table->id();
            $table->foreignId('brand_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('youtube_url')->nullable();
            $table->json('breadcrumbs')->nullable();
            $table->string('product_type')->default('simple');
            $table->decimal('regular_price', 12, 2)->nullable();
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->string('sku')->nullable()->unique();
            $table->string('stock_status')->default('in_stock');
            $table->unsignedInteger('stock_count')->default(0);
            $table->longText('description')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->longText('warranty_description')->nullable();
            $table->foreignId('image_id')->nullable()->constrained($mediaTable)->nullOnDelete();
            $table->string('status')->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
