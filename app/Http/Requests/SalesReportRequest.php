<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SalesReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('viewSalesReport');
    }

    public function rules(): array
    {
        return [
            'from' => ['required', 'date', 'before_or_equal:today'],
            'to' => ['required', 'date', 'after_or_equal:from'],
        ];
    }

    public function messages(): array
    {
        return [
            'from.before_or_equal' => __('The "from" date cannot be later than today.'),
            'to.after_or_equal' => __('The "to" date cannot be earlier than the "from" date.'),
        ];
    }

    public function attributes(): array
    {
        return [
            'from' => __('"from" date'),
            'to' => __('"to" date'),
        ];
    }
}
