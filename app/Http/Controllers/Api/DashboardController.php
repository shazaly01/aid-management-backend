<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\FinancialAssistance;
use App\Models\InKindAssistance;
use App\Models\Treasury;
use App\Models\TreasuryTransaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function stats(): JsonResponse
    {
        // 1. الإحصائيات السريعة (Cards)
        $cards = [
            'total_beneficiaries' => Beneficiary::count(),
            'total_financial_aid' => (float) FinancialAssistance::sum('approved_amount'),
            'total_in_kind_requests' => InKindAssistance::count(),
            'current_treasury_balance' => (float) Treasury::sum('balance'),
        ];

        // 2. تحليل المساعدات المالية (آخر 6 أشهر للرسم البياني)
        // استخدمنا DB::raw داخل groupBy لضمان التوافق مع ONLY_FULL_GROUP_BY
      // 2. تحليل المساعدات المالية (تغيير اسم Alias لتجنب الكلمات المحجوزة)
$monthly_trends = FinancialAssistance::select(
        DB::raw('SUM(approved_amount) as total'),
        DB::raw("DATE_FORMAT(request_date, '%M') as month"),
        DB::raw("DATE_FORMAT(request_date, '%Y-%m') as sort_date") // تم تغيير الاسم هنا
    )
    ->where('request_date', '>=', now()->subMonths(6))
    ->groupBy(DB::raw("DATE_FORMAT(request_date, '%Y-%m')"), DB::raw("DATE_FORMAT(request_date, '%M')"))
    ->orderBy(DB::raw("DATE_FORMAT(request_date, '%Y-%m')"), 'asc')
    ->get();

        // 3. توزيع المستفيدين (Doughnut Chart)
        $beneficiary_dist = [
            'gender' => [
                'male' => Beneficiary::where('gender', 'ذكر')->count(),
                'female' => Beneficiary::where('gender', 'أنثى')->count(),
            ],
            'marital_status' => Beneficiary::select('marital_status', DB::raw('count(*) as total'))
                ->groupBy('marital_status')
                ->get()
        ];

        // 4. آخر العمليات المالية (Recent Activities)
        $recent_activities = TreasuryTransaction::with(['treasury', 'user'])
            ->latest()
            ->take(8)
            ->get()
            ->map(function($trans) {
                return [
                    'id' => $trans->id,
                    'type' => $trans->transaction_type,
                    'amount' => (float) $trans->amount,
                    'treasury' => $trans->treasury->name,
                    'user' => $trans->user->name ?? 'النظام',
                    'date' => $trans->created_at->diffForHumans(),
                ];
            });

        return response()->json([
            'status' => true,
            'data' => [
                'cards' => $cards,
                'charts' => [
                    'monthly_aid' => $monthly_trends,
                    'demographics' => $beneficiary_dist,
                ],
                'activities' => $recent_activities
            ]
        ]);
    }
}
