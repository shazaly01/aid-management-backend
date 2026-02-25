<?php

namespace App\Http\Requests\InKindAssistance;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInKindAssistanceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'beneficiary_id' => 'required|exists:beneficiaries,id',
            'request_date' => 'required|date',
            'reasons' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:500',
        ];
    }
}
