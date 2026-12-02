<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Old values were file paths from the plain uploader: clear them first.
        DB::table('site_settings')->update(['product_banner' => null]);

        Schema::table('site_settings', function (Blueprint $table) {
            $table->unsignedBigInteger('product_banner')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('product_banner')->nullable()->change();
        });
    }
};
