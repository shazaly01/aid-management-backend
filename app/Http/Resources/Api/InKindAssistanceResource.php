<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InKindAssistanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'request_date' => $this->request_date,
            'reasons' => $this->reasons,
            'beneficiary' => new BeneficiaryResource($this->whenLoaded('beneficiary')),
            'items' => InKindAssistanceItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
