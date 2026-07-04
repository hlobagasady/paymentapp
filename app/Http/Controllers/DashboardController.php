<?php

namespace App\Http\Controllers;

use App\Http\Requests\Filters\DashboardFilterRequest;
use App\Models\Expense;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(DashboardFilterRequest $request)
    {
        if (config('demo.enabled')) {
            return $this->demoDashboard($request);
        }

        [$startDate, $endDate] = $request->dateRange(Carbon::today()->subDays(6), Carbon::today());

        $totalIncomeToday = Transaction::whereDate('transaction_date', $endDate->toDateString())
            ->sum('total');

        $totalExpenseToday = Expense::whereDate('expense_date', $endDate->toDateString())
            ->sum('amount');

        $profitToday = $totalIncomeToday - $totalExpenseToday;

        $chartStartDate = Carbon::today()->subDays(6);
        $chartEndDate = Carbon::today();

        // Data 7 hari terakhir untuk chart dashboard
        $chartData = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $chartStartDate->copy()->addDays($i);
            $income = Transaction::whereDate('transaction_date', $date->toDateString())->sum('total');
            $expense = Expense::whereDate('expense_date', $date->toDateString())->sum('amount');

            $chartData[] = [
                'date'    => $date->format('d M'),
                'income'  => (float) $income,
                'expense' => (float) $expense,
                'profit'  => (float) ($income - $expense),
            ];
        }

        // Transaksi terbaru hari ini
        $recentTransactions = Transaction::whereBetween('transaction_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->with('items')
            ->latest('transaction_date')
            ->latest('id')
            ->take(5)
            ->get();

        // Pengeluaran terbaru hari ini
        $recentExpenses = Expense::whereBetween('expense_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->latest('expense_date')
            ->latest('id')
            ->take(5)
            ->get();

        $totalIncomePeriod = Transaction::whereBetween('transaction_date', [$startDate->toDateString(), $endDate->toDateString()])->sum('total');
        $totalExpensePeriod = Expense::whereBetween('expense_date', [$startDate->toDateString(), $endDate->toDateString()])->sum('amount');
        $profitPeriod = $totalIncomePeriod - $totalExpensePeriod;
        $totalTransactionsPeriod = Transaction::whereBetween('transaction_date', [$startDate->toDateString(), $endDate->toDateString()])->count();

        $topProductRow = Transaction::query()
            ->selectRaw('transaction_items.product_name, SUM(transaction_items.quantity) as total_qty, SUM(transaction_items.subtotal) as total_sales')
            ->join('transaction_items', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.transaction_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->groupBy('transaction_items.product_name')
            ->orderByDesc('total_qty')
            ->orderByDesc('total_sales')
            ->first();

        $topProductPeriod = $topProductRow ? [
            'name' => $topProductRow->product_name,
            'qty' => (int) $topProductRow->total_qty,
            'total' => (float) $topProductRow->total_sales,
        ] : null;

        return view('dashboard.index', compact(
            'totalIncomeToday',
            'totalExpenseToday',
            'profitToday',
            'chartData',
            'recentTransactions',
            'recentExpenses',
            'totalIncomePeriod',
            'totalExpensePeriod',
            'profitPeriod',
            'totalTransactionsPeriod',
            'topProductPeriod',
            'startDate',
            'endDate',
            'chartStartDate',
            'chartEndDate'
        ));
    }

    private function demoDashboard(DashboardFilterRequest $request)
    {
        [$startDate, $endDate] = $request->dateRange(Carbon::today()->subDays(6), Carbon::today());

        $chartStartDate = Carbon::today()->subDays(6);
        $chartEndDate = Carbon::today();
        $chartData = [];

        for ($i = 0; $i < 7; $i++) {
            $date = $chartStartDate->copy()->addDays($i);
            $income = Transaction::whereDate('transaction_date', $date->toDateString())->sum('total');

            $chartData[] = [
                'date' => $date->format('d M'),
                'income' => (float) $income,
                'expense' => 0,
                'profit' => (float) $income,
            ];
        }

        $transactionsQuery = Transaction::whereBetween('transaction_date', [$startDate->toDateString(), $endDate->toDateString()]);
        $recentTransactions = (clone $transactionsQuery)
            ->with('items')
            ->latest('transaction_date')
            ->latest('id')
            ->take(5)
            ->get();

        $totalIncomePeriod = (clone $transactionsQuery)->sum('total');
        $totalTransactionsPeriod = (clone $transactionsQuery)->count();
        $avgTransaction = $totalTransactionsPeriod > 0 ? $totalIncomePeriod / $totalTransactionsPeriod : 0;

        $topProductRow = Transaction::query()
            ->selectRaw('transaction_items.product_name, SUM(transaction_items.quantity) as total_qty, SUM(transaction_items.subtotal) as total_sales')
            ->join('transaction_items', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.transaction_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->groupBy('transaction_items.product_name')
            ->orderByDesc('total_qty')
            ->orderByDesc('total_sales')
            ->first();

        $topProductPeriod = $topProductRow ? [
            'name' => $topProductRow->product_name,
            'qty' => (int) $topProductRow->total_qty,
            'total' => (float) $topProductRow->total_sales,
        ] : null;

        return view('dashboard.index', [
            'demoMode' => true,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'chartStartDate' => $chartStartDate,
            'chartEndDate' => $chartEndDate,
            'chartData' => $chartData,
            'recentTransactions' => $recentTransactions,
            'totalIncomeToday' => Transaction::whereDate('transaction_date', $endDate->toDateString())->sum('total'),
            'totalExpenseToday' => 0,
            'profitToday' => Transaction::whereDate('transaction_date', $endDate->toDateString())->sum('total'),
            'totalIncomePeriod' => $totalIncomePeriod,
            'totalExpensePeriod' => 0,
            'profitPeriod' => $totalIncomePeriod,
            'totalTransactionsPeriod' => $totalTransactionsPeriod,
            'topProductPeriod' => $topProductPeriod,
            'avgTransaction' => $avgTransaction,
            'recentExpenses' => collect(),
        ]);
    }
}
