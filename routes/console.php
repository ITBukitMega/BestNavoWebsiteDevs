<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

//Jadwal otomatis
$enabled = \App\Models\Settings::get('auto_refresh_enabled', false);
$time = \App\Models\Settings::get('auto_refresh_time', '09:00');

if ($enabled) {
    Schedule::command('shipments:refresh')
        ->dailyAt($time)
        ->timezone('Asia/Jakarta')
        ->withoutOverlapping()
        ->onOneServer();
}
