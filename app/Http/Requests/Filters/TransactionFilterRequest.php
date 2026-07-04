<?php

namespace App\Http\Requests\Filters;

class TransactionFilterRequest extends DateRangeFilterRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'payment_method' => ['nullable', 'in:cash,transfer,qris,other'],
            'payment_status' => ['nullable', 'in:pending,paid,cancelled'],
        ]);
    }
}
