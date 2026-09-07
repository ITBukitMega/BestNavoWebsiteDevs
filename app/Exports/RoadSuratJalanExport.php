<?php

namespace App\Exports;

use App\Models\RoadSuratJalan;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class RoadSuratJalanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithEvents
{
    public function __construct(private string $tab = 'active')
    {
    }

    public function collection()
    {
        if ($this->tab === 'completed') {
            return RoadSuratJalan::where('is_used', 1)->orderByDesc('uploaded_at')->get();
        }

        return RoadSuratJalan::where('is_used', 0)->orderByDesc('created_at')->get();
    }

    public function headings(): array
    {
        if ($this->tab === 'completed') {
            return [
                'Delivery Date', 'PO/SO Number', 'Sales', 'Product', 'Qty (MT)', 'Customer',
                'Address', 'Sender', 'Site', 'Location', 'Received Date',
                'Photo Link', 'QR Code Link',
            ];
        }

        return [
            'Delivery Date', 'PO/SO Number', 'Sales', 'Product', 'Qty (MT)', 'Customer',
            'Address', 'Sender', 'Site', 'Status', 'Location', 'Created Date',
            'Upload Link',
        ];
    }

    public function map($sj): array
    {
        if ($this->tab === 'completed') {
            $qrUrl = route('road-shipments.surat-jalan.qr', $sj->id);

            return [
                $sj->delivery_date ? Carbon::parse($sj->delivery_date)->format('d M Y') : '-',
                $sj['po/so_number'],
                $sj->sales,
                $sj->product,
                $sj->qty,
                $sj->pt_tujuan,
                $sj->address,
                $sj->pengirim,
                $sj->site,
                $sj->lokasi_nama ?: '-',
                $sj->uploaded_at ? Carbon::parse($sj->uploaded_at)->format('d M Y H:i') : '-',
                $sj->foto_path ? route('road-shipments.foto', $sj->id) : '-',
                $qrUrl,
            ];
        }

        //tab pending/active tetap pakai link qr code asli, kalau sudah completed baru pakai yang dari admin
        $uploadUrl = route('road.token.form', $sj->token);

        return [
            $sj->delivery_date ? Carbon::parse($sj->delivery_date)->format('d M Y') : '-',
            $sj['po/so_number'],
            $sj->sales,
            $sj->product,
            $sj->qty,
            $sj->pt_tujuan,
            $sj->address,
            $sj->pengirim,
            $sj->site,
            'Pending',
            $sj->lokasi_nama ?: '-',
            $sj->created_at ? Carbon::parse($sj->created_at)->format('d M Y H:i') : '-',
            $uploadUrl,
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