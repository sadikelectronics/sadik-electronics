<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('chat_associates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('image_id')->nullable();
            $table->string('phone', 30);
            $table->string('status', 12)->default('active'); // active | inactive
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('chat_numbers', function (Blueprint $table) {
            $table->id();
            $table->string('phone', 30);
            $table->string('status', 12)->default('active');
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_numbers');
        Schema::dropIfExists('chat_associates');
    }
};
