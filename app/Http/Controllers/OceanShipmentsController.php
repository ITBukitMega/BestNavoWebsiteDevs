<?php

namespace App\Http\Controllers;

use App\Models\Xls_OceanShipment;
use App\Models\API_Container;
use App\Models\MstTracking;
use App\Models\Xls_OceanShipmentFix;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log as LogFacade;
use Illuminate\Support\Facades\DB;
use App\Models\Log as LogModel;
use Carbon\Carbon;

class OceanShipmentsController extends Controller
{
    /**
     * Display a listing of all ocean shipments with pagination and search
     */
    public function index(Request $request)
    {
        try {
            $tableName = (new Xls_OceanShipmentFix)->getTable();
            
            $query = Xls_OceanShipmentFix::select(
                    "{$tableName}.id",
                    "{$tableName}.booking_number",
                    "{$tableName}.po_date",
                    "{$tableName}.po_number",
                    "{$tableName}.supplier_name",
                    'MstTracking.sealine_name as ocean_line',
                    "{$tableName}.lot_month",
                    "{$tableName}.lot_intake",
                    "{$tableName}.grade",
                    "{$tableName}.product_description",
                    "{$tableName}.product_quantity",
                    "{$tableName}.site",
                    "{$tableName}.promised_eta",
                    "{$tableName}.promised_etd",
                    "{$tableName}.for",
                    "{$tableName}.ata",
                    "{$tableName}.atd",
                    "{$tableName}.created_at",
                    'MstTracking.status as tracking_status',
                    "{$tableName}.status_BM as status_bm"
                )
                ->selectRaw('
                    MAX(CASE WHEN pol.route_type = ? THEN pol.date END) as pol_date,
                    MAX(CASE WHEN pod.route_type = ? THEN pod.date END) as pod_date
                ', ['pol', 'pod'])
                ->leftJoin('API_Route as pol', function($join) use ($tableName) {
                    $join->on("{$tableName}.booking_number", '=', 'pol.blnumber')
                         ->where('pol.route_type', '=', 'pol');
                })
                ->leftJoin('API_Route as pod', function($join) use ($tableName) {
                    $join->on("{$tableName}.booking_number", '=', 'pod.blnumber')
                         ->where('pod.route_type', '=', 'pod');
                })
                ->leftJoin('MstTracking', "{$tableName}.booking_number", '=', 'MstTracking.blnumber');

            // Apply status filter
            if ($request->filled('status') && $request->status != 'ALL') {
                $query->where('MstTracking.status', $request->status);
            }

            // ============================================
            // GLOBAL SEARCH - Search across all columns
            // ============================================
            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where(function($q) use ($tableName, $searchTerm) {
                    $q->where("{$tableName}.booking_number", 'LIKE', "%{$searchTerm}%")
                      ->orWhere("{$tableName}.po_number", 'LIKE', "%{$searchTerm}%")
                      ->orWhere("{$tableName}.supplier_name", 'LIKE', "%{$searchTerm}%")
                      ->orWhere('MstTracking.sealine_name', 'LIKE', "%{$searchTerm}%")
                      ->orWhere("{$tableName}.lot_month", 'LIKE', "%{$searchTerm}%")
                      ->orWhere("{$tableName}.lot_intake", 'LIKE', "%{$searchTerm}%")
                      ->orWhere("{$tableName}.grade", 'LIKE', "%{$searchTerm}%")
                      ->orWhere("{$tableName}.product_description", 'LIKE', "%{$searchTerm}%")
                      ->orWhere("{$tableName}.product_quantity", 'LIKE', "%{$searchTerm}%")
                      ->orWhere("{$tableName}.site", 'LIKE', "%{$searchTerm}%")
                      ->orWhere("{$tableName}.for", 'LIKE', "%{$searchTerm}%");
                });
            }

            // Group by all non-aggregated columns
            $query->groupBy(
                "{$tableName}.id",
                "{$tableName}.booking_number",
                "{$tableName}.po_date",
                "{$tableName}.po_number",
                "{$tableName}.supplier_name",
                'MstTracking.sealine_name',
                "{$tableName}.lot_month",
                "{$tableName}.lot_intake",
                "{$tableName}.grade",
                "{$tableName}.product_description",
                "{$tableName}.product_quantity",
                "{$tableName}.site",
                "{$tableName}.promised_eta",
                "{$tableName}.promised_etd",
                "{$tableName}.for",
                "{$tableName}.ata",
                "{$tableName}.atd",
                "{$tableName}.created_at",
                'MstTracking.status',
                "{$tableName}.status_BM"
            );

            // Pagination 50 per page
            $oceanShipments = $query->orderBy("{$tableName}.created_at", 'desc')->paginate(50);

            // Get status counts
            $statusCounts = $this->getStatusCounts();

            return view('ocean-shipments', compact('oceanShipments', 'statusCounts'));
        } catch (\Exception $e) {
            LogFacade::error("Error fetching ocean shipments: " . $e->getMessage());
            return view('ocean-shipments')->with('error', 'Failed to load ocean shipments data.');
        }
    }

