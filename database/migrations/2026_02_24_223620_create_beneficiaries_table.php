<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // الإسم
            $table->string('national_id')->unique(); // الرقم الوطني (String للحفاظ على الأصفار في البداية إن وجدت)
            $table->date('birth_date')->nullable(); // تاريخ الميلاد
            $table->string('gender')->nullable(); // الجنس (ذكر/أنثى)
            $table->string('nationality')->nullable(); // الجنسية
            $table->string('marital_status')->nullable(); // الحالة الاجتماعية (أعزب، متزوج، أخرى)
            $table->integer('family_members_count')->default(1); // عدد أفراد الأسرة
            $table->string('residence')->nullable(); // محل الإقامة
            $table->string('phone')->nullable(); // رقم الهاتف
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beneficiaries');
    }
};
