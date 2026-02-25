<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InKindAssistanceItem extends Model
{
    use HasFactory;

    protected $fillable = ['in_kind_assistance_id', 'description'];

    // علاقة: التفاصيل تنتمي لطلب مساعدة عينية واحد
    public function inKindAssistance()
    {
        return $this->belongsTo(InKindAssistance::class);
    }


    public function assistance(): BelongsTo
    {
        // تأكد من تسمية العلاقة 'assistance' لأن التقرير يستخدمها
        return $this->belongsTo(InKindAssistance::class, 'in_kind_assistance_id');
    }
}
