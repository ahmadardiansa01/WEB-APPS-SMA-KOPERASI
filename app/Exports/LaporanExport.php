<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LaporanExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithTitle,
    ShouldAutoSize
{
    protected $from;
    protected $to;
    protected $transactions;

    public function __construct($from, $to)
    {
        $this->from = $from;
        $this->to   = $to;
        $this->transactions = Transaction::whereBetween('transaction_date', [$from, $to])
            ->latest()
            ->get();
    }

    public function collection()
    {
        return $this->transactions;
    }

    public function title(): string
    {
        return 'Laporan Laba';
    }

    public function headings(): array
    {
        return [
            ['LAPORAN LABA KOPERASI'],
            ['SMA Negeri 18 Surabaya'],
            ['Periode: ' . \Carbon\Carbon::parse($this->from)->format('d M Y') . ' s/d ' . \Carbon\Carbon::parse($this->to)->format('d M Y')],
            [''],
            [
                'No',
                'Invoice',
                'Tanggal',
                'Total Pendapatan (Rp)',
                'Total Modal (Rp)',
                'Laba Bersih (Rp)',
                'Catatan',
            ],
        ];
    }

    public function map($transaction): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $transaction->invoice,
            \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y'),
            $transaction->total_amount,
            $transaction->total_modal,
            $transaction->profit,
            $transaction->note ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $this->transactions->count() + 6;

        // Judul utama
        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells('A2:G2');
        $sheet->mergeCells('A3:G3');
        $sheet->mergeCells('A4:G4');

        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 14],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getStyle('A2:A3')->applyFromArray([
            'font'      => ['size' => 11],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Header tabel
        $sheet->getStyle('A5:G5')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1e3a5f'],
            ],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Border tabel data
        $sheet->getStyle('A5:G' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color'       => ['rgb' => 'CCCCCC'],
                ],
            ],
        ]);

        // Warna baris bergantian
        for ($i = 6; $i <= $lastRow; $i++) {
            if ($i % 2 == 0) {
                $sheet->getStyle('A' . $i . ':G' . $i)->applyFromArray([
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F0F4FA'],
                    ],
                ]);
            }
        }

        // Baris total
        $totalRow = $lastRow + 1;
        $sheet->setCellValue('A' . $totalRow, 'TOTAL');
        $sheet->mergeCells('A' . $totalRow . ':C' . $totalRow);
        $sheet->setCellValue('D' . $totalRow, $this->transactions->sum('total_amount'));
        $sheet->setCellValue('E' . $totalRow, $this->transactions->sum('total_modal'));
        $sheet->setCellValue('F' . $totalRow, $this->transactions->sum('profit'));

        $sheet->getStyle('A' . $totalRow . ':G' . $totalRow)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1D9E75'],
            ],
        ]);

        // Format angka kolom D, E, F
        $sheet->getStyle('D6:F' . ($lastRow + 1))
            ->getNumberFormat()
            ->setFormatCode('"Rp "#,##0');

        return [];
    }
}