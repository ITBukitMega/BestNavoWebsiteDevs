<?php

namespace App\Http\Controllers;

use App\Models\Xls_OceanShipment;
use App\Models\Xls_OceanShipmentFix;
use Illuminate\Http\Request;

class ImportManualOceanShipments extends Controller
{
    public function index() {
        // Pass user role to view for frontend restrictions
        $isViewer = session('is_viewer') && !session('is_admin') && !session('is_contributor');
        return view("ocean-shipments-combined", compact('isViewer'));
    }

    public function store(Request $request) {
        // Check if user is viewer - viewers cannot add shipments
        if (session('is_viewer') && !session('is_admin') && !session('is_contributor')) {
            return redirect()->back()->with('error', 'You do not have permission to add shipments. Viewers have read-only access.');
        }

        $request->validate([
            'booking_number' => 'required|unique:Xls_OceanShipmentTesting,booking_number',
            'po_date' => 'required',
            'po_number' => 'required',
            'supplier_name'=> 'required',
            'ocean_line' => 'required',
            'lot_month' => 'required',
            'lot_intake' => 'required',
            'grade' => 'required',
            'product_description' => 'required',
            'product_quantity' => 'required',
            'site' => 'required',
            'promised_eta' => 'required',
            'promised_etd' => 'required',
            'for' => 'required',
            'ata' => 'required',
            'atd' => 'required',
            'team_names' => 'required'
        ]);

        Xls_OceanShipmentFix::create($request->all());

        return redirect()->back()->with('success', 'Import data manually Successfully');
    }
}