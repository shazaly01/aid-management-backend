<?php

namespace App\Http\Requests\TreasuryTransaction;

use Illuminate\Foundation\Http\FormRequest;

class StoreTreasuryTransactionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'treasury_id' => 'required|exists:treasuries,id',
            // الرقم المرجعي للحركة DECIMAL(18, 0)
            'TransactionNo' => 'required|numeric|unique:treasury_transactions,TransactionNo',
            'transaction_type' => 'required|in:deposit,withdrawal',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string',
        ];
    }
}
