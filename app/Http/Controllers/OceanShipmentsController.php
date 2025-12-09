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
     * Display a listing of all ocean shipments
     * Modified: Added ocean_line from MstTracking.sealine_name and ATD/ATA from API_Route
     */
    public function index(Request $request)
    {
        try {
            // Get the actual table name from the model
            $tableName = (new Xls_OceanShipmentFix)->getTable();
            
            // Build query with proper joins - similar to ReportsController
            $query = Xls_OceanShipmentFix::select(
                    "{$tableName}.id",
                    "{$tableName}.booking_number",
                    "{$tableName}.po_date",
                    "{$tableName}.po_number",
                    "{$tableName}.supplier_name",
                    'MstTracking.sealine_name as ocean_line',  // Ocean line from MstTracking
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
                    'MstTracking.status as tracking_status'
                )
                // Add ATD (pol_date) and ATA (pod_date) from API_Route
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

            // Apply status filter if provided
            if ($request->filled('status') && $request->status != 'ALL') {
                $query->where('MstTracking.status', $request->status);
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
                'MstTracking.status'
            );

            $oceanShipments = $query->orderBy("{$tableName}.created_at", 'desc')->get();

            // Get status counts for the filter badges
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

            // Get total count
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
     * Search ocean shipments with status filter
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

            // Search by ocean line (now from MstTracking.sealine_name)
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

            // Search by product quantity
            if ($request->filled('product_quantity')) {
                $query->where("{$tableName}.product_quantity", 'like', '%' . $request->product_quantity . '%');
            }

            // Search by site
            if ($request->filled('site')) {
                $query->where("{$tableName}.site", 'like', '%' . $request->site . '%');
            }

            // Search by promised eta
            if ($request->filled('promised_eta')) {
                $query->where("{$tableName}.promised_eta", 'like', '%' . $request->promised_eta . '%');
            }

            // Search by promised etd
            if ($request->filled('promised_etd')) {
                $query->where("{$tableName}.promised_etd", 'like', '%' . $request->promised_etd . '%');
            }

            // Search by for
            if ($request->filled('for')) {
                $query->where("{$tableName}.for", 'like', '%' . $request->for . '%');
            }

            // Search by ata
            if ($request->filled('ata')) {
                $query->where("{$tableName}.ata", 'like', '%' . $request->ata . '%');
            }

            // Search by atd
            if ($request->filled('atd')) {
                $query->where("{$tableName}.atd", 'like', '%' . $request->atd . '%');
            }

            // Search by shipper
            if ($request->filled('shipper')) {
                $query->where("{$tableName}.shipper", 'like', '%' . $request->shipper . '%');
            }

            // Search by shipment reference
            if ($request->filled('shipment_reference')) {
                $query->where("{$tableName}.shipment_reference", 'like', '%' . $request->shipment_reference . '%');
            }

            // Search by consignee
            if ($request->filled('consignee')) {
                $query->where("{$tableName}.consignee", 'like', '%' . $request->consignee . '%');
            }

            // Search by MBL number
            if ($request->filled('mbl_number')) {
                $query->where("{$tableName}.mbl_number", 'like', '%' . $request->mbl_number . '%');
            }

            // Search by HBL number
            if ($request->filled('hbl_number')) {
                $query->where("{$tableName}.hbl_number", 'like', '%' . $request->hbl_number . '%');
            }

            // Group by for aggregate functions
            $query->groupBy(
                "{$tableName}.id",
                "{$tableName}.booking_number",
                "{$tableName}.po_date",
                "{$tableName}.po_number",
                "{$tableName}.supplier_name",
                "{$tableName}.ocean_line",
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
                "{$tableName}.sppbdate",
                "{$tableName}.team_names",
                "{$tableName}.created_at",
                "{$tableName}.updated_at",
                'MstTracking.sealine_name',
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
                'message' => 'Failed to search ocean shipments.'
            ], 500);
        }
    }

    /**
     * Get containers for a specific booking number
     */
    public function getContainers($bookingNumber)
    {
        try {
            // Get containers by booking number (BL Number)
            $containers = API_Container::where('blnumber', $bookingNumber)
                ->orderBy('syncTime', 'desc')
                ->get();

            // Transform data for better frontend handling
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
     * This is a lighter endpoint just for getting the count without full data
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
            
            // Get shipment data with tracking status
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

            // Get containers for this shipment
            $containers = API_Container::where('blnumber', $bookingNumber)
                ->orderBy('syncTime', 'desc')
                ->get();

            // Transform container data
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
     * Delete a shipment and all its related data
     * Only accessible by Admin and Contributor roles
     */
    public function delete($bookingNumber)
    {
        try {
            DB::beginTransaction();

            // Get booking details before delete
            $booking = Xls_OceanShipmentFix::where('booking_number', $bookingNumber)->first();

            if (!$booking) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Booking number not found'
                ], 404);
            }

            // Delete containers
            API_Container::where('blnumber', $bookingNumber)->delete();
            
            // Delete tracking
            MstTracking::where('blnumber', $bookingNumber)->delete();
            
            // Delete shipment
            Xls_OceanShipmentFix::where('booking_number', $bookingNumber)->delete();

            // Insert log dengan waktu WIB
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