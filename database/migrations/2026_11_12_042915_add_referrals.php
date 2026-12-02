<?php

use App\Models\RewardSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            if (! Schema::hasColumn('customers', 'referral_code')) {
                $table->string('referral_code', 12)->nullable()->unique();
            }
            if (! Schema::hasColumn('customers', 'referred_by')) {
                $table->unsignedBigInteger('referred_by')->nullable()->index();
            }
        });

        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('referrer_id')->index();
            $table->unsignedBigInteger('referred_id')->unique();
            $table->unsignedInteger('points')->default(0);
            $table->timestamps();
        });

        $settings = (new RewardSetting)->getTable();

        if (Schema::hasTable($settings) && ! Schema::hasColumn($settings, 'referral_points')) {
            Schema::table($settings, function (Blueprint $table) {
                $table->unsignedInteger('referral_points')->default(50);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('referrals');

        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['referral_code', 'referred_by']);
        });
    }
};
