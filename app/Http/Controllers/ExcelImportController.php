<?php

namespace App\Http\Controllers;

use App\Imports\UsersImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\UpdateUserTestingRequest;
use App\Models\API_Container;
use App\Models\API_Events;
use App\Models\API_Locations;
use App\Models\API_Route;
use App\Models\API_Vessel;
use App\Models\MstTracking;
use App\Models\Xls_OceanShipment;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class ExcelImportController extends Controller
{ 
   /**
    * Display a listing of the resource.
    */
   public function index()
   {
       return view('ocean-shipments-combined');
   }

   /**
    * Show the form for creating a new resource.
    */
   public function create()
   {
       //
   }

   /**
    * Store a newly created resource in storage.
    */
   public function store(HttpRequest $request)
   {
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

           // Get booking numbers that existed before import
           $existingBookingNumbers = Xls_OceanShipment::pluck('booking_number')->toArray();

           // Import data
           Excel::import(new UsersImport, $file);

           // Get newly imported booking numbers
           $newBookingNumbers = Xls_OceanShipment::whereNotIn('booking_number', $existingBookingNumbers)
                                                ->pluck('booking_number')
                                                ->toArray();

           DB::commit();

           // Process API data for additional tables (without updating promised_eta/etd)
           $apiResults = [];
           if (!empty($newBookingNumbers)) {
               Log::info("Starting API processing for additional data insertion for booking numbers: " . implode(', ', $newBookingNumbers));
               $apiResults = $this->processApiDataForAdditionalTables($newBookingNumbers);
           }

           $importedCount = count($newBookingNumbers);
           $successMessage = "Data Excel berhasil di Import kedalam Database! Total {$importedCount} shipment baru berhasil diimport dengan data asli dari Excel.";
           
           if (!empty($apiResults['processed'])) {
               $successMessage .= " " . count($apiResults['processed']) . " shipment berhasil diproses untuk data tambahan dari API.";
           }
           
           if (!empty($apiResults['failed'])) {
               $successMessage .= " " . count($apiResults['failed']) . " shipment gagal diproses dari API untuk data tambahan.";
               Log::warning("Failed to process API data for: " . implode(', ', $apiResults['failed']));
           }

           return back()->with('success', $successMessage);
           
       } catch (ValidationException $e) {
           DB::rollBack();
           return back()->withErrors($e->errors())->withInput();
           
       } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
           DB::rollBack();
           return back()->withErrors(['file' => 'File Excel tidak dapat dibaca. Pastikan file tidak corrupt.']);
           
       } catch (\Exception $e) {
           DB::rollBack();
           Log::error("Import error: " . $e->getMessage());
           return back()->withErrors(['file' => 'Error: ' . $e->getMessage()]);
       }
   }

   /**
    * Process API data for inserting into additional tables (not updating main shipment data)
    */
   private function processApiDataForAdditionalTables(array $bookingNumbers)
   {
       $results = [
           'processed' => [],
           'failed' => []
       ];

       $apiKey = 'K-C4091E4C-BB10-4D78-8011-AEB295B2BC82';
       $baseUrl = 'https://tracking.searates.com/tracking';

       foreach ($bookingNumbers as $bookingNumber) {
           try {
               Log::info("Processing API data for additional tables for BL: {$bookingNumber}");

               // Add delay untuk setiap hit api agar tidak crash
               if (count($results['processed']) + count($results['failed']) > 0) {
                   sleep(2); // 2 detik delay per req
               }

               $response = Http::timeout(60)->get($baseUrl, [
                   'api_key' => $apiKey,
                   'number' => $bookingNumber
               ]);

               Log::info("API Response for {$bookingNumber}: " . $response->status() . " - " . $response->body());

               if ($response->successful()) {
                   $data = $response->json();
                   
                   // Full Log for Debugging
                   Log::info("Full API response structure for {$bookingNumber}:", $data);
                   
                   // Process data for additional tables only (not updating main shipment)
                   if ($this->insertApiDataToAdditionalTables($bookingNumber, $data)) {
                       $results['processed'][] = $bookingNumber;
                   } else {
                       $results['failed'][] = $bookingNumber;
                   }
               } else {
                   $results['failed'][] = $bookingNumber;
                   Log::warning("API tracking failed for BL: {$bookingNumber}", [
                       'status' => $response->status(),
                       'response' => $response->body()
                   ]);
               }

           } catch (\Exception $e) {
               $results['failed'][] = $bookingNumber;
               Log::error("Error processing API data for BL: {$bookingNumber}", [
                   'error' => $e->getMessage(),
                   'trace' => $e->getTraceAsString()
               ]);
           }
       }

       return $results;
   }

   /**
    * Insert API data into tracking tables (same logic as SearatesApiController)
    */
   private function insertApiDataToAdditionalTables(string $bookingNumber, array $apiData)
   {
       try {
           Log::info("Processing API data for tracking tables for BL: {$bookingNumber}");
           
           $data = $apiData['data'] ?? null;

           if (!$data || !isset($data['metadata'])) {
               Log::warning("Invalid API response structure for BL: {$bookingNumber}");
               return false;
           }

           $blNumber = $data['metadata']['number'];

           // Menggunakan transaction untuk memastikan consistency (sama seperti SearatesApiController)
           DB::transaction(function () use ($data, $blNumber) {

               // Hapus data lama
               MstTracking::where('blnumber', $blNumber)->delete();
               API_Container::where('blnumber', $blNumber)->delete();
               API_Events::where('blnumber', $blNumber)->delete();
               API_Locations::where('blnumber', $blNumber)->delete();
               API_Route::where('blnumber', $blNumber)->delete();
               API_Vessel::where('blnumber', $blNumber)->delete();

               // Simpan ke database
               MstTracking::create([
                   'blnumber' => $blNumber,
                   'type' => $data['metadata']['type'] ?? null,
                   'sealine' => $data['metadata']['sealine'] ?? null,
                   'sealine_name' => $data['metadata']['sealine_name'] ?? null,
                   'status' => $data['metadata']['status'] ?? null,
                   'syncTime' => Carbon::now('Asia/Jakarta'),
               ]);

               //Simpan Detail Location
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

               //Simpan Detail Vessel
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

               //Simpan Detail Container & Eventsnya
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
                               'facility' => $event['facility'], // Keep as is, bisa null
                               'description' => $event['description'],
                               'event_type' => $event['event_type'],
                               'event_code' => $event['event_code'],
                               'status' => $event['status'],
                               'date' => $event['date'],
                               'actual' => $event['actual'] ? '1' : '0', // Convert boolean to string
                               'is_date_from_sealine' => $event['is_date_from_sealine'] ? '1' : '0', // Convert boolean to string
                               'is_additional_event' => $event['is_additional_event'] ? '1' : '0', // Convert boolean to string
                               'type' => $event['type'],
                               'transport_type' => $event['transport_type'],
                               'vessel' => $event['vessel'], // Keep as is, bisa null
                               'voyage' => $event['voyage'],
                           ]);
                       }
                   }
               }

               //Simpan ke API_Route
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
                               'predictive_eta' => isset($data['route'][$key]['predictive_eta']) ? $data['route'][$key]['predictive_eta'] : null,
                           ]);
                       }
                   }
               }
           });

           Log::info("Successfully inserted API data into tracking tables for BL: {$blNumber}");
           return true;

       } catch (\Exception $e) {
           Log::error("Error inserting API data into tracking tables for BL: {$bookingNumber}", [
               'error' => $e->getMessage(),
               'trace' => $e->getTraceAsString()
           ]);
           return false;
       }
   }

   /**
    * Legacy method - kept for backward compatibility but not used in new import flow
    */
   private function updateTrackingDataImmediate(array $bookingNumbers)
   {
       // This method is no longer used in the main import flow
       // Kept for backward compatibility if needed elsewhere
       return [
           'updated' => [],
           'failed' => $bookingNumbers // All considered as "not updated" since we don't update anymore
       ];
   }

   /**
    * Legacy method - kept for backward compatibility
    */
   private function updateShipmentFromApiData(string $bookingNumber, array $apiData)
   {
       // This method is no longer used in the main import flow
       // Original promised_eta and promised_etd from Excel are preserved
       Log::info("Skipping shipment data update for BL: {$bookingNumber} - preserving Excel data");
       return false;
   }

   public function updateTrackingData($bookingNumbers = null)
   {
       // Modified to not update promised_eta/etd but still process for additional tables
       if ($bookingNumbers === null) {
           $bookingNumbers = Xls_OceanShipment::pluck('booking_number')->toArray();
       }

       if (!is_array($bookingNumbers)) {
           $bookingNumbers = [$bookingNumbers];
       }

       $results = $this->processApiDataForAdditionalTables($bookingNumbers);

       return response()->json([
           'success' => true,
           'message' => 'API data processing completed for additional tables',
           'processed' => $results['processed'],
           'failed' => $results['failed'],
           'total_processed' => count($bookingNumbers),
           'note' => 'Original promised_eta and promised_etd preserved from Excel data'
       ]);
   }
   
   public function show(Xls_OceanShipment $userTesting)
   {
       //
   }

   public function edit(Xls_OceanShipment $userTesting)
   {
       //
   }

   public function update(UpdateUserTestingRequest $request, Xls_OceanShipment $userTesting)
   {
       //
   }

   public function destroy(Xls_OceanShipment $userTesting)
   {
       //
   }

   public function import(){
       try {
           DB::beginTransaction();
           Excel::import(new UsersImport, storage_path('app/123.xlsx'));
           DB::commit();
           return redirect('/dashboard-db')->with('success', 'All good!');
       } catch (\Exception $e) {
           DB::rollback();
           return redirect('/dashboard-db')->withErrors(['error' => $e->getMessage()]);
       }
   }

   public function downloadTemplate()
   {
       $filePath = storage_path('app/123.xlsx');
       
       if (!file_exists($filePath)) {
           return back()->withErrors(['error' => 'Template file not found.']);
       }
       
       return response()->download($filePath, 'Shipment_Import_Template.xlsx', [
           'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
       ]);
   }
}