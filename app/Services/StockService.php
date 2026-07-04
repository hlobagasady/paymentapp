<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\StockLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class StockService
{
    public function addStock(
        Ingredient $ingredient,
        float $quantity,
        ?Model $reference = null,
        ?string $notes = null
    ): void {
        if ($quantity <= 0) {
            return;
        }

        $before = (float) $ingredient->stock;
        $after = $before + $quantity;

        $ingredient->update([
            'stock' => $after,
        ]);

        $this->createLog(
            ingredient: $ingredient->fresh(),
            type: 'in',
            before: $before,
            change: $quantity,
            reference: $reference,
            notes: $notes
        );
    }

    public function recordAdjustment(
        Ingredient $ingredient,
        float $newStock,
        ?Model $reference = null,
        ?string $notes = null
    ): void {
        $before = (float) $ingredient->stock;
        $change = $newStock - $before;

        if (abs($change) < 0.00001) {
            return;
        }

        $ingredient->update([
            'stock' => $newStock,
        ]);

        $this->createLog(
            ingredient: $ingredient->fresh(),
            type: 'adjustment',
            before: $before,
            change: $change,
            reference: $reference,
            notes: $notes
        );
    }

    public function deductForTransactionItems(Collection $transactionItems, Model $reference, string $notesPrefix = 'Pemakaian bahan'): void
    {
        $requirements = $this->buildRequirements($transactionItems);
        $this->ensureSufficientStock($requirements);

        foreach ($requirements as $ingredientId => $payload) {
            /** @var Ingredient $ingredient */
            $ingredient = $payload['ingredient'];
            $before = (float) $ingredient->stock;
            $change = -1 * (float) $payload['quantity'];
            $after = $before + $change;

            $ingredient->update([
                'stock' => $after,
            ]);

            $this->createLog(
                ingredient: $ingredient->fresh(),
                type: 'out',
                before: $before,
                change: $change,
                reference: $reference,
                notes: $notesPrefix.': '.$payload['description']
            );
        }
    }

    public function restoreForTransaction(Model $reference, string $notesPrefix = 'Rollback transaksi'): void
    {
        $logs = $reference->stockLogs()->with('ingredient')->get();

        foreach ($logs as $log) {
            if ($log->type !== 'out' || ! $log->ingredient) {
                continue;
            }

            $ingredient = $log->ingredient;
            $before = (float) $ingredient->stock;
            $change = abs((float) $log->quantity_change);
            $after = $before + $change;

            $this->addStock(
                ingredient: $ingredient,
                quantity: $change,
                reference: $reference,
                notes: $notesPrefix.': '.($log->notes ?? 'Pengembalian stok')
            );
        }

        $reference->stockLogs()->delete();
    }

    public function buildRequirements(Collection $transactionItems): array
    {
        $requirements = [];

        foreach ($transactionItems as $transactionItem) {
            $product = $transactionItem['product'];
            $qtySold = (float) $transactionItem['quantity'];

            $product->loadMissing('productIngredients.ingredient');

            foreach ($product->productIngredients as $recipe) {
                if (! $recipe->ingredient) {
                    continue;
                }

                $requiredQty = (float) $recipe->quantity * $qtySold;

                if (! isset($requirements[$recipe->ingredient_id])) {
                    $requirements[$recipe->ingredient_id] = [
                        'ingredient' => $recipe->ingredient,
                        'quantity' => 0,
                        'description' => $recipe->ingredient->name,
                    ];
                }

                $requirements[$recipe->ingredient_id]['quantity'] += $requiredQty;
                $requirements[$recipe->ingredient_id]['description'] = $recipe->ingredient->name.' untuk '.$product->name;
            }
        }

        return $requirements;
    }

    public function ensureSufficientStock(array $requirements): void
    {
        $errors = [];

        foreach ($requirements as $payload) {
            /** @var Ingredient $ingredient */
            $ingredient = $payload['ingredient'];
            $required = (float) $payload['quantity'];
            $available = (float) $ingredient->stock;

            if ($required > $available) {
                $errors['items'] = 'Stok bahan "'.$ingredient->name.'" tidak cukup. Butuh '
                    .$this->formatNumber($required).' '.$ingredient->unit.', tersedia '
                    .$this->formatNumber($available).' '.$ingredient->unit.'.';
                break;
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function createLog(
        Ingredient $ingredient,
        string $type,
        float $before,
        float $change,
        ?Model $reference,
        ?string $notes
    ): StockLog {
        return StockLog::create([
            'ingredient_id' => $ingredient->id,
            'type' => $type,
            'quantity_before' => $before,
            'quantity_change' => $change,
            'quantity_after' => $before + $change,
            'reference_type' => $reference?->getMorphClass(),
            'reference_id' => $reference?->getKey(),
            'notes' => $notes,
        ]);
    }

    private function formatNumber(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
    }
}
