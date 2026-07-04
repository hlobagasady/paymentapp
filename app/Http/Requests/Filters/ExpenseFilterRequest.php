<?php

namespace App\Http\Requests\Filters;

use Illuminate\Validation\Rule;

class ExpenseFilterRequest extends DateRangeFilterRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'category' => ['nullable', 'string', 'max:100', Rule::exists('expense_categories', 'name')],
        ]);
    }
}
