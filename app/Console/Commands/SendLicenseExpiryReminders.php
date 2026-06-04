<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\License;
use App\Models\Notification;
use Carbon\Carbon;

class SendLicenseExpiryReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'investment:license-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'إرسال تذكيرات بانتهاء صلاحية الرخص';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 جاري فحص الرخص القريبة من الانتهاء...');
        
        $reminderDays = config('investment.notifications.license_expiry_reminder_days', [60, 30, 15, 7]);
        $notificationsSent = 0;
        
        foreach ($reminderDays as $days) {
            $targetDate = Carbon::now()->addDays($days)->format('Y-m-d');
            
            $licenses = License::where('status', 'active')
                ->whereDate('expiry_date', $targetDate)
                ->with('investor')
                ->get();
            
            foreach ($licenses as $license) {
                // التحقق من عدم وجود تنبيه مماثل
                $existingNotification = Notification::where('investor_id', $license->investor_id)
                    ->where('type', 'license_expiry_reminder')
                    ->where('related_license_id', $license->id)
                    ->where('days_before', $days)
                    ->where('status', '!=', 'failed')
                    ->exists();
                
                if (!$existingNotification) {
                    Notification::create([
                        'investor_id' => $license->investor_id,
                        'type' => 'license_expiry_reminder',
                        'title' => 'تذكير بتجديد الرخصة',
                        'message' => sprintf(
                            'عزيزي %s، رخصتك رقم %s تنتهي صلاحيتها بتاريخ %s (بعد %d يوم). يرجى المسارعة بالتجديد.',
                            $license->investor->name,
                            $license->license_number,
                            $license->expiry_date->format('Y-m-d'),
                            $days
                        ),
                        'scheduled_date' => Carbon::now(),
                        'status' => 'pending',
                        'channel' => 'system',
                        'related_license_id' => $license->id,
                        'days_before' => $days,
                    ]);
                    
                    $notificationsSent++;
                }
            }
        }
        
        // فحص الرخص المنتهية
        $expiredLicenses = License::where('status', 'active')
            ->where('expiry_date', '<', Carbon::now())
            ->with('investor')
            ->get();
        
        foreach ($expiredLicenses as $license) {
            // تحديث حالة الرخصة
            $license->update(['status' => 'expired']);
            
            // إرسال تنبيه بانتهاء الرخصة
            $existingNotification = Notification::where('investor_id', $license->investor_id)
                ->where('type', 'license_expired')
                ->where('related_license_id', $license->id)
                ->whereDate('created_at', Carbon::today())
                ->exists();
            
            if (!$existingNotification) {
                Notification::create([
                    'investor_id' => $license->investor_id,
                    'type' => 'license_expired',
                    'title' => '🚨 تنبيه هام: انتهت صلاحية الرخصة',
                    'message' => sprintf(
                        'عزيزي %s، انتهت صلاحية رخصتك رقم %s. يرجى التوجه لتجديدها فوراً.',
                        $license->investor->name,
                        $license->license_number
                    ),
                    'scheduled_date' => Carbon::now(),
                    'status' => 'pending',
                    'channel' => 'system',
                    'related_license_id' => $license->id,
                ]);
                
                $notificationsSent++;
            }
        }
        
        $this->info("✅ تم إرسال {$notificationsSent} تنبيه بنجاح!");
        
        return Command::SUCCESS;
    }
}
