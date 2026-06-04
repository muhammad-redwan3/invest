# 🏭 نظام إدارة الاستثمار - المدن الصناعية السورية

<div dir="rtl">

نظام متكامل لإدارة المستثمرين والرخص والأقساط في المدن الصناعية السورية، مبني بـ Laravel 12 و Filament v3.

</div>

---

## 📋 المحتويات

- [نظرة عامة](#-نظرة-عامة)
- [المميزات الرئيسية](#-المميزات-الرئيسية)
- [المتطلبات](#-المتطلبات)
- [التثبيت](#-التثبيت)
- [الاستخدام](#-الاستخدام)
- [نظام الصلاحيات](#-نظام-الصلاحيات)
- [التقارير](#-التقارير)
- [التوثيق](#-التوثيق)
- [التراخيص](#-التراخيص)

---

## 🎯 نظرة عامة

<div dir="rtl">

نظام شامل لإدارة الاستثمارات في المدن الصناعية السورية، يوفر:
- إدارة كاملة للمستثمرين وبياناتهم
- متابعة الرخص الصناعية وتجديدها
- نظام أقساط متقدم (20 قسط لكل مستثمر)
- تتبع المدفوعات والإيصالات
- إشعارات تلقائية ذكية
- تقارير أداء شاملة (KSP)
- نظام صلاحيات متقدم
- واجهة عربية كاملة مع دعم RTL

</div>

---

## ✨ المميزات الرئيسية

### 📊 إدارة المستثمرين
- تسجيل بيانات المستثمرين الكاملة
- تقييم الالتزام التلقائي (ملتزم، ملتزم جزئياً، غير ملتزم)
- متابعة حالة المشاريع (نشط، موقوف، ملغى)
- إدارة المستندات والوثائق
- سجل نشاطات شامل

### 📜 إدارة الرخص
- أنواع رخص متعددة (صناعية، حرفية، خدمات، تخزين، مختلط)
- متابعة تواريخ الانتهاء والتجديد
- تنبيهات قبل انتهاء الرخصة (60، 30، 15، 7 أيام)
- إدارة المتطلبات (رخصة بناء، بيئية، سلامة)
- حساب عدد مرات التجديد تلقائياً

### 💰 نظام الأقساط المتقدم
- 20 قسط لكل مستثمر
- حالات متعددة (معلق، مدفوع، متأخر، ملغى)
- حساب غرامات التأخير تلقائياً (1% يومياً، حد أقصى 20%)
- الخصومات التشجيعية (حتى 5%)
- حساب أيام التأخير تلقائياً

### 💳 إدارة المدفوعات
- طرق دفع متعددة (نقدي، تحويل بنكي، شيك)
- رقم إيصال تلقائي
- ربط مباشر بالأقساط والمستثمرين
- تتبع المستلم والتاريخ

### 🔔 نظام الإشعارات الذكي
- تذكير بالأقساط المستحقة (7، 3، 1 أيام قبل وبعد)
- تنبيهات انتهاء الرخص
- إشعارات التأخير في السداد
- تحديث تلقائي لحالة الإشعارات

### 🔐 نظام الصلاحيات المتقدم
- 3 أدوار رئيسية (مدير، محاسب، مشاهد)
- 32 صلاحية مفصلة
- إدارة المستخدمين والأدوار
- حماية جميع الموارد

### 📈 تقارير الأداء (KSP)
- 4 مؤشرات رئيسية
- 6 تقارير تفصيلية
- فلترة حسب الفترة الزمنية
- أعلى 10 مستثمرين أداءً
- توزيع المشاريع والمدفوعات

### 🎨 واجهة عربية كاملة
- لغة عربية 100%
- دعم RTL كامل
- خط Cairo الاحترافي
- أيقونات توضيحية
- تصميم حديث وسلس

---

## 🛠️ المتطلبات

- PHP >= 8.2
- Composer
- MySQL >= 8.0
- Node.js & NPM
- Laravel 12
- Filament v3.3

---

## 📥 التثبيت

### 1. استنساخ المشروع

```bash
git clone https://github.com/your-repo/investment.git
cd investment
```

### 2. تثبيت الحزم

```bash
composer install
npm install
```

### 3. إعداد البيئة

```bash
cp .env.example .env
php artisan key:generate
```

### 4. إعداد قاعدة البيانات

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=investment
DB_USERNAME=root
DB_PASSWORD=
```

### 5. تشغيل المايجريشن

```bash
php artisan migrate
```

### 6. تشغيل Seeder

```bash
php artisan db:seed --class=RolesAndPermissionsSeeder
php artisan db:seed --class=DemoDataSeeder  # اختياري للبيانات التجريبية
```

### 7. بناء الأصول

```bash
npm run build
```

### 8. تشغيل الخادم

```bash
php artisan serve
```

الآن يمكنك الوصول للنظام عبر: `http://localhost:8000/admin`

---

## 🚀 الاستخدام

### تسجيل الدخول

#### المدير (جميع الصلاحيات)
```
البريد: admin@investment.sy
كلمة المرور: password
```

#### المحاسب (إدارة الأقساط والمدفوعات)
```
البريد: accountant@investment.sy
كلمة المرور: password
```

### الوصول السريع

- **لوحة التحكم**: `/admin`
- **المستثمرون**: `/admin/investors`
- **الرخص**: `/admin/licenses`
- **الأقساط**: `/admin/installments`
- **المدفوعات**: `/admin/payments`
- **الأدوار**: `/admin/roles`
- **المستخدمين**: `/admin/users`
- **تقارير KSP**: `/admin/ksp-reports`

---

## 🔐 نظام الصلاحيات

### الأدوار المتاحة

| الدور | الوصف | الصلاحيات |
|------|------|----------|
| **Admin** | مدير النظام | جميع الصلاحيات (32) |
| **Accountant** | محاسب | إدارة الأقساط والمدفوعات والتقارير (17) |
| **Viewer** | مشاهد | عرض فقط (7) |

### مجموعات الصلاحيات

1. **المستثمرون** (4 صلاحيات): عرض، إضافة، تعديل، حذف
2. **الرخص** (5 صلاحيات): عرض، إضافة، تعديل، حذف، تجديد
3. **الأقساط** (4 صلاحيات): عرض، إضافة، تعديل، حذف
4. **المدفوعات** (5 صلاحيات): عرض، إضافة، تعديل، حذف، طباعة
5. **الإشعارات** (2 صلاحيات): عرض، إرسال
6. **المستندات** (3 صلاحيات): عرض، رفع، حذف
7. **التقارير** (2 صلاحيات): عرض، تصدير
8. **الإعدادات** (3 صلاحيات): إدارة الإعدادات، المستخدمين، سجل النشاطات

---

## 📊 التقارير

### تقارير KSP (مؤشرات الأداء الرئيسية)

#### المؤشرات الرئيسية (4)
1. إجمالي المستثمرين
2. إجمالي الرخص
3. نسبة التحصيل
4. الإيرادات

#### التقارير التفصيلية (6)
1. حالة المستثمرين
2. حالة الأقساط
3. المعلومات المالية
4. أعلى 10 مستثمرين
5. توزيع المشاريع
6. المدفوعات الشهرية

---

## 📚 التوثيق

- **[دليل نظام الصلاحيات والتقارير](PERMISSIONS_AND_KSP_GUIDE.md)** - شرح مفصل لنظام الصلاحيات وتقارير KSP
- **[سجل التغييرات](CHANGELOG.md)** - جميع التحديثات والإصلاحات
- **[دليل البداية السريعة](QUICKSTART.md)** - البدء بالنظام بسرعة
- **[التوثيق الفني](DOCS.md)** - تفاصيل تقنية شاملة

---

## 🔧 الأوامر المفيدة

### الإشعارات التلقائية

```bash
# تذكير الأقساط المستحقة
php artisan investment:installment-reminders

# تذكير انتهاء الرخص
php artisan investment:license-reminders

# تحديث تقييمات الالتزام
php artisan investment:update-commitment
```

### الصيانة

```bash
# تنظيف الكاش
php artisan optimize:clear

# إعادة بناء مكونات Filament
php artisan filament:cache-components

# إعادة ضبط الصلاحيات
php artisan permission:cache-reset
```

---

## 🏗️ البنية التقنية

### التقنيات المستخدمة

- **Backend**: Laravel 12
- **Admin Panel**: Filament v3.3.43
- **Database**: MySQL 8.0
- **Authentication**: Laravel Sanctum
- **Permissions**: Spatie Laravel Permission
- **Activity Log**: Spatie Laravel Activity Log
- **PDF**: DomPDF
- **Excel**: Maatwebsite Excel
- **Frontend**: Livewire, Alpine.js, Tailwind CSS
- **Icons**: Heroicons

### الحزم الرئيسية

```json
{
  "filament/filament": "^3.3",
  "spatie/laravel-permission": "^6.0",
  "spatie/laravel-activitylog": "^4.8",
  "barryvdh/laravel-dompdf": "^3.0",
  "maatwebsite/excel": "^3.1"
}
```

---

## 📦 هيكل المشروع

```
investment/
├── app/
│   ├── Console/Commands/           # أوامر التذكيرات
│   ├── Filament/
│   │   ├── Pages/                 # صفحات مخصصة (KSP Reports)
│   │   ├── Resources/             # موارد Filament (7 موارد)
│   │   └── Widgets/               # الإحصائيات
│   ├── Http/Controllers/
│   └── Models/                    # النماذج (7 نماذج)
├── database/
│   ├── migrations/                # 13 migration
│   └── seeders/                   # Seeders البيانات
├── lang/ar/                       # الترجمة العربية
├── resources/
│   ├── css/                       # خط Cairo
│   └── views/filament/            # Views مخصصة
├── CHANGELOG.md
├── DOCS.md
├── PERMISSIONS_AND_KSP_GUIDE.md
├── QUICKSTART.md
└── README.md
```

---

## 🤝 المساهمة

نرحب بجميع المساهمات! يرجى:
1. Fork المشروع
2. إنشاء branch جديد (`git checkout -b feature/AmazingFeature`)
3. Commit التغييرات (`git commit -m 'Add some AmazingFeature'`)
4. Push للـ branch (`git push origin feature/AmazingFeature`)
5. فتح Pull Request

---

## 📄 الترخيص

هذا المشروع مرخص تحت [MIT License](LICENSE).

---

## 👥 الفريق

تم تطوير هذا النظام لإدارة الاستثمارات في المدن الصناعية السورية.

---

## 📞 الدعم

للحصول على المساعدة أو الإبلاغ عن مشاكل:
- فتح Issue على GitHub
- مراجعة التوثيق في مجلد الـ docs
- التواصل مع فريق الدعم

---

<div dir="rtl" align="center">

**🎉 شكراً لاستخدامك نظام إدارة الاستثمار!**

</div>

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
# invest
