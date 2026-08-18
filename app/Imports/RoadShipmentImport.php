<?php

namespace App\Imports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class RoadShipmentImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    
    private array $importedData = [];

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Lewati baris yang bener-bener kosong semua
            if ($this->isRowEmpty($row)) {
                continue;
            }

            $this->importedData[] = [
                // header "PO/SO Number" abis di-slug jadi "poso_number" (tanda "/" nya kehapus, bukan jadi underscore)
                'po_number'     => $this->cleanString($row['poso_number'] ?? $row['po_so_number'] ?? $row['po_number'] ?? null),
                'sales'         => $this->cleanString($row['sales'] ?? null),
                'product'       => $this->cleanString($row['product'] ?? null),
                'delivery_date' => $this->parseDate($row['delivery_date'] ?? null),
                'qty'           => $this->cleanString($row['qty'] ?? null),
                'pengirim'      => $this->cleanString($row['pengirim'] ?? null),
                'site'          => $this->cleanString($row['site'] ?? null),
                'pt_tujuan'     => $this->cleanString($row['pt_tujuan'] ?? null),
                'address'       => $this->cleanString($row['address'] ?? null),
            ];
        }
    }

    public function getImportedData(): array
    {
        return $this->importedData;
    }

    private function isRowEmpty($row): bool
    {
        foreach ($row->toArray() as $value) {
            if (!is_null($value) && trim((string) $value) !== '') {
                return false;
            }
        }
        return true;
    }

    private function cleanString($value): ?string
    {
        if (is_null($value)) {
            return null;
        }
        $value = trim((string) $value);
        return $value === '' ? null : $value;
    }

    /**
     * Excel bisa nyimpen tanggal sebagai serial number (kalau kolomnya format Date)
     * atau sebagai teks biasa (kalau kolomnya format General/Text). Handle dua-duanya.
     */
    private function parseDate($value): ?string
    {
        if (is_null($value) || trim((string) $value) === '') {
            return null;
        }

        // Serial number excel, misal 45678
        if (is_numeric($value)) {
            try {
                return ExcelDate::excelToDateTimeObject($value)->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }

        // Teks biasa, misal "25/12/2025" atau "2025-12-25"
        try {
            return Carbon::parse((string) $value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}