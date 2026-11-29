<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('delivery_type_city', function (Blueprint $table) {
            $table->foreignId('delivery_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('city_id')->constrained()->cascadeOnDelete();
            $table->primary(['delivery_type_id', 'city_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_type_city');
    }
};
