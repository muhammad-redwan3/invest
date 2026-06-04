<?php

return [
    
    // Permissions Groups
    'groups' => [
        'investors' => 'إدارة المستثمرين',
        'licenses' => 'إدارة الرخص',
        'installments' => 'إدارة الأقساط',
        'payments' => 'إدارة الدفعات',
        'notifications' => 'إدارة التنبيهات',
        'documents' => 'إدارة الوثائق',
        'reports' => 'التقارير',
        'settings' => 'الإعدادات',
    ],
    
    // Individual Permissions
    'permissions' => [
        // Investors
        'view_investors' => 'عرض المستثمرين',
        'create_investors' => 'إضافة مستثمر',
        'edit_investors' => 'تعديل مستثمر',
        'delete_investors' => 'حذف مستثمر',
        
        // Licenses
        'view_licenses' => 'عرض الرخص',
        'create_licenses' => 'إضافة رخصة',
        'edit_licenses' => 'تعديل رخصة',
        'delete_licenses' => 'حذف رخصة',
        'renew_licenses' => 'تجديد رخصة',
        
        // Installments
        'view_installments' => 'عرض الأقساط',
        'create_installments' => 'إضافة قسط',
        'edit_installments' => 'تعديل قسط',
        'delete_installments' => 'حذف قسط',
        
        // Payments
        'view_payments' => 'عرض الدفعات',
        'create_payments' => 'إضافة دفعة',
        'edit_payments' => 'تعديل دفعة',
        'delete_payments' => 'حذف دفعة',
        'print_receipts' => 'طباعة إيصالات',
        
        // Notifications
        'view_notifications' => 'عرض التنبيهات',
        'send_notifications' => 'إرسال تنبيهات',
        
        // Documents
        'view_documents' => 'عرض الوثائق',
        'upload_documents' => 'رفع وثائق',
        'delete_documents' => 'حذف وثائق',
        
        // Reports
        'view_reports' => 'عرض التقارير',
        'export_reports' => 'تصدير التقارير',
        
        // Settings
        'manage_settings' => 'إدارة الإعدادات',
        'manage_users' => 'إدارة المستخدمين',
        'view_activity_log' => 'عرض سجل النشاطات',
    ],
    
    // Roles
    'roles' => [
        'admin' => 'مدير النظام',
        'accountant' => 'محاسب',
        'viewer' => 'مشاهد',
    ],
    
    // Role Descriptions
    'role_descriptions' => [
        'admin' => 'صلاحيات كاملة على جميع أجزاء النظام',
        'accountant' => 'إدارة الأقساط والدفعات والتقارير',
        'viewer' => 'عرض البيانات والتقارير فقط',
    ],
    'view_investors' => 'عرض قائمة المستثمرين',
            'create_investors' => 'إضافة مستثمر جديد',
            'edit_investors' => 'تعديل بيانات المستثمرين',
            'delete_investors' => 'حذف المستثمرين',
            'view_licenses' => 'عرض الرخص',
            'create_licenses' => 'إضافة رخصة جديدة',
            'edit_licenses' => 'تعديل الرخص',
            'delete_licenses' => 'حذف الرخص',
            'renew_licenses' => 'تجديد الرخص',
            'view_installments' => 'عرض الأقساط',
            'create_installments' => 'إضافة قسط جديد',
            'edit_installments' => 'تعديل الأقساط',
            'delete_installments' => 'حذف الأقساط',
            'view_payments' => 'عرض المدفوعات',
            'create_payments' => 'تسجيل دفعة جديدة',
            'edit_payments' => 'تعديل المدفوعات',
            'delete_payments' => 'حذف المدفوعات',
            'print_receipts' => 'طباعة الإيصالات',
            'view_notifications' => 'عرض الإشعارات',
            'send_notifications' => 'إرسال إشعارات',
            'view_documents' => 'عرض المستندات',
            'upload_documents' => 'رفع مستندات',
            'delete_documents' => 'حذف مستندات',
            'view_reports' => 'عرض التقارير',
            'export_reports' => 'تصدير التقارير',
            'manage_settings' => 'إدارة الإعدادات',
            'manage_users' => 'إدارة المستخدمين',
            'view_activity_log' => 'عرض سجل النشاطات',

];
