<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('beneficiaries', function (Blueprint $table) {
        // 1. حذف حقل residence النصي القديم
        $table->dropColumn('residence');

        // 2. إضافة حقل area_id الجديد كربط بجدول المناطق
        $table->foreignId('area_id')
              ->nullable() // نجعله nullable تحسباً لعدم معرفة منطقة المستفيد حالياً
              ->constrained('areas')
              ->onDelete('restrict'); // أيضاً هنا نمنع حذف المنطقة إذا كان يسكن فيها مستفيدون
    });
}

public function down(): void
{
    Schema::table('beneficiaries', function (Blueprint $table) {
        $table->dropForeign(['area_id']);
        $table->dropColumn('area_id');
        $table->string('residence')->nullable(); // إعادة الحقل القديم في حال التراجع
    });
}
};
