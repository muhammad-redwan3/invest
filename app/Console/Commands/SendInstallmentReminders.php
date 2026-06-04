<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Installment;
use App\Models\Notification;
use Carbon\Carbon;

class SendInstallmentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'investment:installment-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'إرسال تذكيرات بالأقساط المستحقة';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 جاري فحص الأقساط المستحقة...');
        
        $reminderDays = config('investment.notifications.installment_reminder_days', [7, 3, 1]);
        $notificationsSent = 0;
        
        foreach ($reminderDays as $days) {
            $targetDate = Carbon::now()->addDays($days)->format('Y-m-d');
            
            $installments = Installment::where('status', 'pending')
                ->whereDate('due_date', $targetDate)
                ->with('investor')
                ->get();
            
            foreach ($installments as $installment) {
                // التحقق من عدم وجود تنبيه مماثل
                $existingNotification = Notification::where('investor_id', $installment->investor_id)
                    ->where('type', 'installment_reminder')
                    ->where('related_installment_id', $installment->id)
                    ->where('days_before', $days)
                    ->where('status', '!=', 'failed')
                    ->exists();
                
                if (!$existingNotification) {
                    Notification::create([
                        'investor_id' => $installment->investor_id,
                        'type' => 'installment_reminder',
                        'title' => 'تذكير بقسط مستحق',
                        'message' => sprintf(
                            'عزيزي %s، لديك قسط رقم %d بقيمة %s ل.س مستحق بتاريخ %s (بعد %d أيام).',
                            $installment->investor->name,
                            $installment->installment_number,
                            number_format($installment->amount, 2),
                            $installment->due_date->format('Y-m-d'),
                            $days
                        ),
                        'scheduled_date' => Carbon::now(),
                        'status' => 'pending',
                        'channel' => 'system',
                        'related_installment_id' => $installment->id,
                        'days_before' => $days,
                    ]);
                    
                    $notificationsSent++;
                }
            }
        }
        
        // فحص الأقساط المتأخرة
        $overdueInstallments = Installment::where('status', 'pending')
            ->where('due_date', '<', Carbon::now())
            ->with('investor')
            ->get();
        
        foreach ($overdueInstallments as $installment) {
            // تحديث حالة القسط
            if ($installment->status !== 'overdue') {
                $installment->update(['status' => 'overdue']);
            }
            
            // إرسال تنبيه بالتأخر
            $existingNotification = Notification::where('investor_id', $installment->investor_id)
                ->where('type', 'installment_overdue')
                ->where('related_installment_id', $installment->id)
                ->whereDate('created_at', Carbon::today())
                ->exists();
            
            if (!$existingNotification) {
                $delayDays = Carbon::now()->diffInDays($installment->due_date);
                
                Notification::create([
                    'investor_id' => $installment->investor_id,
                    'type' => 'installment_overdue',
                    'title' => '⚠️ تنبيه: قسط متأخر',
                    'message' => sprintf(
                        'عزيزي %s، القسط رقم %d بقيمة %s ل.س متأخر منذ %d يوم. يرجى المسارعة بالدفع.',
                        $installment->investor->name,
                        $installment->installment_number,
                        number_format($installment->amount, 2),
                        $delayDays
                    ),
                    'scheduled_date' => Carbon::now(),
                    'status' => 'pending',
                    'channel' => 'system',
                    'related_installment_id' => $installment->id,
                ]);
                
                $notificationsSent++;
            }
        }
        
        $this->info("✅ تم إرسال {$notificationsSent} تنبيه بنجاح!");
        
        return Command::SUCCESS;
    }
}
