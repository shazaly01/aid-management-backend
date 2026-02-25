<?php

namespace App\Services;

use App\Models\Treasury;
use App\Models\TreasuryTransaction;
use Illuminate\Support\Facades\DB;
use Exception;

class TreasuryService
{
    /**
     * معالجة الحركات المالية (إيداع / سحب) وتحديث الرصيد
     */
    public function handleTransaction(array $data)
    {
        return DB::transaction(function () use ($data) {
            // 1. جلب الخزينة مع قفل السجل لمنع التداخل عند العمليات المتزامنة
            $treasury = Treasury::lockForUpdate()->findOrFail($data['treasury_id']);

            $amount = $data['amount'];
            $type = $data['transaction_type'];

            // 2. تحديث الرصيد
            if ($type === 'deposit') {
                $treasury->increment('balance', $amount);
            } elseif ($type === 'withdrawal') {
                // التحقق من كفاية الرصيد في حالة السحب
                if ($treasury->balance < $amount) {
                    throw new Exception("عذراً، الرصيد الحالي في خزينة ({$treasury->name}) غير كافٍ.");
                }
                $treasury->decrement('balance', $amount);
            }

            // 3. تسجيل الحركة المالية
            // يتم الالتزام بـ DECIMAL(18, 0) لـ TransactionNo
            return TreasuryTransaction::create([
                'treasury_id'             => $data['treasury_id'],
                'user_id'                 => auth()->id(), // الموظف المنفذ
                'TransactionNo'           => $data['TransactionNo'],
                'transaction_type'        => $type,
                'amount'                  => $amount,
                'financial_assistance_id' => $data['financial_assistance_id'] ?? null,
                'transaction_date'        => $data['transaction_date'] ?? now(),
                'notes'                   => $data['notes'] ?? null,
            ]);
        });
    }
}