    /**
     * Get counts for each status
     */
    private function getStatusCounts()
    {
        try {
            $tableName = (new Xls_OceanShipmentFix)->getTable();
            
            $counts = Xls_OceanShipmentFix::leftJoin('MstTracking', "{$tableName}.booking_number", '=', 'MstTracking.blnumber')
                ->select('MstTracking.status', DB::raw('count(*) as total'))
                ->groupBy('MstTracking.status')
                ->pluck('total', 'status')
                ->toArray();

            $total = Xls_OceanShipmentFix::count();

            return [
                'ALL' => $total,
                'IN_TRANSIT' => $counts['IN_TRANSIT'] ?? 0,
                'DELIVERED' => $counts['DELIVERED'] ?? 0,
                'PLANNED' => $counts['PLANNED'] ?? 0,
            ];
        } catch (\Exception $e) {
            LogFacade::error("Error getting status counts: " . $e->getMessage());
            return [
                'ALL' => 0,
                'IN_TRANSIT' => 0,
                'DELIVERED' => 0,
                'PLANNED' => 0,
            ];
        }
    }

    /**
     * Search ocean shipments (API endpoint for AJAX if needed)
     */
    public function search(Request $request)
    {
        try {
            $tableName = (new Xls_OceanShipmentFix)->getTable();
            
            $query = Xls_OceanShipmentFix::select(
                    "{$tableName}.*",
                    'MstTracking.sealine_name as ocean_line',
                    'MstTracking.status as tracking_status'
                )
                ->selectRaw('
                    MAX(CASE WHEN pol.route_type = ? THEN pol.date END) as pol_date,
                    MAX(CASE WHEN pod.route_type = ? THEN pod.date END) as pod_date
                ', ['pol', 'pod'])
                ->leftJoin('API_Route as pol', function($join) use ($tableName) {
                    $join->on("{$tableName}.booking_number", '=', 'pol.blnumber')
                         ->where('pol.route_type', '=', 'pol');
                })
                ->leftJoin('API_Route as pod', function($join) use ($tableName) {
                    $join->on("{$tableName}.booking_number", '=', 'pod.blnumber')
                         ->where('pod.route_type', '=', 'pod');
                })
                ->leftJoin('MstTracking', "{$tableName}.booking_number", '=', 'MstTracking.blnumber');

            // Apply status filter
            if ($request->filled('status') && $request->status != 'ALL') {
                $query->where('MstTracking.status', $request->status);
            }

            // Search by booking number
            if ($request->filled('booking_number')) {
                $query->where("{$tableName}.booking_number", 'like', '%' . $request->booking_number . '%');
            }

            // Search by po date
            if ($request->filled('po_date')) {
                $query->where("{$tableName}.po_date", 'like', '%' . $request->po_date . '%');
            }

            // Search by po_number
            if ($request->filled('po_number')) {
                $query->where("{$tableName}.po_number", 'like', '%' . $request->po_number . '%');
            }

            // Search by supplier_name
            if ($request->filled('supplier_name')) {
                $query->where("{$tableName}.supplier_name", 'like', '%' . $request->supplier_name . '%');
            }

            // Search by ocean line
            if ($request->filled('ocean_line')) {
                $query->where('MstTracking.sealine_name', 'like', '%' . $request->ocean_line . '%');
            }

            // Search by lot month
            if ($request->filled('lot_month')) {
                $query->where("{$tableName}.lot_month", 'like', '%' . $request->lot_month . '%');
            }

            // Search by lot intake
            if ($request->filled('lot_intake')) {
                $query->where("{$tableName}.lot_intake", 'like', '%' . $request->lot_intake . '%');
            }

            // Search by product description
            if ($request->filled('product_description')) {
                $query->where("{$tableName}.product_description", 'like', '%' . $request->product_description . '%');
            }

            // Search by site
            if ($request->filled('site')) {
                $query->where("{$tableName}.site", 'like', '%' . $request->site . '%');
            }

            // Group by
            $query->groupBy(
                "{$tableName}.id",
                "{$tableName}.booking_number",
                "{$tableName}.po_date",
                "{$tableName}.po_number",
                "{$tableName}.supplier_name",
                'MstTracking.sealine_name',
                "{$tableName}.lot_month",
                "{$tableName}.lot_intake",
                "{$tableName}.grade",
                "{$tableName}.product_description",
                "{$tableName}.product_quantity",
                "{$tableName}.site",
                "{$tableName}.promised_eta",
                "{$tableName}.promised_etd",
                "{$tableName}.for",
                "{$tableName}.ata",
                "{$tableName}.atd",
                "{$tableName}.created_at",
                "{$tableName}.updated_at",
                'MstTracking.status'
            );

            $oceanShipments = $query->orderBy("{$tableName}.created_at", 'desc')->get();

            return response()->json([
                'status' => 'success',
                'data' => $oceanShipments,
                'count' => $oceanShipments->count()
            ]);
        } catch (\Exception $e) {
            LogFacade::error("Error searching ocean shipments: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to search ocean shipments.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get containers for a specific booking number
     */
    public function getContainers($bookingNumber)
    {
        try {
            $containers = API_Container::where('blnumber', $bookingNumber)
                ->orderBy('syncTime', 'desc')
                ->get();

            $transformedContainers = $containers->map(function ($container) {
                return [
                    'number' => $container->number,
                    'iso_code' => $container->iso_code,
                    'size_type' => $container->size_type,
                    'status' => $container->status,
                    'syncTime' => $container->syncTime,
                    'blnumber' => $container->blnumber
                ];
            });

            return response()->json([
                'status' => 'success',
                'booking_number' => $bookingNumber,
                'containers' => $transformedContainers,
                'count' => $transformedContainers->count()
            ]);
        } catch (\Exception $e) {
            LogFacade::error("Error fetching containers for booking {$bookingNumber}: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch container data.',
                'booking_number' => $bookingNumber
            ], 500);
        }
    }

    /**
     * Get container count for a specific booking number
     */
    public function getContainerCount($bookingNumber)
    {
        try {
            $count = API_Container::where('blnumber', $bookingNumber)->count();

            return response()->json([
                'status' => 'success',
                'booking_number' => $bookingNumber,
                'count' => $count
            ]);
        } catch (\Exception $e) {
            LogFacade::error("Error fetching container count for booking {$bookingNumber}: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch container count.',
                'booking_number' => $bookingNumber,
                'count' => 0
            ], 500);
        }
    }

    /**
     * Get specific container details
     */
    public function getContainerDetails($containerNumber)
    {
        try {
            $container = API_Container::where('number', $containerNumber)->first();

            if (!$container) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Container not found.'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'container' => [
                    'number' => $container->number,
                    'iso_code' => $container->iso_code,
                    'size_type' => $container->size_type,
                    'status' => $container->status,
                    'syncTime' => $container->syncTime,
                    'blnumber' => $container->blnumber
                ]
            ]);
        } catch (\Exception $e) {
            LogFacade::error("Error fetching container details for {$containerNumber}: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch container details.'
            ], 500);
        }
    }

    /**
     * Get shipment with containers (combined data)
     */
    public function getShipmentWithContainers($bookingNumber)
    {
        try {
            $tableName = (new Xls_OceanShipmentFix)->getTable();
            
            $shipment = Xls_OceanShipmentFix::leftJoin('MstTracking', "{$tableName}.booking_number", '=', 'MstTracking.blnumber')
                ->select("{$tableName}.*", 'MstTracking.status as tracking_status', 'MstTracking.sealine_name as ocean_line')
                ->where("{$tableName}.booking_number", $bookingNumber)
                ->first();

            if (!$shipment) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Shipment not found.'
                ], 404);
            }

            $containers = API_Container::where('blnumber', $bookingNumber)
                ->orderBy('syncTime', 'desc')
                ->get();

            $transformedContainers = $containers->map(function ($container) {
                return [
                    'number' => $container->number,
                    'iso_code' => $container->iso_code,
                    'size_type' => $container->size_type,
                    'status' => $container->status,
                    'syncTime' => $container->syncTime,
                    'blnumber' => $container->blnumber
                ];
            });

            return response()->json([
                'status' => 'success',
                'shipment' => $shipment,
                'containers' => $transformedContainers,
                'container_count' => $transformedContainers->count()
            ]);
        } catch (\Exception $e) {
            LogFacade::error("Error fetching shipment with containers for {$bookingNumber}: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch shipment and container data.'
            ], 500);
        }
    }

    /**
     * Mark selected shipments as completed (Delivered)
     * Updates status_BM field in Xls_OceanShipment table
     */
    public function markAsCompleted(Request $request)
{
    // Tambahkan header JSON di awal
    header('Content-Type: application/json');
    
    try {
        $request->validate([
            'booking_numbers' => 'required|array|min:1',
            'booking_numbers.*' => 'required|string'
        ]);

        DB::beginTransaction();

        $bookingNumbers = $request->booking_numbers;
        $updatedCount = 0;
        $failedBookings = [];

        foreach ($bookingNumbers as $bookingNumber) {
            $updated = Xls_OceanShipmentFix::where('booking_number', $bookingNumber)
                ->update([
                    'status_BM' => 'Delivered',
                    'updated_at' => Carbon::now('Asia/Jakarta')
                ]);

            if ($updated) {
                $updatedCount++;
                
                LogModel::create([
                    'EmpID' => session('EmpID'),
                    'EmpName' => session('EmpName'),
                    'Action' => 'Mark as Completed',
                    'BookingNumber' => $bookingNumber,
                    'CreatedAt' => Carbon::now('Asia/Jakarta')
                ]);
            } else {
                $failedBookings[] = $bookingNumber;
            }
        }

        DB::commit();

        // Return JSON response
        return response()->json([
            'status' => 'success',
            'message' => $updatedCount . ' shipment(s) marked as completed successfully',
            'updated_count' => $updatedCount
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        DB::rollBack();
        return response()->json([
            'status' => 'error',
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);
        
    } catch (\Exception $e) {
        DB::rollBack();
        LogFacade::error("Error marking shipments as completed: " . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to mark shipments as completed: ' . $e->getMessage()
        ], 500);
    }
}

    /**
     * Delete a shipment and all its related data
     * Only accessible by Admin and Contributor roles
     */
    public function delete($bookingNumber)
    {
        try {
            DB::beginTransaction();

            $booking = Xls_OceanShipmentFix::where('booking_number', $bookingNumber)->first();

            if (!$booking) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Booking number not found'
                ], 404);
            }

            // Delete related data
            API_Container::where('blnumber', $bookingNumber)->delete();
            MstTracking::where('blnumber', $bookingNumber)->delete();
            
            // Delete from API_Route as well
            DB::table('API_Route')->where('blnumber', $bookingNumber)->delete();
            
            // Delete shipment
            Xls_OceanShipmentFix::where('booking_number', $bookingNumber)->delete();

            // Insert log
            LogModel::create([
                'EmpID' => session('EmpID'),
                'EmpName' => session('EmpName'),
                'Action' => 'Delete',
                'BookingNumber' => $bookingNumber,
                'CreatedAt' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Shipment deleted successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            LogFacade::error("Error deleting shipment {$bookingNumber}: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}