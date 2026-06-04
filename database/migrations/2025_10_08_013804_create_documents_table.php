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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('investor_id')->constrained()->onDelete('cascade');
            $table->string('title'); // عنوان الوثيقة
            $table->enum('type', [
                'license', // رخصة
                'contract', // عقد
                'payment_receipt', // إيصال دفع
                'blueprint', // مخطط
                'national_id', // هوية
                'commercial_register', // سجل تجاري
                'other' // أخرى
            ]);
            $table->string('file_path'); // مسار الملف
            $table->string('file_name'); // اسم الملف
            $table->string('file_type')->nullable(); // نوع الملف (pdf, jpg, etc)
            $table->integer('file_size')->nullable(); // حجم الملف بالبايت
            $table->foreignId('uploaded_by')->nullable()->constrained('users'); // رفعه المستخدم
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Index
            $table->index(['investor_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
