@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')
@section('page-subtitle', $transaction->invoice_number)
@section('header-actions')
    <button type="button"
            onclick="printReceipt()"
            class="inline-flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-600 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6z"/>
        </svg>
        Cetak Struk
    </button>
@endsection

@push('styles')
<style>
    @page {
        size: 80mm auto;
        margin: 4mm;
    }

    .receipt-print-sheet {
        display: none;
    }

    @media print {
        html,
        body {
            background: #ffffff !important;
        }

        body.printing-receipt #sidebar-overlay,
        body.printing-receipt aside,
        body.printing-receipt header,
        body.printing-receipt main > :not(.receipt-print-sheet) {
            display: none !important;
        }

        body.printing-receipt main {
            overflow: visible !important;
            padding: 0 !important;
        }

        body.printing-receipt .receipt-print-sheet {
            display: block !important;
        }

        body.printing-receipt .receipt-paper {
            width: 72mm;
            margin: 0 auto;
            color: #111827;
            font-family: "JetBrains Mono", monospace;
            font-size: 11px;
            line-height: 1.45;
        }
    }
</style>
@endpush

@section('content')
<div class="receipt-print-sheet">
    <div class="receipt-paper">
        <div class="text-center border-b border-dashed border-gray-300 pb-3 mb-3">
            <p class="text-sm font-bold">KasirFnB</p>
            <p>Struk Pembayaran</p>
            <p>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</p>
            <p>{{ $transaction->invoice_number }}</p>
        </div>

        <div class="space-y-1 mb-3">
            <div class="flex justify-between gap-3">
                <span>Pelanggan</span>
                <span class="text-right">{{ $transaction->customer_name ?: '-' }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span>Bayar</span>
                <span class="text-right uppercase">{{ $transaction->payment_method }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span>Status</span>
                <span class="text-right uppercase">{{ $transaction->payment_status }}</span>
            </div>
        </div>

        <div class="border-y border-dashed border-gray-300 py-3 space-y-2">
            @foreach($transaction->items as $item)
                <div>
                    <div class="font-semibold">{{ $item->product_name }}</div>
                    <div class="flex justify-between gap-3">
                        <span>{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                        <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="space-y-1 pt-3">
            <div class="flex justify-between gap-3">
                <span>Subtotal</span>
                <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($transaction->discount > 0)
                <div class="flex justify-between gap-3">
                    <span>Diskon</span>
                    <span>- Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between gap-3 text-sm font-bold border-t border-dashed border-gray-300 pt-2 mt-2">
                <span>Total</span>
                <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="text-center border-t border-dashed border-gray-300 mt-4 pt-3">
            <p>Terima kasih</p>
            <p>Simpan struk ini sebagai bukti pembayaran</p>
        </div>
    </div>
</div>

<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="bg-primary-600 px-6 py-5 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-200 text-xs font-semibold uppercase tracking-wider mb-1">Nomor Invoice</p>
                    <p class="font-bold text-xl font-mono">{{ $transaction->invoice_number }}</p>
                </div>
                <div class="text-right">
                    <p class="text-primary-200 text-xs font-semibold uppercase tracking-wider mb-1">Total</p>
                    <p class="font-bold text-2xl">Rp {{ number_format($transaction->total, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 px-6 py-4 bg-gray-50 border-b border-gray-100">
            <div>
                <p class="text-xs text-gray-400 font-semibold mb-0.5">Tanggal</p>
                <p class="text-sm font-semibold text-gray-800">{{ $transaction->transaction_date->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 font-semibold mb-0.5">Pembayaran</p>
                <p class="text-sm font-semibold text-gray-800 capitalize">{{ $transaction->payment_method }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 font-semibold mb-0.5">Status</p>
                <p class="text-sm font-semibold {{ $transaction->isPending() ? 'text-amber-700' : 'text-primary-700' }}">{{ ucfirst($transaction->payment_status) }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 font-semibold mb-0.5">Pelanggan</p>
                <p class="text-sm font-semibold text-gray-800">{{ $transaction->customer_name ?: '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 font-semibold mb-0.5">Paid At</p>
                <p class="text-sm font-semibold text-gray-800">{{ $transaction->paid_at?->format('d M Y H:i') ?: '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 font-semibold mb-0.5">Catatan</p>
                <p class="text-sm font-semibold text-gray-800">{{ $transaction->notes ?: '-' }}</p>
            </div>
        </div>

        <div class="px-6 py-5">
            <h3 class="font-bold text-gray-800 mb-3">Detail Item</h3>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="pb-2 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider">Produk</th>
                        <th class="pb-2 text-center font-semibold text-gray-500 text-xs uppercase tracking-wider">Qty</th>
                        <th class="pb-2 text-right font-semibold text-gray-500 text-xs uppercase tracking-wider">Harga</th>
                        <th class="pb-2 text-right font-semibold text-gray-500 text-xs uppercase tracking-wider">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($transaction->items as $item)
                        <tr>
                            <td class="py-2.5 font-medium text-gray-800">{{ $item->product_name }}</td>
                            <td class="py-2.5 text-center text-gray-600">{{ $item->quantity }}</td>
                            <td class="py-2.5 text-right text-gray-600">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="py-2.5 text-right font-semibold text-gray-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4 pt-4 border-t border-gray-100 space-y-1.5">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($transaction->discount > 0)
                    <div class="flex justify-between text-sm text-red-500">
                        <span>Diskon</span>
                        <span>- Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between font-bold text-base text-gray-900 pt-2 border-t border-gray-100">
                    <span>Total</span>
                    <span class="text-primary-700">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                </div>
            </div>

            @if($transaction->isPending())
                <div class="mt-4 rounded-2xl border border-amber-100 bg-amber-50 px-4 py-3 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-amber-800">Pembayaran QRIS masih pending</p>
                        <p class="text-xs text-amber-700">Konfirmasi setelah kasir memastikan pembayaran benar-benar masuk.</p>
                    </div>
                    <form method="POST" action="{{ route('transactions.confirm-payment', $transaction) }}" onsubmit="return confirm('Konfirmasi pembayaran transaksi ini?')">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm rounded-xl transition-colors">
                            Konfirmasi Pembayaran
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="px-6 py-4 border-t border-gray-100 flex gap-3">
            <a href="{{ route('transactions.index') }}"
               class="flex-1 text-center px-4 py-2.5 border border-gray-200 text-gray-600 font-semibold text-sm rounded-xl hover:bg-gray-50 transition-colors">
                Kembali
            </a>
            <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="px-4 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-sm rounded-xl transition-colors">
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function printReceipt() {
        document.body.classList.add('printing-receipt');
        window.print();
    }

    window.addEventListener('afterprint', function () {
        document.body.classList.remove('printing-receipt');
    });
</script>
@endpush
