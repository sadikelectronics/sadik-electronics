<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();

            // General
            $table->string('site_name')->default('Sadik Electronics');
            $table->string('tagline')->nullable();
            $table->string('logo')->nullable();
            $table->string('footer_logo')->nullable();
            $table->string('favicon')->nullable();
            $table->unsignedSmallInteger('logo_height')->default(44);

            // Colors
            $table->string('primary_color', 9)->nullable();
            $table->string('secondary_color', 9)->nullable();
            $table->string('accent_color', 9)->nullable();

            // Header
            $table->boolean('announcement_enabled')->default(false);
            $table->string('announcement_text')->nullable();
            $table->string('announcement_link')->nullable();
            $table->string('search_placeholder')->nullable();
            $table->json('header_menu')->nullable();

            // Contact
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('working_hours')->nullable();

            // Social
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('youtube')->nullable();
            $table->string('tiktok')->nullable();
            $table->string('twitter')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('whatsapp')->nullable();

            // Footer
            $table->text('footer_about')->nullable();
            $table->json('footer_columns')->nullable();
            $table->string('copyright')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            $table->timestamps();
        });

        DB::table('site_settings')->insert([
            'site_name' => 'Sadik Electronics',
            'tagline' => 'Your trusted electronics store',
            'search_placeholder' => 'Search for products, brands and more…',
            'header_menu' => json_encode([
                ['label' => 'Home', 'url' => '/'],
            ]),
            'footer_columns' => json_encode([
                [
                    'title' => 'My Account',
                    'links' => [
                        ['label' => 'My Account', 'url' => '/account'],
                        ['label' => 'My Orders', 'url' => '/account/orders'],
                        ['label' => 'Reward Points', 'url' => '/account/rewards'],
                    ],
                ],
                [
                    'title' => 'Policies',
                    'links' => [
                        ['label' => 'Privacy Policy', 'url' => '/privacy-policy'],
                        ['label' => 'Terms & Conditions', 'url' => '/terms-and-conditions'],
                    ],
                ],
            ]),
            'copyright' => '© {year} Sadik Electronics. All rights reserved.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
