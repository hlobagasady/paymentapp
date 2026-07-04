<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_date',
        'category',
        'description',
        'amount',
        'payment_method',
        'notes',
        'reference_number',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount'       => 'decimal:2',
    ];

    public const DEFAULT_CATEGORIES = [
        'Bahan Baku',
        'Operasional',
        'Gaji & Upah',
        'Sewa',
        'Listrik & Air',
        'Peralatan',
        'Marketing',
        'Transportasi',
        'Lain-lain',
    ];

    public static function categories(): array
    {
        $categories = ExpenseCategory::query()
            ->orderBy('name')
            ->pluck('name')
            ->all();

        return $categories !== [] ? $categories : self::DEFAULT_CATEGORIES;
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }
}
