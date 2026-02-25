<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TreasuryTransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            // معالجة الرقم المرجعي كـ DECIMAL(18, 0) لضمان الدقة
            'TransactionNo' => number_format($this->TransactionNo, 0, '', ''),
            'transaction_type' => $this->transaction_type,
            'amount' => (float) $this->amount,
            'transaction_date' => $this->transaction_date,
            'notes' => $this->notes,
            'user_name' => $this->user->full_name ?? null,
            'treasury' => new TreasuryResource($this->whenLoaded('treasury')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
