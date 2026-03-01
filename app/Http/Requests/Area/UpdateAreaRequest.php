<?php

namespace App\Http\Requests\Area;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAreaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'      => 'required|string|max:255',
            'parent_id' => [
                'nullable',
                'integer',
                'exists:areas,id',
                // منع المنطقة من أن تكون تابعة لنفسها
                function ($attribute, $value, $fail) {
                    if ($value == $this->route('area')) {
                        $fail('لا يمكن للمنطقة أن تكون تابعة لنفسها (خطأ في التسلسل الشجري).');
                    }
                },
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'name'      => 'اسم المنطقة',
            'parent_id' => 'المنطقة الأب',
        ];
    }
}
