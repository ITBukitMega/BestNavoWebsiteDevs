<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Xls_OceanShipmentFix;
use App\Models\MstTracking;
use App\Models\API_Route;
use Carbon\Carbon;

class ReportsController extends Controller
{
    /**
     * Display the IODP report page
     */
    public function iodp(Request $request)
    {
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
                "{$tableName}.note",
                "{$tableName}.price"
            )
            ->selectRaw('
                MAX(CASE WHEN pol.route_type = ? THEN pol.date END) as pol_date,
                MAX(CASE WHEN pod.route_type = ? THEN
                    COALESCE(pod.date, pod.predictive_eta)
                END) as pod_date,
                MAX(depart_deportation.date) as depart_deportation_description
            ', ['pol', 'pod'])
            ->leftJoin('API_Route as pol', function($join) use ($tableName) {
                $join->on("{$tableName}.booking_number", '=', 'pol.blnumber')
                     ->where('pol.route_type', '=', 'pol');
            })
            ->leftJoin('API_Route as pod', function($join) use ($tableName) {
                $join->on("{$tableName}.booking_number", '=', 'pod.blnumber')
                     ->where('pod.route_type', '=', 'pod');
            })
            // Depart Deportation: description dari event yang event_code-nya DEPA dan status-nya VDT
            ->leftJoin('API_Events as depart_deportation', function($join) use ($tableName) {
                $join->on("{$tableName}.booking_number", '=', 'depart_deportation.blnumber')
                     ->where('depart_deportation.event_code', '=', 'DEPA')
                     ->where('depart_deportation.status', '=', 'VDT');
            })
            ->leftJoin('MstTracking', "{$tableName}.booking_number", '=', 'MstTracking.blnumber')
            // PRIORITY 1: status_BM must be NULL
            ->whereNull("{$tableName}.status_BM")
            // PRIORITY 2: sppbdate must be NULL
            ->whereNull("{$tableName}.sppbdate")
            // PRIORITY 3: MR_Date must be NULL
            ->whereNull("{$tableName}.MR_Date")
            // PRIORITY 4: MstTracking status check
            // [ShipsGo] whereNotIn ke DELIVERED_STATUSES (bukan literal '!= DELIVERED' doang) -
            // biar booking ShipsGo yang sudah DISCHARGED juga keluar dari daftar pending IODP,
            // bukan nyangkut selamanya karena status-nya gak pernah persis sama dengan literal
            // 'DELIVERED' dari SeaRates lama.
            ->where(function($q) {
                $q->whereNotIn('MstTracking.status', MstTracking::DELIVERED_STATUSES)
                  ->orWhereNull('MstTracking.status');
            })
            ->groupBy(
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
                "{$tableName}.note",
                "{$tableName}.price"
            )
            // Urutan: grup PO "BI" dulu (asc), lalu grup PO "BM" (asc), baru sisanya (lot_intake asc)
            ->orderByRaw("
                CASE
                    WHEN {$tableName}.po_number LIKE 'BI%' THEN 1
                    WHEN {$tableName}.po_number LIKE 'BM%' THEN 2
                    ELSE 3
                END ASC
            ")
            ->orderByRaw("
                CASE
                    WHEN {$tableName}.po_number LIKE 'BI%' THEN TRY_CAST(SUBSTRING({$tableName}.po_number, 3, LEN({$tableName}.po_number)) AS BIGINT)
                    WHEN {$tableName}.po_number LIKE 'BM%' THEN TRY_CAST(SUBSTRING({$tableName}.po_number, 3, LEN({$tableName}.po_number)) AS BIGINT)
                    ELSE NULL
                END ASC
            ")
            ->orderBy("{$tableName}.lot_intake", 'asc');

        // Get all data for export
        $allShipments = $query->get();

        // Execute query with pagination
        $shipments = $query->paginate(50);

        // Hanya user dengan Contributor = 1 ATAU Admin = 1 yang boleh lihat kolom Price (termasuk di export excel)
        $canViewPrice = (bool) (session('is_contributor') || session('is_admin'));

        return view('Iodp', [
            'shipments' => $shipments,
            'allShipments' => $allShipments,
            'canViewPrice' => $canViewPrice
        ]);
    }

    /**
     * Display the Shipments report page
     * Shows all shipments with filtering capabilities
     */
    public function shipments(Request $request)
    {
        $tableName = (new Xls_OceanShipmentFix)->getTable();
        
        // Get filter values
        $filters = [
            'booking_number' => $request->input('booking_number'),
            'po_date_start' => $request->input('po_date_start'),
            'po_date_end' => $request->input('po_date_end'),
            'lot_intake' => $request->input('lot_intake'),
            'site' => $request->input('site'),
        ];
        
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
                "{$tableName}.note"
            )
            ->selectRaw('
                MAX(CASE WHEN pol.route_type = ? THEN pol.date END) as pol_date,
                MAX(CASE WHEN pod.route_type = ? THEN 
                    COALESCE(pod.date, pod.predictive_eta) 
                END) as pod_date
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
        
        // Apply filters
        if (!empty($filters['booking_number'])) {
            $query->where("{$tableName}.booking_number", 'LIKE', '%' . $filters['booking_number'] . '%');
        }
        
        if (!empty($filters['po_date_start'])) {
            $query->where("{$tableName}.po_date", '>=', Carbon::parse($filters['po_date_start'])->startOfDay());
        }
        
        if (!empty($filters['po_date_end'])) {
            $query->where("{$tableName}.po_date", '<=', Carbon::parse($filters['po_date_end'])->endOfDay());
        }
        
        if (!empty($filters['lot_intake'])) {
            $query->where("{$tableName}.lot_intake", 'LIKE', '%' . $filters['lot_intake'] . '%');
        }
        
        if (!empty($filters['site'])) {
            $query->where("{$tableName}.site", $filters['site']);
        }
        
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
            "{$tableName}.note"
        )
        // Urutan: grup PO "BI" dulu (asc), lalu grup PO "BM" (asc), baru sisanya (lot_intake asc)
        ->orderByRaw("
            CASE
                WHEN {$tableName}.po_number LIKE 'BI%' THEN 1
                WHEN {$tableName}.po_number LIKE 'BM%' THEN 2
                ELSE 3
            END ASC
        ")
        ->orderByRaw("
            CASE
                WHEN {$tableName}.po_number LIKE 'BI%' THEN TRY_CAST(SUBSTRING({$tableName}.po_number, 3, LEN({$tableName}.po_number)) AS BIGINT)
                WHEN {$tableName}.po_number LIKE 'BM%' THEN TRY_CAST(SUBSTRING({$tableName}.po_number, 3, LEN({$tableName}.po_number)) AS BIGINT)
                ELSE NULL
            END ASC
        ")
        ->orderBy("{$tableName}.lot_intake", 'asc');

        // Get distinct values for filter dropdowns
        $sites = Xls_OceanShipmentFix::select('site')
            ->distinct()
            ->whereNotNull('site')
            ->orderBy('site')
            ->pluck('site');
        
        $lotIntakes = Xls_OceanShipmentFix::select('lot_intake')
            ->distinct()
            ->whereNotNull('lot_intake')
            ->orderBy('lot_intake')
            ->pluck('lot_intake');
        
        // Get all filtered data for export
        $allShipments = $query->get();
        
        // Execute query with pagination
        $shipments = $query->paginate(50);
        
        return view('Shipments', [
            'shipments' => $shipments,
            'allShipments' => $allShipments,
            'filters' => $filters,
            'sites' => $sites,
            'lotIntakes' => $lotIntakes
        ]);
    }
}