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
            'to.after_or_equal' => 'La fecha «hasta» no puede ser anterior a la fecha «desde».',
        ];
    }

    public function attributes(): array
    {
        return [
            'status' => 'estado',
            'from' => 'desde',
            'to' => 'hasta',
        ];
    }
}
