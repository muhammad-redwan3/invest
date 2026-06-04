<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendNotificationJob implements ShouldQueue
{
    use Queueable;

    public $notification;

    /**
     * Create a new job instance.
     */
    public function __construct(Notification $notification)
    {
        $this->notification = $notification;
    }

    /**
     * Execute the job.
     */
    public function handle(NotificationService $notificationService): void
    {
        try {
            $notificationService->sendNotification($this->notification);
        } catch (\Exception $e) {
            Log::error('فشل في إرسال الإشعار', [
                'notification_id' => $this->notification->id,
                'error' => $e->getMessage()
            ]);
            
            $this->notification->markAsFailed($e->getMessage());
            throw $e;
        }
    }
}
