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
use App\Models\Xls_OceanShipment;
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
       // Pass user role to view for frontend restrictions
       $isViewer = session('is_viewer') && !session('is_admin') && !session('is_contributor');
       return view('ocean-shipments-combined', compact('isViewer'));
   }

   public function store(HttpRequest $request)
   {
       // Check if user is viewer - viewers cannot import files
       if (session('is_viewer') && !session('is_admin') && !session('is_contributor')) {
           return redirect()->back()->with('error', 'You do not have permission to import files. Viewers have read-only access.');
       }

       // Set timeout to 10 minutes for large imports
       set_time_limit(600);
       ini_set('max_execution_time', 600);
       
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

           // STEP 1: Import Excel ke temporary collection (tidak langsung ke database)
           $import = new Xls_OceanImport();
           Excel::import($import, $file);
           
           // Get data yang baru saja di-import
           $importedData = $import->getImportedData();
           
           if (empty($importedData)) {
               DB::rollBack();
               return back()->withErrors(['file' => 'Tidak ada data yang berhasil di-import dari file Excel.']);
           }

           // STEP 2: Group by booking_number
           $groupedByBooking = collect($importedData)->groupBy('booking_number');
           
           // Sanitize booking numbers - ensure all are strings
           $bookingKeys = $groupedByBooking->keys()->map(function($key) {
               return is_array($key) ? implode('_', $key) : (string)$key;
           });
           
           Log::info("Total booking numbers from Excel: " . $groupedByBooking->count());
           Log::info("Booking numbers: " . $bookingKeys->implode(', '));

           $totalInserted = 0;
           $totalUpdated = 0;
           $totalRows = count($importedData);

           // STEP 3: Process each booking number
           foreach ($groupedByBooking as $bookingNumber => $rows) {
               if (empty($bookingNumber)) {
                   Log::warning("Skipping empty booking number");
                   continue;
               }

               // Check if booking number already exists in database
               $bookingNumberString = (string) $bookingNumber;
               $existingRecords = Xls_OceanShipmentFix::where('booking_number', $bookingNumberString)->get();
               
               if ($existingRecords->count() > 0) {
                   // HAPUS SEMUA record lama dengan booking number yang sama
                   Log::info("Deleting {$existingRecords->count()} existing records for booking: {$bookingNumberString}");
                   Xls_OceanShipmentFix::where('booking_number', $bookingNumberString)->delete();
                   $totalUpdated += $existingRecords->count();
               }

               // INSERT semua rows baru untuk booking number ini
               foreach ($rows as $rowData) {
                   try {
                       // Sanitize data - convert any remaining arrays to strings
                       $sanitizedData = [];
                       foreach ($rowData as $key => $value) {
                           if (is_array($value)) {
                               $sanitizedData[$key] = implode(', ', array_filter($value));
                           } else {
                               $sanitizedData[$key] = $value;
                           }
                       }
                       
                       // Add timestamps explicitly for SQL Server
                       $sanitizedData['created_at'] = now();
                       $sanitizedData['updated_at'] = now();
                       
                       Xls_OceanShipmentFix::create($sanitizedData);
                       $totalInserted++;
                       Log::info("Inserted record for booking: {$bookingNumber}");
                   } catch (\Exception $e) {
                       Log::error("Failed to insert record for booking {$bookingNumber}: " . $e->getMessage());
                       Log::error("Row data: " . json_encode($rowData));
                   }
               }
           }

           // STEP 4: Get unique booking numbers untuk API processing
           // Ensure all booking numbers are strings to prevent array issues
           $allBookingNumbers = $groupedByBooking->keys()->map(function($key) {
               if (is_array($key)) {
                   Log::warning("Found array booking number, converting: " . json_encode($key));
                   return implode('_', $key);
               }
               return (string)$key;
           })->filter(function($key) {
               return !empty($key); // Remove empty values
           })->toArray();
           
           Log::info("Unique booking numbers for API check: " . implode(', ', $allBookingNumbers));
           
           // Get booking numbers yang sudah ada di MstTracking
           $existingInMstTracking = MstTracking::whereIn('blnumber', $allBookingNumbers)
                                              ->pluck('blnumber')
                                              ->toArray();
           
           // Booking numbers yang perlu diproses API (yang belum ada di MstTracking)
           $newBookingNumbersForApi = array_diff($allBookingNumbers, $existingInMstTracking);

           DB::commit();

           // STEP 5: Process API data with rate limiting
           $apiResults = [];
           if (!empty($newBookingNumbersForApi)) {
               try {
                   $countNew = count($newBookingNumbersForApi);
                   Log::info("Starting API processing for {$countNew} new booking numbers");
                   
                   // Estimate time: 90 bookings per 20 seconds
                   $estimatedMinutes = ceil($countNew / 90) * 0.33; // 20 seconds = 0.33 minutes
                   if ($estimatedMinutes > 1) {
                       Log::info("Estimated processing time: ~{$estimatedMinutes} minutes");
                   }
                   
                   $apiResults = $this->processApiDataForAdditionalTables(array_values($newBookingNumbersForApi));
               } catch (\Exception $e) {
                   Log::error("API processing error: " . $e->getMessage());
                   Log::error("Stack trace: " . $e->getTraceAsString());
                   // Don't fail the whole import if API fails
                   $apiResults = [
                       'processed' => [],
                       'failed' => $newBookingNumbersForApi
                   ];
               }
           }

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
           
           if (count($newBookingNumbersForApi) > 0) {
               $successMessage .= "<br>🔍 " . count($newBookingNumbersForApi) . " booking number baru diproses untuk tracking API:<br>";
               
               if (!empty($apiResults['processed'])) {
                   $successMessage .= "✅ " . count($apiResults['processed']) . " berhasil diproses dari API<br>";
               }
               
               if (!empty($apiResults['failed'])) {
                   $successMessage .= "⚠️ " . count($apiResults['failed']) . " gagal diproses dari API (akan dicoba lagi nanti)";
                   // Convert any arrays to strings before logging
                   $failedList = array_map(function($item) {
                       return is_array($item) ? json_encode($item) : (string)$item;
                   }, $apiResults['failed']);
                   Log::warning("Failed to process API data for: " . implode(', ', $failedList));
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

       // Rate limiting: 100 requests per 20 seconds
       // 90 requests max per chunk, wait 20 seconds between chunks
       $chunkSize = 90;
       $delayBetweenChunks = 20; // seconds
       $delayBetweenRequests = 0.2; // 200ms = 5 requests per second max
       
       $chunks = array_chunk($bookingNumbers, $chunkSize);
       $totalChunks = count($chunks);
       $totalBookings = count($bookingNumbers);
       
       Log::info("Processing {$totalBookings} booking numbers in {$totalChunks} chunks");

       foreach ($chunks as $chunkIndex => $chunk) {
           $currentChunk = $chunkIndex + 1;
           Log::info("Processing chunk {$currentChunk}/{$totalChunks} (" . count($chunk) . " bookings)");
           
           foreach ($chunk as $bookingNumber) {
               try {
                   Log::info("Processing API data for BL: {$bookingNumber}");

                   // Call API with proper timeout (300 seconds as recommended)
                   $response = Http::timeout(300)->get($baseUrl, [
                       'api_key' => $apiKey,
                       'number' => $bookingNumber
                   ]);

                   Log::info("API Response for {$bookingNumber}: " . $response->status());

                   if ($response->successful()) {
                       $data = $response->json();
                       
                       if ($this->insertApiDataToAdditionalTables($bookingNumber, $data)) {
                           $results['processed'][] = $bookingNumber;
                           Log::info("✅ Successfully processed: {$bookingNumber}");
                       } else {
                           $results['failed'][] = $bookingNumber;
                           Log::warning("❌ Failed to insert data for: {$bookingNumber}");
                       }
                   } else {
                       $results['failed'][] = $bookingNumber;
                       Log::warning("API tracking failed for BL: {$bookingNumber}", [
                           'status' => $response->status(),
                           'response' => $response->body()
                       ]);
                   }

                   // Delay between requests (200ms)
                   usleep(200000);

               } catch (\Exception $e) {
                   $results['failed'][] = $bookingNumber;
                   Log::error("Error processing API data for BL: {$bookingNumber}", [
                       'error' => $e->getMessage()
                   ]);
                   
                   // If it's a timeout or rate limit error, log specifically
                   if (str_contains($e->getMessage(), 'timeout') || str_contains($e->getMessage(), 'rate')) {
                       Log::error("Rate limit or timeout detected for: {$bookingNumber}");
                   }
               }
           }
           
           // Wait between chunks (except for the last chunk)
           if ($currentChunk < $totalChunks) {
               Log::info("⏸️ Waiting {$delayBetweenChunks} seconds before next chunk (rate limit protection)");
               sleep($delayBetweenChunks);
           }
       }
       
       Log::info("✅ API processing completed. Processed: " . count($results['processed']) . ", Failed: " . count($results['failed']));

       return $results;
   }

   private function insertApiDataToAdditionalTables(string $bookingNumber, array $apiData)
   {
       try {
           Log::info("Processing API data for tracking tables for BL: {$bookingNumber}");
           
           $data = $apiData['data'] ?? null;

           if (!$data || !isset($data['metadata'])) {
               Log::warning("Invalid API response structure for BL: {$bookingNumber}");
               return false;
           }

           // IMPORTANT: Use original booking number from Excel, NOT from API response
           // API sometimes strips prefixes (e.g., CCSU) from booking numbers
           $blNumber = $bookingNumber;

           // CEK apakah sudah ada di MstTracking
           $existingTracking = MstTracking::where('blnumber', $blNumber)->first();
           if ($existingTracking) {
               Log::info("Booking number {$blNumber} already exists in MstTracking, skipping");
               return true;
           }

           DB::transaction(function () use ($data, $blNumber) {

               // Insert ke MstTracking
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

           Log::info("Successfully inserted API data for BL: {$blNumber}");
           return true;

       } catch (\Exception $e) {
           Log::error("Error inserting API data for BL: {$bookingNumber}", [
               'error' => $e->getMessage(),
               'trace' => $e->getTraceAsString()
           ]);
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
       $filePath = storage_path('app/template_fix.xlsx');
       
       if (!file_exists($filePath)) {
           return back()->withErrors(['error' => 'Template file not found.']);
       }
       
       return response()->download($filePath, 'Shipment_Import_Template.xlsx', [
           'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
       ]);
   }
}