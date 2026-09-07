<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class DirectSuratJalanExport implements FromArray, WithHeadings, WithMapping, ShouldAutoSize, WithEvents
{
    public function __construct(private string $tab, private array $rows)
    {
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function headings(): array
    {
        if ($this->tab === 'completed') {
            return [
                'SJ Number', 'Delivery Date', 'Vehicle', 'SO Number', 'Customer', 'Sales',
                'Product', 'Qty', 'Shipsite', 'Carrier', 'Driver', 'Warehouse',
                'Location', 'Received Date', 'Photo Link',
            ];
        }

        return [
            'SJ Number', 'Delivery Date', 'Vehicle', 'SO Number', 'Customer', 'Sales',
            'Product', 'Qty', 'Shipsite', 'Carrier', 'Driver', 'Warehouse',
            'Status', 'Upload Link',
        ];
    }

    public function map($row): array
    {
        if ($this->tab === 'completed') {
            return [
                $row['delivery_no'] ?: '-',
                $row['DELIVERYDATE'] ?: '-',
                $row['LICENSE_PLATE'] ?: '-',
                $row['SONO'] ?: '-',
                $row['CUSTOMER'] ?: '-',
                $row['SALES']?: '-',
                $row['ITEM'] ?: '-',
                $row['QTY'] ?: '-',
                $row['SHIPSITE'] ?: '-',
                $row['ANGKUTAN'] ?: '-',
                $row['DRIVER'] ?: '-',
                $row['ADMINWRH'] ?: '-',
                $row['lokasi_nama'] ?: '-',
                $row['uploaded_at'] ?: '-',
                $row['foto_url'] ?: '-',
            ];
        }

        return [
            $row['DELIVERYNO'] ?: '-',
            $row['DELIVERYDATE'] ?: '-',
            $row['LICENSE_PLATE'] ?: '-',
            $row['SONO'] ?: '-',
            $row['CUSTOMER'] ?: '-',
            $row['SALES']?: '-',
            $row['ITEM'] ?: '-',
            $row['QTY'] ?: '-',
            $row['SHIPSITE'] ?: '-',
            $row['ANGKUTAN'] ?: '-',
            $row['DRIVER'] ?: '-',
            $row['WAREHOUSE'] ?: '-',
            $row['is_used'] ? 'Completed' : 'Pending',
            $row['upload_url'] ?: '-',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $headings = $this->headings();
                $highestRow = $sheet->getHighestRow();
                $lastColumnLetter = Coordinate::stringFromColumnIndex(count($headings));

                // Header styling
                $sheet->getStyle("A1:{$lastColumnLetter}1")->getFont()->setBold(true);
                $sheet->getStyle("A1:{$lastColumnLetter}1")->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E5E7EB');

                // Turn every "*Link" column into a real clickable hyperlink
                foreach ($headings as $index => $heading) {
                    if (!str_contains($heading, 'Link')) {
                        continue;
                    }

                    $columnLetter = Coordinate::stringFromColumnIndex($index + 1);

                    for ($row = 2; $row <= $highestRow; $row++) {
                        $coordinate = $columnLetter . $row;
                        $url = $sheet->getCell($coordinate)->getValue();

                        if ($url && $url !== '-') {
                            $sheet->getCell($coordinate)->getHyperlink()->setUrl($url);
                            $sheet->getStyle($coordinate)->getFont()
                                ->setUnderline(true)
                                ->getColor()->setRGB('2563EB');
                        }
                    }
                }
            },
        ];
    }
}
