<?php

use App\Console\Commands\ProcessScheduledNotifications;
use App\Console\Commands\SendInstallmentReminders;
use App\Console\Commands\SendInvestorNotificationsNow;
use App\Console\Commands\SendLicenseExpiryReminders;
use App\Console\Commands\PreviewInvestorNotification;
use App\Console\Commands\UpdateCommitmentRatings;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([
        ProcessScheduledNotifications::class,
        SendInstallmentReminders::class,
        SendLicenseExpiryReminders::class,
        UpdateCommitmentRatings::class,
        SendInvestorNotificationsNow::class,
        PreviewInvestorNotification::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withSchedule(function (Schedule $schedule) {
        // تحديث تصنيفات الالتزام يومياً
        $schedule->command('investment:update-ratings')->daily();
        
        // إرسال تذكيرات الأقساط يومياً في الساعة 9 صباحاً
        $schedule->command('investment:installment-reminders')->dailyAt('09:00');
        
        // إرسال تذكيرات الرخص يومياً في الساعة 10 صباحاً
        $schedule->command('investment:license-reminders')->dailyAt('10:00');
        
        // معالجة الإشعارات المجدولة كل 15 دقيقة
        $schedule->command('notifications:process-scheduled')->everyFifteenMinutes();
        
        // تنظيف الإشعارات القديمة شهرياً
        $schedule->call(function () {
            \App\Models\Notification::where('created_at', '<', now()->subMonths(6))->delete();
        })->monthly();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
