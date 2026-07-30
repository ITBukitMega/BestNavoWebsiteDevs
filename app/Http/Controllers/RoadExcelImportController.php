<?php

namespace App\Http\Controllers;

use App\Imports\RoadShipmentImport;
use App\Models\RoadSuratJalan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class RoadExcelImportController extends Controller
{
    // Halaman upload excel Road Shipments
    public function index()
    {
        // Viewer cuma read-only, sama kayak halaman ocean shipments
        $isViewer = session('is_viewer') && !session('is_admin') && !session('is_contributor');
        return view('road-shipments-import', compact('isViewer'));
    }

    // Proses upload excel -> insert banyak Surat Jalan + generate token/QR per baris
    public function store(Request $request)
    {
        // Viewer tidak boleh import
        if (session('is_viewer') && !session('is_admin') && !session('is_contributor')) {
            return redirect()->back()->with('error', 'You do not have permission to import files.');
        }

        // Naikkin limit PHP biar file besar tidak ke-cut
        set_time_limit(0);
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '512M');

        $request->validate([
            'file' => 'required|file|mimes:xls,xlsx,csv|max:10240',
        ], [
            'file.required' => 'File harus dipilih',
            'file.mimes'    => 'File harus berformat Excel (.xlsx, .xls) atau CSV.',
            'file.max'      => 'Ukuran file maksimal 10MB.',
        ]);

        try {
            $file = $request->file('file');
            Log::info('===== IMPORT EXCEL ROAD SHIPMENTS DIMULAI =====');
            Log::info('File: ' . $file->getClientOriginalName() . ' (' . round($file->getSize() / 1024) . ' KB)');
            Log::info('User: ' . session('EmpName') . ' (' . session('EmpID') . ')');

            // step 1 : baca file excel
            $import = new RoadShipmentImport();
            Excel::import($import, $file);
            $rows = $import->getImportedData();

            if (empty($rows)) {
                Log::warning('STEP 1 - Tidak ada data yang terbaca dari Excel');
                return back()->withErrors(['file' => 'Tidak ada data yang berhasil di-import dari file Excel. Pastikan menggunakan template yang benar.']);
            }

            Log::info('STEP 1 - Excel terbaca: ' . count($rows) . ' baris');

            // step 2 : validasi tiap baris & insert + generate token unik per baris
            $now           = Carbon::now('Asia/Jakarta');
            $totalInserted = 0;
            $skippedRows   = [];

            foreach ($rows as $i => $row) {
                $rowNum = $i + 2; // +2 karena baris 1 excel = header

                $missing = [];
                foreach (['po_number', 'product', 'delivery_date', 'qty', 'pengirim', 'site', 'pt_tujuan', 'address'] as $field) {
                    if (empty($row[$field])) {
                        $missing[] = $field;
                    }
                }

                if (!empty($missing)) {
                    $skippedRows[] = "Baris {$rowNum}: kolom kosong (" . implode(', ', $missing) . ")";
                    continue;
                }

                RoadSuratJalan::create([
                    'token'             => Str::random(10), // token unik per baris, langsung siap di-QR
                    'po_number'         => $row['po_number'],
                    'product'           => $row['product'],
                    'delivery_date'     => $row['delivery_date'],
                    'qty'               => strtoupper($row['qty']),
                    'pengirim'          => $row['pengirim'],
                    'site'              => $row['site'],
                    'pt_tujuan'         => $row['pt_tujuan'],
                    'address'           => $row['address'],
                    'created_by_emp_id' => session('EmpID'),
                    'created_by_name'   => session('EmpName'),
                    'is_used'           => 0,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ]);

                $totalInserted++;
            }

            Log::info("STEP 2 selesai - {$totalInserted} baris masuk ke DirectDeliveryOrder, " . count($skippedRows) . ' baris dilewati');

            // step 3 : susun pesan hasil import
            $successMessage  = "Import Road Shipments berhasil!<br>";
            $successMessage .= "{$totalInserted} dari " . count($rows) . " baris berhasil dibuatkan Surat Jalan lengkap dengan QR Code.<br>";

            if (!empty($skippedRows)) {
                $successMessage .= count($skippedRows) . " baris dilewati karena data tidak lengkap:<br>";
                $successMessage .= implode('<br>', array_slice($skippedRows, 0, 15));
                if (count($skippedRows) > 15) {
                    $successMessage .= '<br>... dan ' . (count($skippedRows) - 15) . ' baris lainnya.';
                }
            }

            if ($totalInserted === 0) {
                return back()->withErrors(['file' => 'Tidak ada baris yang berhasil di-import. Periksa kembali format data pada file Excel.']);
            }

            // Langsung arahkan ke halaman Surat Jalan (tab aktif) biar QR-nya langsung kelihatan
            return redirect()->route('road-shipments.surat-jalan.index')->with('success', $successMessage);

        } catch (\Exception $e) {
            Log::error('Road Excel Import error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return back()->withErrors(['file' => 'Terjadi kesalahan saat memproses file. Pastikan format file sesuai template.']);
        }
    }

    // Download Template Excel khusus Road Shipments
    public function downloadTemplate()
    {
        $filePath = public_path('templates/Road_Shipment_Template.xlsx');

        if (!file_exists($filePath)) {
            return back()->withErrors(['error' => 'Template file tidak ditemukan di server.']);
        }

        return response()->download($filePath, 'Road_Shipment_Import_Template.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}