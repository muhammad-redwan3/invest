<?php

namespace App\Services;

use App\Models\Investor;
use App\Models\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * إرسال إشعار بالإيميل
     */
    public function sendEmailNotification(Notification $notification)
    {
        try {
            $investor = $notification->investor;
            
            if (!$investor->email) {
                $notification->markAsFailed('لا يوجد إيميل للمستثمر');
                return false;
            }

            $qualityControlEmails = config('investment.notifications.quality_control_emails', []);

            $pendingMail = Mail::to($investor->email);

            if (! empty($qualityControlEmails)) {
                $pendingMail->bcc($qualityControlEmails);
            }

            // إرسال الإيميل
            $pendingMail->send(new \App\Mail\InvestorNotificationMail($notification));
            
            $notification->markAsSent();
            
            Log::info("تم إرسال إيميل بنجاح للمستثمر: {$investor->name}", [
                'investor_id' => $investor->id,
                'notification_id' => $notification->id,
                'email' => $investor->email,
                'quality_control_emails' => $qualityControlEmails,
            ]);
            
            return true;
            
        } catch (\Exception $e) {
            $notification->markAsFailed($e->getMessage());
            
            Log::error("فشل في إرسال الإيميل للمستثمر: {$investor->name}", [
                'investor_id' => $investor->id,
                'notification_id' => $notification->id,
                'error' => $e->getMessage()
            ]);
            
            return false;
        }
    }

    /**
     * إرسال إشعار واتساب (للمستقبل)
     */
    public function sendWhatsAppNotification(Notification $notification)
    {
        // سيتم تطوير هذه الوظيفة لاحقاً
        $notification->markAsFailed('خدمة واتساب غير متاحة حالياً');
        return false;
    }

    /**
     * إرسال إشعار SMS (للمستقبل)
     */
    public function sendSmsNotification(Notification $notification)
    {
        // سيتم تطوير هذه الوظيفة لاحقاً
        $notification->markAsFailed('خدمة SMS غير متاحة حالياً');
        return false;
    }

    /**
     * إرسال إشعار حسب نوع القناة
     */
    public function sendNotification(Notification $notification)
    {
        return match($notification->channel) {
            'email' => $this->sendEmailNotification($notification),
            'whatsapp' => $this->sendWhatsAppNotification($notification),
            'sms' => $this->sendSmsNotification($notification),
            default => false
        };
    }

    /**
     * إنشاء إشعار تذكير بموعد القسط
     */
    public function createPaymentReminderNotification(Investor $investor, $installment, $daysBefore = 7)
    {
        $scheduledDate = $installment->due_date->copy()->subDays($daysBefore);

        if ($scheduledDate->isPast()) {
            $scheduledDate = now();
        }
        
        return Notification::create([
            'investor_id' => $investor->id,
            'type' => 'payment_reminder',
            'title' => 'تذكير بموعد دفع القسط',
            'message' => "عزيزي {$investor->name}، نذكركم بموعد دفع القسط بتاريخ {$installment->due_date->format('Y-m-d')} بقيمة {$installment->amount} ريال.",
            'scheduled_date' => $scheduledDate,
            'status' => 'pending',
            'channel' => 'email',
            'related_installment_id' => $installment->id,
            'days_before' => $daysBefore,
        ]);
    }

    public function createImmediateInstallmentReminderForInvestor(Investor $investor): ?Notification
    {
        $installment = $investor->installments()
            ->whereIn('status', ['pending', 'overdue'])
            ->orderBy('due_date')
            ->first();

        if (! $installment) {
            return null;
        }

        $notification = $this->createPaymentReminderNotification($investor, $installment, 0);
        $notification->message = sprintf(
            'عزيزي %s، لديك قسط رقم %d بقيمة %s ل.س مستحق بتاريخ %s.',
            $investor->name,
            $installment->installment_number,
            number_format($installment->amount, 2),
            $installment->due_date->format('Y-m-d')
        );
        $notification->scheduled_date = now();
        $notification->save();

        return $notification;
    }

    /**
     * إنشاء إشعار بتأخير الدفع
     */
    public function createLatePaymentNotification(Investor $investor, $installment)
    {
        return Notification::create([
            'investor_id' => $investor->id,
            'type' => 'late_payment',
            'title' => 'إشعار تأخير في الدفع',
            'message' => "عزيزي {$investor->name}، لقد تأخر دفع القسط المستحق بتاريخ {$installment->due_date->format('Y-m-d')} بقيمة {$installment->amount} ريال. يرجى المبادرة بالسداد لتجنب الغرامات.",
            'scheduled_date' => now(),
            'status' => 'pending',
            'channel' => 'email',
            'related_installment_id' => $installment->id,
        ]);
    }

    /**
     * إنشاء إشعار بتجديد الرخصة
     */
    public function createLicenseRenewalNotification(Investor $investor, $license, $daysBefore = 30)
    {
        $scheduledDate = $license->expiry_date->copy()->subDays($daysBefore);

        if ($scheduledDate->isPast()) {
            $scheduledDate = now();
        }
        
        return Notification::create([
            'investor_id' => $investor->id,
            'type' => 'license_renewal',
            'title' => 'تذكير بتجديد الرخصة',
            'message' => "عزيزي {$investor->name}، نذكركم بضرورة تجديد الرخصة رقم {$license->license_number} قبل انتهاء صلاحيتها بتاريخ {$license->expiry_date->format('Y-m-d')}.",
            'scheduled_date' => $scheduledDate,
            'status' => 'pending',
            'channel' => 'email',
            'related_license_id' => $license->id,
            'days_before' => $daysBefore,
        ]);
    }

    /**
     * معالجة الإشعارات المجدولة لليوم
     */
    public function processScheduledNotifications()
    {
        $notifications = Notification::scheduledForToday()->get();
        
        $successCount = 0;
        $failureCount = 0;
        
        foreach ($notifications as $notification) {
            if ($this->sendNotification($notification)) {
                $successCount++;
            } else {
                $failureCount++;
            }
        }
        
        Log::info("تم معالجة الإشعارات المجدولة", [
            'total' => $notifications->count(),
            'success' => $successCount,
            'failure' => $failureCount
        ]);
        
        return [
            'total' => $notifications->count(),
            'success' => $successCount,
            'failure' => $failureCount
        ];
    }

    /**
     * إرسال جميع إشعارات المستثمر المعلّقة فوراً
     */
    public function forceSendPendingNotificationsForInvestor(Investor $investor): array
    {
        $notifications = $investor->notifications()
            ->where('status', 'pending')
            ->get();

        $createdNew = false;

        if ($notifications->isEmpty()) {
            if ($created = $this->createImmediateInstallmentReminderForInvestor($investor)) {
                $notifications->push($created->fresh());
                $createdNew = true;
            }
        }

        $total = $notifications->count();
        $success = 0;
        $failure = 0;

        foreach ($notifications as $notification) {
            $notification->scheduled_date = now();
            $notification->save();

            if ($this->sendNotification($notification)) {
                $success++;
            } else {
                $failure++;
            }
        }

        Log::info('تم إرسال الإشعارات المعلقة فوراً', [
            'investor_id' => $investor->id,
            'total' => $total,
            'success' => $success,
            'failure' => $failure,
            'created_fallback_notification' => $createdNew,
        ]);

        return [
            'total' => $total,
            'success' => $success,
            'failure' => $failure,
            'created_fallback_notification' => $createdNew,
        ];
    }
}