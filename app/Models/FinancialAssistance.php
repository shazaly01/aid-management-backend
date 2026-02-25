<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialAssistance extends Model
{
    use HasFactory;

    protected $fillable = ['beneficiary_id', 'type', 'request_date', 'approved_amount'];

    // علاقة: المساعدة المالية تنتمي لمستفيد واحد
    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class);
    }

    // علاقة: المساعدة المالية قد ترتبط بحركة صرف واحدة من الخزينة
    public function treasuryTransaction()
    {
        return $this->hasOne(TreasuryTransaction::class);
    }
}
