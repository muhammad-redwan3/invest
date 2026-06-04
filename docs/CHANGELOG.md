# سجل التغييرات - نظام إدارة الاستثمار

## [1.1.0] - 2025-10-08

### ✨ إضافات جديدة

#### نظام الصلاحيات الكامل
- ✅ إضافة 3 أدوار رئيسية: Admin, Accountant, Viewer
- ✅ إضافة 32 صلاحية مقسمة إلى 8 مجموعات
- ✅ مورد إدارة الأدوار (`RoleResource`)
- ✅ مورد إدارة الصلاحيات (`PermissionResource`)
- ✅ مورد إدارة المستخدمين (`UserResource`)
- ✅ تطبيق الصلاحيات على جميع الموارد (InvestorResource, LicenseResource, InstallmentResource, PaymentResource)
- ✅ واجهة عربية كاملة للصلاحيات
- ✅ ملف ترجمة للصلاحيات (`lang/ar/permissions.php`)

#### صفحة تقارير KSP (مؤشرات الأداء الرئيسية)
- ✅ 4 بطاقات مؤشرات رئيسية:
  - إجمالي المستثمرين (مع عدد الجدد)
  - إجمالي الرخص (مع القاربة على الانتهاء)
  - نسبة التحصيل
  - إجمالي الإيرادات (مع الصافي)
- ✅ 6 تقارير تفصيلية:
  - حالة المستثمرين (نشط، موقوف، ملتزم، ملتزم جزئياً، غير ملتزم)
  - حالة الأقساط (مدفوعة، معلقة، متأخرة)
  - المعلومات المالية (الإيرادات، الغرامات، الخصومات، نسبة التحصيل)
  - أعلى 10 مستثمرين (حسب المدفوعات)
  - توزيع المشاريع (حسب النوع)
  - المدفوعات الشهرية
- ✅ فلترة ديناميكية حسب الفترة الزمنية
- ✅ تحديث تلقائي عند تغيير التاريخ
- ✅ واجهة عربية كاملة مع أيقونات

#### التوثيق
- ✅ دليل شامل للصلاحيات والتقارير (`PERMISSIONS_AND_KSP_GUIDE.md`)
- ✅ سجل التغييرات (`CHANGELOG.md`)

### 🐛 إصلاحات

#### إصلاح أخطاء قاعدة البيانات
- ✅ إصلاح خطأ `renewal_status` في استعلام الرخص
  - قبل: `where('renewal_status', 'renewed')`
  - بعد: `whereNotNull('last_renewal_date')->whereBetween('last_renewal_date', [$start, $end])`
- ✅ إصلاح خطأ `whereRaw` في حساب المدفوعات في الوقت والمتأخرة
  - استبدال `whereHas` بـ `foreach` loop مع `with('installment')`

#### تحسينات على Seeder
- ✅ استخدام `firstOrCreate` بدلاً من `create` لتجنب أخطاء التكرار
- ✅ استخدام `syncPermissions` و `syncRoles` بدلاً من `givePermissionTo` و `assignRole`
- ✅ استخدام `updateOrCreate` للمستخدمين

### 🔄 تحديثات

#### الموارد الموجودة
- ✅ إضافة دوال الصلاحيات لجميع الموارد:
  - `canCreate()`
  - `canEdit($record)`
  - `canDelete($record)`
  - `canViewAny()`

#### مجموعات التنقل
- ✅ إضافة مجموعة "إدارة الصلاحيات":
  - الأدوار (navigationSort: 1)
  - الصلاحيات (navigationSort: 2)
  - المستخدمين (navigationSort: 3)
- ✅ إضافة مجموعة "التقارير والإحصائيات":
  - تقارير الأداء (navigationSort: 5)

### 📁 الملفات المضافة

```
app/Filament/Resources/
├── RoleResource.php
├── PermissionResource.php
├── UserResource.php
└── RoleResource/Pages/
    ├── ListRoles.php
    ├── CreateRole.php
    └── EditRole.php
└── PermissionResource/Pages/
    ├── ListPermissions.php
    ├── CreatePermission.php
    └── EditPermission.php
└── UserResource/Pages/
    ├── ListUsers.php
    ├── CreateUser.php
    └── EditUsers.php

app/Filament/Pages/
└── KspReports.php

resources/views/filament/pages/
└── ksp-reports.blade.php

PERMISSIONS_AND_KSP_GUIDE.md
CHANGELOG.md
```

### 📁 الملفات المحدثة

```
app/Filament/Resources/
├── InvestorResource.php (إضافة دوال الصلاحيات)
├── LicenseResource.php (إضافة دوال الصلاحيات)
├── InstallmentResource.php (إضافة دوال الصلاحيات)
└── PaymentResource.php (إضافة دوال الصلاحيات)

database/seeders/
└── RolesAndPermissionsSeeder.php (تحديث لتجنب أخطاء التكرار)
```

### 🔐 الأمان

- ✅ جميع الموارد محمية بصلاحيات
- ✅ المستخدمون غير النشطين لا يمكنهم تسجيل الدخول
- ✅ كلمات المرور مشفرة بـ `Hash::make()`
- ✅ التحقق من الصلاحيات على مستوى الإجراءات (عرض، إنشاء، تعديل، حذف)

### 📊 الإحصائيات

- **عدد الأدوار**: 3
- **عدد الصلاحيات**: 32
- **عدد الموارد المحمية**: 7
- **عدد مؤشرات KSP**: 10+
- **عدد التقارير التفصيلية**: 6

### 🚀 الاستخدام

#### تسجيل الدخول
```
المدير:
  البريد: admin@investment.sy
  كلمة المرور: password

المحاسب:
  البريد: accountant@investment.sy
  كلمة المرور: password
```

#### الوصول للموارد
```
الأدوار: http://localhost:8000/admin/roles
الصلاحيات: http://localhost:8000/admin/permissions
المستخدمين: http://localhost:8000/admin/users
تقارير KSP: http://localhost:8000/admin/ksp-reports
```

#### تشغيل Seeder
```bash
php artisan db:seed --class=RolesAndPermissionsSeeder
```

#### تنظيف الكاش
```bash
php artisan optimize:clear
php artisan filament:cache-components
```

---

## [1.0.0] - 2025-10-08

### النظام الأساسي
- ✅ نظام إدارة المستثمرين
- ✅ نظام إدارة الرخص
- ✅ نظام إدارة الأقساط (20 قسط لكل مستثمر)
- ✅ نظام إدارة المدفوعات
- ✅ نظام الإشعارات التلقائية
- ✅ نظام المستندات
- ✅ واجهة عربية كاملة مع RTL
- ✅ استخدام خط Cairo
- ✅ أوامر تلقائية للتذكيرات
- ✅ Widget للإحصائيات الأساسية
- ✅ سجل النشاطات (Activity Log)

---

**ملاحظة**: هذا الإصدار يشمل جميع التحديثات حتى تاريخ 8 أكتوبر 2025.
