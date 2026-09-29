<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\API_Route;
use App\Models\API_Container;
use App\Models\API_Locations;
use App\Models\Xls_OceanShipment;
use App\Models\Xls_OceanShipmentFix;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CalendarController extends Controller
{
    public function index()
    {
        return view('calendar');
    }

    public function getShipmentReferences()
    {
        try {
            $shipmentReferences = Xls_OceanShipmentFix::select('product_description', 'booking_number')
                ->whereNotNull('product_description')
                ->where('product_description', '!=', '')
                ->distinct()
                ->orderBy('product_description')
                ->get();

            return response()->json([
                'status' => 'success',
                'data' => $shipmentReferences
            ]);
        } catch (\Exception $e) {
            Log::error('Get shipment references error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch shipment references'
            ], 500);
        }
    }

    public function getLocations()
    {
        try {
            // Get unique locations from API_Locations
            $locations = API_Locations::select('name')
                ->whereNotNull('name')
                ->where('name', '!=', '')
                ->distinct()
                ->orderBy('name')
                ->get();

            return response()->json([
                'status' => 'success',
                'data' => $locations
            ]);
        } catch (\Exception $e) {
            Log::error('Get locations error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch locations'
            ], 500);
        }
    }

    public function getEvents(Request $request)
    {
        try {
            $start = $request->input('start');
            $end = $request->input('end');
            $shipmentReference = $request->input('product_description');
            $locationFilter = $request->input('location');
            $eventType = $request->input('event_type', 'all'); // 'all', 'arrivals', 'departures'
            
            Log::info('=== GET EVENTS START ===');
            Log::info('Date range: ' . $start . ' to ' . $end);
            Log::info('Event type: ' . $eventType);
            Log::info('Location filter: ' . ($locationFilter ?? 'None'));
            
            // STEP 1: Ambil routes berdasarkan event_type
            $query = API_Route::whereNotNull('date');
            
            // Apply event type filter
            if ($eventType === 'arrivals') {
                $query->where('route_type', 'pod');
            } elseif ($eventType === 'departures') {
                $query->where('route_type', 'pol');
            } else {
                // 'all' - ambil POL & POD
                $query->whereIn('route_type', ['pol', 'pod']);
            }
                
            if ($start) {
                $query->whereDate('date', '>=', $start);
            }
            if ($end) {
                $query->whereDate('date', '<=', $end);
            }

            // Filter by shipment reference (optional)
            if ($shipmentReference) {
                $bookingNumbers = Xls_OceanShipmentFix::where('product_description', $shipmentReference)
                    ->pluck('booking_number')
                    ->toArray();
                
                if (!empty($bookingNumbers)) {
                    $query->whereIn('blnumber', $bookingNumbers);
                } else {
                    return response()->json([]);
                }
            }

            $allRoutes = $query->get();
            
            Log::info('Routes BEFORE location filter: ' . $allRoutes->count());
            
            // Filter by location AFTER getting routes
            if ($locationFilter) {
                $filteredRoutes = collect();
                $uniqueKeys = [];
                
                foreach ($allRoutes as $route) {
                    $locationMatch = API_Locations::where('blnumber', $route->blnumber)
                        ->where('api_id', $route->location)
                        ->where('name', $locationFilter)
                        ->exists();
                    
                    if ($locationMatch) {
                        $uniqueKey = $route->blnumber . '|' . $route->date . '|' . $route->route_type;
                        
                        if (!in_array($uniqueKey, $uniqueKeys)) {
                            $filteredRoutes->push($route);
                            $uniqueKeys[] = $uniqueKey;
                        }
                    }
                }
                
                $allRoutes = $filteredRoutes;
                Log::info('Routes AFTER location filter (' . $locationFilter . '): ' . $allRoutes->count());
            }

            Log::info('Total routes found: ' . $allRoutes->count());

            // STEP 2: Group by date + route_type
            $events = [];
            $groupedByDate = $allRoutes->groupBy(function($route) {
                return Carbon::parse($route->date)->format('Y-m-d');
            });

            foreach ($groupedByDate as $date => $dateRoutes) {
                $groupedByType = $dateRoutes->groupBy('route_type');
                
                // DEPARTURES (POL)
                if (isset($groupedByType['pol'])) {
                    $polRoutes = $groupedByType['pol'];
                    $blNumbers = $polRoutes->pluck('blnumber')->unique()->values()->toArray();
                    
                    // Hitung containers
                    $containerCount = API_Container::whereIn('blnumber', $blNumbers)->count();
                    
                    // ✅ GET LOCATION BREAKDOWN (FIXED)
                    $locationBreakdown = $this->getLocationBreakdownFixed($blNumbers, $polRoutes);
                    
                    Log::info("Date: $date POL - BLs: " . count($blNumbers) . ", Containers: $containerCount");
                    
                    $events[] = [
                        'id' => 'dep_' . $date,
                        'title' => $containerCount . ' Departure' . ($containerCount > 1 ? 's' : ''),
                        'start' => $date,
                        'backgroundColor' => '#3b82f6',
                        'borderColor' => '#2563eb',
                        'textColor' => '#ffffff',
                        'classNames' => ['departure-event'],
                        'extendedProps' => [
                            'type' => 'departure',
                            'route_type' => 'pol',
                            'container_count' => $containerCount,
                            'bl_count' => count($blNumbers),
                            'location_breakdown' => $locationBreakdown
                        ]
                    ];
                }
                
                // ARRIVALS (POD)
                if (isset($groupedByType['pod'])) {
                    $podRoutes = $groupedByType['pod'];
                    $blNumbers = $podRoutes->pluck('blnumber')->unique()->values()->toArray();
                    
                    // Hitung containers
                    $containerCount = API_Container::whereIn('blnumber', $blNumbers)->count();
                    
                    // ✅ GET LOCATION BREAKDOWN (FIXED)
                    $locationBreakdown = $this->getLocationBreakdownFixed($blNumbers, $podRoutes);
                    
                    Log::info("Date: $date POD - BLs: " . count($blNumbers) . ", Containers: $containerCount");
                    
                    $events[] = [
                        'id' => 'arr_' . $date,
                        'title' => $containerCount . ' Arrival' . ($containerCount > 1 ? 's' : ''),
                        'start' => $date,
                        'backgroundColor' => '#10b981',
                        'borderColor' => '#059669',
                        'textColor' => '#ffffff',
                        'classNames' => ['arrival-event'],
                        'extendedProps' => [
                            'type' => 'arrival',
                            'route_type' => 'pod',
                            'container_count' => $containerCount,
                            'bl_count' => count($blNumbers),
                            'location_breakdown' => $locationBreakdown
                        ]
                    ];
                }
            }

            Log::info('Total events: ' . count($events));
            Log::info('=== GET EVENTS END ===');

            return response()->json($events);
            
        } catch (\Exception $e) {
            Log::error('Calendar events error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([]);
        }
    }

    // ✅ NEW FIXED METHOD: Group by LOCATION NAME, not ID
    private function getLocationBreakdownFixed($blNumbers, $routes)
    {
        // Get all locations for these BL numbers (1 query)
        $allLocations = API_Locations::whereIn('blnumber', $blNumbers)->get();
        
        // Build a map: route.location (ID) + route.blnumber -> location name
        $locationMap = [];
        foreach ($routes as $route) {
            $locationId = $route->location;
            $blNumber = $route->blnumber;
            
            // Find location name from API_Locations
            $locationDetail = $allLocations->first(function($loc) use ($locationId, $blNumber) {
                return $loc->api_id == $locationId && $loc->blnumber == $blNumber;
            });
            
            $locationName = $locationDetail ? $locationDetail->name : 'Unknown';
            
            // Store: key = "locationName|blNumber"
            $key = $locationName . '|' . $blNumber;
            
            if (!isset($locationMap[$key])) {
                $locationMap[$key] = [
                    'location_name' => $locationName,
                    'bl_numbers' => []
                ];
            }
            
            // Add unique BL number
            if (!in_array($blNumber, $locationMap[$key]['bl_numbers'])) {
                $locationMap[$key]['bl_numbers'][] = $blNumber;
            }
        }
        
        // Group by location name ONLY
        $locationGroups = [];
        foreach ($locationMap as $data) {
            $locName = $data['location_name'];
            
            if (!isset($locationGroups[$locName])) {
                $locationGroups[$locName] = [
                    'location_name' => $locName,
                    'bl_numbers' => []
                ];
            }
            
            // Merge BL numbers
            $locationGroups[$locName]['bl_numbers'] = array_unique(
                array_merge($locationGroups[$locName]['bl_numbers'], $data['bl_numbers'])
            );
        }
        
        // Calculate container counts for each location
        $breakdown = [];
        foreach ($locationGroups as $locName => $data) {
            $blsForThisLocation = $data['bl_numbers'];
            $containerCount = API_Container::whereIn('blnumber', $blsForThisLocation)->count();
            
            if ($containerCount > 0) {
                $breakdown[] = [
                    'location' => $locName,
                    'container_count' => $containerCount,
                    'bl_count' => count($blsForThisLocation)
                ];
            }
        }
        
        // Sort by container count descending
        usort($breakdown, function($a, $b) {
            return $b['container_count'] - $a['container_count'];
        });
        
        return $breakdown;
    }

    // MODIFIED: Get container details with product_description instead of iso_code
    public function getContainerDetails(Request $request)
    {
        try {
            $date = $request->input('date');
            $type = $request->input('type'); // 'pol' or 'pod'
            $shipmentReference = $request->input('product_description');
            $locationFilter = $request->input('location');
            
            Log::info('=== GET CONTAINER DETAILS START ===');
            Log::info("Date: $date, Type: $type, Product Desc: " . ($shipmentReference ?? 'ALL') . ", Location: " . ($locationFilter ?? 'ALL'));
            
            // Parse date with timezone
            $parsedDate = Carbon::parse($date)->startOfDay();
            
            // STEP 1: Get routes for that date
            $query = API_Route::whereDate('date', $parsedDate)
                ->where('route_type', $type);
            
            // Apply shipment reference filter if provided
            if ($shipmentReference) {
                $bookingNumbers = Xls_OceanShipmentFix::where('product_description', $shipmentReference)
                    ->pluck('booking_number')
                    ->toArray();
                
                if (!empty($bookingNumbers)) {
                    $query->whereIn('blnumber', $bookingNumbers);
                } else {
                    return response()->json([
                        'status' => 'success',
                        'data' => [],
                        'total_containers' => 0,
                        'total_bl_numbers' => 0,
                        'type' => $type === 'pol' ? 'Departures' : 'Arrivals',
                        'date' => Carbon::parse($parsedDate)->format('d M Y'),
                        'port_info' => null,
                        'location_breakdown' => []
                    ]);
                }
            }
            
            $routes = $query->get();
            
            Log::info('Routes BEFORE location filter: ' . $routes->count());
            
            // Filter by location AFTER getting routes - only check this specific route_type's location
            if ($locationFilter) {
                // CRITICAL FIX: api_id is NOT unique across BLs!
                // Must check: blnumber + location (api_id) + name combination
                
                $filteredRoutes = collect();
                $uniqueKeys = []; // Track unique BL + Date + Type combinations
                
                foreach ($routes as $route) {
                    // Check if THIS route's location matches the filter for THIS blnumber
                    $locationMatch = API_Locations::where('blnumber', $route->blnumber)
                        ->where('api_id', $route->location)
                        ->where('name', $locationFilter)
                        ->exists();
                    
                    if ($locationMatch) {
                        // CRITICAL: Ensure no duplicate routes (same BL + date + type)
                        $uniqueKey = $route->blnumber . '|' . $route->date . '|' . $route->route_type;
                        
                        if (!in_array($uniqueKey, $uniqueKeys)) {
                            $filteredRoutes->push($route);
                            $uniqueKeys[] = $uniqueKey;
                        }
                    }
                }
                
                $routes = $filteredRoutes;
                Log::info('Routes AFTER location filter (' . $locationFilter . '): ' . $routes->count());
            }
            
            Log::info('Routes found: ' . $routes->count());
            
            // Debug: Check with raw query
            if ($routes->count() === 0) {
                Log::info("No routes found for Date: $date, Type: $type");
                
                // Try more flexible date matching
                $allRoutesForDebug = API_Route::whereRaw("DATE(date) = ?", [Carbon::parse($date)->format('Y-m-d')])
                    ->where('route_type', $type)
                    ->get();
                Log::info('Debug - Routes with RAW query: ' . $allRoutesForDebug->count());
                
                if ($allRoutesForDebug->count() > 0) {
                    Log::info('Debug - Found BLs: ' . $allRoutesForDebug->pluck('blnumber')->toJson());
                    $routes = $allRoutesForDebug;
                }
            }
            
            // STEP 2: Get unique BL numbers
            $blNumbers = $routes->pluck('blnumber')->unique()->values()->toArray();
            Log::info('Unique BL numbers: ' . json_encode($blNumbers));
            
            if (empty($blNumbers)) {
                return response()->json([
                    'status' => 'success',
                    'data' => [],
                    'total_containers' => 0,
                    'total_bl_numbers' => 0,
                    'type' => $type === 'pol' ? 'Departures' : 'Arrivals',
                    'date' => Carbon::parse($parsedDate)->format('d M Y'),
                    'port_info' => null,
                    'location_breakdown' => []
                ]);
            }
            
            // STEP 3: Get all containers AND product descriptions
            $containers = API_Container::whereIn('blnumber', $blNumbers)->get();
            Log::info('Total containers found: ' . $containers->count());
            
            // Get ALL product descriptions from Xls_OceanShipmentFix (can be multiple per booking_number)
            $allProductDescs = Xls_OceanShipmentFix::whereIn('booking_number', $blNumbers)
                ->select('booking_number', 'product_description')
                ->whereNotNull('product_description')
                ->where('product_description', '!=', '')
                ->get();
            
            // Group by booking_number to get array of product descriptions
            $productDescriptions = [];
            foreach ($allProductDescs as $item) {
                if (!isset($productDescriptions[$item->booking_number])) {
                    $productDescriptions[$item->booking_number] = [];
                }
                // Only add if not duplicate
                if (!in_array($item->product_description, $productDescriptions[$item->booking_number])) {
                    $productDescriptions[$item->booking_number][] = $item->product_description;
                }
            }
            Log::info('Product descriptions found for ' . count($productDescriptions) . ' booking numbers');
            
            // STEP 4: Get port location info
            $portLocations = API_Locations::whereIn('blnumber', $blNumbers)
                ->get()
                ->groupBy('blnumber');
            
            // STEP 5: Group by BL with product_description
            $groupedData = [];
            foreach ($blNumbers as $blNumber) {
                $blContainers = $containers->where('blnumber', $blNumber)->values();
                
                if ($blContainers->isNotEmpty()) {
                    $location = $routes->where('blnumber', $blNumber)->first()->location ?? 'Unknown';
                    
                    // Get product descriptions for this BL number (can be multiple)
                    $productDescs = $productDescriptions[$blNumber] ?? [];
                    
                    // Get port details from API_Locations
                    $blLocations = $portLocations->get($blNumber);
                    $portDetail = null;
                    
                    if ($blLocations) {
                        $matchedLocation = $blLocations->firstWhere('api_id', $location);
                        
                        if ($matchedLocation) {
                            // [ShipsGo] state selalu NULL untuk lokasi dari ShipsGo (mereka
                            // tidak punya level provinsi/state) - filter dulu biar full_address
                            // tidak jadi "Nama, , Negara" dengan koma kosong menggantung.
                            $portDetail = [
                                'name' => $matchedLocation->name,
                                'city' => $matchedLocation->name,
                                'state' => $matchedLocation->state,
                                'country' => $matchedLocation->country,
                                'country_code' => $matchedLocation->country_code,
                                'locode' => $matchedLocation->locode,
                                'full_address' => implode(', ', array_filter([
                                    $matchedLocation->name,
                                    $matchedLocation->state,
                                    $matchedLocation->country,
                                ]))
                            ];
                        }
                    }
                    
                    // Fallback
                    if (!$portDetail) {
                        $portDetail = [
                            'name' => 'Unknown Port',
                            'city' => 'Unknown',
                            'state' => null,
                            'country' => 'Unknown',
                            'country_code' => 'XX',
                            'locode' => 'XXXXX',
                            'full_address' => 'Location information not available'
                        ];
                    }
                    
                    $groupedData[] = [
                        'bl_number' => $blNumber,
                        'product_descriptions' => $productDescs, // Now it's an array
                        'location' => $location,
                        'port_detail' => $portDetail,
                        'container_count' => $blContainers->count(),
                        'containers' => $blContainers->map(function($c) use ($productDescs) {
                            return [
                                'container_number' => $c->number,
                                'product_descriptions' => $productDescs, // Now array
                                'size_type' => $c->size_type,
                                'status' => $c->status
                            ];
                        })->toArray()
                    ];
                    
                    $productLogText = empty($productDescs) ? 'No products' : implode(', ', $productDescs);
                    Log::info("BL: $blNumber - Containers: " . $blContainers->count() . " - Port: " . $portDetail['name'] . " - Products: " . $productLogText);
                }
            }
            
            // ✅ STEP 6: Calculate location breakdown FROM groupedData (FIXED)
            $locationBreakdown = [];
            $locationGroups = collect($groupedData)->groupBy('port_detail.name');
            
            foreach ($locationGroups as $locationName => $items) {
                $totalContainers = $items->sum('container_count');
                $totalBLs = $items->count();
                
                if ($totalContainers > 0) {
                    $locationBreakdown[] = [
                        'location' => $locationName,
                        'container_count' => $totalContainers,
                        'bl_count' => $totalBLs
                    ];
                }
            }
            
            // Sort by container count descending
            usort($locationBreakdown, function($a, $b) {
                return $b['container_count'] - $a['container_count'];
            });
            
            // Get primary port info
            $allPorts = collect($groupedData)->pluck('port_detail.name')->countBy();
            $primaryPort = $allPorts->sortDesc()->keys()->first();
            
            $result = [
                'status' => 'success',
                'data' => $groupedData,
                'total_containers' => $containers->count(),
                'total_bl_numbers' => count($blNumbers),
                'type' => $type === 'pol' ? 'Departures' : 'Arrivals',
                'date' => Carbon::parse($parsedDate)->format('d M Y'),
                'port_info' => [
                    'primary_port' => $primaryPort ?? 'Multiple Ports',
                    'unique_ports' => $allPorts->count() 
                ],
                'location_breakdown' => $locationBreakdown
            ];
            
            Log::info('Result: Total Containers = ' . $containers->count() . ', Total BLs = ' . count($blNumbers));
            Log::info('Location Breakdown: ' . json_encode($locationBreakdown));
            Log::info('=== GET CONTAINER DETAILS END ===');
            
            return response()->json($result);
            
        } catch (\Exception $e) {
            Log::error('Get container details error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch container details'
            ], 500);
        }
    }

    // Backward compatibility
    public function getEventDetails(Request $request)
    {
        try {
            $date = $request->input('date');
            $type = $request->input('type');
            $shipmentReference = $request->input('product_description');
            
            $query = API_Route::whereDate('date', $date)
                ->where('route_type', $type);

            if ($shipmentReference) {
                $bookingNumbers = Xls_OceanShipmentFix::where('product_description', $shipmentReference)
                    ->pluck('booking_number')
                    ->toArray();
                
                if (!empty($bookingNumbers)) {
                    $query->whereIn('blnumber', $bookingNumbers);
                }
            }

            $routes = $query->get();
                
            return response()->json([
                'status' => 'success',
                'data' => $routes,
                'type' => $type === 'pol' ? 'Departures' : 'Arrivals',
                'date' => Carbon::parse($date)->format('d M Y')
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch event details'
            ], 500);
        }
    }
}