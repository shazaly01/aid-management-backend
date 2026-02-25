<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InKindAssistance extends Model
{
    use HasFactory;

    protected $fillable = ['beneficiary_id', 'request_date', 'reasons'];

    // علاقة: المساعدة العينية تنتمي لمستفيد واحد
    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class);
    }

    // علاقة: المساعدة العينية تحتوي على عدة تفاصيل (أصناف)
    public function items()
    {
        return $this->hasMany(InKindAssistanceItem::class);
    }
}
