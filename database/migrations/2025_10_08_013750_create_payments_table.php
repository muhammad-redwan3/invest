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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('investor_id')->constrained()->onDelete('cascade');
            $table->foreignId('installment_id')->constrained()->onDelete('cascade');
            $table->string('receipt_number')->unique(); // رقم الإيصال
            $table->decimal('amount', 12, 2); // المبلغ المدفوع
            $table->date('payment_date'); // تاريخ الدفع
            $table->enum('payment_method', [
                'cash', // نقدي
                'bank_transfer', // تحويل بنكي
                'check', // شيك
                'online', // دفع إلكتروني
                'other' // أخرى
            ])->default('cash');
            $table->string('transaction_reference')->nullable(); // رقم المعاملة/الشيك
            $table->string('bank_name')->nullable(); // اسم البنك
            $table->foreignId('received_by')->nullable()->constrained('users'); // استلمه الموظف
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('receipt_number');
            $table->index('payment_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
