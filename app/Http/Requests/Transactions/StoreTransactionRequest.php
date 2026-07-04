<?php

namespace App\Http\Requests\Transactions;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'transaction_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:cash,transfer,qris,other'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! $this->filled('items')) {
                    return;
                }

                $productIds = collect($this->input('items'))->pluck('product_id')->filter()->all();
                $activeIds = Product::query()
                    ->whereIn('id', $productIds)
                    ->active()
                    ->pluck('id')
                    ->all();

                foreach ($productIds as $index => $productId) {
                    if (! in_array((int) $productId, $activeIds, true)) {
                        $validator->errors()->add("items.$index.product_id", 'Produk tidak aktif dan tidak bisa dipilih.');
                    }
                }
            },
        ];
    }
}
