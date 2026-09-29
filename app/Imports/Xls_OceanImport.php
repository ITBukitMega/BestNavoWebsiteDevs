<?php

namespace App\Imports;

use App\Models\Xls_OceanShipmentFix;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class Xls_OceanImport implements WithMultipleSheets
{
    private $importedData = [];

    /**
     * Specify that we only want to import the first sheet
     */
    public function sheets(): array
    {
        return [
            0 => new FirstSheetImport($this->importedData)
        ];
    }

    /**
     * Get imported data for controller to process
     */
    public function getImportedData()
    {
        return $this->importedData;
    }
}

/**
 * Class to handle the first sheet import
 */
class FirstSheetImport implements ToCollection, WithHeadingRow
{
    private $importedData;

    public function __construct(&$importedData)
    {
        $this->importedData = &$importedData;
    }

    /**
     * Process collection - simpan ke memory dulu, JANGAN langsung insert
     */
    public function collection(Collection $rows)
    {
        Log::info("Processing " . $rows->count() . " rows from Excel (Sheet 1 only)");

        foreach ($rows as $index => $row) {
            try {
                // Normalisasi booking number (trim + uppercase) - biar "abc123 " dan "ABC123"
                // dianggap booking yang sama, satu group, dan cuma di-POST sekali ke ShipsGo.
                // Samain juga dengan Dashboard DB yang search-nya selalu strtoupper(trim()).
                $bookingNumber = strtoupper(trim((string) ($row['mbl_number_or_booking_number'] ?? '')));

                // Skip jika booking number kosong
                if (empty($bookingNumber)) {
                    Log::warning("Row " . ($index + 2) . " skipped: Empty booking number");
                    continue;
                }

                // Prepare data
                $rowData = [
                    'booking_number' => $this->convertToString($bookingNumber),
                    'po_date' => $this->parseDate($row['po_date'] ?? null),
                    'po_number' => $this->convertToString($row['po_number'] ?? null),
                    'supplier_name' => $this->convertToString($row['supplier_name'] ?? null),
                    'lot_month' => $this->convertToString($row['lot_month'] ?? null),
                    'lot_intake' => $this->convertToString($row['lot_intake'] ?? null),
                    'grade' => $this->convertToString($row['grade'] ?? null),
                    'product_description' => $this->convertToString($row['product_description'] ?? null),
                    'product_quantity' => $this->convertToString($row['product_quantity'] ?? null),
                    'site' => $this->convertToString($row['site'] ?? null),
                    'promised_etd' => $this->parseDate($row['promised_etd'] ?? null),
                    'promised_eta' => $this->parseDate($row['promised_eta'] ?? null),
                    'for' => $this->convertToString($row['for'] ?? null),
                    'note' => $this->convertToString($row['note'] ?? null),
                    'price' => $this->parsePrice($row['price'] ?? null),
                ];

                // Simpan ke memory
                $this->importedData[] = $rowData;
                
                Log::info("Row " . ($index + 2) . " processed: {$bookingNumber}");

            } catch (\Exception $e) {
                Log::error("Error processing row " . ($index + 2) . ": " . $e->getMessage(), [
                    'row_data' => $row->toArray()
                ]);
            }
        }

        Log::info("Total rows successfully processed from Sheet 1: " . count($this->importedData));
    }

