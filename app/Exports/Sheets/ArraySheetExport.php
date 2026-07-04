<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ArraySheetExport implements FromArray, ShouldAutoSize, WithEvents, WithStyles, WithTitle
{
    public function __construct(
        private readonly string $title,
        private readonly array $rows,
        private readonly array $boldRows = [1],
        private readonly string $freezePaneCell = 'A2',
        private readonly array $headerRows = [1],
        private readonly array $boldRanges = [],
        private readonly array $headerRanges = [],
        private readonly array $currencyColumns = [],
        private readonly array $integerColumns = [],
        private readonly array $rightAlignedColumns = [],
        private readonly array $currencyRanges = [],
        private readonly array $integerRanges = [],
        private readonly array $rightAlignedRanges = [],
    ) {
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->freezePane($this->freezePaneCell);
        $sheet->getDefaultRowDimension()->setRowHeight(20);

        $styles = [];
        foreach ($this->boldRows as $rowNumber) {
            $styles[$rowNumber] = [
                'font' => ['bold' => true],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ];
        }

        return $styles;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $highestColumn = $sheet->getHighestColumn();
                $highestRow = $sheet->getHighestRow();

                foreach ($this->headerRows as $rowNumber) {
                    $range = "A{$rowNumber}:{$highestColumn}{$rowNumber}";
                    $this->applyHeaderStyle($sheet, $range);
                    $sheet->getRowDimension($rowNumber)->setRowHeight(24);
                }

                foreach ($this->boldRanges as $range) {
                    $sheet->getStyle($range)->getFont()->setBold(true);
                }

                foreach ($this->headerRanges as $range) {
                    $this->applyHeaderStyle($sheet, $range);
                }

                if ($highestRow >= 1 && $highestColumn !== 'A') {
                    $sheet->getStyle("A1:{$highestColumn}{$highestRow}")
                        ->getBorders()
                        ->getAllBorders()
                        ->setBorderStyle(Border::BORDER_THIN)
                        ->getColor()
                        ->setRGB('E5E7EB');
                }

                foreach ($this->currencyColumns as $column) {
                    $sheet->getStyle("{$column}1:{$column}{$highestRow}")
                        ->getNumberFormat()
                        ->setFormatCode('"Rp" #,##0');
                }

                foreach ($this->currencyRanges as $range) {
                    $sheet->getStyle($range)
                        ->getNumberFormat()
                        ->setFormatCode('"Rp" #,##0');
                }

                foreach ($this->integerColumns as $column) {
                    $sheet->getStyle("{$column}1:{$column}{$highestRow}")
                        ->getNumberFormat()
                        ->setFormatCode(NumberFormat::FORMAT_NUMBER);
                }

                foreach ($this->integerRanges as $range) {
                    $sheet->getStyle($range)
                        ->getNumberFormat()
                        ->setFormatCode(NumberFormat::FORMAT_NUMBER);
                }

                foreach (array_unique(array_merge($this->currencyColumns, $this->integerColumns, $this->rightAlignedColumns)) as $column) {
                    $sheet->getStyle("{$column}1:{$column}{$highestRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                foreach (array_unique(array_merge($this->currencyRanges, $this->integerRanges, $this->rightAlignedRanges)) as $range) {
                    $sheet->getStyle($range)
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                $sheet->getStyle("A1:{$highestColumn}{$highestRow}")
                    ->getAlignment()
                    ->setWrapText(true);
            },
        ];
    }

    private function applyHeaderStyle(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '16A34A'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
    }
}
