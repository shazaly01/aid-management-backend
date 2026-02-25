<?php

namespace App\Http\Requests\FinancialAssistance;

use Illuminate\Foundation\Http\FormRequest;

class StoreFinancialAssistanceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'beneficiary_id' => 'required|exists:beneficiaries,id',
            'type' => 'required|in:social,medical',
            'request_date' => 'required|date',
            'approved_amount' => 'required|numeric|min:0',
            'treasury_id' => 'required|exists:treasuries,id',
            // الالتزام بـ DECIMAL(18, 0) للرقم المرجعي
            'TransactionNo' => 'required|numeric|unique:treasury_transactions,TransactionNo',
            'notes' => 'nullable|string',
        ];
    }
}
