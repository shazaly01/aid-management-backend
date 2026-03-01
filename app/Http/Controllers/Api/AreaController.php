<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Http\Requests\Area\StoreAreaRequest;
use App\Http\Requests\Area\UpdateAreaRequest;
use App\Http\Resources\Api\AreaResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AreaController extends Controller
{
    /**
     * ربط المتحكم بالسياسة (Policy) وتحديد الموديل.
     * ستقوم هذه الدالة بتطبيق الصلاحيات تلقائياً على كافة الدوال بالأسفل.
     */
    public function __construct()
    {
        $this->authorizeResource(Area::class, 'area');
    }

    /**
     * عرض قائمة المناطق (بشكل شجري).
     * نجلب المناطق الرئيسية (التي ليس لها أب) مع فروعها التابعة.
     */
    public function index(): AnonymousResourceCollection
    {
        $areas = Area::whereNull('parent_id')
            ->with('children') // تحميل الأبناء لتقليل استعلامات قاعدة البيانات
            ->get();

        return AreaResource::collection($areas);
    }

    /**
     * إضافة منطقة جديدة (محافظة، مدينة، أو حي).
     */
    public function store(StoreAreaRequest $request): AreaResource
    {
        $area = Area::create($request->validated());

        return new AreaResource($area);
    }

    /**
     * عرض تفاصيل منطقة محددة.
     */
    public function show(Area $area): AreaResource
    {
        // نقوم بتحميل الأب والأبناء عند عرض منطقة محددة للتفصيل
        $area->load(['parent', 'children']);

        return new AreaResource($area);
    }

    /**
     * تحديث بيانات منطقة موجودة.
     */
    public function update(UpdateAreaRequest $request, Area $area): AreaResource
    {
        $area->update($request->validated());

        return new AreaResource($area);
    }

    /**
     * حذف منطقة.
     * ملاحظة: سيفشل الحذف إذا كانت المنطقة مرتبطة بمستفيدين أو مناطق أخرى (بسبب نظام Restrict).
     */
    public function destroy(Area $area): JsonResponse
    {
        try {
            $area->delete();

            return response()->json([
                'status'  => true,
                'message' => 'تم حذف المنطقة بنجاح.'
            ]);
        } catch (\Exception $e) {
            // معالجة خطأ المنع (Restrict Constraint) بشكل احترافي
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، لا يمكن حذف هذه المنطقة لأنها مرتبطة ببيانات أخرى (مستفيدين أو مناطق فرعية).'
            ], 422);
        }
    }
}
