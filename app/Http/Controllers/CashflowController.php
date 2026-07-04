<?php

namespace App\Http\Controllers;

use App\Http\Requests\Filters\CashflowFilterRequest;
use App\Models\Expense;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class CashflowController extends Controller
{
    public function index(CashflowFilterRequest $request): View
    {
        [$startDate, $endDate] = $request->dateRange(now()->startOfMonth(), now()->endOfMonth());

        $transactions = Transaction::query()
            ->whereBetween('transaction_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get()
            ->map(fn (Transaction $transaction) => [
                'date' => $transaction->transaction_date,
                'type' => 'income',
                'label' => $transaction->invoice_number,
                'description' => $transaction->customer_name ?: 'Penjualan',
                'reference' => $transaction->payment_method,
                'amount' => (float) $transaction->total,
            ]);

        $expenses = Expense::query()
            ->whereBetween('expense_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get()
            ->map(fn (Expense $expense) => [
                'date' => $expense->expense_date,
                'type' => 'expense',
                'label' => $expense->category,
                'description' => $expense->description,
                'reference' => $expense->reference_number ?: $expense->payment_method,
                'amount' => (float) $expense->amount,
            ]);

        $entries = $transactions
            ->concat($expenses)
            ->sortBy([
                ['date', 'asc'],
                ['type', 'desc'],
                ['label', 'asc'],
            ])
            ->values();

        $runningBalance = 0;

        $cashflows = $entries->map(function (array $entry) use (&$runningBalance) {
            $signedAmount = $entry['type'] === 'income' ? $entry['amount'] : -1 * $entry['amount'];
            $runningBalance += $signedAmount;
            $entry['signed_amount'] = $signedAmount;
            $entry['running_balance'] = $runningBalance;

            return $entry;
        });

        $summary = [
            'income' => $cashflows->where('type', 'income')->sum('amount'),
            'expense' => $cashflows->where('type', 'expense')->sum('amount'),
            'ending_balance' => $cashflows->last()['running_balance'] ?? 0,
        ];

        return view('cashflows.index', [
            'cashflows' => $cashflows,
            'summary' => $summary,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }
}
