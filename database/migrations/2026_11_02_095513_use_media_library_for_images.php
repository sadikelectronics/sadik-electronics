<?php

use Awcodes\Curator\Models\Media;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $mediaTable = (new Media)->getTable();

        foreach (['categories', 'brands'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn(['logo', 'banner']);
            });

            Schema::table($tableName, function (Blueprint $table) use ($mediaTable) {
                $table->foreignId('logo_id')->nullable()->constrained($mediaTable)->nullOnDelete();
                $table->foreignId('banner_id')->nullable()->constrained($mediaTable)->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach (['categories', 'brands'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropConstrainedForeignId('logo_id');
                $table->dropConstrainedForeignId('banner_id');
            });

            Schema::table($tableName, function (Blueprint $table) {
                $table->string('logo')->nullable();
                $table->string('banner')->nullable();
            });
        }
    }
};
