@extends('layouts.app')
@section('title', 'Cashflow')
@section('page-title', 'Cashflow')
@section('page-subtitle', 'Gabungan income dan expense dengan saldo berjalan')

@section('content')
<div class="space-y-5">
    <x-date-range-filter :action="route('cashflows.index')" :start-date="$startDate" :end-date="$endDate" submit-label="Terapkan" />

    <div class="grid md:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Total Income</p>
            <p class="text-2xl font-bold text-primary-700">Rp {{ number_format($summary['income'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Total Expense</p>
            <p class="text-2xl font-bold text-red-600">Rp {{ number_format($summary['expense'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Saldo Akhir</p>
            <p class="text-2xl font-bold {{ $summary['ending_balance'] >= 0 ? 'text-gray-900' : 'text-red-600' }}">
                {{ $summary['ending_balance'] >= 0 ? '' : '-' }}Rp {{ number_format(abs($summary['ending_balance']), 0, ',', '.') }}
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if($cashflows->isEmpty())
            <div class="py-16 text-center text-sm text-gray-400">Belum ada data cashflow pada periode ini.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider">Tanggal</th>
                            <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider">Tipe</th>
                            <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider">Detail</th>
                            <th class="px-5 py-3 text-right font-semibold text-gray-500 text-xs uppercase tracking-wider">Nominal</th>
                            <th class="px-5 py-3 text-right font-semibold text-gray-500 text-xs uppercase tracking-wider">Saldo Berjalan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($cashflows as $entry)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3.5 text-gray-600">{{ $entry['date']->format('d M Y') }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $entry['type'] === 'income' ? 'bg-primary-50 text-primary-700' : 'bg-red-50 text-red-700' }}">
                                        {{ $entry['type'] === 'income' ? 'Income' : 'Expense' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-gray-800">{{ $entry['label'] }}</p>
                                    <p class="text-xs text-gray-400">{{ $entry['description'] }}</p>
                                    <p class="text-xs text-gray-400 uppercase">{{ $entry['reference'] }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-right font-bold {{ $entry['signed_amount'] >= 0 ? 'text-primary-700' : 'text-red-600' }}">
                                    {{ $entry['signed_amount'] >= 0 ? '+' : '-' }}Rp {{ number_format(abs($entry['signed_amount']), 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-right font-semibold {{ $entry['running_balance'] >= 0 ? 'text-gray-800' : 'text-red-600' }}">
                                    {{ $entry['running_balance'] >= 0 ? '' : '-' }}Rp {{ number_format(abs($entry['running_balance']), 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
