<?php

namespace App\Http\Requests\Beneficiary;

use Illuminate\Foundation\Http\FormRequest;

class StoreBeneficiaryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'national_id' => 'required|string|unique:beneficiaries,national_id',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|string|in:ذكر,أنثى',
            'nationality' => 'nullable|string',
            'marital_status' => 'nullable|string',
            'family_members_count' => 'required|integer|min:1',
            'area_id' => 'nullable|exists:areas,id',
            'phone' => 'nullable|string',
        ];
    }
}
