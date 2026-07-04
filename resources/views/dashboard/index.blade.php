@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan keuangan dan tren pada periode terpilih')

@section('content')
<x-date-range-filter :action="route('dashboard')" :start-date="$startDate" :end-date="$endDate" submit-label="Terapkan" />

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pemasukan Hari Terakhir</p>
            <div class="w-9 h-9 rounded-xl bg-primary-50 flex items-center justify-center">
                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalIncomeToday, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $endDate->format('d M Y') }}</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pengeluaran Hari Terakhir</p>
            <div class="w-9 h-9 rounded-xl bg-red-50 flex items-center justify-center">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalExpenseToday, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $endDate->format('d M Y') }}</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Estimasi Profit</p>
            <div class="w-9 h-9 rounded-xl {{ $profitToday >= 0 ? 'bg-primary-50' : 'bg-red-50' }} flex items-center justify-center">
                <svg class="w-5 h-5 {{ $profitToday >= 0 ? 'text-primary-600' : 'text-red-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
        </div>
        <p class="text-2xl font-bold {{ $profitToday >= 0 ? 'text-primary-700' : 'text-red-600' }}">
            {{ $profitToday >= 0 ? '' : '-' }}Rp {{ number_format(abs($profitToday), 0, ',', '.') }}
        </p>
        <p class="text-xs text-gray-400 mt-1">Pemasukan - Pengeluaran</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <div class="lg:col-span-2 bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="font-bold text-gray-800">Grafik 7 Hari Terakhir</h2>
                <p class="text-xs text-gray-400 mt-1">{{ $chartStartDate->format('d M') }} - {{ $chartEndDate->format('d M Y') }}</p>
            </div>
            <p class="text-xs text-gray-400">{{ count($chartData) }} hari</p>
        </div>
        <canvas id="trendChart" height="200"></canvas>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex flex-col gap-4">
        <h2 class="font-bold text-gray-800">Ringkasan Periode</h2>

        <div class="rounded-xl bg-primary-50 p-4">
            <p class="text-xs text-primary-600 font-semibold mb-1">Total Pemasukan</p>
            <p class="text-xl font-bold text-primary-700">Rp {{ number_format($totalIncomePeriod, 0, ',', '.') }}</p>
        </div>

        <div class="rounded-xl bg-red-50 p-4">
            <p class="text-xs text-red-500 font-semibold mb-1">Total Pengeluaran</p>
            <p class="text-xl font-bold text-red-700">Rp {{ number_format($totalExpensePeriod, 0, ',', '.') }}</p>
        </div>

        <div class="rounded-xl {{ $profitPeriod >= 0 ? 'bg-amber-50' : 'bg-red-50' }} p-4">
            <p class="text-xs {{ $profitPeriod >= 0 ? 'text-amber-600' : 'text-red-500' }} font-semibold mb-1">Estimasi Profit</p>
            <p class="text-xl font-bold {{ $profitPeriod >= 0 ? 'text-amber-700' : 'text-red-700' }}">
                {{ $profitPeriod >= 0 ? '' : '-' }}Rp {{ number_format(abs($profitPeriod), 0, ',', '.') }}
            </p>
        </div>

        <div class="rounded-xl bg-gray-50 p-4">
            <p class="text-xs text-gray-500 font-semibold mb-1">Total Transaksi</p>
            <p class="text-xl font-bold text-gray-900">{{ number_format($totalTransactionsPeriod, 0, ',', '.') }}</p>
        </div>

        <div class="rounded-xl bg-slate-50 p-4">
            <p class="text-xs text-slate-500 font-semibold mb-1">Produk Terlaris</p>
            @if($topProductPeriod)
                <p class="text-base font-bold text-slate-900 leading-tight">{{ $topProductPeriod['name'] }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $topProductPeriod['qty'] }} terjual · Rp {{ number_format($topProductPeriod['total'], 0, ',', '.') }}</p>
            @else
                <p class="text-sm font-semibold text-slate-500">Belum ada penjualan</p>
            @endif
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-800">Transaksi Terbaru</h2>
            <a href="{{ route('transactions.index') }}" class="text-xs text-primary-600 font-semibold hover:underline">Lihat semua</a>
        </div>
        @if($recentTransactions->isEmpty())
            <div class="px-5 py-10 text-center text-gray-400 text-sm">Belum ada transaksi pada periode ini</div>
        @else
            <ul class="divide-y divide-gray-50">
                @foreach($recentTransactions as $trx)
                    <li class="px-5 py-3 flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <div>
                            <p class="font-semibold text-gray-800 text-sm">{{ $trx->invoice_number }}</p>
                            <p class="text-xs text-gray-400">{{ $trx->transaction_date->format('d M Y') }} • {{ $trx->items->count() }} item • {{ ucfirst($trx->payment_method) }}</p>
                        </div>
                        <span class="font-bold text-primary-700 text-sm">Rp {{ number_format($trx->total, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-800">Pengeluaran Terbaru</h2>
            @if(auth()->user()->isOwner())
                <a href="{{ route('expenses.index') }}" class="text-xs text-primary-600 font-semibold hover:underline">Lihat semua</a>
            @endif
        </div>
        @if($recentExpenses->isEmpty())
            <div class="px-5 py-10 text-center text-gray-400 text-sm">Belum ada pengeluaran pada periode ini</div>
        @else
            <ul class="divide-y divide-gray-50">
                @foreach($recentExpenses as $exp)
                    <li class="px-5 py-3 flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <div>
                            <p class="font-semibold text-gray-800 text-sm">{{ $exp->description }}</p>
                            <p class="text-xs text-gray-400">{{ $exp->expense_date->format('d M Y') }} • {{ $exp->category }}</p>
                        </div>
                        <span class="font-bold text-red-600 text-sm">Rp {{ number_format($exp->amount, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/dashboard.js') }}"></script>
<script>
    window.chartData = @json($chartData);
</script>
@endpush

