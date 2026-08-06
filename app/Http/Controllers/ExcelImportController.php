<?php

namespace App\Http\Controllers;

use App\Imports\Xls_OceanImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\API_Container;
use App\Models\API_Events;
use App\Models\API_Locations;
use App\Models\API_Route;
use App\Models\API_Vessel;
use App\Models\MstTracking;
use App\Models\Xls_OceanShipmentFix;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class ExcelImportController extends Controller
{
    // SeaRates API credentials
    private string $apiKey  = 'K-829DE0E6-4A19-4555-B774-7E88FCA5C640';
    private string $baseUrl = 'https://tracking.searates.com/tracking';

    // rate limit Searates : 100 req per 20 detik
    // pakai 1 req per detik (no limit docs)
    // tunggu 65 detik kalau ratelimit - coba lagi no skip
    private int $requestDelaySec   = 1;   // jeda antar request (detik)
    private int $rateLimitDelaySec = 65;  // tunggu kalau kena rate limit
    private int $maxRetries        = 3;   // maksimal retry per booking


    public function index()
    {
        $isViewer = session('is_viewer') && !session('is_admin') && !session('is_contributor');
        return view('ocean-shipments-combined', compact('isViewer'));
    }


    // store data excel
    public function store(HttpRequest $request)
    {
        // Viewer tidak boleh import
        if (session('is_viewer') && !session('is_admin') && !session('is_contributor')) {
            return redirect()->back()->with('error', 'You do not have permission to import files.');
        }

        // Naikkin limit PHP biar proses panjang tidak di-cut server
        set_time_limit(0);
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '512M');

        $request->validate([
            'file' => 'required|file|mimes:xls,xlsx,csv|max:10240',
        ], [
            'file.required' => 'File harus dipilih',
            'file.mimes'    => 'File harus berformat Excel (.xls, .xlsx) atau CSV.',
            'file.max'      => 'Ukuran file maksimal 10MB.',
        ]);

        try {
            $file = $request->file('file');
            Log::info('===== IMPORT EXCEL DIMULAI =====');
            Log::info('File: ' . $file->getClientOriginalName() . ' (' . round($file->getSize() / 1024) . ' KB)');
            Log::info('User: admin=' . (session('is_admin') ? 'yes' : 'no') . ', contributor=' . (session('is_contributor') ? 'yes' : 'no'));

            

            // step 1 : hapus data lama sebelum proses data baru
            // Hapus yang null
            $deletedNull = Xls_OceanShipmentFix::whereNull('status_BM')->delete();
            Log::info("STEP 1 - Hapus data lama: {$deletedNull} baris dihapus (status_BM = NULL)");

            // step 2 : baca file excel dan masukkan semua data ke DB
            $import = new Xls_OceanImport();
            Excel::import($import, $file);
            $importedData = $import->getImportedData();

            if (empty($importedData)) {
                
                Log::warning('STEP 2 - Tidak ada data yang terbaca dari Excel');
                return back()->withErrors(['file' => 'Tidak ada data yang berhasil di-import dari file Excel.']);
            }

            Log::info('STEP 2 - Excel terbaca: ' . count($importedData) . ' baris');

            $groupedByBooking = collect($importedData)->groupBy('booking_number');
            $totalInserted    = 0;
            $totalRows        = count($importedData);
            $insertFailedList = [];

            foreach ($groupedByBooking as $bookingNumber => $rows) {
                if (empty($bookingNumber)) {
                    Log::warning('Ada baris tanpa booking_number, dilewati');
                    continue;
                }

                try {
                    $bookingNumberStr = (string) $bookingNumber;

                    // Kalau booking ini sudah ada di DB tapi status_BM masih NULL, hapus dulu
                    Xls_OceanShipmentFix::where('booking_number', $bookingNumberStr)
                        ->whereNull('status_BM')
                        ->delete();

                    $batchData = [];
                    foreach ($rows as $rowData) {
                        $sanitized = [];
                        foreach ($rowData as $key => $value) {
                            $sanitized[$key] = is_array($value)
                                ? implode(', ', array_filter($value))
                                : $value;
                        }
                        $sanitized['created_at'] = now();
                        $sanitized['updated_at'] = now();
                        $batchData[]             = $sanitized;
                    }

                    if (!empty($batchData)) {
                    foreach (array_chunk($batchData, 100) as $chunk) {
                    Xls_OceanShipmentFix::insert($chunk);
                    }
                        $totalInserted += count($batchData);
                 }

                } catch (\Exception $e) {
                    // Satu booking gagal insert (format data user salah)
                    // Catat ke log tapi jangan batalin semua proses
                    $insertFailedList[] = $bookingNumber;
                    Log::error("STEP 2 - Insert gagal untuk booking [{$bookingNumber}]: " . $e->getMessage());
                    continue;
                }
            }

            // Data Excel aman di DB, commit sekarang sebelum proses API
            
            Log::info("STEP 2 selesai - {$totalInserted} baris masuk ke Xls_OceanShipmentFix");

            if (!empty($insertFailedList)) {
                Log::warning('Booking gagal insert (format data salah?): ' . implode(', ', $insertFailedList));
            }

            // step 3 : decide booking yang perlu di cek api
            // -belum ada di MstTracking - hit api (data baru)
            // -udah ada, status DELIVERED - skip
            // -udah ada , status ga DELIVERED - hit api (update data baru)
            $allBookingNumbers = $groupedByBooking->keys()
                ->map(fn($k) => (string) $k)
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            $deliveredBookings = MstTracking::whereIn('blnumber', $allBookingNumbers)
                ->where('status', 'DELIVERED')
                ->pluck('blnumber')
                ->toArray();

            $bookingsToProcess = array_values(array_diff($allBookingNumbers, $deliveredBookings));

            Log::info('STEP 3 - Seleksi booking:');
            Log::info('  Total unique di Excel    : ' . count($allBookingNumbers));
            Log::info('  Di-skip (DELIVERED)      : ' . count($deliveredBookings));
            Log::info('  Akan di-proses ke API    : ' . count($bookingsToProcess));
            if (!empty($deliveredBookings)) {
                Log::info('  Daftar skip: ' . implode(', ', $deliveredBookings));
            }

            // step 4 : hit api satu2 , 1 detik delay per req
            // semua ke proses , gada ketinggalan lagi
            $successMessage  = "Import berhasil!<br>";
            $successMessage .= "{$totalInserted} dari {$totalRows} baris masuk ke database.<br>";

            if (!empty($insertFailedList)) {
                $successMessage .= count($insertFailedList) . " booking gagal masuk ke DB (kemungkinan format data tidak sesuai template).<br>";
            }
            if (count($deliveredBookings) > 0) {
                $successMessage .= count($deliveredBookings) . " booking di-skip karena sudah DELIVERED.<br>";
            }

            if (!empty($bookingsToProcess)) {
                Log::info('STEP 4 - Mulai hit API untuk ' . count($bookingsToProcess) . ' booking...');
                $apiResults = $this->processApiDataForAllBookings($bookingsToProcess);

                $processed = count($apiResults['processed']);
                $notFound  = count($apiResults['not_found']);
                $failed    = count($apiResults['failed']);

                $successMessage .= "<br>Hasil tracking API:<br>";
                $successMessage .= "✅ {$processed} booking berhasil dapat data tracking.<br>";

                if ($notFound > 0) {
                    $successMessage .= "🔎 {$notFound} booking tidak ditemukan di SeaRates (belum terdaftar atau nomor salah):<br>";
                    foreach ($apiResults['not_found'] as $notFoundBooking) {
                        $successMessage .= "&nbsp;&nbsp;• {$notFoundBooking}<br>";
                    }
                }
                if ($failed > 0) {
                    $successMessage .= "⚠️ {$failed} booking gagal setelah 3x retry. Coba lagi via menu Update Tracking.<br>";
                    Log::error('Booking gagal total: ' . implode(', ', $apiResults['failed']));
                }

                Log::info('STEP 4 selesai — Berhasil: ' . $processed . ', Tidak ditemukan: ' . $notFound . ', Gagal: ' . $failed);
            } else {
                $successMessage .= "<br>Semua booking sudah DELIVERED, tidak perlu hit API.";
                Log::info('STEP 4 - Dilewati, semua sudah DELIVERED');
            }

            Log::info('===== IMPORT EXCEL SELESAI =====');
            return back()->with('success', $successMessage);

        } catch (ValidationException $e) {
            
            return back()->withErrors($e->errors())->withInput();

        } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
            
            Log::error('File Excel tidak bisa dibaca: ' . $e->getMessage());
            return back()->withErrors(['file' => 'File Excel tidak dapat dibaca. Pastikan file tidak corrupt.']);

        } catch (\Exception $e) {
            
            Log::error('Import gagal — error tidak terduga: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->withErrors(['file' => 'Terjadi error: ' . $e->getMessage()]);
        }
    }

    // hit api semua booking 1 req/sec
    // no chunks lagi
    // kena rate limit , wait dulu no skip
    private function processApiDataForAllBookings(array $bookingNumbers): array
    {
        $results = [
            'processed' => [],
            'not_found' => [],
            'failed'    => [],
        ];

        $total   = count($bookingNumbers);
        $current = 0;

        foreach ($bookingNumbers as $bookingNumber) {
            $current++;
            Log::info("API [{$current}/{$total}] → {$bookingNumber}");

            $this->processSingleBooking($bookingNumber, $results);

            // Delay 1 detik sebelum request berikutnya (skip kalau terakhir)
            if ($current < $total) {
                sleep($this->requestDelaySec);
            }
        }

        Log::info("API selesai — Berhasil: " . count($results['processed']) .
                  ", Tidak ditemukan: "       . count($results['not_found']) .
                  ", Gagal: "                 . count($results['failed']));

        return $results;
    }

    // hit api 1 booking - with retry , kalau rate limit wait 65 detik ulang
    // error lain - retry sampe maxRetries baru gagal
    private function processSingleBooking(string $bookingNumber, array &$results): void
    {
        $attempt = 0;

        while ($attempt < $this->maxRetries) {
            $attempt++;

            try {
                $response = Http::timeout(60)->get($this->baseUrl, [
                    'api_key' => $this->apiKey,
                    'number'  => $bookingNumber,
                ]);

                // Kena rate limit — tunggu lalu ulangi request ini
                if ($response->status() === 429 || str_contains($response->body(), 'API_KEY_RATE_LIMIT')) {
                    Log::warning("Rate limit untuk [{$bookingNumber}] percobaan ke-{$attempt}. Tunggu {$this->rateLimitDelaySec}s...");
                    sleep($this->rateLimitDelaySec);
                    continue;
                }

                // Error dari server (5xx dll) — retry kalau masih ada kesempatan
                if (!$response->successful()) {
                    Log::warning("HTTP {$response->status()} untuk [{$bookingNumber}] percobaan ke-{$attempt}");
                    if ($attempt < $this->maxRetries) {
                        sleep(2);
                        continue;
                    }
                    Log::error("Gagal setelah {$this->maxRetries}x: {$bookingNumber} (HTTP {$response->status()})");
                    $results['failed'][] = $bookingNumber;
                    return;
                }

                // Response OK — cek apakah booking ditemukan di SeaRates
                $data     = $response->json();
                $metadata = $data['data']['metadata'] ?? null;

                if (!$metadata) {
                    Log::info("Tidak ditemukan di SeaRates: {$bookingNumber}");
                    $results['not_found'][] = $bookingNumber;
                    return;
                }

                // Data ditemukan — simpan ke semua tabel API
                if ($this->upsertApiData($bookingNumber, $data['data'])) {
                    Log::info("OK: {$bookingNumber} (status: " . ($metadata['status'] ?? '-') . ")");
                    $results['processed'][] = $bookingNumber;
                } else {
                    Log::error("Gagal simpan ke DB: {$bookingNumber}");
                    $results['failed'][] = $bookingNumber;
                }

                return;

            } catch (\Exception $e) {
                Log::error("Exception percobaan ke-{$attempt} [{$bookingNumber}]: " . $e->getMessage());
                if ($attempt < $this->maxRetries) {
                    sleep(2);
                    continue;
                }
                Log::error("Menyerah setelah {$this->maxRetries}x: {$bookingNumber}");
                $results['failed'][] = $bookingNumber;
                return;
            }
        }
    }


    // update data ke api database
    private function upsertApiData(string $blNumber, array $data): bool
    {
        try {
            DB::transaction(function () use ($blNumber, $data) {

                // delte all data
                $this->deleteExistingApiData($blNumber);

                // MstTracking
                MstTracking::create([
                    'blnumber'     => $blNumber,
                    'type'         => $data['metadata']['type']         ?? null,
                    'sealine'      => $data['metadata']['sealine']      ?? null,
                    'sealine_name' => $data['metadata']['sealine_name'] ?? null,
                    'status'       => $data['metadata']['status']       ?? null,
                    'syncTime'     => Carbon::now('Asia/Jakarta'),
                ]);

                // Location
                foreach ($data['locations'] ?? [] as $location) {
                    API_Locations::create([
                        'api_id'       => $location['id'],
                        'blnumber'     => $blNumber,
                        'locode'       => $location['locode']       ?? null,
                        'name'         => $location['name']         ?? null,
                        'state'        => $location['state']        ?? null,
                        'country'      => $location['country']      ?? null,
                        'country_code' => $location['country_code'] ?? null,
                        'lat'          => $location['lat']          ?? null,
                        'lng'          => $location['lng']          ?? null,
                        'timezone'     => $location['timezone']     ?? null,
                        'syncTime'     => Carbon::now('Asia/Jakarta'),
                    ]);
                }

                // VEssel
                foreach ($data['vessels'] ?? [] as $vessel) {
                    API_Vessel::create([
                        'blnumber'  => $blNumber,
                        'api_id'    => $vessel['id']        ?? null,
                        'name'      => $vessel['name']      ?? null,
                        'imo'       => $vessel['imo']       ?? null,
                        'call_sign' => $vessel['call_sign'] ?? null,
                        'mmsi'      => $vessel['mmsi']      ?? null,
                        'flag'      => $vessel['flag']      ?? null,
                        'syncTime'  => Carbon::now('Asia/Jakarta'),
                    ]);
                }

                // Container dan seluruh history event-nya
                foreach ($data['containers'] ?? [] as $container) {
                    API_Container::create([
                        'blnumber'  => $blNumber,
                        'number'    => $container['number'],
                        'iso_code'  => $container['iso_code'],
                        'size_type' => $container['size_type'],
                        'status'    => $container['status'],
                        'syncTime'  => Carbon::now('Asia/Jakarta'),
                    ]);

                    foreach ($container['events'] ?? [] as $event) {
                        API_Events::create([
                            'blnumber'             => $blNumber,
                            'no_container'         => $container['number'],
                            'order_id'             => $event['order_id'],
                            'location'             => $event['location'],
                            'facility'             => $event['facility'],
                            'description'          => $event['description'],
                            'event_type'           => $event['event_type'],
                            'event_code'           => $event['event_code'],
                            'status'               => $event['status'],
                            'date'                 => $event['date'],
                            'actual'               => $event['actual']               ? '1' : '0',
                            'is_date_from_sealine' => $event['is_date_from_sealine'] ? '1' : '0',
                            'is_additional_event'  => $event['is_additional_event']  ? '1' : '0',
                            'type'                 => $event['type'],
                            'transport_type'       => $event['transport_type'],
                            'vessel'               => $event['vessel'],
                            'voyage'               => $event['voyage'],
                        ]);
                    }
                }

                // Route: prepol - pol - pod - postpod
                foreach (['prepol', 'pol', 'pod', 'postpod'] as $type) {
                    if (isset($data['route'][$type])) {
                        API_Route::create([
                            'blnumber'       => $blNumber,
                            'route_type'     => $type,
                            'location'       => $data['route'][$type]['location'],
                            'date'           => $data['route'][$type]['date'],
                            'actual'         => $data['route'][$type]['actual']         ? '1' : '0',
                            'predictive_eta' => $data['route'][$type]['predictive_eta'] ?? null,
                        ]);
                    }
                }
            });

            return true;

        } catch (\Exception $e) {
            Log::error("Gagal simpan data API ke DB [{$blNumber}]: " . $e->getMessage());
            Log::error($e->getTraceAsString());
            return false;
        }
    }

    // hapus data lama semua table API,  dipanggil biar ga duplikat
    private function deleteExistingApiData(string $blNumber): void
    {
        MstTracking::where('blnumber', $blNumber)->delete();
        API_Locations::where('blnumber', $blNumber)->delete();
        API_Vessel::where('blnumber', $blNumber)->delete();
        API_Container::where('blnumber', $blNumber)->delete();
        API_Events::where('blnumber', $blNumber)->delete();
        API_Route::where('blnumber', $blNumber)->delete();

        Log::info("Data lama dihapus: {$blNumber}");
    }

    // dipanggil dari Settings / cron job, skip DELIVERED , refresh sisanya
    public function updateTrackingData($bookingNumbers = null)
    {
        if ($bookingNumbers === null) {
            $bookingNumbers = MstTracking::where('status', '!=', 'DELIVERED')
                ->pluck('blnumber')
                ->toArray();
        }

        if (!is_array($bookingNumbers)) {
            $bookingNumbers = [$bookingNumbers];
        }

        $toProcess     = MstTracking::whereIn('blnumber', $bookingNumbers)
            ->where('status', '!=', 'DELIVERED')
            ->pluck('blnumber')
            ->toArray();
        $existingBl    = MstTracking::whereIn('blnumber', $bookingNumbers)->pluck('blnumber')->toArray();
        $notInTracking = array_diff($bookingNumbers, $existingBl);
        $toProcess     = array_unique(array_merge($toProcess, $notInTracking));

        Log::info('Update Tracking dimulai untuk ' . count($toProcess) . ' booking');
        $results = $this->processApiDataForAllBookings(array_values($toProcess));

        return response()->json([
            'success'         => true,
            'message'         => 'Proses selesai',
            'processed'       => $results['processed'],
            'not_found'       => $results['not_found'],
            'failed'          => $results['failed'],
            'total_processed' => count($toProcess),
        ]);
    }


    // Download Template Excel
    public function downloadTemplate()
    {
        $filePath = public_path('BEST_TemplateFix.xlsx');

        if (!file_exists($filePath)) {
            return back()->withErrors(['error' => 'Template file tidak ditemukan di server.']);
        }

        return response()->download($filePath, 'Shipment_Import_Template.xlsx', [
            'Content-Type'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma'        => 'no-cache',
            'Expires'       => '0',
        ]);
    }
}