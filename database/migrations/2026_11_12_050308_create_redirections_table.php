<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('redirections', function (Blueprint $table) {
            $table->id();
            $table->string('source_url', 500)->unique();
            $table->text('destination_url');
            $table->unsignedSmallInteger('type')->default(301);
            $table->string('status', 12)->default('active'); // active | deactivate
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('redirections');
    }
};
