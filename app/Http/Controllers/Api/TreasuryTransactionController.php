<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TreasuryTransaction;
use App\Http\Requests\TreasuryTransaction\StoreTreasuryTransactionRequest;
use App\Http\Resources\Api\TreasuryTransactionResource;
use App\Services\TreasuryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TreasuryTransactionController extends Controller
{
    protected TreasuryService $treasuryService;

    public function __construct(TreasuryService $treasuryService)
{
    $this->treasuryService = $treasuryService;
    $this->authorizeResource(TreasuryTransaction::class, 'treasury_transaction');
}

    /**
     * عرض جميع الحركات المالية بنظام الصفحات
     */
    public function index(): JsonResponse
    {
        $transactions = TreasuryTransaction::with(['treasury', 'user'])
            ->latest()
            ->paginate(15);

        return response()->json([
            'status' => true,
            'data' => TreasuryTransactionResource::collection($transactions)
        ]);
    }

    /**
     * تسجيل حركة مالية يدوية (إيداع أو سحب)
     */
    public function store(StoreTreasuryTransactionRequest $request): JsonResponse
    {
        // استخدام الـ Service لضمان تحديث رصيد الخزينة وتسجيل الحركة في آن واحد
        // يتم التعامل مع TransactionNo كـ DECIMAL(18, 0)
        $transaction = $this->treasuryService->handleTransaction($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'تم تسجيل الحركة المالية بنجاح وتحديث رصيد الخزينة',
            'data' => new TreasuryTransactionResource($transaction->load('treasury'))
        ], 201);
    }

    /**
     * عرض تفاصيل حركة معينة
     */
    public function show(TreasuryTransaction $treasuryTransaction): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => new TreasuryTransactionResource($treasuryTransaction->load(['treasury', 'user']))
        ]);
    }

    /**
     * كشف حساب خزينة محددة (تقرير الحركات)
     */
    public function getStatement(Request $request, $treasuryId): JsonResponse
    {
        $query = TreasuryTransaction::where('treasury_id', $treasuryId);

        // فلترة اختيارية حسب التاريخ
        if ($request->has('from_date') && $request->has('to_date')) {
            $query->whereBetween('transaction_date', [$request->from_date, $request->to_date]);
        }

        $transactions = $query->orderBy('transaction_date', 'asc')->get();

        return response()->json([
            'status' => true,
            'treasury_id' => $treasuryId,
            'data' => TreasuryTransactionResource::collection($transactions)
        ]);
    }
}
