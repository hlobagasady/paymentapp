<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashflowController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockLogController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::view('/pricing', 'pricing')->name('pricing');

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/api/products', [ProductController::class, 'apiList'])->name('products.api');
    Route::resource('transactions', TransactionController::class)->except(['edit', 'update']);
    Route::post('/transactions/{transaction}/confirm-payment', [TransactionController::class, 'confirmPayment'])
        ->middleware('role:owner,kasir')
        ->name('transactions.confirm-payment');

    Route::resource('products', ProductController::class)->only(['index'])->middleware('role:owner,kasir');
    Route::resource('products', ProductController::class)->except(['index', 'show'])->middleware('role:owner');
    Route::post('/ingredients/{ingredient}/restock', [IngredientController::class, 'restock'])
        ->middleware(['role:owner', 'full-version:Kelola bahan baku'])
        ->name('ingredients.restock');
    Route::resource('ingredients', IngredientController::class)
        ->except(['show'])
        ->middleware(['role:owner', 'full-version:Kelola bahan baku']);

    Route::resource('expenses', ExpenseController::class)
        ->except(['show'])
        ->middleware(['role:owner', 'full-version:Kelola pengeluaran']);
    Route::resource('expense-categories', ExpenseCategoryController::class)
        ->except(['show'])
        ->middleware(['role:owner', 'full-version:Kelola kategori biaya']);
    Route::get('/reports', [ReportController::class, 'index'])
        ->middleware(['role:owner', 'full-version:Laporan lanjutan'])
        ->name('reports.index');
    Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])
        ->middleware(['role:owner', 'full-version:Export Excel laporan'])
        ->name('reports.export-excel');
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])
        ->middleware(['role:owner', 'full-version:Export PDF laporan'])
        ->name('reports.export-pdf');
    Route::get('/stock-logs', [StockLogController::class, 'index'])
        ->middleware(['role:owner', 'full-version:Stock log'])
        ->name('stock-logs.index');
    Route::get('/cashflows', [CashflowController::class, 'index'])
        ->middleware(['role:owner', 'full-version:Cashflow'])
        ->name('cashflows.index');
});
