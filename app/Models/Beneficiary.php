<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beneficiary extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'national_id', 'birth_date', 'gender', 'nationality',
        'marital_status', 'family_members_count', 'area_id', 'phone',
    ];


    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    // علاقة: المستفيد لديه العديد من طلبات المساعدة العينية
    public function inKindAssistances()
    {
        return $this->hasMany(InKindAssistance::class);
    }

    // علاقة: المستفيد لديه العديد من طلبات المساعدة المالية (اجتماعية/علاجية)
    public function financialAssistances()
    {
        return $this->hasMany(FinancialAssistance::class);
    }
}
