<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <form method="POST" action="{{ isset($ingredient) ? route('ingredients.update', $ingredient) : route('ingredients.store') }}">
            @csrf
            @isset($ingredient) @method('PUT') @endisset

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Bahan <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $ingredient->name ?? '') }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition @error('name') border-red-400 @enderror"
                           placeholder="Contoh: Ayam Fillet">
                    @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Stok <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="stock" value="{{ old('stock', $ingredient->stock ?? 0) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition @error('stock') border-red-400 @enderror">
                    @error('stock')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Unit <span class="text-red-500">*</span></label>
                    <input type="text" name="unit" value="{{ old('unit', $ingredient->unit ?? '') }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition @error('unit') border-red-400 @enderror"
                           placeholder="kg, gram, pcs, ml">
                    @error('unit')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex gap-3 mt-6 pt-5 border-t border-gray-100">
                <a href="{{ route('ingredients.index') }}"
                   class="flex-1 text-center px-4 py-2.5 border border-gray-200 text-gray-600 font-semibold text-sm rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="flex-1 px-4 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm rounded-xl transition-colors">
                    {{ isset($ingredient) ? 'Simpan Perubahan' : 'Tambah Bahan' }}
                </button>
            </div>
        </form>
    </div>
</div>
