<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emi_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('months');
            $table->decimal('interest_percent', 5, 2)->default(0); // for the whole plan, not per month
            $table->decimal('min_price', 12, 2)->default(0);        // plan shows only at or above this price
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        // Starter plans. Edit or remove them later from the admin.
        $now = now();

        DB::table('emi_plans')->insert([
            ['months' => 3, 'interest_percent' => 0, 'min_price' => 10000, 'is_active' => true, 'sort' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['months' => 6, 'interest_percent' => 5, 'min_price' => 10000, 'is_active' => true, 'sort' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['months' => 12, 'interest_percent' => 10, 'min_price' => 10000, 'is_active' => true, 'sort' => 3, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('emi_plans');
    }
};
