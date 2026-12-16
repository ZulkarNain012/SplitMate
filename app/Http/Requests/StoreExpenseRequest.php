<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'group_id' => [
                'required',
                'integer',
                'exists:groups,id'
            ],

            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000'
            ],

            'amount' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2'
            ],

            'paid_by' => [
                'required',
                'integer',
                'exists:users,id'
            ],

            'expense_date' => [
                'required',
                'date'
            ],

            'split_type' => [
                'required',
                Rule::in(['equal', 'custom'])
            ],

            // Equal Split Members
            'member_ids' => [
                'required_if:split_type,equal',
                'array',
                'min:1'
            ],

            'member_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:users,id'
            ],

            // Custom Split Amounts
            'custom_shares' => [
                'required_if:split_type,custom',
                'array',
                'min:1'
            ],

            'custom_shares.*' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Expense title is required.',
            'amount.required' => 'Expense amount is required.',
            'amount.gt' => 'Expense amount must be greater than zero.',
            'paid_by.required' => 'Please select who paid.',
            'expense_date.required' => 'Expense date is required.',
            'split_type.required' => 'Please select a split type.',
            'member_ids.required_if' => 'Please select at least one member.',
            'custom_shares.required_if' => 'Please enter member shares.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'group_id' => $this->route('groupId')
        ]);
    }
}
