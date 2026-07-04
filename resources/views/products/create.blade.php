@extends('layouts.app')
@section('title', isset($product) ? 'Edit Produk' : 'Tambah Produk')
@section('page-title', isset($product) ? 'Edit Produk' : 'Tambah Produk')
@section('page-subtitle', isset($product) ? 'Perbarui informasi produk' : 'Tambah produk atau menu baru')

@section('content')
@php
    $recipeRows = old('recipe', []);
    if (empty($recipeRows)) {
        $recipeRows = array_fill(0, max(3, min(6, $ingredients->count())), ['ingredient_id' => '', 'quantity' => '']);
    }
@endphp

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

        <form method="POST" action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}">
            @csrf
            @if(isset($product)) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                {{-- Nama --}}
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition @error('name') border-red-400 @enderror"
                           placeholder="Contoh: Nasi Goreng Spesial">
                    @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                {{-- Harga Jual --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" min="0" step="500"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition @error('price') border-red-400 @enderror"
                           placeholder="25000">
                    @error('price')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                {{-- Harga Modal --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Harga Modal / HPP (Rp)</label>
                    <input type="number" name="cost_price" value="{{ old('cost_price', $product->cost_price ?? '') }}" min="0" step="500"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition"
                           placeholder="15000">
                </div>

                {{-- SKU --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">SKU / Kode Produk</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-mono focus:ring-2 focus:ring-primary-500 outline-none transition @error('sku') border-red-400 @enderror"
                           placeholder="MKN-001">
                    @error('sku')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kategori</label>
                    <input type="text" name="category" value="{{ old('category', $product->category ?? '') }}"
                           list="category-suggestions"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition"
                           placeholder="Makanan, Minuman, ...">
                    <datalist id="category-suggestions">
                        <option value="Makanan">
                        <option value="Minuman">
                        <option value="Snack">
                        <option value="Dessert">
                        <option value="Paket">
                    </datalist>
                </div>

                {{-- Satuan --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Satuan</label>
                    <input type="text" name="unit" value="{{ old('unit', $product->unit ?? 'porsi') }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition"
                           placeholder="porsi, gelas, pcs">
                </div>

                {{-- Deskripsi --}}
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi</label>
                    <textarea name="description" rows="3"
                              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition resize-none"
                              placeholder="Deskripsi singkat produk (opsional)">{{ old('description', $product->description ?? '') }}</textarea>
                </div>

                {{-- Status --}}
                <div class="sm:col-span-2">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                               class="w-5 h-5 rounded text-primary-600 focus:ring-primary-500 border-gray-300"
                               {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
                        <span class="text-sm font-semibold text-gray-700">Produk aktif (tampil di menu transaksi)</span>
                    </label>
                </div>

                @if(config('demo.enabled'))
                    <div class="sm:col-span-2 border-t border-gray-100 pt-5">
                        <div class="rounded-xl border border-dashed border-amber-200 bg-amber-50 px-4 py-4">
                            <p class="font-semibold text-amber-800">Resep Produk dikunci di versi demo</p>
                            <p class="text-sm text-amber-700 mt-1">Auto stok bahan baku dan manajemen resep tersedia di Full Version.</p>
                        </div>
                    </div>
                @else
                    <div class="sm:col-span-2 border-t border-gray-100 pt-5">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h3 class="font-bold text-gray-800">Resep Produk</h3>
                                <p class="text-sm text-gray-400">Stok bahan akan berkurang otomatis saat produk ini terjual.</p>
                            </div>
                        </div>

                        @if($ingredients->isEmpty())
                            <div class="rounded-xl bg-amber-50 text-amber-700 text-sm px-4 py-3">
                                Belum ada bahan baku. Tambahkan bahan baku dulu sebelum menyusun resep.
                            </div>
                        @else
                            <div class="space-y-3">
                                @foreach($recipeRows as $index => $row)
                                    <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                                        <div class="sm:col-span-3">
                                            <select name="recipe[{{ $index }}][ingredient_id]"
                                                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition">
                                                <option value="">Pilih bahan</option>
                                                @foreach($ingredients as $ingredient)
                                                    <option value="{{ $ingredient->id }}" @selected((string) ($row['ingredient_id'] ?? '') === (string) $ingredient->id)>
                                                        {{ $ingredient->name }} (stok {{ rtrim(rtrim(number_format($ingredient->stock, 2, ',', '.'), '0'), ',') }} {{ $ingredient->unit }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="sm:col-span-2">
                                            <input type="number" step="0.01" min="0" name="recipe[{{ $index }}][quantity]" value="{{ $row['quantity'] ?? '' }}"
                                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition"
                                                   placeholder="Qty per produk">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('recipe')<p class="mt-2 text-xs text-red-500">{{ $message }}</p>@enderror
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex gap-3 mt-6 pt-5 border-t border-gray-100">
                <a href="{{ route('products.index') }}"
                   class="flex-1 text-center px-4 py-2.5 border border-gray-200 text-gray-600 font-semibold text-sm rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="flex-1 px-4 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm rounded-xl transition-colors">
                    {{ isset($product) ? 'Simpan Perubahan' : 'Tambah Produk' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
