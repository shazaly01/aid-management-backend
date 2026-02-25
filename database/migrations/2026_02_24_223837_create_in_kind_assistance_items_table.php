<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('in_kind_assistance_items', function (Blueprint $table) {
            $table->id();
            // ربط التفاصيل بالطلب العيني الأساسي
            $table->foreignId('in_kind_assistance_id')->constrained('in_kind_assistances')->onDelete('cascade');
            $table->string('description'); // نوع المساعدة والتفاصيل (مواد غذائية، مستلزمات طبية، إلخ)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('in_kind_assistance_items');
    }
};
