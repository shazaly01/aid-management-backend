<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FinancialAssistance;
use App\Http\Requests\FinancialAssistance\StoreFinancialAssistanceRequest;
use App\Http\Resources\Api\FinancialAssistanceResource;
use App\Services\TreasuryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class FinancialAssistanceController extends Controller
{
    protected TreasuryService $treasuryService;

   public function __construct(TreasuryService $treasuryService)
{
    $this->treasuryService = $treasuryService;
    // تفعيل الحماية بناءً على الـ Policy
    $this->authorizeResource(FinancialAssistance::class, 'financial_assistance');
}

    public function index(): JsonResponse
    {
        $assistances = FinancialAssistance::with('beneficiary')->latest()->paginate(10);
        return response()->json([
            'status' => true,
            'data' => FinancialAssistanceResource::collection($assistances)
        ]);
    }

    public function store(StoreFinancialAssistanceRequest $request): JsonResponse
    {
        $assistance = DB::transaction(function () use ($request) {
            // 1. تسجيل طلب المساعدة المالية
            $assistance = FinancialAssistance::create($request->validated());

            // 2. تنفيذ عملية الخصم من الخزينة عبر الـ Service
            // يتم الالتزام بـ DECIMAL(18, 0) لـ TransactionNo
            $this->treasuryService->handleTransaction([
                'treasury_id' => $request->treasury_id,
                'transaction_type' => 'withdrawal',
                'amount' => $request->approved_amount,
                'TransactionNo' => $request->TransactionNo,
                'financial_assistance_id' => $assistance->id,
                'transaction_date' => $request->request_date,
                'notes' => "صرف مساعدة " . ($request->type == 'social' ? 'اجتماعية' : 'علاجية') . " للمستفيد: " . $assistance->beneficiary->name,
            ]);

            return $assistance->load('beneficiary');
        });

        return response()->json([
            'status' => true,
            'message' => 'تم اعتماد المساعدة وخصم المبلغ من الخزينة بنجاح',
            'data' => new FinancialAssistanceResource($assistance)
        ], 201);
    }

    public function show(FinancialAssistance $financialAssistance): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => new FinancialAssistanceResource($financialAssistance->load('beneficiary'))
        ]);
    }
}
