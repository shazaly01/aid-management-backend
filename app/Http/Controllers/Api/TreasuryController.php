<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Treasury;
use App\Http\Requests\Treasury\StoreTreasuryRequest;
use App\Http\Requests\Treasury\UpdateTreasuryRequest;
use App\Http\Resources\Api\TreasuryResource;
use Illuminate\Http\JsonResponse;

class TreasuryController extends Controller
{

public function __construct()
{
    $this->authorizeResource(Treasury::class, 'treasury');
}

    public function index(): JsonResponse
    {
        $treasuries = Treasury::all();
        return response()->json([
            'status' => true,
            'data' => TreasuryResource::collection($treasuries)
        ]);
    }

    public function store(StoreTreasuryRequest $request): JsonResponse
    {
        $treasury = Treasury::create($request->validated());
        return response()->json([
            'status' => true,
            'message' => 'تم إنشاء الخزينة بنجاح',
            'data' => new TreasuryResource($treasury)
        ], 201);
    }

    public function show(Treasury $treasury): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => new TreasuryResource($treasury)
        ]);
    }

    public function update(UpdateTreasuryRequest $request, Treasury $treasury): JsonResponse
    {
        $treasury->update($request->validated());
        return response()->json([
            'status' => true,
            'message' => 'تم تحديث بيانات الخزينة بنجاح',
            'data' => new TreasuryResource($treasury)
        ]);
    }

    public function destroy(Treasury $treasury): JsonResponse
    {
        // التحقق من وجود حركات قبل الحذف لضمان سلامة النظام المالي
        if ($treasury->transactions()->count() > 0) {
            return response()->json([
                'status' => false,
                'message' => 'لا يمكن حذف خزينة تحتوي على حركات مالية'
            ], 422);
        }

        $treasury->delete();
        return response()->json([
            'status' => true,
            'message' => 'تم حذف الخزينة بنجاح'
        ]);
    }
}
