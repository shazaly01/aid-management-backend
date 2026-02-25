<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InKindAssistance;
use App\Http\Requests\InKindAssistance\StoreInKindAssistanceRequest;
use App\Http\Resources\Api\InKindAssistanceResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class InKindAssistanceController extends Controller
{

public function __construct()
{
    // تفعيل الحماية بناءً على الـ Policy
    $this->authorizeResource(InKindAssistance::class, 'in_kind_assistance');
}
    public function index(): JsonResponse
    {
        $assistances = InKindAssistance::with(['beneficiary', 'items'])->latest()->paginate(10);
        return response()->json([
            'status' => true,
            'data' => InKindAssistanceResource::collection($assistances)
        ]);
    }

    public function store(StoreInKindAssistanceRequest $request): JsonResponse
    {
        $assistance = DB::transaction(function () use ($request) {
            // إنشاء الطلب الأساسي
            $assistance = InKindAssistance::create([
                'beneficiary_id' => $request->beneficiary_id,
                'request_date' => $request->request_date,
                'reasons' => $request->reasons,
            ]);

            // إضافة التفاصيل (Items) كنصوص حرة مباشرة
            foreach ($request->items as $item) {
                $assistance->items()->create([
                    'description' => $item['description']
                ]);
            }

            return $assistance->load(['beneficiary', 'items']);
        });

        return response()->json([
            'status' => true,
            'message' => 'تم تسجيل المساعدة العينية بنجاح',
            'data' => new InKindAssistanceResource($assistance)
        ], 201);
    }

    public function show(InKindAssistance $inKindAssistance): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => new InKindAssistanceResource($inKindAssistance->load(['beneficiary', 'items']))
        ]);
    }

    public function destroy(InKindAssistance $inKindAssistance): JsonResponse
    {
        $inKindAssistance->delete();
        return response()->json([
            'status' => true,
            'message' => 'تم حذف طلب المساعدة العينية بنجاح'
        ]);
    }
}
