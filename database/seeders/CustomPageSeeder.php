<?php

namespace Database\Seeders;

use App\Models\CustomPage;
use Illuminate\Database\Seeder;

class CustomPageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            ['slug' => 'privacy-policy', 'title' => 'Privacy Policy'],
            ['slug' => 'terms-and-conditions', 'title' => 'Terms & Conditions'],
        ];

        foreach ($pages as $page) {
            CustomPage::firstOrCreate(
                ['slug' => $page['slug']],
                [
                    'title' => $page['title'],
                    'seo_title' => $page['title'] . ' — Sadik Electronics',
                    'content' => '<p>This page has not been written yet. Open the admin, go to <strong>Custom Page</strong>, edit <strong>'
                        . e($page['title']) . '</strong> and paste your text here.</p>',
                ]
            );
        }
    }
}