    /**
     * Parse date from various formats
     */
    private function parseDate($date)
    {
        if (empty($date)) {
            return null;
        }

        try {
            // Jika sudah DateTime
            if ($date instanceof \DateTime) {
                return Carbon::instance($date)->format('Y-m-d');
            }

            // Jika numeric (Excel serial date)
            if (is_numeric($date)) {
                try {
                    $dateObj = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($date);
                    return Carbon::instance($dateObj)->format('Y-m-d');
                } catch (\Exception $e) {
                    Log::warning("Failed to parse numeric date: {$date}");
                    return null;
                }
            }

            // Jika string
            if (is_string($date)) {
                // Coba berbagai format
                $formats = ['d/m/Y', 'Y-m-d', 'm/d/Y', 'd-m-Y', 'Y/m/d'];
                
                foreach ($formats as $format) {
                    try {
                        $parsedDate = Carbon::createFromFormat($format, trim($date));
                        if ($parsedDate !== false) {
                            return $parsedDate->format('Y-m-d');
                        }
                    } catch (\Exception $e) {
                        continue;
                    }
                }

                // Fallback: Carbon parse
                try {
                    return Carbon::parse($date)->format('Y-m-d');
                } catch (\Exception $e) {
                    Log::warning("Failed to parse date string: {$date}");
                    return null;
                }
            }

            return null;
            
        } catch (\Exception $e) {
            Log::warning("Date parsing error for value: {$date}", [
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Parse price from various formats (native Excel number, "50000", "50.000",
     * "50,000", "Rp 50.000", "50.000,50", "50,000.50", etc.)
     */
    private function parsePrice($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        // Sudah numeric asli dari Excel (bukan string) - langsung dipakai apa adanya,
        // JANGAN pakai is_numeric() di sini karena string seperti "50.000" juga lolos
        // is_numeric() padahal maksudnya 50 ribu (pemisah ribuan), bukan desimal 50.0
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        if (!is_string($value)) {
            return null;
        }

        // Buang simbol mata uang & spasi
        $clean = trim($value);
        $clean = preg_replace('/\s+/', '', $clean);
        $clean = preg_replace('/(rp\.?|idr)/i', '', $clean);

        // Notasi umum "Rp 50.000,-" (koma-strip di akhir = bulat, tanpa sen) - normalisasi
        // dulu SEBELUM validasi karakter, supaya tidak dianggap format tidak valid
        $clean = preg_replace('/,-$/', '', $clean);

        if ($clean === '' || $clean === '-') {
            return null;
        }

        // Kalau masih ada karakter selain digit/titik/koma/minus setelah dibersihkan dari
        // simbol mata uang, berarti bukan format angka yang bisa dipercaya (mis. notasi
        // ilmiah "5E+07") - TOLAK, jangan diam-diam di-strip karena itu bisa mengubah nilai
        // (mis. "5E+07" jadi "507" kalau huruf E dan tanda + dibuang begitu saja).
        if (!preg_match('/^-?[0-9.,]+$/', $clean)) {
            Log::warning("Failed to parse price value (karakter tidak dikenali): {$value}");
            return null;
        }

        $hasDot = str_contains($clean, '.');
        $hasComma = str_contains($clean, ',');

        if ($hasDot && $hasComma) {
            // Separator paling kanan dianggap desimal, sisanya pemisah ribuan
            $lastDot = strrpos($clean, '.');
            $lastComma = strrpos($clean, ',');

            if ($lastComma > $lastDot) {
                // format Indonesia: 50.000,50
                $clean = str_replace('.', '', $clean);
                $clean = str_replace(',', '.', $clean);
            } else {
                // format US: 50,000.50
                $clean = str_replace(',', '', $clean);
            }
        } elseif ($hasComma) {
            // Cuma koma: satu koma diikuti 1-2 digit di akhir = desimal, selain itu pemisah ribuan
            if (preg_match('/,\d{1,2}$/', $clean) && substr_count($clean, ',') === 1) {
                $clean = str_replace(',', '.', $clean);
            } else {
                $clean = str_replace(',', '', $clean);
            }
        } elseif ($hasDot) {
            // Cuma titik: satu titik diikuti 1-2 digit di akhir = desimal, selain itu pemisah ribuan
            if (preg_match('/\.\d{1,2}$/', $clean) && substr_count($clean, '.') === 1) {
                // biarkan sebagai desimal
            } else {
                $clean = str_replace('.', '', $clean);
            }
        }

        if (!is_numeric($clean)) {
            Log::warning("Failed to parse price value: {$value}");
            return null;
        }

        return (float) $clean;
    }

    /**
     * Convert value to string, handle arrays
     */
    private function convertToString($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        // If it's an array, convert to comma-separated string
        if (is_array($value)) {
            return implode(', ', array_filter($value));
        }

        // If it's an object, try to convert to string
        if (is_object($value)) {
            if (method_exists($value, '__toString')) {
                return (string) $value;
            }
            return null;
        }

        // Return as string
        return (string) $value;
    }

    /**
     * Specify the header row
     */
    public function headingRow(): int
    {
        return 1;
    }
}