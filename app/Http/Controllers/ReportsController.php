<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Xls_OceanShipmentFix;
use Carbon\Carbon;

class ReportsController extends Controller
{
    /**
     * Display the IODP report page
     */
    public function iodp(Request $request)
    {
        // Get date filters from request or set defaults
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : Carbon::now()->subDays(30)->startOfDay();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : Carbon::now()->endOfDay();
        
        // Query shipments within date range
        $query = Xls_OceanShipmentFix::whereBetween('po_date', [$startDate, $endDate]);
        
        // Get all data for export
        $allShipments = $query->get();
        
        // Execute query with pagination
        $shipments = $query->paginate(50);
        
        return view('Iodp', [
            'shipments' => $shipments,
            'allShipments' => $allShipments,
            'startDate' => $startDate->format('Y-m-d'),
            'endDate' => $endDate->format('Y-m-d')
        ]);
    }
}