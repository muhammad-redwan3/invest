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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('investor_id')->constrained()->onDelete('cascade');
            $table->enum('type', [
                'payment_reminder', // تذكير بالدفع
                'late_payment', // تأخير في الدفع
                'license_renewal', // تجديد الرخصة
                'payment_received', // استلام دفعة
                'custom', // إشعار عام مخصص
            ]);
            $table->string('title');
            $table->text('message');
            $table->date('scheduled_date')->nullable(); // تاريخ الإرسال المجدول
            $table->dateTime('sent_at')->nullable(); // تاريخ الإرسال الفعلي
            $table->enum('status', [
                'pending', // قيد الانتظار
                'sent', // تم الإرسال
                'failed', // فشل
                'read' // مقروء
            ])->default('pending');
            $table->enum('channel', [
                'system', // داخل النظام
                'email', // بريد إلكتروني
                'sms', // رسالة نصية
                'whatsapp' // واتساب
            ])->default('system');
            $table->foreignId('related_installment_id')->nullable()->constrained('installments')->onDelete('cascade');
            $table->foreignId('related_license_id')->nullable()->constrained('licenses')->onDelete('cascade');
            $table->integer('days_before')->nullable(); // عدد الأيام قبل الاستحقاق
            $table->text('error_message')->nullable(); // رسالة الخطأ في حال الفشل
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['investor_id', 'type', 'status']);
            $table->index('scheduled_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
