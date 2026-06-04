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
        Schema::create('industrial_cities', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم المدينة الصناعية
            $table->string('name_en')->nullable(); // الاسم بالإنجليزية
            $table->string('code')->unique(); // رمز المدينة الصناعية
            $table->string('region'); // المنطقة (الرياض، مكة، الشرقية، إلخ)
            $table->text('address'); // العنوان التفصيلي
            $table->string('city'); // المدينة
            $table->string('postal_code')->nullable(); // الرمز البريدي
            $table->decimal('coordinates_lat', 10, 8)->nullable(); // خط العرض
            $table->decimal('coordinates_lng', 11, 8)->nullable(); // خط الطول
            $table->decimal('total_area', 12, 2)->default(0); // المساحة الإجمالية (متر مربع)
            $table->decimal('available_area', 12, 2)->default(0); // المساحة المتاحة
            $table->decimal('occupied_area', 12, 2)->default(0); // المساحة المشغولة
            $table->enum('infrastructure_status', [
                'complete', // مكتملة
                'partial', // جزئية
                'under_development', // قيد التطوير
                'planned' // مخططة
            ])->default('complete');
            $table->date('establishment_date')->nullable(); // تاريخ التأسيس
            $table->string('contact_phone')->nullable(); // هاتف التواصل
            $table->string('contact_email')->nullable(); // إيميل التواصل
            $table->string('manager_name')->nullable(); // اسم المدير
            $table->json('services_available')->nullable(); // الخدمات المتاحة
            $table->json('industrial_sectors')->nullable(); // القطاعات الصناعية المتاحة
            $table->boolean('is_active')->default(true); // حالة المدينة
            $table->text('description')->nullable(); // وصف المدينة
            $table->string('website')->nullable(); // موقع إلكتروني
            $table->json('facilities')->nullable(); // المرافق والتسهيلات
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['region', 'is_active']);
            $table->index(['code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('industrial_cities');
    }
};
