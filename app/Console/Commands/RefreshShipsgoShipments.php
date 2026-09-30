<?php

namespace App\Console\Commands;

use App\Models\MstTracking;
use App\Models\Settings;
use App\Services\ShipsgoTrackingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * [ShipsGo] Cron 30 menit - refresh booking yang shipsgo_id-nya sudah ada tapi status-nya
 * belum final (bukan DISCHARGED/UNTRACKED). Cuma GET + backfill (lewat ShipsgoTrackingService::fetchAndPersist,
 * logic sama persis dengan yang dipakai DashboardDbController), TIDAK ada POST create sama
 * sekali di sini - booking baru didaftarkan lewat Excel import atau Dashboard DB search, cron
 * ini cuma nyusulin data yang belum lengkap/belum final.
 */
class RefreshShipsgoShipments extends Command
{
    protected $signature = 'shipsgo:refresh';

    protected $description = 'Refresh data tracking ShipsGo untuk booking yang statusnya belum final (bukan DISCHARGED/UNTRACKED)';

    // Jeda antar booking - ShipsGo rate limit 100 req/menit company-wide (dipakai bareng
    // Dashboard DB & import Excel), fetchAndPersist pakai 2 request (detail + geojson) per
    // booking. Jeda 2 detik = maks ~60 req/menit dari cron, sisa ~40 buat user lain.
    private const DELAY_SECONDS = 2;

    // [Code review fix] Sengaja TIDAK ada guard "skip kalau status running" di sini. Kalau
    // proses ke-kill paksa (pm2 restart, deploy, OOM), catch di bawah tidak sempat jalan dan
    // flag 'running' nyangkut selamanya - semua run berikutnya ke-skip dan auto refresh mati
    // diam-diam. Pencegahan run dobel cukup lewat withoutOverlapping() di routes/console.php
    // (lock-nya ada expiry, jadi tidak bisa nyangkut permanen).
    public function handle()
    {
        // background: true - kalau kena 429, nunggu sampai jendela rate limit reset (maks 60 detik)
        $service = new ShipsgoTrackingService(background: true);
        if (!$service->hasToken()) {
            $this->error('SHIPSGO_API_TOKEN belum diisi di .env');
            return 1;
        }

        Settings::set('shipsgo_refresh_status', 'running');
        Settings::set('shipsgo_refresh_started_at', now('Asia/Jakarta')->format('Y-m-d H:i:s'));

        // Bungkus try/catch biar error di luar per-booking try/catch (misal query MstTracking
        // gagal) tetap tercatat sebagai 'failed' di Settings, buat debugging.
        try {
            return $this->runRefresh($service);
        } catch (\Throwable $e) {
            Log::error('[ShipsGo Refresh] Fatal error: ' . $e->getMessage());
            Settings::set('shipsgo_refresh_status', 'failed');
            $this->error('ShipsGo refresh gagal fatal: ' . $e->getMessage());
            return 1;
        }
    }

    private function runRefresh(ShipsgoTrackingService $service): int
    {
        $this->info('=== ShipsGo Refresh dimulai ===');

        // Target: booking yang sudah terdaftar ke ShipsGo (shipsgo_id ada) tapi status-nya
        // belum final (bukan DISCHARGED/UNTRACKED). status NULL termasuk (booking baru habis
        // di-POST, belum pernah di-GET sama sekali - status kolom masih kosong).
        // Placeholder "TBA" di-exclude juga, jaga-jaga kalau dulu sempat ke-register waktu testing.
        $targets = MstTracking::whereNotNull('shipsgo_id')
            ->whereNotIn('blnumber', MstTracking::PLACEHOLDER_BOOKING_NUMBERS)
            ->where(function ($q) {
                $q->whereNull('status')->orWhereNotIn('status', MstTracking::SHIPSGO_FINAL_STATUSES);
            })
            ->get(['blnumber', 'shipsgo_id']);

        $total = $targets->count();
        $this->info("Ditemukan {$total} booking yang perlu di-refresh.");

        if ($total === 0) {
            Settings::set('shipsgo_refresh_status', 'completed');
            Settings::set('shipsgo_refresh_summary', [
                'total' => 0, 'processed' => 0, 'failed' => 0, 'completed_at' => now('Asia/Jakarta')->format('Y-m-d H:i:s'),
            ]);
            $this->info('Tidak ada booking yang perlu di-refresh.');
            return 0;
        }

        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $processed = [];
        $failed = [];

        foreach ($targets as $index => $target) {
            try {
                $result = $service->fetchAndPersist($target->blnumber, $target->shipsgo_id);

                if ($result['ok']) {
                    $processed[] = $target->blnumber;
                } else {
                    $failed[] = $target->blnumber;
                    Log::warning("[ShipsGo Refresh] Gagal refresh {$target->blnumber}: " . ($result['error'] ?? 'unknown'));
                }
            } catch (\Exception $e) {
                $failed[] = $target->blnumber;
                Log::error("[ShipsGo Refresh] Exception refresh {$target->blnumber}: " . $e->getMessage());
            }

            $bar->advance();

            if ($index < $total - 1) {
                sleep(self::DELAY_SECONDS);
            }
        }

        $bar->finish();
        $this->newLine(2);

        $summary = [
            'total' => $total,
            'processed' => count($processed),
            'failed' => count($failed),
            'completed_at' => now('Asia/Jakarta')->format('Y-m-d H:i:s'),
        ];

        Settings::set('shipsgo_refresh_status', 'completed');
        Settings::set('shipsgo_refresh_summary', $summary);

        $this->table(['Metric', 'Count'], [
            ['Total', $summary['total']],
            ['Processed', $summary['processed']],
            ['Failed', $summary['failed']],
        ]);

        if (!empty($failed)) {
            $this->warn('Gagal: ' . implode(', ', $failed));
        }

        Log::info('[ShipsGo Refresh] Selesai', $summary);
        $this->info('=== ShipsGo Refresh selesai ===');

        return 0;
    }
}
