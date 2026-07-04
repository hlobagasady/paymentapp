<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Http\Requests\Filters\ReportFilterRequest;
use App\Models\Expense;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(ReportFilterRequest $request): View
    {
        return view('reports.index', $this->buildReportData($request));
    }

    public function exportPdf(ReportFilterRequest $request): View
    {
        return view('reports.pdf', $this->buildReportData($request));
    }

    public function exportExcel(ReportFilterRequest $request)
    {
        $data = $this->buildReportData($request);
        $filename = sprintf(
            'laporan-%s-sampai-%s.xlsx',
            $data['startDate']->format('Y-m-d'),
            $data['endDate']->format('Y-m-d')
        );

        return Excel::download(new ReportExport($data), $filename);
    }

    private function buildReportData(ReportFilterRequest $request): array
    {
        [$startDate, $endDate] = $request->dateRange(Carbon::today(), Carbon::today());

        $transactions = Transaction::whereBetween('transaction_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->with('items')
            ->latest('transaction_date')
            ->latest('id')
            ->get();

        $expenses = Expense::whereBetween('expense_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->latest('expense_date')
            ->latest('id')
            ->get();

        $totalIncome = $transactions->sum('total');
        $totalExpense = $expenses->sum('amount');
        $profit = $totalIncome - $totalExpense;
        $profitMargin = $totalIncome > 0 ? ($profit / $totalIncome) * 100 : 0;
        $totalTransactions = $transactions->count();
        $expenseByCategory = $expenses->groupBy('category')->map(fn($group) => $group->sum('amount'));

        $topProducts = [];
        foreach ($transactions as $transaction) {
            foreach ($transaction->items as $item) {
                if (! isset($topProducts[$item->product_name])) {
                    $topProducts[$item->product_name] = ['qty' => 0, 'total' => 0];
                }

                $topProducts[$item->product_name]['qty'] += $item->quantity;
                $topProducts[$item->product_name]['total'] += $item->subtotal;
            }
        }

        uasort($topProducts, fn(array $left, array $right) => $right['qty'] <=> $left['qty']);

        $paymentSummary = $transactions->groupBy('payment_method')
            ->map(fn($group) => ['count' => $group->count(), 'total' => $group->sum('total')]);

        $topProductName = array_key_first($topProducts);
        $topProduct = $topProductName
            ? ['name' => $topProductName] + $topProducts[$topProductName]
            : null;

        return compact(
            'startDate',
            'endDate',
            'transactions',
            'totalIncome',
            'expenses',
            'totalExpense',
            'profit',
            'profitMargin',
            'expenseByCategory',
            'topProducts',
            'paymentSummary',
            'totalTransactions',
            'topProduct'
        );
    }
}
