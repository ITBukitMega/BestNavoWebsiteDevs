<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

//Jadwal otomatis, selalu tepat 2 jadwal per hari (fixed, admin cuma bisa ubah jamnya)
$enabled = \App\Models\Settings::get('auto_refresh_enabled', false);
$times   = \App\Models\Settings::get('auto_refresh_time', ['08:00', '15:00']);

// jaga2 kalau masih kesimpen format lama (1 string doang, bukan array)
if (!is_array($times)) {
    $times = [$times];
}
// Kunci ke maksimal 2 jadwal walau data lama di DB kebetulan lebih
$times = array_slice($times, 0, 2);

if ($enabled) {
    foreach ($times as $time) {
        Schedule::command('shipments:refresh')
            ->dailyAt($time)
            ->timezone('Asia/Jakarta')
            ->withoutOverlapping()
            ->onOneServer();
    }
}
