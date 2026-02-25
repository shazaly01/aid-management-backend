<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_assistances', function (Blueprint $table) {
            $table->id();
            // ربط المساعدة بالمستفيد
            $table->foreignId('beneficiary_id')->constrained('beneficiaries')->onDelete('cascade');
            $table->enum('type', ['social', 'medical']); // تحديد نوع المساعدة: اجتماعية أو علاجية
            $table->date('request_date'); // تاريخ الطلب
            $table->decimal('approved_amount', 15, 2)->default(0); // مبلغ الموافقة بالدينار الليبي
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_assistances');
    }
};
