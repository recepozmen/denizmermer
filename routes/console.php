<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('ai:cleanup')->hourly();

Artisan::command('design-inquiries:cleanup', function () {
    \App\Models\DesignInquiry::purgeExpiredImages();
    $this->info('Süresi dolan tasarım teklif görselleri temizlendi.');
});
Schedule::command('design-inquiries:cleanup')->hourly();
Schedule::command('site:optimize-images')->dailyAt('03:30')->withoutOverlapping();
