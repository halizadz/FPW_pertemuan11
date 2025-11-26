<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ProductsExport implements FromCollection, WithHeadings, WithEvents, WithMapping
{
    public function collection()
    {
        return Product::with('supplier')->get();
    }

    public function map($product): array
    {
        return [
            $product->id,
            $product->product_name,
            $product->unit,
            $product->type,
            $product->information,
            $product->qty,
            $product->producer,
            $product->supplier ? $product->supplier->supplier_name : '-', // Tambahkan kolom supplier
            $product->created_at,
            $product->updated_at,
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Unit',
            'Category',
            'Description',
            'Stock',
            'Producer',
            'Supplier', // Tambahkan heading supplier
            'Created At',
            'Updated At',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Insert 3 baris di atas
                $sheet->insertNewRowBefore(1, 3);

                // Baris 1: Nama Perusahaan
                $sheet->setCellValue('A1', 'PT SUSU ALAM JAYA');
                $sheet->mergeCells('A1:J1'); // Ubah dari I1 ke J1
                
                // Baris 2: Judul Laporan
                $sheet->setCellValue('A2', 'Rekap Stock Produk Gudang');
                $sheet->mergeCells('A2:J2'); // Ubah dari I2 ke J2
                
                // Baris 3: Periode
                $sheet->setCellValue('A3', 'Periode ' . date('F Y'));
                $sheet->mergeCells('A3:J3'); // Ubah dari I3 ke J3

                // Style untuk baris 1 (Nama Perusahaan)
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 16,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Style untuk baris 2 (Judul Laporan)
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 13,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Style untuk baris 3 (Periode)
                $sheet->getStyle('A3')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 11,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Style untuk header tabel (baris 4)
                $sheet->getStyle('A4:J4')->applyFromArray([ // Ubah dari I4 ke J4
                    'font' => ['bold' => true, 'size' => 11],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'D3D3D3']
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Dapatkan jumlah baris data
                $lastRow = $sheet->getHighestRow();

                // Apply border ke semua cell yang ada data
                $sheet->getStyle('A4:J' . $lastRow)->applyFromArray([ // Ubah dari I ke J
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                // Center alignment untuk kolom ID (A), Unit (C), dan Stock (F)
                $sheet->getStyle('A5:A' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('C5:C' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('F5:F' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Auto size columns
                foreach(range('A','J') as $col) { // Ubah dari I ke J
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                // Set tinggi baris untuk header
                $sheet->getRowDimension(1)->setRowHeight(25);
                $sheet->getRowDimension(2)->setRowHeight(20);
                $sheet->getRowDimension(3)->setRowHeight(18);
                $sheet->getRowDimension(4)->setRowHeight(20);
            },
        ];
    }
}