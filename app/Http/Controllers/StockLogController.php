<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = StockLog::with('ingredient')->latest();

        if ($request->filled('ingredient_id')) {
            $query->where('ingredient_id', $request->integer('ingredient_id'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        $logs = $query->paginate(20)->withQueryString();
        $ingredients = Ingredient::orderBy('name')->get();

        return view('stock-logs.index', compact('logs', 'ingredients'));
    }
}
