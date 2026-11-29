<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sliders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('short_title')->nullable();
            $table->text('description')->nullable();
            $table->string('url', 500)->nullable();
            $table->string('status', 12)->default('active'); // active | inactive
            $table->unsignedInteger('priority')->default(0);
            $table->unsignedBigInteger('image_id')->nullable();
            $table->timestamps();
        });

        Schema::create('home_banners', function (Blueprint $table) {
            $table->id();
            $table->string('position', 10)->unique(); // top | bottom
            $table->unsignedBigInteger('image_id')->nullable();
            $table->string('url', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_banners');
        Schema::dropIfExists('sliders');
    }
};
