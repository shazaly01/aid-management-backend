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
    Schema::create('areas', function (Blueprint $table) {
        $table->id();
        $table->string('name');

        // تغيير العلاقة إلى restrict للمنع
        $table->foreignId('parent_id')
              ->nullable()
              ->constrained('areas')
              ->onDelete('restrict'); // الآن سيمنع الحذف إذا وجد أبناء

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('areas');
    }
};
