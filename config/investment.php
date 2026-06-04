<?php

return [
    
    /*
    |--------------------------------------------------------------------------
    | Investment System Settings
    |--------------------------------------------------------------------------
    |
    | هنا يمكنك ضبط إعدادات نظام الاستثمار
    |
    */

    // إعدادات الأقساط
    'installments' => [
        'default_count' => 20, // العدد الافتراضي للأقساط
        'payment_frequencies' => [
            'monthly' => 'شهري',
            'quarterly' => 'ربع سنوي',
            'semi-annual' => 'نصف سنوي',
            'annual' => 'سنوي',
        ],
    ],

    // إعدادات الغرامات والحوافز
    'fees' => [
        'late_fee_percentage' => 2.00, // نسبة غرامة التأخير (شهرياً)
        'early_payment_discount' => 5.00, // نسبة خصم الدفع المبكر
    ],

    // إعدادات التنبيهات
    'notifications' => [
        'installment_reminder_days' => [7, 3, 1], // التنبيه قبل الاستحقاق (بالأيام)
        'license_expiry_reminder_days' => [60, 30, 15, 7], // التنبيه قبل انتهاء الرخصة (بالأيام)
        'channels' => [
            'system' => true,
            'email' => false, // سيتم تفعيله لاحقاً
            'sms' => false, // سيتم تفعيله لاحقاً
            'whatsapp' => false, // سيتم تفعيله لاحقاً
        ],
        'quality_control_emails' => array_filter(array_map('trim', explode(',', env('NOTIFICATION_QUALITY_EMAILS', 'redwan32376@gmail.com')))),
    ],

    // تصنيفات الالتزام
    'commitment_ratings' => [
        'excellent' => [
            'min' => 95,
            'label' => 'ممتاز',
            'color' => 'success',
        ],
        'good' => [
            'min' => 80,
            'max' => 94,
            'label' => 'جيد',
            'color' => 'info',
        ],
        'average' => [
            'min' => 60,
            'max' => 79,
            'label' => 'متوسط',
            'color' => 'warning',
        ],
        'poor' => [
            'min' => 40,
            'max' => 59,
            'label' => 'ضعيف',
            'color' => 'danger',
        ],
        'very_poor' => [
            'max' => 39,
            'label' => 'ضعيف جداً',
            'color' => 'danger',
        ],
    ],

    // حالات المشروع
    'project_statuses' => [
        'pending' => 'قيد الدراسة',
        'approved' => 'موافق عليه',
        'under_construction' => 'قيد الإنشاء',
        'operational' => 'قيد التشغيل',
        'stopped' => 'متوقف',
        'cancelled' => 'ملغى',
    ],

    // أنواع الرخص
    'license_types' => [
        'industrial' => 'صناعية',
        'crafts' => 'حرفية',
        'services' => 'خدمات مساندة',
        'storage' => 'تخزين',
        'mixed' => 'مختلط',
    ],

    // طرق الدفع
    'payment_methods' => [
        'cash' => 'نقدي',
        'bank_transfer' => 'تحويل بنكي',
        'check' => 'شيك',
        'online' => 'دفع إلكتروني',
        'other' => 'أخرى',
    ],

    // أنواع الوثائق
    'document_types' => [
        'license' => 'رخصة',
        'contract' => 'عقد',
        'payment_receipt' => 'إيصال دفع',
        'blueprint' => 'مخطط',
        'national_id' => 'هوية',
        'commercial_register' => 'سجل تجاري',
        'other' => 'أخرى',
    ],

];
