@extends('layouts.app')
@section('title', 'Transaksi Penjualan')
@section('page-title', 'Transaksi Penjualan')
@section('page-subtitle', 'Riwayat semua transaksi penjualan')

@section('header-actions')
    <a href="{{ route('transactions.create') }}"
       class="flex items-center gap-2 px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
        </svg>
        Transaksi Baru
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-5">
    <form method="GET" class="flex flex-col sm:flex-row gap-3 flex-wrap">
        <input type="date" name="date_from" value="{{ request('date_from') }}"
               class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition">
        <input type="date" name="date_to" value="{{ request('date_to') }}"
               class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition">
        <select name="payment_method" class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition">
            <option value="">Semua Pembayaran</option>
            <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
            <option value="transfer" {{ request('payment_method') === 'transfer' ? 'selected' : '' }}>Transfer</option>
            <option value="qris" {{ request('payment_method') === 'qris' ? 'selected' : '' }}>QRIS</option>
            <option value="other" {{ request('payment_method') === 'other' ? 'selected' : '' }}>Lainnya</option>
        </select>
        <select name="payment_status" class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
            <option value="cancelled" {{ request('payment_status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        <button type="submit" class="px-5 py-2.5 bg-gray-800 hover:bg-gray-900 text-white text-sm font-semibold rounded-xl transition-colors">Filter</button>
        @if(request()->hasAny(['date_from','date_to','payment_method','payment_status']))
            <a href="{{ route('transactions.index') }}" class="px-4 py-2.5 border border-gray-200 text-gray-500 text-sm rounded-xl hover:bg-gray-50 transition-colors text-center">Reset</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    @if($transactions->isEmpty())
        <div class="py-16 text-center">
            <svg class="w-12 h-12 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="text-gray-400 text-sm">Belum ada transaksi. <a href="{{ route('transactions.create') }}" class="text-primary-600 font-semibold">Buat sekarang</a></p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider">Invoice</th>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider hidden sm:table-cell">Tanggal</th>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider hidden md:table-cell">Item</th>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider hidden sm:table-cell">Pembayaran</th>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider hidden md:table-cell">Status</th>
                        <th class="px-5 py-3 text-right font-semibold text-gray-500 text-xs uppercase tracking-wider">Total</th>
                        <th class="px-5 py-3 text-center font-semibold text-gray-500 text-xs uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @php
                        $pmColors = ['cash' => 'bg-green-50 text-green-700', 'transfer' => 'bg-blue-50 text-blue-700', 'qris' => 'bg-purple-50 text-purple-700', 'other' => 'bg-gray-100 text-gray-600'];
                        $pmLabels = ['cash' => 'Cash', 'transfer' => 'Transfer', 'qris' => 'QRIS', 'other' => 'Lainnya'];
                        $statusColors = ['pending' => 'bg-amber-50 text-amber-700', 'paid' => 'bg-primary-50 text-primary-700', 'cancelled' => 'bg-red-50 text-red-700'];
                    @endphp
                    @foreach($transactions as $trx)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3.5">
                                <p class="font-mono font-semibold text-gray-800 text-xs">{{ $trx->invoice_number }}</p>
                                @if($trx->customer_name)
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $trx->customer_name }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 hidden sm:table-cell text-gray-600">{{ $trx->transaction_date->format('d M Y') }}</td>
                            <td class="px-5 py-3.5 hidden md:table-cell text-gray-600">{{ $trx->items->count() }} item</td>
                            <td class="px-5 py-3.5 hidden sm:table-cell">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $pmColors[$trx->payment_method] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $pmLabels[$trx->payment_method] ?? $trx->payment_method }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 hidden md:table-cell">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $statusColors[$trx->payment_status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst($trx->payment_status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right font-bold text-gray-800">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-center gap-2">
                                    @if($trx->isPending())
                                        <form method="POST" action="{{ route('transactions.confirm-payment', $trx) }}" class="inline" onsubmit="return confirm('Konfirmasi pembayaran transaksi ini?')">
                                            @csrf
                                            <button type="submit" class="p-1.5 rounded-lg text-gray-400 hover:text-amber-600 hover:bg-amber-50 transition-colors" title="Konfirmasi Pembayaran">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('transactions.show', $trx) }}"
                                       class="p-1.5 rounded-lg text-gray-400 hover:text-primary-600 hover:bg-primary-50 transition-colors" title="Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('transactions.destroy', $trx) }}" class="inline" onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-gray-100">
            {{ $transactions->links() }}
        </div>
    @endif
</div>
@endsection
