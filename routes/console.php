<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

$rebuildFeeds = function () {
    Artisan::call('feeds:generate'); // meta.xml, google.xml
    Artisan::call('feeds:tiktok');   // tiktok.csv
};

// Product feeds: full rebuild every 12 hours (01:00 and 13:00 Dhaka time).
Schedule::call($rebuildFeeds)
    ->name('feeds-full-rebuild')
    ->twiceDaily(1, 13)
    ->timezone('Asia/Dhaka')
    ->withoutOverlapping();

// Product feeds: rebuild within 10 minutes after a product or variation was changed.
Schedule::call($rebuildFeeds)
    ->name('feeds-dirty-rebuild')
    ->everyTenMinutes()
    ->when(fn () => Cache::pull('feeds.dirty', false))
    ->withoutOverlapping();

// Database + uploads backup: clean old ones first, then back up (Dhaka time).
Schedule::command('backup:clean')->dailyAt('01:30')->timezone('Asia/Dhaka');
Schedule::command('backup:run')->dailyAt('02:00')->timezone('Asia/Dhaka');
Schedule::command('summary:daily')->dailyAt('08:00')->timezone('Asia/Dhaka');
