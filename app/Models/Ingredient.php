<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'stock',
        'unit',
    ];

    protected $casts = [
        'stock' => 'decimal:2',
    ];

    public function productIngredients()
    {
        return $this->hasMany(ProductIngredient::class);
    }

    public function stockLogs()
    {
        return $this->hasMany(StockLog::class);
    }
}
