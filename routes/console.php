<?php

use App\Models\Settings;
use Carbon\Carbon;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Jadwal otomatis, selalu tepat 2 jadwal per hari (fixed, admin cuma bisa ubah jamnya).
Schedule::call(function () {
    if (!Settings::get('auto_refresh_enabled', false)) {
        return;
    }

    $times = Settings::get('auto_refresh_time', ['08:00', '15:00']);
    if (!is_array($times)) {
        $times = [$times];
    }
    // Kunci ke maksimal 2 jadwal walau data lama di DB kebetulan lebih
    $times = array_slice($times, 0, 2);

    $nowHm = Carbon::now('Asia/Jakarta')->format('H:i');

    if (in_array($nowHm, $times, true)) {
        Artisan::call('shipments:refresh');
    }
})
    ->name('auto-refresh-shipments-scheduler')
    ->everyMinute()
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping()
    ->onOneServer();
