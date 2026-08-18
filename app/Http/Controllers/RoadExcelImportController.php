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
            $skippedIncomplete = [];
            $skippedDuplicate  = [];
            $skippedInvalid    = [];

            // tarik po/so number yg udah ada sekali di awal aja, drpd query tiap baris
            $existingPoNumbers = RoadSuratJalan::pluck('po/so_number')
                ->filter()
                ->map(fn ($po) => trim((string) $po))
                ->flip()
                ->all();

            $seenInFile = [];

            foreach ($rows as $i => $row) {
                $rowNum = $i + 2; // +2 karena baris 1 excel = header

                $missing = [];
                foreach (['po_number', 'sales', 'product', 'delivery_date', 'qty', 'pengirim', 'site', 'pt_tujuan', 'address'] as $field) {
                    if (empty($row[$field])) {
                        $missing[] = $field;
                    }
                }

                if (!empty($missing)) {
                    $poLabel = !empty($row['po_number']) ? trim((string) $row['po_number']) : '(kosong)';
                    // pesan ini ditampilkan sebagai HTML mentah di halaman surat jalan, jadi data dari excel wajib di-escape dulu
                    $skippedIncomplete[] = "Row {$rowNum} (PO/SO: " . e($poLabel) . "): kolom kosong/tidak sesuai format (" . implode(', ', $missing) . ")";
                    continue;
                }

                $poNumber = trim((string) $row['po_number']);

                // po/so number harus unik, skip kalau udah ada di DB atau udah muncul di baris lain di file ini
                if (isset($existingPoNumbers[$poNumber]) || isset($seenInFile[$poNumber])) {
                    $skippedDuplicate[] = "Row {$rowNum} (PO/SO: " . e($poNumber) . "): PO/SO Number sudah ada / duplikat";
                    continue;
                }

                // insert per baris, biar kalau ada 1 baris yg ditolak DB baris lain ttp lanjut
                try {
                    RoadSuratJalan::create([
                        'token'             => Str::random(10), // token unik per baris, langsung siap di-QR
                        'po/so_number'      => $poNumber,
                        'sales'             => $row['sales'],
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

                    $seenInFile[$poNumber] = true;
                    $totalInserted++;
                } catch (\Throwable $e) {
                    Log::error("Road Excel Import - gagal insert Row {$rowNum} (PO: {$poNumber}): " . $e->getMessage());
                    $skippedInvalid[] = "Row {$rowNum} (PO/SO: " . e($poNumber) . "): ditolak database, cek format data (kemungkinan Qty/Delivery Date tidak sesuai tipe kolom)";
                }
            }

            $totalSkipped = count($skippedIncomplete) + count($skippedDuplicate) + count($skippedInvalid);
            Log::info("STEP 2 selesai - {$totalInserted} baris masuk ke DirectDeliveryOrder, {$totalSkipped} baris dilewati "
                . '(' . count($skippedIncomplete) . ' incomplete, ' . count($skippedDuplicate) . ' duplicate, ' . count($skippedInvalid) . ' invalid)');

            // step 3 : susun pesan hasil import
            $successMessage  = "Import Road Shipments selesai!<br>";
            $successMessage .= "✅ {$totalInserted} dari " . count($rows) . " baris berhasil dimasukkan (Surat Jalan + QR Code sudah tersedia).<br>";

            if (!empty($skippedIncomplete)) {
                $successMessage .= "<br>⚠️ " . count($skippedIncomplete) . " baris tidak masuk karena format/kolom kosong:<br>";
                $successMessage .= implode('<br>', array_slice($skippedIncomplete, 0, 30));
                if (count($skippedIncomplete) > 30) {
                    $successMessage .= '<br>... dan ' . (count($skippedIncomplete) - 30) . ' baris lainnya.';
                }
            }

            if (!empty($skippedDuplicate)) {
                $successMessage .= "<br>⚠️ " . count($skippedDuplicate) . " baris tidak masuk karena PO/SO Number duplikat:<br>";
                $successMessage .= implode('<br>', array_slice($skippedDuplicate, 0, 30));
                if (count($skippedDuplicate) > 30) {
                    $successMessage .= '<br>... dan ' . (count($skippedDuplicate) - 30) . ' baris lainnya.';
                }
            }

            if (!empty($skippedInvalid)) {
                $successMessage .= "<br>⚠️ " . count($skippedInvalid) . " baris tidak masuk karena ditolak database (format data tidak sesuai):<br>";
                $successMessage .= implode('<br>', array_slice($skippedInvalid, 0, 30));
                if (count($skippedInvalid) > 30) {
                    $successMessage .= '<br>... dan ' . (count($skippedInvalid) - 30) . ' baris lainnya.';
                }
            }

            if ($totalInserted === 0) {
                // dulu pesan detailnya (skippedIncomplete/Duplicate/Invalid) kebuang diganti pesan generik,
                // sekarang tetap ditampilkan biar ketauan baris mana & alasan apa yg bikin gagal semua
                return back()->withErrors(['file' => $successMessage]);
            }

            // Langsung arahkan ke halaman Surat Jalan (tab aktif) biar QR-nya langsung kelihatan
            return redirect()->route('road-shipments.surat-jalan.index')->with('success', $successMessage);
        } catch (\Exception $e) {
            Log::error('Road Excel Import error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return back()->withErrors(['file' => 'An error occurred while processing the file. Please ensure the file format matches the template.']);
        }
    }

    // Download Template Excel khusus Road Shipments
    public function downloadTemplate()
    {
        $filePath = public_path('BEST_RoadExcelFix.xlsx');

        if (!file_exists($filePath)) {
            return back()->withErrors(['error' => 'Template file tidak ditemukan di server.']);
        }

        return response()->download($filePath, 'Road_Shipment_Import_Template.xlsx', [
            'Content-Type'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma'        => 'no-cache',
            'Expires'       => '0',
        ]);
    }
}
