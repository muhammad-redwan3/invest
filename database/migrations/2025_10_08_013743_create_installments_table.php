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
        Schema::create('installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('investor_id')->constrained()->onDelete('cascade');
            $table->integer('installment_number'); // رقم القسط (1-20)
            $table->decimal('amount', 12, 2); // المبلغ الأصلي للقسط
            $table->date('due_date'); // تاريخ الاستحقاق
            $table->date('paid_date')->nullable(); // تاريخ الدفع الفعلي
            $table->enum('status', [
                'pending', // قيد الانتظار
                'paid', // مدفوع
                'partially_paid', // مدفوع جزئياً
                'overdue', // متأخر
                'cancelled' // ملغى
            ])->default('pending');
            $table->integer('delay_days')->default(0); // عدد أيام التأخير
            $table->decimal('late_fee', 10, 2)->default(0); // غرامة التأخير
            $table->decimal('discount', 10, 2)->default(0); // الخصم
            $table->decimal('paid_amount', 12, 2)->default(0); // المبلغ المدفوع فعلياً
            $table->decimal('remaining_amount', 12, 2)->default(0); // المبلغ المتبقي
            $table->boolean('is_on_time')->default(false); // هل دفع في الوقت المحدد؟
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['investor_id', 'installment_number']);
            $table->index('due_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('installments');
    }
};
