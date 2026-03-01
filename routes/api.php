<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// --- استيراد الـ Controllers الخاصة بالنظام الجديد ---
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\BackupController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\BeneficiaryController;
use App\Http\Controllers\Api\InKindAssistanceController;
use App\Http\Controllers\Api\FinancialAssistanceController;
use App\Http\Controllers\Api\TreasuryController;
use App\Http\Controllers\Api\TreasuryTransactionController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\AreaController;
use App\Http\Controllers\Api\MessageController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- المسارات العامة (Public Routes) ---
Route::post('/login', [AuthController::class, 'login']);

// --- المسارات المحمية (Protected Routes) ---
Route::middleware('auth:sanctum')->group(function () {

    // 1. لوحة التحكم (الإحصائيات)
  Route::get('dashboard/stats', [DashboardController::class, 'stats']);

    // 2. إدارة النسخ الاحتياطي
    Route::prefix('backups')->name('backups.')->group(function () {
        Route::get('/', [BackupController::class, 'index'])->middleware('can:backup.view');
        Route::post('/', [BackupController::class, 'store'])->middleware('can:backup.create');
        Route::get('/download', [BackupController::class, 'download'])->middleware('can:backup.download');
        Route::delete('/', [BackupController::class, 'destroy'])->middleware('can:backup.delete');
    });

    // 3. إدارة المستخدمين والأدوار
    Route::apiResource('users', UserController::class);
    Route::get('roles/permissions', [RoleController::class, 'getAllPermissions'])->name('roles.permissions');
    Route::apiResource('roles', RoleController::class);

    // 4. نظام المساعدات (المستفيدون)

    Route::get('beneficiaries/{beneficiary}/assistances', [BeneficiaryController::class, 'getAssistances'])
        ->name('beneficiaries.assistances');

    Route::apiResource('beneficiaries', BeneficiaryController::class);

    Route::apiResource('messages', MessageController::class)->only(['index', 'store', 'destroy']);

    Route::apiResource('areas', AreaController::class);

    // 5. المساعدات العينية (In-Kind Assistances)
    Route::apiResource('in-kind-assistances', InKindAssistanceController::class)->only(['index', 'store', 'show', 'destroy']);

    // 6. المساعدات المالية (Financial Assistances)
    Route::apiResource('financial-assistances', FinancialAssistanceController::class)->only(['index', 'store', 'show']);

    // 7. إدارة الخزائن (Treasuries)
    Route::apiResource('treasuries', TreasuryController::class);

    // 8. حركات الخزينة والتقارير المالية
    Route::apiResource('treasury-transactions', TreasuryTransactionController::class)->only(['index', 'store', 'show']);

    // مسار خاص لكشف حساب الخزينة
    Route::get('treasuries/{treasury}/statement', [TreasuryTransactionController::class, 'getStatement'])
        ->name('treasuries.statement')
        ->middleware('can:treasury.view');


        Route::get('reports/treasury-statement', [ReportController::class, 'treasuryStatement'])
    ->middleware('can:treasury.view');


    Route::get('reports/beneficiary-statement', [ReportController::class, 'beneficiaryStatement'])
    ->middleware('can:beneficiary.view');


    Route::get('reports/in-kind-distribution', [ReportController::class, 'inKindDistributionReport'])
    ->middleware('can:in_kind_assistance.view');


    Route::get('reports/global-balances', [ReportController::class, 'globalBalances'])
    ->middleware('can:treasury.view');

    Route::get('reports/financial-aid-by-type', [ReportController::class, 'financialAidByType'])
    ->middleware('can:financial_assistance.view');

    // 9. بيانات المستخدم الحالي وتسجيل الخروج
    Route::get('/user', function (Request $request) {
        $user = $request->user()->load('roles:id,name', 'roles.permissions:id,name');
        return response()->json($user);
    });
    Route::post('/logout', [AuthController::class, 'logout']);

});
