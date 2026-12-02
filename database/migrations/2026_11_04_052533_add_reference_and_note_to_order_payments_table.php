<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_payments', function (Blueprint $table) {
            if (! Schema::hasColumn('order_payments', 'reference')) {
                $table->string('reference')->nullable()->after('label');
            }

            if (! Schema::hasColumn('order_payments', 'note')) {
                $table->text('note')->nullable()->after('reference');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_payments', function (Blueprint $table) {
            $table->dropColumn(['reference', 'note']);
        });
    }
};
