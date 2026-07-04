<?php

namespace App\Http\Requests\Filters;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

abstract class DateRangeFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ];
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    public function dateRange(Carbon $defaultStart, Carbon $defaultEnd): array
    {
        $start = $this->filled('date_from')
            ? Carbon::parse($this->string('date_from'))->startOfDay()
            : $defaultStart->copy()->startOfDay();

        $end = $this->filled('date_to')
            ? Carbon::parse($this->string('date_to'))->endOfDay()
            : $defaultEnd->copy()->endOfDay();

        if ($start->gt($end)) {
            [$start, $end] = [$end, $start];
        }

        return [$start, $end];
    }
}
