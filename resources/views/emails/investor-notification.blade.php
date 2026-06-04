<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $notification->title }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            direction: rtl;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-top: 20px;
            margin-bottom: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
            margin: -20px -20px 20px -20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 20px 0;
        }
        .notification-type {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .payment_reminder { background-color: #e3f2fd; color: #1976d2; }
        .late_payment { background-color: #ffebee; color: #d32f2f; }
        .license_renewal { background-color: #f3e5f5; color: #7b1fa2; }
        .general { background-color: #e8f5e8; color: #388e3c; }
        
        .message-box {
            background-color: #f8f9fa;
            padding: 20px;
            border-right: 4px solid #667eea;
            margin: 20px 0;
            border-radius: 5px;
        }
        .investor-info {
            background-color: #e8f4fd;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .info-label {
            font-weight: bold;
            color: #555;
        }
        .info-value {
            color: #333;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            text-align: center;
            color: #777;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            margin: 20px 0;
            font-weight: bold;
        }
        .button:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>نظام إدارة الاستثمارات الصناعية</h1>
            <p>{{ config('app.name', 'Investment Management System') }}</p>
        </div>

        <div class="content">
            <span class="notification-type {{ $notification->type }}">
                @switch($notification->type)
                    @case('payment_reminder')
                        تذكير بالدفع
                        @break
                    @case('late_payment')
                        تأخير في الدفع
                        @break
                    @case('license_renewal')
                        تجديد الرخصة
                        @break
                    @default
                        إشعار عام
                @endswitch
            </span>

            <h2>{{ $notification->title }}</h2>

            <div class="message-box">
                <p>{{ $notification->message }}</p>
            </div>

            <div class="investor-info">
                <h3>معلومات المستثمر:</h3>
                
                <div class="info-row">
                    <span class="info-label">الاسم:</span>
                    <span class="info-value">{{ $investor->name }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">رقم الهوية:</span>
                    <span class="info-value">{{ $investor->national_id }}</span>
                </div>
                
                @if($investor->company_name)
                <div class="info-row">
                    <span class="info-label">اسم الشركة:</span>
                    <span class="info-value">{{ $investor->company_name }}</span>
                </div>
                @endif
                
                @if($investor->phone)
                <div class="info-row">
                    <span class="info-label">رقم الهاتف:</span>
                    <span class="info-value">{{ $investor->phone }}</span>
                </div>
                @endif

                @if($industrialCity)
                <div class="info-row">
                    <span class="info-label">المدينة الصناعية:</span>
                    <span class="info-value">{{ $industrialCity->name }}</span>
                </div>
                
                @if($investor->plot_number)
                <div class="info-row">
                    <span class="info-label">رقم القطعة:</span>
                    <span class="info-value">{{ $investor->plot_number }}</span>
                </div>
                @endif
                @endif
                
                <div class="info-row">
                    <span class="info-label">حالة المشروع:</span>
                    <span class="info-value">
                        @switch($investor->project_status)
                            @case('pending') قيد الدراسة @break
                            @case('approved') موافق عليه @break
                            @case('under_construction') قيد الإنشاء @break
                            @case('operational') قيد التشغيل @break
                            @case('stopped') متوقف @break
                            @case('cancelled') ملغى @break
                            @default {{ $investor->project_status }}
                        @endswitch
                    </span>
                </div>
            </div>

            @if($notification->type === 'payment_reminder' && $notification->relatedInstallment)
            <div class="investor-info">
                <h3>تفاصيل القسط:</h3>
                <div class="info-row">
                    <span class="info-label">تاريخ الاستحقاق:</span>
                    <span class="info-value">{{ $notification->relatedInstallment->due_date->format('Y-m-d') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">المبلغ:</span>
                    <span class="info-value">{{ number_format($notification->relatedInstallment->amount, 2) }} ريال</span>
                </div>
            </div>
            @endif

            @if($notification->type === 'license_renewal' && $notification->relatedLicense)
            <div class="investor-info">
                <h3>تفاصيل الرخصة:</h3>
                <div class="info-row">
                    <span class="info-label">رقم الرخصة:</span>
                    <span class="info-value">{{ $notification->relatedLicense->license_number }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">تاريخ انتهاء الصلاحية:</span>
                    <span class="info-value">{{ $notification->relatedLicense->expiry_date->format('Y-m-d') }}</span>
                </div>
            </div>
            @endif

            <div style="text-align: center; margin: 30px 0;">
                <a href="#" class="button">تسجيل الدخول إلى النظام</a>
            </div>
        </div>

        <div class="footer">
            <p>هذه رسالة تلقائية من نظام إدارة الاستثمارات الصناعية</p>
            <p>يرجى عدم الرد على هذا الإيميل</p>
            <p>للاستفسارات: {{ config('mail.support_email', 'support@investment.com') }}</p>
            <p>&copy; {{ date('Y') }} - جميع الحقوق محفوظة</p>
        </div>
    </div>
</body>
</html>