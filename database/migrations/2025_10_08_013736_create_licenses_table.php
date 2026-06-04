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
        Schema::create('licenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('investor_id')->constrained()->onDelete('cascade');
            $table->string('license_number')->unique();
            $table->enum('license_type', [
                'industrial', // صناعية
                'crafts', // حرفية
                'services', // خدمات مساندة
                'storage', // تخزين
                'mixed' // مختلط
            ]);
            $table->enum('duration_type', [
                'temporary', // مؤقتة
                'permanent', // دائمة
                'renewable' // قابلة للتجديد
            ])->default('renewable');
            $table->enum('project_size', [
                'small', // صغير
                'medium', // متوسط
                'large' // كبير
            ])->nullable();
            $table->date('issue_date'); // تاريخ الإصدار
            $table->date('expiry_date')->nullable(); // تاريخ الانتهاء
            $table->integer('renewal_period_months')->nullable(); // فترة التجديد بالأشهر
            $table->enum('status', [
                'active', // سارية
                'expired', // منتهية
                'under_renewal', // قيد التجديد
                'suspended', // موقوفة
                'cancelled' // ملغاة
            ])->default('active');
            $table->boolean('requires_building_permit')->default(false); // تحتاج رخصة بناء
            $table->boolean('requires_environmental_permit')->default(false); // تحتاج رخصة بيئية
            $table->boolean('requires_safety_permit')->default(false); // تحتاج رخصة سلامة
            $table->date('last_renewal_date')->nullable(); // تاريخ آخر تجديد
            $table->integer('renewal_count')->default(0); // عدد مرات التجديد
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
        Schema::dropIfExists('licenses');
    }
};
