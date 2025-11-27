<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Xls_OceanShipmentFix;
use App\Models\API_Route;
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
        
        // Query shipments within date range with API_Route data
        $tableName = (new Xls_OceanShipmentFix)->getTable(); // Get actual table name
        
        $query = Xls_OceanShipmentFix::select(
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
                "{$tableName}.atd"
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
            ->whereBetween("{$tableName}.po_date", [$startDate, $endDate])
            ->groupBy(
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
                "{$tableName}.atd"
            );
        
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