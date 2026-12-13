<?php

namespace App\Http\Requests;

use App\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $toRules = ['nullable', 'date'];

        if ($this->filled('from')) {
            $toRules[] = 'after_or_equal:from';
        }

        return [
            'status' => ['nullable', Rule::enum(OrderStatus::class)],
            'from' => ['nullable', 'date'],
            'to' => $toRules,
        ];
    }

    public function messages(): array
    {
        return [
            'to.after_or_equal' => __('The "to" date cannot be earlier than the "from" date.'),
        ];
    }

    public function attributes(): array
    {
        return [
            'status' => __('status'),
            'from' => __('"from" date'),
            'to' => __('"to" date'),
        ];
    }
}
