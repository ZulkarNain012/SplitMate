<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSettlementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'paid_by' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'paid_to' => [
                'required',
                'integer',
                'exists:users,id',
                'different:paid_by',
            ],

            'group_id' => [
                'required',
                'integer',
                'exists:groups,id',
            ],

            'amount' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
            ],

            'settlement_date' => [
                'required',
                'date',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'paid_by.required' => 'Please select who paid.',
            'paid_to.required' => 'Please select a recipient.',
            'paid_to.different' => 'Payer and recipient cannot be the same.',
            'amount.required' => 'Please enter the settlement amount.',
            'amount.gt' => 'Amount must be greater than zero.',
            'settlement_date.required' => 'Please select a settlement date.',
        ];
    }
}
