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
                $bookingNumber = $row['mbl_number_or_booking_number'] ?? null;
                
                // Skip jika booking number kosong
                if (empty($bookingNumber)) {
                    Log::warning("Row " . ($index + 2) . " skipped: Empty booking number");
                    continue;
                }

                // Prepare data - convert arrays to strings if needed
                $rowData = [
                    'booking_number' => $this->convertToString($bookingNumber),
                    'po_date' => $this->parseDate($row['po_date'] ?? null),
                    'po_number' => $this->convertToString($row['po_number'] ?? null),
                    'supplier_name' => $this->convertToString($row['supplier_name'] ?? null),
                    'ocean_line' => $this->convertToString($row['ocean_line'] ?? null),
                    'lot_month' => $this->convertToString($row['lot_month'] ?? null),
                    'lot_intake' => $this->convertToString($row['lot_intake'] ?? null),
                    'grade' => $this->convertToString($row['grade'] ?? null),
                    'product_description' => $this->convertToString($row['product_description'] ?? null),
                    'product_quantity' => $this->convertToString($row['product_quantity'] ?? null),
                    'site' => $this->convertToString($row['site'] ?? null),
                    'promised_eta' => $this->parseDate($row['promised_eta'] ?? null),
                    'promised_etd' => $this->parseDate($row['promised_etd'] ?? null),
                    'for' => $this->convertToString($row['for'] ?? null),
                    'ata' => $this->parseDate($row['ata'] ?? null),
                    'atd' => $this->parseDate($row['atd'] ?? null),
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