@extends('layouts.app')
@section('title', 'Laporan')
@section('page-title', 'Laporan')
@section('page-subtitle', 'Ringkasan keuangan pada periode terpilih')
@section('header-actions')
    <a href="{{ route('reports.export-excel', request()->only(['date_from', 'date_to'])) }}"
       class="inline-flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-600 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16V8a2 2 0 012-2h12a2 2 0 012 2v8m-4-4l-4 4m0 0l-4-4m4 4V4"/>
        </svg>
        Export Excel
    </a>
    <a href="{{ route('reports.export-pdf', request()->only(['date_from', 'date_to'])) }}"
       target="_blank"
       rel="noopener"
       class="inline-flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-600 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16v-8m0 8l-3-3m3 3l3-3M4 17v1a2 2 0 002 2h12a2 2 0 002-2v-1"/>
        </svg>
        Export PDF
    </a>
@endsection

@section('content')
<x-date-range-filter :action="route('reports.index')" :start-date="$startDate" :end-date="$endDate" submit-label="Tampilkan" />

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Total Pemasukan</p>
        <p class="text-2xl font-bold text-primary-700">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Total Pengeluaran</p>
        <p class="text-2xl font-bold text-red-600">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $expenses->count() }} item</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Estimasi Profit</p>
        <p class="text-2xl font-bold {{ $profit >= 0 ? 'text-primary-700' : 'text-red-600' }}">
            {{ $profit >= 0 ? '' : '-' }}Rp {{ number_format(abs($profit), 0, ',', '.') }}
        </p>
        <p class="text-xs text-gray-400 mt-1">Margin: {{ number_format($profitMargin, 1) }}%</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Total Transaksi</p>
        <p class="text-2xl font-bold text-gray-900">{{ number_format($totalTransactions, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $startDate->isSameDay($endDate) ? 'Laporan harian' : 'Rentang tanggal' }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Produk Terlaris</p>
        @if($topProduct)
            <p class="text-lg font-bold text-gray-900 leading-tight">{{ $topProduct['name'] }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $topProduct['qty'] }} terjual · Rp {{ number_format($topProduct['total'], 0, ',', '.') }}</p>
        @else
            <p class="text-sm font-semibold text-gray-500">Belum ada data</p>
            <p class="text-xs text-gray-400 mt-1">Produk terlaris akan muncul di sini</p>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-800">Produk Terlaris</h2>
        </div>
        @if(empty($topProducts))
            <div class="px-5 py-10 text-center text-gray-400 text-sm">Tidak ada data penjualan</div>
        @else
            <ul class="divide-y divide-gray-50">
                @foreach(array_slice($topProducts, 0, 6, true) as $name => $data)
                    <li class="px-5 py-3 flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-gray-800 text-sm">{{ $name }}</p>
                            <p class="text-xs text-gray-400">{{ $data['qty'] }} terjual</p>
                        </div>
                        <span class="font-bold text-primary-700 text-sm">Rp {{ number_format($data['total'], 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-800">Pengeluaran per Kategori</h2>
        </div>
        @if($expenseByCategory->isEmpty())
            <div class="px-5 py-10 text-center text-gray-400 text-sm">Tidak ada pengeluaran</div>
        @else
            <ul class="divide-y divide-gray-50">
                @foreach($expenseByCategory as $cat => $amount)
                    <li class="px-5 py-3">
                        <div class="flex justify-between items-center mb-1.5">
                            <span class="text-sm font-semibold text-gray-700">{{ $cat }}</span>
                            <span class="text-sm font-bold text-red-600">Rp {{ number_format($amount, 0, ',', '.') }}</span>
                        </div>
                        @if($totalExpense > 0)
                            <div class="w-full bg-gray-100 rounded-full h-1.5">
                                <div class="bg-red-400 h-1.5 rounded-full transition-all" style="width: {{ min(100, ($amount / $totalExpense) * 100) }}%"></div>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>

@if($paymentSummary->isNotEmpty())
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">
    <div class="px-5 py-4 border-b border-gray-100">
        <h2 class="font-bold text-gray-800">Ringkasan Metode Pembayaran</h2>
    </div>
    <div class="p-5 grid grid-cols-2 sm:grid-cols-4 gap-3">
        @php $pmLabels = ['cash' => 'Cash', 'transfer' => 'Transfer', 'qris' => 'QRIS', 'other' => 'Lainnya']; @endphp
        @foreach($paymentSummary as $method => $data)
            <div class="rounded-xl bg-gray-50 p-4 text-center">
                <p class="text-xs font-semibold text-gray-500 mb-1">{{ $pmLabels[$method] ?? $method }}</p>
                <p class="font-bold text-gray-800">{{ $data['count'] }}x</p>
                <p class="text-xs text-primary-600 font-semibold mt-0.5">Rp {{ number_format($data['total'], 0, ',', '.') }}</p>
            </div>
        @endforeach
    </div>
</div>
@endif

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-4">
    <div class="px-5 py-4 border-b border-gray-100">
        <h2 class="font-bold text-gray-800">Detail Transaksi Penjualan</h2>
    </div>
    @if($transactions->isEmpty())
        <div class="px-5 py-10 text-center text-gray-400 text-sm">Tidak ada transaksi pada periode ini</div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider">Invoice</th>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider hidden sm:table-cell">Tanggal</th>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider hidden sm:table-cell">Item</th>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider hidden sm:table-cell">Pembayaran</th>
                        <th class="px-5 py-3 text-right font-semibold text-gray-500 text-xs uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($transactions as $trx)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3">
                                <a href="{{ route('transactions.show', $trx) }}" class="font-mono font-semibold text-primary-600 hover:underline text-xs">{{ $trx->invoice_number }}</a>
                                @if($trx->customer_name)<p class="text-xs text-gray-400">{{ $trx->customer_name }}</p>@endif
                            </td>
                            <td class="px-5 py-3 hidden sm:table-cell text-gray-600">{{ $trx->transaction_date->format('d M Y') }}</td>
                            <td class="px-5 py-3 hidden sm:table-cell text-gray-600">{{ $trx->items->count() }} item</td>
                            <td class="px-5 py-3 hidden sm:table-cell text-gray-600 capitalize">{{ $trx->payment_method }}</td>
                            <td class="px-5 py-3 text-right font-bold text-gray-800">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100">
        <h2 class="font-bold text-gray-800">Detail Pengeluaran</h2>
    </div>
    @if($expenses->isEmpty())
        <div class="px-5 py-10 text-center text-gray-400 text-sm">Tidak ada pengeluaran pada periode ini</div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider">Keterangan</th>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider hidden sm:table-cell">Tanggal</th>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider hidden sm:table-cell">Kategori</th>
                        <th class="px-5 py-3 text-right font-semibold text-gray-500 text-xs uppercase tracking-wider">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($expenses as $exp)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800">{{ $exp->description }}</td>
                            <td class="px-5 py-3 hidden sm:table-cell text-gray-600">{{ $exp->expense_date->format('d M Y') }}</td>
                            <td class="px-5 py-3 hidden sm:table-cell">
                                <span class="px-2.5 py-1 bg-amber-50 text-amber-700 rounded-lg text-xs font-semibold">{{ $exp->category }}</span>
                            </td>
                            <td class="px-5 py-3 text-right font-bold text-red-600">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

