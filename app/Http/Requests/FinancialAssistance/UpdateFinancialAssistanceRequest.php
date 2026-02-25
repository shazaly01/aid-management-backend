<?php

namespace App\Http\Requests\FinancialAssistance;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFinancialAssistanceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'beneficiary_id' => 'required|exists:beneficiaries,id',
            'type' => 'required|in:social,medical',
            'request_date' => 'required|date',
            'approved_amount' => 'required|numeric|min:0',
            // لا نعدل بيانات الخزينة هنا غالباً لأنها مرتبطة بحركة مالية ثابتة
        ];
    }
}
