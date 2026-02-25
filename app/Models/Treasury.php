<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Treasury extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'balance'];

    // علاقة: الخزينة تحتوي على العديد من الحركات المالية
    public function transactions()
    {
        return $this->hasMany(TreasuryTransaction::class);
    }
}
