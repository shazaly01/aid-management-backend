<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treasury_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('treasury_id')->constrained('treasuries')->onDelete('cascade');

            // الربط المباشر مع جدول المستخدمين
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->decimal('TransactionNo', 18, 0)->unique();

            $table->enum('transaction_type', ['deposit', 'withdrawal']);
            $table->decimal('amount', 15, 2);

            $table->foreignId('financial_assistance_id')->nullable()->constrained('financial_assistances')->onDelete('set null');

            $table->date('transaction_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treasury_transactions');
    }
};
