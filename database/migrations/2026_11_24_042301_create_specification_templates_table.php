<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specification_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->json('groups')->nullable();
            $table->timestamps();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('specification_template_id')
                ->nullable()
                ->constrained('specification_templates')
                ->nullOnDelete();
            $table->json('specifications')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('specification_template_id');
            $table->dropColumn('specifications');
        });

        Schema::dropIfExists('specification_templates');
    }
};
