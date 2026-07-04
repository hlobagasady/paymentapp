<?php

namespace App\Http\Controllers;

use App\Http\Requests\Products\StoreProductRequest;
use App\Http\Requests\Products\UpdateProductRequest;
use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('sku', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $products   = $query->latest()->paginate(10)->withQueryString();
        $categories = Product::whereNotNull('category')->distinct()->pluck('category');

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $ingredients = config('demo.enabled')
            ? collect()
            : Ingredient::orderBy('name')->get();
        return view('products.create', compact('ingredients'));
    }

    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();

        $validated['cost_price'] = $validated['cost_price'] ?? 0;
        $validated['is_active']  = $request->boolean('is_active', true);

        $product = Product::create(collect($validated)->except('recipe')->all());
        $this->syncRecipe($product, $validated['recipe'] ?? []);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show(Product $product)
    {
        $product->load('transactionItems.transaction');
        $totalSold    = $product->transactionItems->sum('quantity');
        $totalRevenue = $product->transactionItems->sum('subtotal');

        return view('products.show', compact('product', 'totalSold', 'totalRevenue'));
    }

    public function edit(Product $product)
    {
        $product->load('productIngredients');
        $ingredients = config('demo.enabled')
            ? collect()
            : Ingredient::orderBy('name')->get();

        return view('products.edit', compact('product', 'ingredients'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $validated = $request->validated();

        $validated['cost_price'] = $validated['cost_price'] ?? 0;
        $validated['is_active']  = $request->boolean('is_active', true);

        $product->update(collect($validated)->except('recipe')->all());
        $this->syncRecipe($product, $validated['recipe'] ?? []);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    // API endpoint untuk POS / transaksi
    public function apiList()
    {
        $products = Product::active()->select('id', 'name', 'price', 'unit', 'sku', 'category')->get();
        return response()->json($products);
    }

    private function syncRecipe(Product $product, array $recipeRows): void
    {
        if (config('demo.enabled')) {
            return;
        }

        $payload = collect($recipeRows)
            ->filter(fn ($row) => filled($row['ingredient_id'] ?? null) && filled($row['quantity'] ?? null))
            ->mapWithKeys(function ($row) {
                return [
                    (int) $row['ingredient_id'] => [
                        'quantity' => (float) $row['quantity'],
                    ],
                ];
            })
            ->all();

        $product->ingredients()->sync($payload);
    }
}
