<?php

namespace App\Http\Requests\Area;

use Illuminate\Foundation\Http\FormRequest;

class StoreAreaRequest extends FormRequest
{
    /**
     * تحديد ما إذا كان المستخدم مخولاً لإجراء هذا الطلب.
     */
    public function authorize(): bool
    {
        return true; // التحكم الفعلي يتم عبر الـ Policy
    }

    /**
     * قواعد التحقق التي تنطبق على الطلب.
     */
    public function rules(): array
    {
        return [
            'name'      => 'required|string|max:255',
            // parent_id يجب أن يكون موجوداً في جدول المناطق أو فارغاً (في حالة المحافظات)
            'parent_id' => 'nullable|integer|exists:areas,id',
        ];
    }

    /**
     * تخصيص أسماء الحقول للرسائل.
     */
    public function attributes(): array
    {
        return [
            'name'      => 'اسم المنطقة',
            'parent_id' => 'المنطقة الأب',
        ];
    }
}
