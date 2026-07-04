<?php

namespace App\Http\Controllers;

use App\Http\Requests\Ingredients\RestockIngredientRequest;
use App\Http\Requests\Ingredients\StoreIngredientRequest;
use App\Http\Requests\Ingredients\UpdateIngredientRequest;
use App\Models\Ingredient;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IngredientController extends Controller
{
    public function __construct(
        private readonly StockService $stockService
    ) {
    }

    public function index(Request $request): View
    {
        $query = Ingredient::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->string('search').'%');
        }

        $ingredients = $query->orderBy('name')->paginate(12)->withQueryString();

        return view('ingredients.index', compact('ingredients'));
    }

    public function create(): View
    {
        return view('ingredients.create');
    }

    public function store(StoreIngredientRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $initialStock = (float) $validated['stock'];
        $ingredient = Ingredient::create([
            'name' => $validated['name'],
            'unit' => $validated['unit'],
            'stock' => 0,
        ]);

        if ($initialStock > 0) {
            $this->stockService->recordAdjustment($ingredient, $initialStock, notes: 'Stok awal bahan baku');
        }

        return redirect()->route('ingredients.index')
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(Ingredient $ingredient): View
    {
        return view('ingredients.edit', compact('ingredient'));
    }

    public function update(UpdateIngredientRequest $request, Ingredient $ingredient): RedirectResponse
    {
        $validated = $request->validated();
        $newStock = (float) $validated['stock'];

        $ingredient->fill([
            'name' => $validated['name'],
            'unit' => $validated['unit'],
        ])->save();

        $this->stockService->recordAdjustment($ingredient, $newStock, notes: 'Penyesuaian stok manual');

        return redirect()->route('ingredients.index')
            ->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function restock(RestockIngredientRequest $request, Ingredient $ingredient): RedirectResponse
    {
        $validated = $request->validated();

        $this->stockService->addStock(
            ingredient: $ingredient,
            quantity: (float) $validated['quantity'],
            notes: $validated['notes'] ?? 'Restock manual bahan baku'
        );

        return redirect()->route('ingredients.index')
            ->with('success', 'Stok bahan berhasil ditambahkan.');
    }

    public function destroy(Ingredient $ingredient): RedirectResponse
    {
        if ($ingredient->productIngredients()->exists()) {
            return redirect()->route('ingredients.index')
                ->with('error', 'Bahan masih dipakai di resep produk dan tidak bisa dihapus.');
        }

        $ingredient->delete();

        return redirect()->route('ingredients.index')
            ->with('success', 'Bahan baku berhasil dihapus.');
    }
}
