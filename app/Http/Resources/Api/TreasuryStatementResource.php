<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TreasuryStatementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'date'             => $this->transaction_date,
            'TransactionNo'    => number_format($this->TransactionNo, 0, '', ''), // DECIMAL(18, 0)
            'notes'            => $this->notes,
            'type'             => $this->transaction_type == 'deposit' ? 'وارد' : 'منصرف',
            'in'               => $this->transaction_type == 'deposit' ? (float) $this->amount : 0,
            'out'              => $this->transaction_type == 'withdrawal' ? (float) $this->amount : 0,
            'user'             => $this->user->name ?? 'النظام',
        ];
    }
}
