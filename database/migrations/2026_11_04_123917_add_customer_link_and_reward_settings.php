<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('code')
                ->constrained('customers')->nullOnDelete();
        });

        Schema::create('reward_settings', function (Blueprint $table) {
            $table->id();
            $table->decimal('taka_per_point', 10, 2)->default(1);
            $table->decimal('purchase_per_point', 10, 2)->default(100);
            $table->decimal('min_redeem_points', 10, 2)->default(0);
            $table->timestamps();
        });

        DB::table('reward_settings')->insert([
            'taka_per_point' => 1,
            'purchase_per_point' => 100,
            'min_redeem_points' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('reward_settings');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('customer_id');
        });
    }
};
