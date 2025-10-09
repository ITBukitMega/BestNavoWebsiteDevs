<?php

namespace App\Http\Controllers;

use App\Models\Xls_OceanShipment;
use App\Models\API_Container;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OceanShipmentsController extends Controller
{
    /**
     * Display a listing of all ocean shipments
     */
    public function index()
    {
        try {
            // Get all ocean shipments ordered by created_at descending
            $oceanShipments = Xls_OceanShipment::orderBy('created_at', 'desc')->get();
            
            return view('ocean-shipments', compact('oceanShipments'));
            
        } catch (\Exception $e) {
            Log::error("Error fetching ocean shipments: " . $e->getMessage());
            
            return view('ocean-shipments')->with('error', 'Failed to load ocean shipments data.');
        }
    }

    /**
     * Search ocean shipments
     */
    public function search(Request $request)
    {
        try {
            $query = Xls_OceanShipment::query();
            
            // Search by booking number
            if ($request->filled('booking_number')) {
                $query->where('booking_number', 'like', '%' . $request->booking_number . '%');
            }
            
            // Search by shipper
            if ($request->filled('shipper')) {
                $query->where('shipper', 'like', '%' . $request->shipper . '%');
            }
            
            // Search by shipment reference
            if ($request->filled('shipment_reference')) {
                $query->where('shipment_reference', 'like', '%' . $request->shipment_reference . '%');
            }
            
            // Search by consignee
            if ($request->filled('consignee')) {
                $query->where('consignee', 'like', '%' . $request->consignee . '%');
            }
            
            // Search by ocean line
            if ($request->filled('ocean_line')) {
                $query->where('ocean_line', 'like', '%' . $request->ocean_line . '%');
            }
            
            // Search by MBL number
            if ($request->filled('mbl_number')) {
                $query->where('mbl_number', 'like', '%' . $request->mbl_number . '%');
            }
            
            // Search by HBL number
            if ($request->filled('hbl_number')) {
                $query->where('hbl_number', 'like', '%' . $request->hbl_number . '%');
            }
            
            $oceanShipments = $query->orderBy('created_at', 'desc')->get();
            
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
            // Get shipment data
            $shipment = Xls_OceanShipment::where('booking_number', $bookingNumber)->first();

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
}