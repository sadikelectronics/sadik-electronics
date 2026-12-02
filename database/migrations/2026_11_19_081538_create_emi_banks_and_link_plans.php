<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The starter plans had no bank, so they go.
        DB::table('emi_plans')->delete();

        Schema::create('emi_banks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('logo_id')->nullable();
            $table->decimal('min_price', 12, 2)->default(0); // the bank's EMI only shows at or above this price
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::table('emi_plans', function (Blueprint $table) {
            $table->dropColumn(['min_price', 'is_active', 'sort']);
            $table->foreignId('bank_id')->after('id')->constrained('emi_banks')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('emi_plans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('bank_id');
            $table->decimal('min_price', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
        });

        Schema::dropIfExists('emi_banks');
    }
};
