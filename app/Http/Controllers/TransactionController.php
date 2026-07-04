<?php

namespace App\Http\Controllers;

use App\Http\Requests\Filters\TransactionFilterRequest;
use App\Http\Requests\Transactions\StoreTransactionRequest;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function __construct(
        private readonly StockService $stockService
    ) {
    }

    public function index(TransactionFilterRequest $request)
    {
        $query = Transaction::with('items');

        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $transactions = $query->latest('transaction_date')->latest('id')->paginate(15)->withQueryString();
        $totalAmount  = $query->sum('total');

        return view('transactions.index', compact('transactions', 'totalAmount'));
    }

    public function create()
    {
        $products = Product::active()->get();
        return view('transactions.create', compact('products'));
    }

    public function store(StoreTransactionRequest $request)
    {
        $validated = $request->validated();
        $demoMode = config('demo.enabled');

        DB::transaction(function () use ($validated, $demoMode) {
            $invoiceNumber = Transaction::generateInvoiceNumber();
            $discount = $validated['discount'] ?? 0;

            $items    = [];
            $subtotal = 0;
            $stockItems = collect();

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $qty     = (int) $item['quantity'];
                $price   = $product->price;
                $sub     = $price * $qty;
                $subtotal += $sub;

                $items[] = [
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'price'        => $price,
                    'quantity'     => $qty,
                    'subtotal'     => $sub,
                ];

                $stockItems->push([
                    'product' => $product,
                    'quantity' => $qty,
                ]);
            }

            if (! $demoMode) {
                $this->stockService->ensureSufficientStock(
                    $this->stockService->buildRequirements($stockItems)
                );
            }

            $total = max(0, $subtotal - $discount);

            $transaction = Transaction::create([
                'invoice_number'   => $invoiceNumber,
                'transaction_date' => $validated['transaction_date'],
                'subtotal'         => $subtotal,
                'discount'         => $discount,
                'total'            => $total,
                'payment_method'   => $validated['payment_method'],
                'payment_status'   => $validated['payment_method'] === 'qris' ? 'pending' : 'paid',
                'paid_at'          => $validated['payment_method'] === 'qris' ? null : now(),
                'customer_name'    => $validated['customer_name'] ?? null,
                'notes'            => $validated['notes'] ?? null,
            ]);

            $transaction->items()->createMany($items);

            if (! $demoMode) {
                $this->stockService->deductForTransactionItems($stockItems, $transaction, 'Transaksi '.$transaction->invoice_number);
            }
        });

        return redirect()->route('transactions.index')
            ->with('success', $validated['payment_method'] === 'qris'
                ? 'Transaksi QRIS disimpan sebagai pending. Konfirmasi setelah pembayaran masuk.'
                : 'Transaksi berhasil disimpan!');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('items.product');
        return view('transactions.show', compact('transaction'));
    }

    public function confirmPayment(Transaction $transaction)
    {
        if (! $transaction->isPending()) {
            return redirect()->route('transactions.show', $transaction)
                ->with('error', 'Transaksi ini sudah berstatus lunas.');
        }

        $transaction->markAsPaid();

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    public function destroy(Transaction $transaction)
    {
        DB::transaction(function () use ($transaction) {
            if (! config('demo.enabled')) {
                $this->stockService->restoreForTransaction($transaction, 'Hapus '.$transaction->invoice_number);
            }
            $transaction->delete();
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}
