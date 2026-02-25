<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('in_kind_assistances', function (Blueprint $table) {
            $table->id();
            // ربط المساعدة بالمستفيد
            $table->foreignId('beneficiary_id')->constrained('beneficiaries')->onDelete('cascade');
            $table->date('request_date'); // تاريخ الطلب
            $table->string('reasons')->nullable(); // مسببات الصرف (دخل محدود، كارثة طبيعية، تضرر مسكن)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('in_kind_assistances');
    }
};
