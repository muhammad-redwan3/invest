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
        Schema::table('investors', function (Blueprint $table) {
            $table->foreignId('industrial_city_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('allocated_area', 10, 2)->nullable()->comment('المساحة المخصصة للمستثمر');
            $table->string('plot_number')->nullable()->comment('رقم القطعة');
            $table->enum('plot_status', [
                'reserved', // محجوزة
                'allocated', // مخصصة
                'under_construction', // قيد الإنشاء
                'operational', // قيد التشغيل
                'suspended' // معلقة
            ])->nullable();
            
            // Index for better performance
            $table->index(['industrial_city_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('investors', function (Blueprint $table) {
            $table->dropForeign(['industrial_city_id']);
            $table->dropColumn(['industrial_city_id', 'allocated_area', 'plot_number', 'plot_status']);
        });
    }
};
