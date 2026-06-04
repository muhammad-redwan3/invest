<?php

use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // إذا كان المستخدم مُسجل الدخول، توجيه إلى لوحة التحكم
    if (auth()->check()) {
        return redirect('/admin');
    }
    // إذا لم يكن مُسجل الدخول، توجيه إلى صفحة تسجيل الدخول
    return redirect('/admin/login');
});

// Notification Routes
Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::post('/send-custom', [NotificationController::class, 'sendCustomNotification'])->name('send-custom');
    Route::post('/investors/{investor}/payment-reminders', [NotificationController::class, 'createPaymentReminders'])->name('payment-reminders');
    Route::post('/process-scheduled', [NotificationController::class, 'processScheduled'])->name('process-scheduled');
    Route::get('/investors/{investor}', [NotificationController::class, 'investorNotifications'])->name('investor');
    Route::get('/statistics', [NotificationController::class, 'statistics'])->name('statistics');
});
