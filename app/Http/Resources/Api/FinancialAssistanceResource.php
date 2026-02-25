<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FinancialAssistanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'request_date' => $this->request_date,
            'approved_amount' => (float) $this->approved_amount,
            'beneficiary' => new BeneficiaryResource($this->whenLoaded('beneficiary')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
