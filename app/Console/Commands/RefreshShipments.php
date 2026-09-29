<?php

namespace App\Console\Commands;

use App\Models\Settings;
use App\Models\MstTracking;
use App\Models\API_Container;
use App\Models\API_Events;
use App\Models\API_Locations;
use App\Models\API_Route;
use App\Models\API_Vessel;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class RefreshShipments extends Command
{
    // FIXED: Gunakan API KEY yang sama dengan manual refresh
    private const API_KEY = 'K-829DE0E6-4A19-4555-B774-7E88FCA5C640';
    private const API_URL = 'https://tracking.searates.com/tracking';
    private const TIMEOUT = 300; // 300 seconds as recommended
    private const RATE_LIMIT_REQUESTS = 100; // 100 requests
    private const RATE_LIMIT_WINDOW = 20; // per 20 seconds
    
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'shipments:refresh {--force : Force refresh even if already running}';

    /**
     * The console command description.
     */
    protected $description = 'Refresh shipment tracking data from API';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $startTime = Carbon::now('Asia/Jakarta');
        
        // Check if already running (unless forced)
        if (!$this->option('force')) {
            $currentStatus = Settings::get('last_refresh_status', 'pending');
            if ($currentStatus === 'running') {
                $this->error('Refresh is already running!');
                return 1;
            }
        }

        // Set status to running
        Settings::set('last_refresh_status', 'running');
        Settings::set('last_refresh_at', $startTime->format('Y-m-d H:i:s'));
        
        $this->info("=== Starting Shipment Refresh ===");
        $this->info("Start time: " . $startTime->format('Y-m-d H:i:s'));

        // Get all BL numbers that need refresh (FIXED query)
        // [ShipsGo] whereNull('shipsgo_id') WAJIB ADA - booking yang sudah ber-shipsgo_id
        // ditangani cron shipsgo:refresh (RefreshShipsgoShipments), BUKAN command ini lagi.
        // updateTrackingData() di bawah delete()+create() ulang row MstTracking tanpa
        // shipsgo_id, jadi kalau tidak di-exclude di sini, booking ShipsGo yang statusnya
        // masih SeaRates-incompatible (bukan literal "DELIVERED") bakal ke-unlink diam-diam
        // dari ShipsGo tiap command ini jalan.
        $blNumbers = MstTracking::select('blnumber')
            ->whereNull('shipsgo_id')
            ->where(function($query) {
                $query->where('status', '!=', 'DELIVERED')
                      ->orWhereNull('status');
            })
            ->pluck('blnumber')
            ->unique()
            ->values()
            ->toArray();

        $totalFound = count($blNumbers);

        if (empty($blNumbers)) {
            $this->info("No shipments need refresh");
            
            // FIXED: Gunakan struktur summary yang sama dengan manual refresh
            $summary = [
                'total' => 0,
                'processed' => 0,
                'failed' => 0,
                'duration' => '0s',
                'completed_at' => Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s'),
                'message' => 'No shipments require refresh'
            ];

            Settings::set('last_refresh_status', 'completed');
            Settings::set('last_refresh_summary', $summary);
            return 0;
        }

        // Limit concurrent refresh
        $maxConcurrent = Settings::get('max_concurrent_refresh', 100);
        $blNumbersToProcess = array_slice($blNumbers, 0, $maxConcurrent);
        $skipped = $totalFound - count($blNumbersToProcess);

        $this->info("Found {$totalFound} shipments total");
        $this->info("Processing {$maxConcurrent} shipments");
        if ($skipped > 0) {
            $this->warn("Skipping {$skipped} shipments (will be processed in next run)");
        }

        // Create progress bar
        $bar = $this->output->createProgressBar(count($blNumbersToProcess));
        $bar->start();

        // Process refresh
        $results = $this->processApiRefresh($blNumbersToProcess, $bar);

        $bar->finish();
        $this->newLine(2);

        $endTime = Carbon::now('Asia/Jakarta');
        $duration = $endTime->diffInSeconds($startTime);

        // FIXED: Gunakan struktur summary yang sama dengan manual refresh
        $summary = [
            'total' => $totalFound,  // CHANGED: dari 'total_found' jadi 'total'
            'processed' => count($results['processed']),
            'failed' => count($results['failed']),
            'duration' => $duration . 's',  // CHANGED: dari 'duration_seconds' jadi 'duration'
            'completed_at' => $endTime->format('Y-m-d H:i:s'),  // ADDED: untuk konsistensi
        ];

        // Update settings
        Settings::set('last_refresh_status', 'completed');  // CHANGED: dari 'success' jadi 'completed'
        Settings::set('last_refresh_summary', $summary);

        $this->info("=== Refresh Completed ===");
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Found', $summary['total']],
                ['Processed', count($blNumbersToProcess)],
                ['Success', $summary['processed']],
                ['Failed', $summary['failed']],
                ['Skipped', $skipped],
                ['Duration', $summary['duration']],
            ]
        );

        Log::info("Scheduled API Refresh Completed", $summary);

        return 0;
    }

    /**
     * Process API refresh dengan rate limiting yang tepat (100 req/20s)
     */
    private function processApiRefresh(array $blNumbers, $bar)
    {
        $results = [
            'processed' => [],
            'failed' => [],
        ];

        // Calculate delay: 100 requests per 20 seconds = 5 requests/second = 0.2s between requests
        $delayMicroseconds = 200000; // 0.2 seconds in microseconds
        
        // Track rate limiting window
        $windowStart = microtime(true);
        $requestsInWindow = 0;

        foreach ($blNumbers as $index => $blNumber) {
            try {
                // Check rate limit window (reset every 20 seconds)
                $currentTime = microtime(true);
                $windowElapsed = $currentTime - $windowStart;
                
                if ($windowElapsed >= self::RATE_LIMIT_WINDOW) {
                    // Reset window
                    $windowStart = $currentTime;
                    $requestsInWindow = 0;
                }

                // If we've hit 100 requests in current window, wait
                if ($requestsInWindow >= self::RATE_LIMIT_REQUESTS) {
                    $waitTime = self::RATE_LIMIT_WINDOW - $windowElapsed;
                    if ($waitTime > 0) {
                        sleep((int)ceil($waitTime));
                        $windowStart = microtime(true);
                        $requestsInWindow = 0;
                    }
                }

                // Make API request with proper timeout and retry
                $response = Http::timeout(self::TIMEOUT)
                    ->retry(3, 1000, function ($exception, $request) {
                        // Retry on timeout or 5xx errors
                        return $exception instanceof \Illuminate\Http\Client\ConnectionException 
                            || ($exception instanceof \Illuminate\Http\Client\RequestException 
                                && $exception->response->status() >= 500);
                    })
                    ->get(self::API_URL, [
                        'api_key' => self::API_KEY,
                        'number' => $blNumber
                    ]);

                $requestsInWindow++;

                if ($response->successful()) {
                    $data = $response->json();
                    
                    if ($this->updateTrackingData($blNumber, $data)) {
                        $results['processed'][] = $blNumber;
                    } else {
                        $results['failed'][] = $blNumber;
                    }
                } else {
                    $results['failed'][] = $blNumber;
                    $statusCode = $response->status();
                    
                    // Check for rate limit errors
                    if ($statusCode === 429) {
                        Log::warning("Rate limit hit for BL: {$blNumber}, waiting 20s");
                        sleep(20);
                        $windowStart = microtime(true);
                        $requestsInWindow = 0;
                    }
                    
                    Log::warning("API request failed for BL: {$blNumber}", [
                        'status' => $statusCode
                    ]);
                }

                $bar->advance();

                // Add delay between requests (optimal rate)
                usleep($delayMicroseconds);

            } catch (\Exception $e) {
                $results['failed'][] = $blNumber;
                Log::error("Error refreshing BL: {$blNumber}", [
                    'error' => $e->getMessage()
                ]);
                $bar->advance();
            }
        }

        return $results;
    }

    /**
     * Update tracking data from API response
     */
    private function updateTrackingData(string $blNumber, array $apiData)
    {
        try {
            $data = $apiData['data'] ?? null;

            if (!$data || !isset($data['metadata'])) {
                Log::warning("Invalid API response structure for BL: {$blNumber}");
                return false;
            }

            // [ShipsGo] Cek ulang tepat sebelum delete+create - list BL di atas diambil di awal,
            // dan selama command ini jalan (lama, ada sleep rate limit) BL-nya bisa keburu dapat
            // shipsgo_id dari import Excel / Dashboard DB. Kalau lanjut, shipsgo_id-nya kehapus.
            if (MstTracking::where('blnumber', $blNumber)->whereNotNull('shipsgo_id')->exists()) {
                Log::info("BL {$blNumber} sudah terhubung ke ShipsGo, dilewati (tidak ditimpa data SeaRates)");
                return true;
            }

            DB::transaction(function () use ($data, $blNumber) {
                // Delete old data
                MstTracking::where('blnumber', $blNumber)->delete();
                API_Container::where('blnumber', $blNumber)->delete();
                API_Events::where('blnumber', $blNumber)->delete();
                API_Locations::where('blnumber', $blNumber)->delete();
                API_Route::where('blnumber', $blNumber)->delete();
                API_Vessel::where('blnumber', $blNumber)->delete();

                // Insert MstTracking
                MstTracking::create([
                    'blnumber' => $blNumber,
                    'type' => $data['metadata']['type'] ?? null,
                    'sealine' => $data['metadata']['sealine'] ?? null,
                    'sealine_name' => $data['metadata']['sealine_name'] ?? null,
                    'status' => $data['metadata']['status'] ?? null,
                    'syncTime' => Carbon::now('Asia/Jakarta'),
                ]);

                // Insert Locations
                if (isset($data['locations']) && is_array($data['locations'])) {
                    foreach ($data['locations'] as $location) {
                        API_Locations::create([
                            'api_id' => $location['id'],
                            'blnumber' => $blNumber,
                            'locode' => $location['locode'] ?? null,
                            'name' => $location['name'] ?? null,
                            'state' => $location['state'] ?? null,
                            'country' => $location['country'] ?? null,
                            'country_code' => $location['country_code'] ?? null,
                            'lat' => $location['lat'] ?? null,
                            'lng' => $location['lng'] ?? null,
                            'timezone' => $location['timezone'] ?? null,
                            'syncTime' => Carbon::now('Asia/Jakarta'),
                        ]);
                    }
                }

                // Insert Vessels
                if (isset($data['vessels']) && is_array($data['vessels'])) {
                    foreach ($data['vessels'] as $vessel) {
                        API_Vessel::create([
                            'blnumber' => $blNumber,
                            'api_id' => $vessel['id'] ?? null,
                            'name' => $vessel['name'] ?? null,
                            'imo' => $vessel['imo'] ?? null,
                            'call_sign' => $vessel['call_sign'] ?? null,
                            'mmsi' => $vessel['mmsi'] ?? null,
                            'flag' => $vessel['flag'] ?? null,
                            'syncTime' => Carbon::now('Asia/Jakarta'),
                        ]);
                    }
                }

                // Insert Containers & Events
                if (isset($data['containers']) && is_array($data['containers'])) {
                    foreach ($data['containers'] as $container) {
                        API_Container::create([
                            'blnumber' => $blNumber,
                            'number' => $container['number'],
                            'iso_code' => $container['iso_code'],
                            'size_type' => $container['size_type'],
                            'status' => $container['status'],
                            'syncTime' => Carbon::now('Asia/Jakarta'),
                        ]);

                        foreach ($container['events'] ?? [] as $event) {
                            API_Events::create([
                                'blnumber' => $blNumber,
                                'no_container' => $container['number'],
                                'order_id' => $event['order_id'],
                                'location' => $event['location'],
                                'facility' => $event['facility'],
                                'description' => $event['description'],
                                'event_type' => $event['event_type'],
                                'event_code' => $event['event_code'],
                                'status' => $event['status'],
                                'date' => $event['date'],
                                'actual' => $event['actual'] ? '1' : '0',
                                'is_date_from_sealine' => $event['is_date_from_sealine'] ? '1' : '0',
                                'is_additional_event' => $event['is_additional_event'] ? '1' : '0',
                                'type' => $event['type'],
                                'transport_type' => $event['transport_type'],
                                'vessel' => $event['vessel'],
                                'voyage' => $event['voyage'],
                            ]);
                        }
                    }
                }

                // Insert Routes
                if (isset($data['route']) && is_array($data['route'])) {
                    $routeTypes = ['prepol' => 'prepol', 'pol' => 'pol', 'pod' => 'pod', 'postpod' => 'postpod'];

                    foreach ($routeTypes as $type => $key) {
                        if (isset($data['route'][$key])) {
                            API_Route::create([
                                'blnumber' => $blNumber,
                                'route_type' => $type,
                                'location' => $data['route'][$key]['location'],
                                'date' => $data['route'][$key]['date'],
                                'actual' => $data['route'][$key]['actual'] ? '1' : '0',
                                'predictive_eta' => $data['route'][$key]['predictive_eta'] ?? null,
                            ]);
                        }
                    }
                }
            });

            return true;

        } catch (\Exception $e) {
            Log::error("Error updating tracking data for BL: {$blNumber}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }
}