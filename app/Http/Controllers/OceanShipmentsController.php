<?php

namespace App\Http\Controllers;

use App\Models\Xls_OceanShipment;
use App\Models\API_Container;
use App\Models\MstTracking;
use App\Models\Xls_OceanShipmentFix;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class OceanShipmentsController extends Controller
{
    /**
     * Display a listing of all ocean shipments
     */
    public function index(Request $request)
    {
        try {
            // Start with base query joining with MstTracking
            $query = Xls_OceanShipmentFix::leftJoin('MstTracking', 'Xls_OceanShipmentTesting.booking_number', '=', 'MstTracking.blnumber')
                ->select('Xls_OceanShipmentTesting.*', 'MstTracking.status as tracking_status')
                ->orderBy('Xls_OceanShipmentTesting.created_at', 'desc');
            
            // Apply status filter if provided
            if ($request->filled('status') && $request->status != 'ALL') {
                $query->where('MstTracking.status', $request->status);
            }
            
            $oceanShipments = $query->get();
            
            // Get status counts for the filter badges
            $statusCounts = $this->getStatusCounts();
            
            return view('ocean-shipments', compact('oceanShipments', 'statusCounts'));
            
        } catch (\Exception $e) {
            Log::error("Error fetching ocean shipments: " . $e->getMessage());
            
            return view('ocean-shipments')->with('error', 'Failed to load ocean shipments data.');
        }
    }

    /**
     * Get counts for each status
     */
    private function getStatusCounts()
    {
        try {
            $counts = Xls_OceanShipmentFix::leftJoin('MstTracking', 'Xls_OceanShipmentTesting.booking_number', '=', 'MstTracking.blnumber')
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
            Log::error("Error getting status counts: " . $e->getMessage());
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
            $query = Xls_OceanShipmentFix::leftJoin('MstTracking', 'Xls_OceanShipmentTesting.booking_number', '=', 'MstTracking.blnumber')
                ->select('Xls_OceanShipmentTesting.*', 'MstTracking.status as tracking_status');
            
            // Apply status filter
            if ($request->filled('status') && $request->status != 'ALL') {
                $query->where('MstTracking.status', $request->status);
            }
            
            // Search by booking number
            if ($request->filled('booking_number')) {
                $query->where('Xls_OceanShipmentTesting.booking_number', 'like', '%' . $request->booking_number . '%');
            }

            // Search by po date
            if ($request->filled('po_date')) {
                $query->where('Xls_OceanShipmentTesting.po_date', 'like', '%' . $request->po_date . '%');
            }

            // Search by po_number
            if ($request->filled('po_number')) {
                $query->where('Xls_OceanShipmentTesting.po_number', 'like', '%' . $request->po_number . '%');
            }

            // Search by supplier_name
            if ($request->filled('supplier_name')) {
                $query->where('Xls_OceanShipmentTesting.supplier_name', 'like', '%' . $request->supplier_name . '%');
            }
            
            // Search by ocean line
            if ($request->filled('ocean_line')) {
                $query->where('Xls_OceanShipmentTesting.ocean_line', 'like', '%' . $request->ocean_line . '%');
            }

            // Search by lot month
            if ($request->filled('lot_month')) {
                $query->where('Xls_OceanShipmentTesting.lot_month', 'like', '%' . $request->lot_month . '%');
            }

            // Search by lot intake
            if ($request->filled('lot_intake')) {
                $query->where('Xls_OceanShipmentTesting.lot_intake', 'like', '%' . $request->lot_intake . '%');
            }

            // Search by product description
            if ($request->filled('product_description')) {
                $query->where('Xls_OceanShipmentTesting.product_description', 'like', '%' . $request->product_description . '%');
            }

            // Search by product quantity
            if ($request->filled('product_quantity')) {
                $query->where('Xls_OceanShipmentTesting.product_quantity', 'like', '%' . $request->product_quantity . '%');
            }

            // Search by site
            if ($request->filled('site')) {
                $query->where('Xls_OceanShipmentTesting.site', 'like', '%' . $request->site . '%');
            }

            // Search by promised eta
            if ($request->filled('promised_eta')) {
                $query->where('Xls_OceanShipmentTesting.promised_eta', 'like', '%' . $request->promised_eta . '%');
            }

            // Search by promised etd
            if ($request->filled('promised_etd')) {
                $query->where('Xls_OceanShipmentTesting.promised_etd', 'like', '%' . $request->promised_etd . '%');
            }

            // Search by for
            if ($request->filled('for')) {
                $query->where('Xls_OceanShipmentTesting.for', 'like', '%' . $request->for . '%');
            }

            // Search by ata
            if ($request->filled('ata')) {
                $query->where('Xls_OceanShipmentTesting.ata', 'like', '%' . $request->ata . '%');
            }

            // Search by atd
            if ($request->filled('atd')) {
                $query->where('Xls_OceanShipmentTesting.atd', 'like', '%' . $request->atd . '%');
            }
            
            // Search by shipper
            if ($request->filled('shipper')) {
                $query->where('Xls_OceanShipmentTesting.shipper', 'like', '%' . $request->shipper . '%');
            }

            // Search by shipment reference
            if ($request->filled('shipment_reference')) {
                $query->where('Xls_OceanShipmentTesting.shipment_reference', 'like', '%' . $request->shipment_reference . '%');
            }
            
            // Search by consignee
            if ($request->filled('consignee')) {
                $query->where('Xls_OceanShipmentTesting.consignee', 'like', '%' . $request->consignee . '%');
            }
            
            // Search by MBL number
            if ($request->filled('mbl_number')) {
                $query->where('Xls_OceanShipmentTesting.mbl_number', 'like', '%' . $request->mbl_number . '%');
            }
            
            // Search by HBL number
            if ($request->filled('hbl_number')) {
                $query->where('Xls_OceanShipmentTesting.hbl_number', 'like', '%' . $request->hbl_number . '%');
            }
            
            $oceanShipments = $query->orderBy('Xls_OceanShipmentTesting.created_at', 'desc')->get();
            
            return response()->json([
                'status' => 'success',
                'data' => $oceanShipments,
                'count' => $oceanShipments->count()
            ]);
            
        } catch (\Exception $e) {
            Log::error("Error searching ocean shipments: " . $e->getMessage());
            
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
            Log::error("Error fetching containers for booking {$bookingNumber}: " . $e->getMessage());
            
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
            Log::error("Error fetching container count for booking {$bookingNumber}: " . $e->getMessage());
            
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
            Log::error("Error fetching container details for {$containerNumber}: " . $e->getMessage());
            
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
            // Get shipment data with tracking status
            $shipment = Xls_OceanShipmentFix::leftJoin('MstTracking', 'Xls_OceanShipmentTesting.booking_number', '=', 'MstTracking.blnumber')
                ->select('Xls_OceanShipmentTesting.*', 'MstTracking.status as tracking_status')
                ->where('Xls_OceanShipmentTesting.booking_number', $bookingNumber)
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
            Log::error("Error fetching shipment with containers for {$bookingNumber}: " . $e->getMessage());
            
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
            // Check user role - only Admin and Contributor can delete
            if (!session('is_admin') && !session('is_contributor')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You do not have permission to delete shipments.'
                ], 403);
            }

            // Start transaction
            DB::beginTransaction();

            try {
                // Delete from Xls_OceanShipmentFix
                $deleted = Xls_OceanShipmentFix::where('booking_number', $bookingNumber)->delete();

                if (!$deleted) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Shipment not found.'
                    ], 404);
                }

                // Delete all related data from tracking tables
                MstTracking::where('blnumber', $bookingNumber)->delete();
                API_Container::where('blnumber', $bookingNumber)->delete();
                
                // Also delete from API_Events and API_Route if they exist
                try {
                    \App\Models\API_Events::where('blnumber', $bookingNumber)->delete();
                } catch (\Exception $e) {
                    // Table might not exist, continue
                }
                
                try {
                    \App\Models\API_Route::where('blnumber', $bookingNumber)->delete();
                } catch (\Exception $e) {
                    // Table might not exist, continue
                }

                // Commit transaction
                DB::commit();

                Log::info("Shipment {$bookingNumber} and all related data deleted by user " . session('EmpID'));

                return response()->json([
                    'status' => 'success',
                    'message' => 'Shipment and all related data have been deleted successfully.'
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error("Error deleting shipment {$bookingNumber}: " . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete shipment. Please try again.'
            ], 500);
        }
    }
}