<?php

namespace App\Http\Requests\TreasuryTransaction;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTreasuryTransactionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'treasury_id' => 'required|exists:treasuries,id',
            'TransactionNo' => [
                'required',
                'numeric',
                Rule::unique('treasury_transactions')->ignore($this->route('treasury_transaction')),
            ],
            'transaction_type' => 'required|in:deposit,withdrawal',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string',
        ];
    }
}
