<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TreasuryTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'treasury_id', 'user_id', 'TransactionNo', 'transaction_type',
        'amount', 'financial_assistance_id', 'transaction_date', 'notes'
    ];

    protected $casts = [
        'TransactionNo' => 'decimal:0',
    ];

    public function treasury()
    {
        return $this->belongsTo(Treasury::class);
    }

    public function financialAssistance()
    {
        return $this->belongsTo(FinancialAssistance::class);
    }

    // إضافة العلاقة مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
