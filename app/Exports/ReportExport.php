<?php

namespace App\Exports;

use App\Exports\Sheets\ArraySheetExport;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ReportExport implements WithMultipleSheets
{
    public function __construct(
        private readonly array $data,
    ) {
    }

    public function sheets(): array
    {
        $expenseCategoryCount = $this->data['expenseByCategory']->count();
        $topProductCount = count($this->data['topProducts']);
        $topProductsCurrencyRange = $topProductCount > 0 ? 'C3:C' . ($topProductCount + 2) : null;
        $topProductsIntegerRange = $topProductCount > 0 ? 'B3:B' . ($topProductCount + 2) : null;
        $expenseCategoryCurrencyRange = $expenseCategoryCount > 0
            ? 'J7:J' . (6 + $expenseCategoryCount)
            : null;

        return [
            new ArraySheetExport(
                'Ringkasan',
                $this->summaryRows(),
                [1, 3],
                'A4',
                [3],
                [],
                [],
                [],
                [],
                ['B4:B6', 'B11'],
                ['B8:B10'],
                ['B4:B11']
            ),
            new ArraySheetExport(
                'Transaksi',
                $this->transactionRows(),
                [1],
                'A2',
                [1],
                [],
                [],
                ['F', 'G', 'H'],
                [],
                [],
                []
            ),
            new ArraySheetExport(
                'Item Transaksi',
                $this->transactionItemRows(),
                [1],
                'A2',
                [1],
                [],
                [],
                ['E', 'F'],
                ['D'],
                [],
                []
            ),
            new ArraySheetExport(
                'Pengeluaran',
                $this->expenseRows(),
                [],
                'A2',
                [],
                ['I5:J5'],
                ['A1:F1', 'I6:J6'],
                ['D'],
                [],
                [],
                [],
                array_values(array_filter([$expenseCategoryCurrencyRange])),
                [],
                array_values(array_filter([$expenseCategoryCurrencyRange]))
            ),
            new ArraySheetExport(
                'Insight',
                $this->insightRows(),
                [1, 2],
                'A3',
                [2],
                ['A1:C1'],
                [],
                [],
                [],
                array_values(array_filter([$topProductsCurrencyRange])),
                array_values(array_filter([$topProductsIntegerRange])),
                array_values(array_filter([$topProductsCurrencyRange, $topProductsIntegerRange]))
            ),
        ];
    }

    private function summaryRows(): array
    {
        return [
            ['Laporan Keuangan', ''],
            ['Periode', $this->data['startDate']->format('d M Y') . ' - ' . $this->data['endDate']->format('d M Y')],
            ['Jenis', 'Nilai'],
            ['Total Pemasukan', (float) $this->data['totalIncome']],
            ['Total Pengeluaran', (float) $this->data['totalExpense']],
            ['Profit', (float) $this->data['profit']],
            ['Margin Profit (%)', round($this->data['profitMargin'], 1)],
            ['Total Transaksi', $this->data['totalTransactions']],
            ['Produk Terlaris', $this->data['topProduct']['name'] ?? '-'],
            ['Qty Produk Terlaris', $this->data['topProduct']['qty'] ?? 0],
            ['Nilai Produk Terlaris', (float) ($this->data['topProduct']['total'] ?? 0)],
        ];
    }

    private function transactionRows(): array
    {
        $rows = [[
            'Invoice',
            'Tanggal',
            'Pelanggan',
            'Pembayaran',
            'Status',
            'Subtotal',
            'Diskon',
            'Total',
        ]];

        foreach ($this->data['transactions'] as $transaction) {
            $rows[] = [
                $transaction->invoice_number,
                $transaction->transaction_date->format('Y-m-d'),
                $transaction->customer_name ?: '-',
                ucfirst($transaction->payment_method),
                ucfirst($transaction->payment_status),
                (float) $transaction->subtotal,
                (float) $transaction->discount,
                (float) $transaction->total,
            ];
        }

        return $rows;
    }

    private function transactionItemRows(): array
    {
        $rows = [[
            'Invoice',
            'Tanggal',
            'Produk',
            'Qty',
            'Harga',
            'Subtotal',
        ]];

        foreach ($this->data['transactions'] as $transaction) {
            foreach ($transaction->items as $item) {
                $rows[] = [
                    $transaction->invoice_number,
                    $transaction->transaction_date->format('Y-m-d'),
                    $item->product_name,
                    $item->quantity,
                    (float) $item->price,
                    (float) $item->subtotal,
                ];
            }
        }

        return $rows;
    }

    private function expenseRows(): array
    {
        $rows = [[
            'Tanggal',
            'Kategori',
            'Keterangan',
            'Jumlah',
            'Metode Pembayaran',
            'Catatan',
        ]];

        foreach ($this->data['expenses'] as $expense) {
            $rows[] = [
                $expense->expense_date->format('Y-m-d'),
                $expense->category,
                $expense->description,
                (float) $expense->amount,
                $expense->payment_method ?: '-',
                $expense->notes ?: '-',
                '',
                '',
                '',
                '',
            ];
        }

        while (count($rows) < 6) {
            $rows[] = ['', '', '', '', '', '', '', '', '', ''];
        }

        $rows[4][8] = 'Pengeluaran per Kategori';
        $rows[5][8] = 'Kategori';
        $rows[5][9] = 'Total';

        $categoryRowIndex = 6;
        foreach ($this->data['expenseByCategory'] as $category => $amount) {
            if (! isset($rows[$categoryRowIndex])) {
                $rows[$categoryRowIndex] = ['', '', '', '', '', '', '', '', '', ''];
            }

            $rows[$categoryRowIndex][8] = $category;
            $rows[$categoryRowIndex][9] = (float) $amount;
            $categoryRowIndex++;
        }

        return $rows;
    }

    private function insightRows(): array
    {
        $rows = [
            ['Insight Produk Terlaris', '', ''],
            ['Produk', 'Qty Terjual', 'Total Penjualan'],
        ];

        foreach ($this->data['topProducts'] as $productName => $productData) {
            $rows[] = [
                $productName,
                $productData['qty'],
                (float) $productData['total'],
            ];
        }

        return $rows;
    }
}
