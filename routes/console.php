<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// [ShipsGo] Scheduler SeaRates lama (auto-refresh-shipments-scheduler, 2x sehari jam
// 08:00/15:00 via Settings auto_refresh_enabled) sudah dihapus - tracking sekarang full
// ShipsGo. Command shipments:refresh-nya sendiri masih ada kalau perlu dijalankan manual.

// [ShipsGo] Refresh tracking tiap 30 menit - buat booking yang sudah terdaftar (shipsgo_id
// ada) tapi status-nya belum final (DISCHARGED).
// withoutOverlapping(55): lock expired setelah 55 menit. Lebih dari 30 menit supaya run yang
// lama (booking banyak) tidak ditumpuk run berikutnya; tapi tetap ada expiry, jadi kalau proses
// ke-kill paksa (pm2 restart/deploy) paling cuma 1 jadwal yang ke-skip, tidak nyangkut
// selamanya (default Laravel 24 jam).
Schedule::command('shipsgo:refresh')
    ->name('shipsgo-refresh-scheduler')
    ->everyThirtyMinutes()
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping(55)
    ->onOneServer();
