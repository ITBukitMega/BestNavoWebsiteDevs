<?php

namespace App\Http\Controllers;

use App\Imports\UsersImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\UpdateUserTestingRequest;
use App\Imports\Xls_OceanImport;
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
   public function index()
   {
       $isViewer = session('is_viewer') && !session('is_admin') && !session('is_contributor');
       return view('ocean-shipments-combined', compact('isViewer'));
   }

   public function store(HttpRequest $request)
   {
       if (session('is_viewer') && !session('is_admin') && !session('is_contributor')) {
           return redirect()->back()->with('error', 'You do not have permission to import files. Viewers have read-only access.');
       }

       // set timeout for timeout
       set_time_limit(0);
       ini_set('max_execution_time', 0);
       ini_set('memory_limit', '512M');
       
       $request->validate([
           'file' => 'required|file|mimes:xls,xlsx,csv|max:10240'
       ], [
           'file.required' => "File harus dipilih",
           'file.mimes' => 'File harus berformat Excel (.xls, .xlsx) atau CSV.',
           'file.max' => 'Ukuran file maksimal 10MB.'
       ]);

       try {
           $file = $request->file('file');
           
           DB::beginTransaction();

           $deletedNull = Xls_OceanShipmentFix::whereNull('status_BM')->delete();

           // STEP 1: Import Excel ke temporary collection
           $import = new Xls_OceanImport();
           Excel::import($import, $file);
           
           $importedData = $import->getImportedData();
           
           if (empty($importedData)) {
               DB::rollBack();
               return back()->withErrors(['file' => 'Tidak ada data yang berhasil di-import dari file Excel.']);
           }

           // STEP 2: Group by booking_number
           $groupedByBooking = collect($importedData)->groupBy('booking_number');
           
           $bookingKeys = $groupedByBooking->keys()->map(function($key) {
               return is_array($key) ? implode('_', $key) : (string)$key;
           })->filter()->toArray();
           
           Log::info("Total booking numbers from Excel: " . count($bookingKeys));

           $totalInserted = 0;
           $totalUpdated = 0;
           $totalRows = count($importedData);

           // STEP 3: Process each booking number with error handling
           foreach ($groupedByBooking as $bookingNumber => $rows) {
               if (empty($bookingNumber)) {
                   Log::warning("Skipping empty booking number");
                   continue;
               }

               try {
                   $bookingNumberString = (string) $bookingNumber;
                   $existingRecords = Xls_OceanShipmentFix::where('booking_number', $bookingNumberString)->get();
                   
                   if ($existingRecords->count() > 0) {
                       Log::info("Deleting {$existingRecords->count()} existing records for booking: {$bookingNumberString}");
                       Xls_OceanShipmentFix::where('booking_number', $bookingNumberString)->delete();
                       $totalUpdated += $existingRecords->count();
                   }

                   // INSERT with batch to improve performance
                   $batchData = [];
                   foreach ($rows as $rowData) {
                       $sanitizedData = [];
                       foreach ($rowData as $key => $value) {
                           if (is_array($value)) {
                               $sanitizedData[$key] = implode(', ', array_filter($value));
                           } else {
                               $sanitizedData[$key] = $value;
                           }
                       }
                       
                       $sanitizedData['created_at'] = now();
                       $sanitizedData['updated_at'] = now();
                       $batchData[] = $sanitizedData;
                   }
                   
                   // Batch insert for better performance
                   if (!empty($batchData)) {
                       Xls_OceanShipmentFix::insert($batchData);
                       $totalInserted += count($batchData);
                       Log::info("Inserted " . count($batchData) . " records for booking: {$bookingNumber}");
                   }
                   
               } catch (\Exception $e) {
                   Log::error("Failed to process booking {$bookingNumber}: " . $e->getMessage());
                   // Continue with next booking instead of failing entire import
                   continue;
               }
           }

           // ✅ COMMIT TRANSACTION BEFORE API CALLS
           DB::commit();
           Log::info("✅ Database transaction committed successfully");

           // STEP 4: Get unique booking numbers for API processing
           $allBookingNumbers = array_unique($bookingKeys);
           
           $existingInMstTracking = MstTracking::whereIn('blnumber', $allBookingNumbers)
                                              ->pluck('blnumber')
                                              ->toArray();
           
           $newBookingNumbersForApi = array_diff($allBookingNumbers, $existingInMstTracking);

           // Build success message
           $successMessage = "✅ Data Excel berhasil di-import!<br>";
           $successMessage .= "📊 Total {$totalRows} baris dari Excel.<br>";
           
           if ($totalInserted > 0) {
               $successMessage .= "✅ {$totalInserted} record baru berhasil ditambahkan.<br>";
           }
           
           if ($totalUpdated > 0) {
               $successMessage .= "🔄 {$totalUpdated} record lama diganti dengan data baru.<br>";
           }
           
           $successMessage .= "📦 Total " . count($allBookingNumbers) . " unique booking numbers diproses.<br>";

           // STEP 5: Process API data AFTER commit (in separate try-catch)
           if (!empty($newBookingNumbersForApi)) {
               try {
                   $countNew = count($newBookingNumbersForApi);
                   Log::info("🔍 Starting API processing for {$countNew} new booking numbers");
                   
                   // Call API processing (this now happens AFTER DB commit)
                   $apiResults = $this->processApiDataForAdditionalTables(array_values($newBookingNumbersForApi));
                   
                   $successMessage .= "<br>🔍 " . $countNew . " booking number baru diproses untuk tracking API:<br>";
                   
                   if (!empty($apiResults['processed'])) {
                       $successMessage .= "✅ " . count($apiResults['processed']) . " berhasil diproses dari API<br>";
                   }
                   
                   if (!empty($apiResults['failed'])) {
                       $successMessage .= "⚠️ " . count($apiResults['failed']) . " gagal diproses dari API (akan dicoba lagi nanti)";
                       $failedList = array_map(function($item) {
                           return is_array($item) ? json_encode($item) : (string)$item;
                       }, $apiResults['failed']);
                       Log::warning("Failed API processing: " . implode(', ', $failedList));
                   }
                   
               } catch (\Exception $e) {
                   Log::error("⚠️ API processing error (Excel data already saved): " . $e->getMessage());
                   $successMessage .= "<br>⚠️ Data Excel tersimpan, tetapi API tracking gagal. Silakan gunakan fitur Update Tracking nanti.";
               }
           } else {
               $successMessage .= "<br>✓ Semua booking number sudah memiliki data tracking.";
           }

           return back()->with('success', $successMessage);
           
       } catch (ValidationException $e) {
           DB::rollBack();
           return back()->withErrors($e->errors())->withInput();
           
       } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
           DB::rollBack();
           Log::error("Excel read error: " . $e->getMessage());
           return back()->withErrors(['file' => 'File Excel tidak dapat dibaca. Pastikan file tidak corrupt.']);
           
       } catch (\Exception $e) {
           DB::rollBack();
           Log::error("Import error: " . $e->getMessage());
           Log::error("Stack trace: " . $e->getTraceAsString());
           return back()->withErrors(['file' => 'Error: ' . $e->getMessage()]);
       }
   }

   private function processApiDataForAdditionalTables(array $bookingNumbers)
   {
       $results = [
           'processed' => [],
           'failed' => []
       ];

       $apiKey = 'K-829DE0E6-4A19-4555-B774-7E88FCA5C640';
       $baseUrl = 'https://tracking.searates.com/tracking';

       // More conservative rate limiting for production
       $chunkSize = 50; // Reduced from 90
       $delayBetweenChunks = 25; // Increased from 20
       $delayBetweenRequests = 0.3; // Increased from 0.2
       
       $chunks = array_chunk($bookingNumbers, $chunkSize);
       $totalChunks = count($chunks);
       $totalBookings = count($bookingNumbers);
       
       Log::info("🔄 Processing {$totalBookings} booking numbers in {$totalChunks} chunks");

       foreach ($chunks as $chunkIndex => $chunk) {
           $currentChunk = $chunkIndex + 1;
           Log::info("Processing chunk {$currentChunk}/{$totalChunks} (" . count($chunk) . " bookings)");
           
           foreach ($chunk as $bookingNumber) {
               try {
                   // Skip if already exists (double check)
                   if (MstTracking::where('blnumber', $bookingNumber)->exists()) {
                       Log::info("⏭️ Skipping {$bookingNumber} - already exists");
                       continue;
                   }

                   Log::info("📡 Calling API for BL: {$bookingNumber}");

                   // Longer timeout for production
                   $response = Http::timeout(120)->retry(2, 100)->get($baseUrl, [
                       'api_key' => $apiKey,
                       'number' => $bookingNumber
                   ]);

                   if ($response->successful()) {
                       $data = $response->json();
                       
                       if ($this->insertApiDataToAdditionalTables($bookingNumber, $data)) {
                           $results['processed'][] = $bookingNumber;
                           Log::info("✅ API Success: {$bookingNumber}");
                       } else {
                           $results['failed'][] = $bookingNumber;
                           Log::warning("⚠️ Insert failed for: {$bookingNumber}");
                       }
                   } else {
                       $results['failed'][] = $bookingNumber;
                       Log::warning("❌ API failed for: {$bookingNumber} (Status: {$response->status()})");
                   }

                   // Longer delay between requests
                   usleep(300000); // 0.5 seconds

               } catch (\Exception $e) {
                   $results['failed'][] = $bookingNumber;
                   Log::error("❌ Exception for {$bookingNumber}: " . $e->getMessage());
               }
           }
           
           // Longer wait between chunks
           if ($currentChunk < $totalChunks) {
               Log::info("⏸️ Waiting {$delayBetweenChunks}s before next chunk");
               sleep($delayBetweenChunks);
           }
       }
       
       Log::info("✅ API processing completed. Success: " . count($results['processed']) . ", Failed: " . count($results['failed']));

       return $results;
   }

   private function insertApiDataToAdditionalTables(string $bookingNumber, array $apiData)
   {
       try {
           $data = $apiData['data'] ?? null;

           if (!$data || !isset($data['metadata'])) {
               Log::warning("Invalid API response for BL: {$bookingNumber}");
               return false;
           }

           $blNumber = $bookingNumber;

           // Double check before inserting
           if (MstTracking::where('blnumber', $blNumber)->exists()) {
               Log::info("Booking {$blNumber} already exists in MstTracking");
               return true;
           }

           // Use separate transaction for API data
           DB::transaction(function () use ($data, $blNumber) {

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
                   $routeTypes = [
                       'prepol' => 'prepol',
                       'pol' => 'pol',
                       'pod' => 'pod',
                       'postpod' => 'postpod',
                   ];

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

           Log::info("✅ Successfully inserted all API data for: {$blNumber}");
           return true;

       } catch (\Exception $e) {
           Log::error("❌ Error inserting API data for {$bookingNumber}: " . $e->getMessage());
           Log::error("Stack trace: " . $e->getTraceAsString());
           return false;
       }
   }

   public function updateTrackingData($bookingNumbers = null)
   {
       if ($bookingNumbers === null) {
           $bookingNumbers = Xls_OceanShipmentFix::pluck('booking_number')->toArray();
       }

       if (!is_array($bookingNumbers)) {
           $bookingNumbers = [$bookingNumbers];
       }

       $results = $this->processApiDataForAdditionalTables($bookingNumbers);

       return response()->json([
           'success' => true,
           'message' => 'API data processing completed',
           'processed' => $results['processed'],
           'failed' => $results['failed'],
           'total_processed' => count($bookingNumbers),
       ]);
   }

   public function downloadTemplate()
   {
       $filePath = public_path('BEST_TemplateFix.xlsx');
       
       if (!file_exists($filePath)) {
           return back()->withErrors(['error' => 'Template file not found.']);
       }
       
       return response()->download($filePath, 'Shipment_Import_Template.xlsx', [
           'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
       ]);
   }
}