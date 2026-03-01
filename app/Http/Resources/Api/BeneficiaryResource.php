<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BeneficiaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'national_id' => $this->national_id,
            'birth_date' => $this->birth_date,
            'gender' => $this->gender,
            'nationality' => $this->nationality,
            'marital_status' => $this->marital_status,
            'family_members_count' => $this->family_members_count,
            'area' => [
                'id' => $this->area_id,
                'name' => $this->area?->name ?? 'غير محدد', // عرض الاسم أو "غير محدد"
                'full_path' => $this->area?->full_path ?? 'غير محدد', // الآن سيظهر المسار الكامل هنا
            ],
            'phone' => $this->phone,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
