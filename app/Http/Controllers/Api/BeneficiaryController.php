<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Http\Requests\Beneficiary\StoreBeneficiaryRequest;
use App\Http\Requests\Beneficiary\UpdateBeneficiaryRequest;
use App\Http\Resources\Api\BeneficiaryResource;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\Api\FinancialAssistanceResource;
use App\Http\Resources\Api\InKindAssistanceResource;

class BeneficiaryController extends Controller
{

public function __construct()
    {
        // هذا السطر يربط كل دالة في الكنترولر بالدالة المقابلة لها في الـ Policy
        $this->authorizeResource(Beneficiary::class, 'beneficiary');
    }

    public function index(): JsonResponse
    {
        $beneficiaries = Beneficiary::latest()->paginate(10);
        return response()->json([
            'status' => true,
            'data' => BeneficiaryResource::collection($beneficiaries),
            'meta' => [
                'current_page' => $beneficiaries->currentPage(),
                'last_page' => $beneficiaries->lastPage(),
                'total' => $beneficiaries->total(),
            ]
        ]);
    }

    public function store(StoreBeneficiaryRequest $request): JsonResponse
    {
        $beneficiary = Beneficiary::create($request->validated());
        return response()->json([
            'status' => true,
            'message' => 'تم إضافة المستفيد بنجاح',
            'data' => new BeneficiaryResource($beneficiary)
        ], 201);
    }

    public function show(Beneficiary $beneficiary): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => new BeneficiaryResource($beneficiary)
        ]);
    }

    public function update(UpdateBeneficiaryRequest $request, Beneficiary $beneficiary): JsonResponse
    {
        $beneficiary->update($request->validated());
        return response()->json([
            'status' => true,
            'message' => 'تم تحديث بيانات المستفيد بنجاح',
            'data' => new BeneficiaryResource($beneficiary)
        ]);
    }

    public function destroy(Beneficiary $beneficiary): JsonResponse
    {
        $beneficiary->delete();
        return response()->json([
            'status' => true,
            'message' => 'تم حذف المستفيد بنجاح'
        ]);
    }



    /**
     * جلب جميع المساعدات (المالية والعينية) لمستفيد محدد
     */
    public function getAssistances(Beneficiary $beneficiary): JsonResponse
    {
        // التحقق من الصلاحيات (نفس صلاحية العرض)
        $this->authorize('view', $beneficiary);

        // تحميل العلاقات المطلوبة فقط بكفاءة (Eager Loading)
        $beneficiary->load([
            'financialAssistances',
            'inKindAssistances.items'
        ]);

        return response()->json([
            'status' => true,
            'data' => [
                // يمكننا إرسال بيانات المستفيد الأساسية أيضاً إذا احتجتها في ترويسة النافذة المنبثقة
                'beneficiary' => new BeneficiaryResource($beneficiary),
                'financial_assistances' => FinancialAssistanceResource::collection($beneficiary->financialAssistances),
                'in_kind_assistances' => InKindAssistanceResource::collection($beneficiary->inKindAssistances),
            ]
        ]);
    }
}
