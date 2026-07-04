<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseCategories\StoreExpenseCategoryRequest;
use App\Http\Requests\ExpenseCategories\UpdateExpenseCategoryRequest;
use App\Models\Expense;
use App\Models\ExpenseCategory;

class ExpenseCategoryController extends Controller
{
    public function index()
    {
        $categories = ExpenseCategory::ordered()
            ->withCount('expenses')
            ->paginate(15);

        return view('expense-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('expense-categories.create');
    }

    public function store(StoreExpenseCategoryRequest $request)
    {
        ExpenseCategory::create($request->validated());

        return redirect()->route('expense-categories.index')
            ->with('success', 'Kategori pengeluaran berhasil ditambahkan.');
    }

    public function edit(ExpenseCategory $expense_category)
    {
        return view('expense-categories.edit', ['category' => $expense_category]);
    }

    public function update(UpdateExpenseCategoryRequest $request, ExpenseCategory $expense_category)
    {
        $oldName = $expense_category->name;
        $newName = $request->validated('name');

        $expense_category->update(['name' => $newName]);

        if ($oldName !== $newName) {
            Expense::where('category', $oldName)->update(['category' => $newName]);
        }

        return redirect()->route('expense-categories.index')
            ->with('success', 'Kategori pengeluaran berhasil diperbarui.');
    }

    public function destroy(ExpenseCategory $expense_category)
    {
        if ($expense_category->expenses()->exists()) {
            return redirect()->route('expense-categories.index')
                ->with('error', 'Kategori masih dipakai di data pengeluaran dan tidak bisa dihapus.');
        }

        $expense_category->delete();

        return redirect()->route('expense-categories.index')
            ->with('success', 'Kategori pengeluaran berhasil dihapus.');
    }
}
