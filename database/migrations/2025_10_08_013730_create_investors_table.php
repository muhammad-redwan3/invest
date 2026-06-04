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
        Schema::create('investors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('national_id')->unique();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('company_name')->nullable();
            $table->string('project_type')->nullable(); // نوع المشروع (صناعي، حرفي، خدمي، إلخ)
            $table->enum('project_status', [
                'pending', // قيد الدراسة
                'approved', // موافق عليه
                'under_construction', // قيد الإنشاء
                'operational', // قيد التشغيل
                'stopped', // متوقف
                'cancelled' // ملغى
            ])->default('pending');
            $table->decimal('total_investment_amount', 15, 2)->nullable(); // إجمالي قيمة الاستثمار
            $table->decimal('installment_amount', 12, 2); // قيمة القسط الواحد
            $table->integer('total_installments')->default(20); // عدد الأقساط الإجمالي
            $table->date('contract_date')->nullable(); // تاريخ العقد
            $table->date('first_installment_date')->nullable(); // تاريخ أول قسط
            $table->enum('payment_frequency', ['monthly', 'quarterly', 'semi-annual', 'annual'])->default('monthly'); // دورية الدفع
            $table->decimal('late_fee_percentage', 5, 2)->default(2.00); // نسبة غرامة التأخير
            $table->decimal('early_payment_discount', 5, 2)->default(0.00); // نسبة خصم الدفع المبكر
            $table->enum('commitment_rating', ['excellent', 'good', 'average', 'poor', 'very_poor'])->nullable(); // تصنيف الالتزام
            $table->decimal('commitment_percentage', 5, 2)->default(0); // نسبة الالتزام
            $table->integer('paid_installments_count')->default(0); // عدد الأقساط المدفوعة
            $table->integer('late_installments_count')->default(0); // عدد الأقساط المتأخرة
            $table->integer('average_delay_days')->default(0); // متوسط أيام التأخير
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investors');
    }
};
