<?php

namespace App\Exports;

use App\Models\Transceiver;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithProperties;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class TransceiversExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, WithColumnWidths, WithProperties
{
    protected $filters;
    
    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    /**
     * Get collection of transceivers with filters
     * Updated: 2025-08-12 03:04:02 UTC | User: MukarramLuthfiAlManfaluti
     */
    public function collection()
    {
        $query = Transceiver::with(['administrativeRegion.kecamatan']);

        // Apply filters if provided
        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['kecamatan_id'])) {
            $query->whereHas('administrativeRegion', function ($q) {
                $q->where('kecamatan_id', $this->filters['kecamatan_id']);
            });
        }

        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('site_name', 'like', "%{$search}%")
                  ->orWhere('site_id', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhere('pemilik_menara', 'like', "%{$search}%")
                  ->orWhere('no', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('site_name', 'asc')->get();
    }

    /**
     * Define column headings
     */
    public function headings(): array
    {
        return [
            'ID',
            'No BTS',
            'Site ID',
            'Nama Site',
            'Pemilik Menara',
            'Alamat',
            'Kecamatan',
            'Desa/Kelurahan',
            'Tipe Wilayah',
            'Latitude',
            'Longitude',
            'Status',
            'Dibuat',
            'Diupdate'
        ];
    }

    /**
     * Map data for each row
     */
    public function map($transceiver): array
    {
        return [
            $transceiver->id,
            $transceiver->no,
            $transceiver->site_id ?: 'N/A',
            $transceiver->site_name,
            $transceiver->pemilik_menara,
            $transceiver->alamat,
            $transceiver->administrativeRegion->kecamatan->name ?? 'N/A',
            $transceiver->administrativeRegion->name ?? 'N/A',
            $transceiver->administrativeRegion->type ?? 'N/A',
            $transceiver->latitude ?: 'N/A',
            $transceiver->longitude ?: 'N/A',
            $transceiver->status,
            $transceiver->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i'),
            $transceiver->updated_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i')
        ];
    }

    /**
     * Style the worksheet
     */
    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:N1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);

        // Auto-fit row height for header
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Apply borders to all data
        $highestRow = $sheet->getHighestRow();
        $sheet->getStyle("A1:N{$highestRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Center align certain columns
        $sheet->getStyle("A:A")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // ID
        $sheet->getStyle("C:C")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Site ID
        $sheet->getStyle("J:K")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Coordinates
        $sheet->getStyle("L:L")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Status
        $sheet->getStyle("M:N")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Dates

        return [];
    }

    /**
     * Set column widths
     */
    public function columnWidths(): array
    {
        return [
            'A' => 8,   // ID
            'B' => 15,  // No BTS
            'C' => 12,  // Site ID
            'D' => 25,  // Nama Site
            'E' => 20,  // Pemilik Menara
            'F' => 35,  // Alamat
            'G' => 15,  // Kecamatan
            'H' => 20,  // Desa/Kelurahan
            'I' => 12,  // Tipe Wilayah
            'J' => 15,  // Latitude
            'K' => 15,  // Longitude
            'L' => 15,  // Status
            'M' => 18,  // Dibuat
            'N' => 18,  // Diupdate
        ];
    }

    /**
     * Set worksheet title
     */
    public function title(): string
    {
        return 'Data BTS HSU';
    }

    /**
     * Set document properties
     */
    public function properties(): array
    {
        return [
            'creator'        => 'MukarramLuthfiAlManfaluti',
            'lastModifiedBy' => 'Website BTS HSU',
            'title'          => 'Data BTS Kabupaten Hulu Sungai Utara',
            'description'    => 'Export data BTS HSU pada ' . now()->setTimezone('Asia/Jakarta')->format('d M Y, H:i:s') . ' WIB',
            'subject'        => 'Laporan BTS HSU',
            'keywords'       => 'BTS,HSU,Telekomunikasi,Base Transceiver Station',
            'category'       => 'Laporan',
        ];
    }
}