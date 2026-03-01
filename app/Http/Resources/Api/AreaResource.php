<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AreaResource extends JsonResource
{
    /**
     * تحويل المورد إلى مصفوفة.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'name'      => $this->name,
            'full_path'  => $this->full_path,
            'parent_id' => $this->parent_id,

            // عرض بيانات المنطقة الأب (مثل المحافظة التابع لها الحي)
            // نستخدم logic التحقق لضمان عدم حدوث خطأ إذا كانت المنطقة رئيسية
            'parent' => new AreaResource($this->whenLoaded('parent')),

            // عرض المناطق التابعة (الأبناء) - مفيد جداً في عرض الشجرة في القوائم
            'children' => AreaResource::collection($this->whenLoaded('children')),

            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
