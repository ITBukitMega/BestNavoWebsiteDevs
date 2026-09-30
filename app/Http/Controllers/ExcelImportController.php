<?php

namespace App\Http\Controllers;

use App\Imports\Xls_OceanImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\MstTracking;
use App\Models\Xls_OceanShipmentFix;
use App\Services\ShipsgoTrackingService;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ExcelImportController extends Controller
{
    public function index()
    {
        $isViewer = session('is_viewer') && !session('is_admin') && !session('is_contributor');
        return view('ocean-shipments-combined', compact('isViewer'));
    }


    // store data excel
    public function store(HttpRequest $request)
    {
        // Viewer tidak boleh import
        if (session('is_viewer') && !session('is_admin') && !session('is_contributor')) {
            return redirect()->back()->with('error', 'You do not have permission to import files.');
        }

        // Naikkin limit PHP biar proses panjang tidak di-cut server
        set_time_limit(0);
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '512M');

        $request->validate([
            'file' => 'required|file|mimes:xls,xlsx,csv|max:10240',
        ], [
            'file.required' => 'File harus dipilih',
            'file.mimes'    => 'File harus berformat Excel (.xls, .xlsx) atau CSV.',
            'file.max'      => 'Ukuran file maksimal 10MB.',
        ]);

        try {
            $file = $request->file('file');
            Log::info('===== IMPORT EXCEL DIMULAI =====');
            Log::info('File: ' . $file->getClientOriginalName() . ' (' . round($file->getSize() / 1024) . ' KB)');
            Log::info('User: admin=' . (session('is_admin') ? 'yes' : 'no') . ', contributor=' . (session('is_contributor') ? 'yes' : 'no'));

            

            // step 1 : hapus data lama sebelum proses data baru
            // Hapus yang null
            $deletedNull = Xls_OceanShipmentFix::whereNull('status_BM')->delete();
            Log::info("STEP 1 - Hapus data lama: {$deletedNull} baris dihapus (status_BM = NULL)");

            // step 2 : baca file excel dan masukkan semua data ke DB
            $import = new Xls_OceanImport();
            Excel::import($import, $file);
            $importedData = $import->getImportedData();

            if (empty($importedData)) {
                
                Log::warning('STEP 2 - Tidak ada data yang terbaca dari Excel');
                return back()->withErrors(['file' => 'Tidak ada data yang berhasil di-import dari file Excel.']);
            }

            Log::info('STEP 2 - Excel terbaca: ' . count($importedData) . ' baris');

            $groupedByBooking = collect($importedData)->groupBy('booking_number');
            $totalInserted    = 0;
            $totalRows        = count($importedData);
            $insertFailedList = [];

            foreach ($groupedByBooking as $bookingNumber => $rows) {
                if (empty($bookingNumber)) {
                    Log::warning('Ada baris tanpa booking_number, dilewati');
                    continue;
                }

                try {
                    $bookingNumberStr = (string) $bookingNumber;

                    // Kalau booking ini sudah ada di DB tapi status_BM masih NULL, hapus dulu
                    Xls_OceanShipmentFix::where('booking_number', $bookingNumberStr)
                        ->whereNull('status_BM')
                        ->delete();

                    $batchData = [];
                    foreach ($rows as $rowData) {
                        $sanitized = [];
                        foreach ($rowData as $key => $value) {
                            $sanitized[$key] = is_array($value)
                                ? implode(', ', array_filter($value))
                                : $value;
                        }
                        $sanitized['created_at'] = now();
                        $sanitized['updated_at'] = now();
                        $batchData[]             = $sanitized;
                    }

                    if (!empty($batchData)) {
                    foreach (array_chunk($batchData, 100) as $chunk) {
                    Xls_OceanShipmentFix::insert($chunk);
                    }
                        $totalInserted += count($batchData);
                 }

                } catch (\Exception $e) {
                    // Satu booking gagal insert (format data user salah)
                    // Catat ke log tapi jangan batalin semua proses
                    $insertFailedList[] = $bookingNumber;
                    Log::error("STEP 2 - Insert gagal untuk booking [{$bookingNumber}]: " . $e->getMessage());
                    continue;
                }
            }

            // Data Excel aman di DB, commit sekarang sebelum proses API
            
            Log::info("STEP 2 selesai - {$totalInserted} baris masuk ke Xls_OceanShipmentFix");

            if (!empty($insertFailedList)) {
                Log::warning('Booking gagal insert (format data salah?): ' . implode(', ', $insertFailedList));
            }

            // step 3 : decide booking yang perlu di cek api
            // -belum ada di MstTracking - hit api (data baru)
            // -udah ada, status DELIVERED - skip
            // -udah ada , status ga DELIVERED - hit api (update data baru)
            $allBookingNumbers = $groupedByBooking->keys()
                ->map(fn($k) => (string) $k)
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            // [ShipsGo] whereIn ke DELIVERED_STATUSES (bukan literal 'DELIVERED' doang) - biar
            // booking ShipsGo yang sudah DISCHARGED juga ke-skip, bukan cuma yang literal
            // 'DELIVERED' dari SeaRates lama.
            $deliveredBookings = MstTracking::whereIn('blnumber', $allBookingNumbers)
                ->whereIn('status', MstTracking::DELIVERED_STATUSES)
                ->pluck('blnumber')
                ->map(fn($b) => strtoupper(trim((string) $b)))
                ->toArray();

            // [ShipsGo] Booking placeholder ("TBA" = booking belum jadi dari user) tetap masuk DB
            // di STEP 2, tapi tidak dikirim ke ShipsGo biar tidak buang credit.
            $placeholderBookings = array_values(array_filter(
                $allBookingNumbers,
                fn($b) => MstTracking::isPlaceholderBooking($b)
            ));
            $placeholderRowCount = collect($importedData)
                ->filter(fn($row) => MstTracking::isPlaceholderBooking($row['booking_number'] ?? null))
                ->count();

            $bookingsToProcess = array_values(array_diff($allBookingNumbers, $deliveredBookings, $placeholderBookings));

            Log::info('STEP 3 - Seleksi booking:');
            Log::info('  Total unique di Excel    : ' . count($allBookingNumbers));
            Log::info('  Di-skip (DELIVERED)      : ' . count($deliveredBookings));
            Log::info('  Di-skip (TBA)            : ' . count($placeholderBookings) . " booking ({$placeholderRowCount} baris)");
            Log::info('  Akan di-proses ke API    : ' . count($bookingsToProcess));
            if (!empty($deliveredBookings)) {
                Log::info('  Daftar skip: ' . implode(', ', $deliveredBookings));
            }

            // step 4 : [ShipsGo] daftarkan (POST) tiap booking baru ke ShipsGo - TIDAK ambil
            // detail (GET) di sini. Data rute/container/vessel sengaja ditunda sampai booking
            // pertama kali dibuka di Dashboard DB, atau lewat refresh berkala (menyusul).
            // Ini bikin proses import jauh lebih cepat - tidak perlu tunggu ShipsGo selesai
            // menarik data lengkap tiap booking satu-satu kayak alur SeaRates yang lama.
            $successMessage  = "Import berhasil!<br>";
            $successMessage .= "{$totalInserted} dari {$totalRows} baris masuk ke database.<br>";

            if (!empty($insertFailedList)) {
                $successMessage .= count($insertFailedList) . " booking gagal masuk ke DB (kemungkinan format data tidak sesuai template).<br>";
            }
            if (count($deliveredBookings) > 0) {
                $successMessage .= count($deliveredBookings) . " booking di-skip karena sudah DELIVERED.<br>";
            }
            if ($placeholderRowCount > 0) {
                $successMessage .= "{$placeholderRowCount} baris dengan booking number TBA tersimpan, tapi tidak didaftarkan ke ShipsGo (booking belum jadi).<br>";
            }

            if (!empty($bookingsToProcess)) {
                Log::info('STEP 4 - Mulai daftarkan ' . count($bookingsToProcess) . ' booking ke ShipsGo...');
                $shipsgoResults = $this->registerBookingsToShipsGo($bookingsToProcess);

                $registered = count($shipsgoResults['registered']);
                $alreadyIn  = count($shipsgoResults['already_registered']);
                $failed     = count($shipsgoResults['failed']);

                $successMessage .= "<br>Hasil pendaftaran ke ShipsGo:<br>";
                $successMessage .= "✅ {$registered} booking baru berhasil didaftarkan.<br>";

                if ($alreadyIn > 0) {
                    $successMessage .= "↩️ {$alreadyIn} booking sudah pernah terdaftar sebelumnya (tidak makan credit).<br>";
                }
                if ($failed > 0) {
                    $successMessage .= "⚠️ {$failed} booking gagal didaftarkan:<br>";
                    foreach ($shipsgoResults['failed'] as $f) {
                        // booking_number berasal dari Excel yang di-upload user - wajib di-escape
                        // karena pesan ini dirender sebagai HTML mentah (lihat html: @json(...) di
                        // ocean-shipments-combined.blade.php, @json cuma escape JS bukan HTML)
                        $successMessage .= "&nbsp;&nbsp;• " . e($f['booking']) . " — " . e($f['reason']) . "<br>";
                    }
                    Log::error('Booking gagal register ke ShipsGo: ' . implode(', ', array_column($shipsgoResults['failed'], 'booking')));
                }
                if ($shipsgoResults['stopped_out_of_credits']) {
                    $successMessage .= "🛑 Proses dihentikan di tengah jalan karena credit ShipsGo habis. Sisa booking belum sempat dicoba sama sekali — silakan import ulang file yang sama setelah top-up (booking yang sudah terdaftar otomatis dilewati).<br>";
                }

                $successMessage .= "<br>Data rute, container, dan kapal akan terisi otomatis lewat auto refresh (tiap 30 menit), atau langsung saat booking dibuka di Dashboard DB.";

                Log::info("STEP 4 selesai — Terdaftar baru: {$registered}, Sudah ada: {$alreadyIn}, Gagal: {$failed}");
            } else {
                $successMessage .= "<br>Tidak ada booking yang perlu didaftarkan ke ShipsGo (semua sudah DELIVERED atau TBA).";
                Log::info('STEP 4 - Dilewati, semua sudah DELIVERED / TBA');
            }

            Log::info('===== IMPORT EXCEL SELESAI =====');
            return back()->with('success', $successMessage);

        } catch (ValidationException $e) {
            
            return back()->withErrors($e->errors())->withInput();

        } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
            
            Log::error('File Excel tidak bisa dibaca: ' . $e->getMessage());
            return back()->withErrors(['file' => 'File Excel tidak dapat dibaca. Pastikan file tidak corrupt.']);

        } catch (\Exception $e) {
            
            Log::error('Import gagal — error tidak terduga: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->withErrors(['file' => 'Terjadi error: ' . $e->getMessage()]);
        }
    }

    /**
     * [ShipsGo] Daftarkan (POST) tiap booking baru ke ShipsGo - satu-satu, synchronous, sesuai
     * anjuran ShipsGo sendiri untuk bulk-create ("send requests synchronously" karena mereka
     * proses create satu-satu per company juga di sisi server). TIDAK ada GET di sini - detail
     * rute/container/vessel sengaja ditunda ke Dashboard DB (on-demand) atau refresh berkala
     * (menyusul), supaya import Excel selesai cepat walau isinya 100-200 booking sekaligus.
     *
     * Booking yang sudah punya shipsgo_id (dari upload lain / test Dashboard DB sebelumnya)
     * di-skip total, tidak ada call API sama sekali - hemat credit.
     *
     * Kalau kena 402 (credit habis), langsung stop total sisanya (tidak dicoba sama sekali,
     * bukan "gagal") - percuma dilanjut kalau sudah pasti gagal semua.
     */
    private function registerBookingsToShipsGo(array $bookingNumbers): array
    {
        $results = [
            'registered'             => [],
            'already_registered'     => [],
            'failed'                 => [],
            'stopped_out_of_credits' => false,
        ];

        // POST-nya lewat ShipsgoTrackingService::createShipment() - logic yang sama persis
        // dipakai Dashboard DB (retry 429, handling 200/409/402), biar tidak duplikat & drift
        // background: true - kalau kena 429, nunggu sampai jendela rate limit reset (maks 60
        // detik) biar booking sisanya tidak ikut gagal. Import sudah set_time_limit(0).
        $service = new ShipsgoTrackingService(background: true);

        if (!$service->hasToken()) {
            Log::error('SHIPSGO_API_TOKEN belum diisi di .env — semua booking gagal didaftarkan.');
            foreach ($bookingNumbers as $bookingNumber) {
                $results['failed'][] = ['booking' => $bookingNumber, 'reason' => 'Token ShipsGo belum dikonfigurasi'];
            }
            return $results;
        }

        // Pengaman terakhir: 1 booking number = 1 POST, walau di Excel muncul berkali-kali
        // dengan PO/data berbeda - tiap POST ke ShipsGo makan credit
        $bookingNumbers = array_values(array_unique(array_filter(array_map(
            fn($b) => strtoupper(trim((string) $b)),
            $bookingNumbers
        ))));

        // Booking yang sudah punya shipsgo_id - skip, nol call API. Hasil pluck di-uppercase
        // juga, karena SQL Server whereIn-nya case-insensitive tapi array_diff PHP tidak -
        // row lama "abc123" di MstTracking harus tetap dianggap sama dengan "ABC123".
        $existingShipsgoIds = MstTracking::whereIn('blnumber', $bookingNumbers)
            ->whereNotNull('shipsgo_id')
            ->pluck('blnumber')
            ->map(fn($b) => strtoupper(trim((string) $b)))
            ->unique()
            ->values()
            ->toArray();

        $results['already_registered'] = $existingShipsgoIds;
        $toRegister = array_values(array_diff($bookingNumbers, $existingShipsgoIds));

        $total   = count($toRegister);
        $current = 0;

        foreach ($toRegister as $bookingNumber) {
            $current++;
            Log::info("[ShipsGo] Register [{$current}/{$total}] → {$bookingNumber}");

            // Jeda 1 detik antar POST (maks ~60 req/menit) - rate limit ShipsGo 100 req/menit
            // dipakai bareng cron & Dashboard DB, jadi jangan dihabisin sendiri sama import
            if ($current > 1) {
                sleep(1);
            }

            try {
                $create = $service->createShipment($bookingNumber);
            } catch (\Exception $e) {
                Log::error("[ShipsGo] Exception register {$bookingNumber}: " . $e->getMessage());
                $results['failed'][] = ['booking' => $bookingNumber, 'reason' => $e->getMessage()];
                continue;
            }

            if ($create['ok']) {
                // 409 = shipment-nya ternyata sudah ada di ShipsGo (cuma shipsgo_id lokalnya
                // yang belum tersimpan) - gratis, jadi dihitung "sudah terdaftar", bukan "baru"
                if ($create['http_status'] === 409) {
                    $results['already_registered'][] = $bookingNumber;
                } else {
                    $results['registered'][] = $bookingNumber;
                }
                continue;
            }

            if ($create['http_status'] === 402) {
                Log::error("[ShipsGo] Credit habis - stop total. Booking terakhir dicoba: {$bookingNumber}");
                $results['stopped_out_of_credits'] = true;
                return $results;
            }

            $results['failed'][] = ['booking' => $bookingNumber, 'reason' => $create['error'] ?? 'Gagal'];
        }

        Log::info('[ShipsGo] Registrasi selesai — Baru: ' . count($results['registered']) .
                  ', Sudah ada: ' . count($results['already_registered']) .
                  ', Gagal: ' . count($results['failed']));

        return $results;
    }

    // Download Template Excel
    public function downloadTemplate()
    {
        $filePath = public_path('BEST_TemplateFix.xlsx');

        if (!file_exists($filePath)) {
            return back()->withErrors(['error' => 'Template file tidak ditemukan di server.']);
        }

        return response()->download($filePath, 'Shipment_Import_Template.xlsx', [
            'Content-Type'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma'        => 'no-cache',
            'Expires'       => '0',
        ]);
    }
}