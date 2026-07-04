@extends('layouts.app')
@section('title', 'Transaksi Baru')
@section('page-title', 'Transaksi Baru')
@section('page-subtitle', 'Input penjualan cepat dengan banyak item dalam satu transaksi')

@section('content')
<div class="max-w-6xl mx-auto">
    <form method="POST" action="{{ route('transactions.store') }}" id="transaction-form">
        @csrf
        <div class="grid grid-cols-1 xl:grid-cols-5 gap-4">
            <div class="xl:col-span-3 space-y-4">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                        <div>
                            <h2 class="font-bold text-gray-800">Pilih Produk</h2>
                            <p class="text-sm text-gray-400">Klik produk atau tekan Enter di hasil pencarian teratas.</p>
                        </div>
                        <div class="flex items-center gap-2 text-xs text-gray-400">
                            <span class="px-2.5 py-1 rounded-full bg-gray-100">{{ $products->count() }} produk aktif</span>
                            <span class="px-2.5 py-1 rounded-full bg-primary-50 text-primary-700">Minim klik</span>
                        </div>
                    </div>

                    <input type="text" id="product-search" placeholder="Cari nama, SKU, atau kategori..."
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition mb-4">

                    <div class="flex flex-wrap gap-2 mb-4">
                        <button type="button" class="quick-filter px-3 py-1.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600" data-filter="">Semua</button>
                        <button type="button" class="quick-filter px-3 py-1.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600" data-filter="Makanan">Makanan</button>
                        <button type="button" class="quick-filter px-3 py-1.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600" data-filter="Minuman">Minuman</button>
                        <button type="button" class="quick-filter px-3 py-1.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600" data-filter="Snack">Snack</button>
                    </div>

                    <div id="product-list" class="grid grid-cols-2 lg:grid-cols-3 gap-3 max-h-[30rem] overflow-y-auto pr-1"></div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <h2 class="font-bold text-gray-800 mb-4">Info Transaksi</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tanggal <span class="text-red-500">*</span></label>
                            <input type="date" name="transaction_date" value="{{ old('transaction_date', now()->format('Y-m-d')) }}"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition @error('transaction_date') border-red-400 @enderror">
                            @error('transaction_date')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Metode Pembayaran <span class="text-red-500">*</span></label>
                            <select name="payment_method" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition @error('payment_method') border-red-400 @enderror">
                                @foreach(['cash' => 'Cash', 'transfer' => 'Transfer', 'qris' => 'QRIS', 'other' => 'Lainnya'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('payment_method', 'cash') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('payment_method')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Pelanggan</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="Opsional"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition @error('customer_name') border-red-400 @enderror">
                            @error('customer_name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Diskon (Rp)</label>
                            <input type="number" name="discount" id="discount-input" value="{{ old('discount', 0) }}" min="0" step="500"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition @error('discount') border-red-400 @enderror">
                            @error('discount')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                            <div class="flex flex-wrap gap-2 mt-2">
                                @foreach([0, 5000, 10000, 20000] as $amount)
                                    <button type="button" class="discount-chip px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600" data-amount="{{ $amount }}">{{ $amount === 0 ? 'Tanpa diskon' : 'Rp ' . number_format($amount, 0, ',', '.') }}</button>
                                @endforeach
                            </div>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Catatan</label>
                            <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Opsional"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition @error('notes') border-red-400 @enderror">
                            @error('notes')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="xl:col-span-2">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sticky top-4">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="font-bold text-gray-800">Keranjang</h2>
                            <p class="text-sm text-gray-400">Atur qty langsung dari sini.</p>
                        </div>
                        <button type="button" id="clear-cart" class="text-xs text-red-500 hover:text-red-700 font-medium transition-colors">Kosongkan</button>
                    </div>

                    @if($errors->any())
                        <div class="mb-4 p-3 bg-red-50 rounded-xl border border-red-100 space-y-1">
                            @foreach($errors->all() as $error)
                                <p class="text-xs text-red-600">- {{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <div id="cart-items" class="space-y-2 mb-4 min-h-[160px]"></div>
                    <div id="cart-empty" class="flex flex-col items-center justify-center h-36 text-gray-300 border border-dashed border-gray-200 rounded-2xl">
                        <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-sm">Keranjang kosong</p>
                    </div>

                    <div id="cart-inputs"></div>

                    <div class="border-t border-gray-100 pt-4 space-y-2">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Subtotal</span>
                            <span id="display-subtotal" class="font-medium">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Diskon</span>
                            <span id="display-discount" class="font-medium text-red-500">- Rp 0</span>
                        </div>
                        <div class="flex justify-between font-bold text-base text-gray-900 pt-2 border-t border-gray-100">
                            <span>Total</span>
                            <span id="display-total" class="text-primary-700">Rp 0</span>
                        </div>
                    </div>

                    <button type="submit" id="submit-btn" disabled
                        class="mt-4 w-full py-3 bg-primary-600 hover:bg-primary-700 disabled:bg-gray-200 disabled:text-gray-400 disabled:cursor-not-allowed text-white font-bold text-sm rounded-xl transition-colors">
                        Simpan Transaksi
                    </button>

                    <a href="{{ route('transactions.index') }}" class="mt-2 block text-center text-sm text-gray-400 hover:text-gray-600 py-2 transition-colors">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
@php
    $transactionProducts = $products->map(function ($product) {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'price' => (float) $product->price,
            'unit' => $product->unit,
            'sku' => $product->sku,
            'category' => $product->category,
        ];
    })->values()->all();

    $initialTransactionItems = collect(old('items', []))
        ->filter(fn ($item) => filled($item['product_id'] ?? null))
        ->mapWithKeys(function ($item) {
            return [
                $item['product_id'] => [
                    'qty' => (int) ($item['quantity'] ?? 0),
                ],
            ];
        })
        ->all();
@endphp
<script>
    window.transactionProducts = @json($transactionProducts);
    window.initialTransactionItems = @json($initialTransactionItems);
</script>
<script src="{{ asset('js/transactions.js') }}"></script>
@endpush

