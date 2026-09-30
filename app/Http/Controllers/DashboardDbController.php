<?php

namespace App\Http\Controllers;

use App\Models\API_Container;
use App\Models\API_Events;
use App\Models\API_Locations;
use App\Models\API_Route;
use App\Models\API_Vessel;
use App\Models\Xls_OceanShipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\MstTracking;
use App\Models\DtlContainer;
use App\Models\DtlEvents;
use App\Models\DtlLocation;
use App\Models\DtlRoute;
use App\Models\DtlVessel;
use App\Models\Xls_OceanShipmentFix;

class DashboardDbController extends Controller
{
    public function index()
    {
        return view('dashboard-db', ['trackingData' => null]);
    }

    public function search(Request $request)
    {
        // Validasi input
        $request->validate([
            'bl_number' => 'required|string|max:50'
        ]);

        $blNumber = strtoupper(trim($request->input('bl_number')));

        // [ShipsGo] "TBA" = booking belum jadi, jangan sampai ke-register ke ShipsGo lewat search
        if (MstTracking::isPlaceholderBooking($blNumber)) {
            return response()->json([
                'status' => 'error',
                'error' => "Booking number '{$blNumber}' masih placeholder (booking belum jadi), belum bisa dilacak."
            ], 422);
        }

        try {
            // Cari data di MstTracking
            $masterTracking = MstTracking::where('blnumber', $blNumber)->first();

            // [TESTING ShipsGo] Kalau row ini berasal dari testing ShipsGo (ada shipsgo_id),
            // JANGAN pakai jalur tabel lokal (API_Container/API_Events/dst) - tabel itu
            // sengaja belum diisi di testing ini, jadi akan selalu tampak kosong. Selalu
            // GET ulang ke ShipsGo pakai shipsgo_id yang sudah tersimpan (bukan create ulang)
            // supaya search berulang = polling manual utk lihat data sudah lengkap atau belum.
            if (!$masterTracking || $masterTracking->shipsgo_id) {
                Log::info("BL Number '{$blNumber}' not found in database, trying API...");
                return $this->searchFromAPI($blNumber);
            }

            // Ambil semua data terkait
            $containers = API_Container::where('blnumber', $blNumber)->get();
            $events = API_Events::where('blnumber', $blNumber)->orderBy('order_id')->get();
            $locations = API_Locations::where('blnumber', $blNumber)->get();
            $vessels = API_Vessel::where('blnumber', $blNumber)->get();
            $routes = API_Route::where('blnumber', $blNumber)->get();

            // TAMBAHKAN: Ambil data promised dates dengan error handling
            $promisedDates = null;
            try {
                $oceanShipment = Xls_OceanShipmentFix::where('booking_number', $blNumber)
                    ->orWhere('booking_number', $blNumber)
                    ->first();
                
                if ($oceanShipment) {
                    $promisedDates = [
                        'promised_etd' => $oceanShipment->promised_etd,
                        'promised_eta' => $oceanShipment->promised_eta
                    ];
                }
            } catch (\Exception $e) {
                Log::warning("Could not fetch promised dates for BL {$blNumber}: " . $e->getMessage());
                $promisedDates = null;
            }

            // Format data EXACT seperti API response Searates
            $response = [
                'status' => 'success',
                'message' => 'OK',
                'data_source' => 'database', // TAMBAHKAN FLAG INI
                'data' => [
                    'metadata' => [
                        'type' => $masterTracking->type,
                        'number' => $masterTracking->blnumber,
                        'sealine' => $masterTracking->sealine,
                        'sealine_name' => $masterTracking->sealine_name,
                        'status' => $masterTracking->status,
                        'is_status_from_sealine' => false,
                        'from_cache' => true,
                        'updated_at' => now()->format('Y-m-d H:i:s'),
                        'cache_expires' => now()->addHours(12)->format('Y-m-d H:i:s'),
                        'api_calls' => [
                            'total' => null,
                            'used' => null,
                            'remaining' => null
                        ],
                        'unique_shipments' => [
                            'total' => 0,
                            'used' => 0,
                            'remaining' => 0
                        ]
                    ],
                    'locations' => [],
                    'facilities' => [], // Empty array since we don't have facilities table
                    'route' => null,
                    'vessels' => [],
                    'containers' => [],
                    'promised_dates' => $promisedDates // TAMBAHKAN INI
                ]
            ];

            // Format locations - gunakan api_id sebagai id
            foreach ($locations as $location) {
                $response['data']['locations'][] = [
                    'id' => (int)$location->api_id,
                    'name' => $location->name,
                    'state' => $location->state,
                    'country' => $location->country,
                    'country_code' => $location->country_code,
                    'locode' => $location->locode,
                    'lat' => (float)$location->lat,
                    'lng' => (float)$location->lng,
                    'timezone' => $location->timezone
                ];
            }

            // Format vessels - gunakan api_id sebagai id
            foreach ($vessels as $vessel) {
                $response['data']['vessels'][] = [
                    'id' => (int)$vessel->api_id,
                    'name' => $vessel->name,
                    'imo' => (int)$vessel->imo,
                    'call_sign' => $vessel->call_sign,
                    'mmsi' => (int)$vessel->mmsi,
                    'flag' => $vessel->flag
                ];
            }

            // Format containers with events - EXACT format seperti API
            foreach ($containers as $container) {
                $containerEvents = $events->where('no_container', $container->number)->sortBy('order_id')->values();

                $formattedEvents = [];
                foreach ($containerEvents as $event) {
                    $formattedEvents[] = [
                        'order_id' => (int)$event->order_id,
                        'location' => (int)$event->location,
                        'facility' => $event->facility ? (int)$event->facility : null,
                        'description' => $event->description,
                        'event_type' => $event->event_type,
                        'event_code' => $event->event_code,
                        'status' => $event->status,
                        'date' => $event->date,
                        'actual' => $event->actual == '1' ? true : false,
                        'is_date_from_sealine' => $event->is_date_from_sealine == '1' ? true : false,
                        'is_additional_event' => $event->is_additional_event == '1' ? true : false,
                        'type' => $event->type,
                        'transport_type' => $event->transport_type,
                        'vessel' => $event->vessel ? (int)$event->vessel : null,
                        'voyage' => $event->voyage
                    ];
                }

                $response['data']['containers'][] = [
                    'number' => $container->number,
                    'iso_code' => $container->iso_code,
                    'size_type' => $container->size_type,
                    'status' => $container->status,
                    'is_status_from_sealine' => false,
                    'charges' => [
                        'storage' => [
                            'free_days' => null,
                            'days_in_charge' => null
                        ],
                        'demurrage' => [
                            'free_days' => null,
                            'days_in_charge' => null
                        ],
                        'detention' => [
                            'free_days' => null,
                            'days_in_charge' => null
                        ]
                    ],
                    'events' => $formattedEvents
                ];
            }

            // Format route data dari DtlRoute table - EXACT format seperti API
            $routeData = [];
            foreach ($routes as $route) {
                // Convert actual dari berbagai format ke boolean
                $isActual = false;
                if ($route->actual) {
                    $actualValue = strtolower(trim($route->actual));
                    $isActual = in_array($actualValue, ['1', 'true', 'yes']);
                }
                
                $routeData[$route->route_type] = [
                    'location' => (int)$route->location,
                    'date' => $route->date,
                    'actual' => $isActual
                ];

                // Add predictive_eta untuk POD jika ada
                if ($route->route_type === 'pod' && isset($route->predictive_eta)) {
                    $routeData[$route->route_type]['predictive_eta'] = $route->predictive_eta;
                } else if ($route->route_type === 'pod') {
                    $routeData[$route->route_type]['predictive_eta'] = null;
                }
            }

            // Set route ke response
            if (!empty($routeData)) {
                $response['data']['route'] = $routeData;
                
                // Tambahkan ATD/ETD dan ATA/ETA berdasarkan actual flag
                $response['data']['route_details'] = [
                    'pol_date' => isset($routeData['pol']) ? $routeData['pol']['date'] : null,
                    'pol_type' => isset($routeData['pol']) ? ($routeData['pol']['actual'] ? 'ATD' : 'ETD') : null,
                    'pod_date' => isset($routeData['pod']) ? $routeData['pod']['date'] : null,
                    'pod_type' => isset($routeData['pod']) ? ($routeData['pod']['actual'] ? 'ATA' : 'ETA') : null,
                ];
            }

            Log::info("Database tracking search successful for BL: {$blNumber}");
            return response()->json($response);
        } catch (\Exception $e) {
            Log::error("Database error for BL {$blNumber}: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'error' => 'An error occurred while fetching tracking data from database. Please try again.'
            ], 500);
        }
    }

    /**
     * [TESTING ShipsGo] Search tracking data dari ShipsGo API (fallback method).
     * Pengganti sementara searchFromAPI() yang tadinya hit SeaRates - discoped
     * cuma buat halaman ini dulu (Excel import/scheduler/Settings masih SeaRates).
     * Belum nulis ke API_Route/API_Container/dll, cuma buat bandingin data mentah.
     */
    private function searchFromAPI($blNumber)
    {
        try {
            $token = config('services.shipsgo.token');
            $baseUrl = rtrim(config('services.shipsgo.base_url'), '/');

            if (empty($token)) {
                Log::error('SHIPSGO_API_TOKEN belum diisi di .env');
                return response()->json([
                    'status' => 'error',
                    'error' => 'ShipsGo API token belum dikonfigurasi (SHIPSGO_API_TOKEN kosong di .env).'
                ], 500);
            }

            $shipsgoId = MstTracking::where('blnumber', $blNumber)->value('shipsgo_id');

            // STEP 1: belum ada shipsgo_id tersimpan -> create shipment dulu (POST)
            if (!$shipsgoId) {
                Log::info("[ShipsGo] Belum ada shipsgo_id untuk BL {$blNumber}, create shipment dulu...");

                $createResponse = Http::withHeaders(['X-Shipsgo-User-Token' => $token])
                    ->timeout(30)
                    ->post("{$baseUrl}/ocean/shipments", [
                        'reference' => $blNumber,   
                        'booking_number' => $blNumber,
                    ]);

                $createStatus = $createResponse->status();
                $createBody = $createResponse->json();

                // 200 SUCCESS maupun 409 ALREADY_EXISTS dua-duanya punya shipment.id
                if (in_array($createStatus, [200, 409]) && isset($createBody['shipment']['id'])) {
                    $shipsgoId = $createBody['shipment']['id'];
                    Log::info("[ShipsGo] Shipment id didapat untuk BL {$blNumber}: {$shipsgoId} (HTTP {$createStatus})");

                    MstTracking::updateOrCreate(
                        ['blnumber' => $blNumber],
                        ['shipsgo_id' => $shipsgoId]
                    );
                } elseif ($createStatus === 402) {
                    Log::error("[ShipsGo] Kredit habis saat create shipment untuk BL {$blNumber}");
                    return response()->json([
                        'status' => 'error',
                        'error' => 'Kredit ShipsGo habis, tidak bisa membuat shipment baru.'
                    ], 402);
                } else {
                    Log::error("[ShipsGo] Gagal create shipment untuk BL {$blNumber}: HTTP {$createStatus} - " . $createResponse->body());
                    return response()->json([
                        'status' => 'error',
                        'error' => "BL Number '{$blNumber}' tidak ditemukan / gagal dibuat di ShipsGo."
                    ], 404);
                }
            }

            // STEP 2: sudah punya shipsgo_id (baru dibuat atau sudah ada) -> GET detail
            $detailResponse = Http::withHeaders(['X-Shipsgo-User-Token' => $token])
                ->timeout(30)
                ->get("{$baseUrl}/ocean/shipments/{$shipsgoId}");

            if (!$detailResponse->successful()) {
                Log::error("[ShipsGo] Gagal ambil detail shipment {$shipsgoId} (BL {$blNumber}): HTTP " . $detailResponse->status());
                return response()->json([
                    'status' => 'error',
                    'error' => "Gagal mengambil detail tracking untuk '{$blNumber}' dari ShipsGo."
                ], 500);
            }

            $shipment = $detailResponse->json('shipment') ?? [];

            // Simpan status mentah dulu (belum ditranslasi ke vocabulary PLANNED/IN_TRANSIT/DELIVERED)
            MstTracking::updateOrCreate(
                ['blnumber' => $blNumber],
                [
                    'shipsgo_id' => $shipsgoId,
                    'status' => $shipment['status'] ?? null,
                    'sealine' => $shipment['carrier']['scac'] ?? null,
                    'sealine_name' => $shipment['carrier']['name'] ?? null,
                    'syncTime' => now(),
                ]
            );

            // Envelope ShipsGo-native - langsung pass-through struktur asli ShipsGo
            // (route.port_of_loading/port_of_discharge dgn location inline, containers[].movements
            // dgn location/vessel inline juga) alih-alih dipaksakan ke bentuk lama SeaRates
            // (numeric location id + top-level locations[]/vessels[]) yang sudah tidak relevan lagi.
            $data = [
                'metadata' => [
                    'number' => $blNumber,
                    'sealine' => $shipment['carrier']['scac'] ?? null,
                    'sealine_name' => $shipment['carrier']['name'] ?? null,
                    'status' => $shipment['status'] ?? null,
                ],
                'route' => $shipment['route'] ?? null,
                'containers' => $shipment['containers'] ?? [],
                'raw_shipsgo' => $shipment,
            ];

            // Promised dates (logic sama seperti sebelumnya, tidak berubah)
            try {
                $oceanShipment = Xls_OceanShipmentFix::where('booking_number', $blNumber)->first();
                $data['promised_dates'] = $oceanShipment ? [
                    'promised_etd' => $oceanShipment->promised_etd,
                    'promised_eta' => $oceanShipment->promised_eta,
                ] : null;
            } catch (\Exception $e) {
                $data['promised_dates'] = null;
            }

            Log::info("[ShipsGo] Tracking search sukses untuk BL: {$blNumber} (shipsgo_id={$shipsgoId})");

            return response()->json([
                'status' => 'success',
                'message' => 'OK',
                'data_source' => 'shipsgo',
                'data' => $data,
            ]);

        } catch (\Exception $e) {
            Log::error("[ShipsGo] Error untuk BL {$blNumber}: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'error' => "Failed to retrieve tracking data for '{$blNumber}'."
            ], 500);
        }
    }
}