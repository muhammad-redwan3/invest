<?php

namespace App\Http\Controllers;

use App\Jobs\SendNotificationJob;
use App\Models\Investor;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * إرسال إشعار مخصص
     */
    public function sendCustomNotification(Request $request)
    {
        $request->validate([
            'investor_id' => 'required|exists:investors,id',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'channel' => 'required|in:email,whatsapp,sms',
            'scheduled_date' => 'nullable|date'
        ]);

        $notification = Notification::create([
            'investor_id' => $request->investor_id,
            'type' => 'custom',
            'title' => $request->title,
            'message' => $request->message,
            'scheduled_date' => $request->scheduled_date ?? now(),
            'status' => 'pending',
            'channel' => $request->channel,
        ]);

        // إرسال فوري أو جدولة
        if ($request->scheduled_date && $request->scheduled_date > now()) {
            // سيتم إرساله لاحقاً بواسطة الكوماند
            return response()->json([
                'message' => 'تم جدولة الإشعار بنجاح',
                'notification_id' => $notification->id
            ]);
        } else {
            // إرسال فوري
            SendNotificationJob::dispatch($notification);
            return response()->json([
                'message' => 'تم إرسال الإشعار بنجاح',
                'notification_id' => $notification->id
            ]);
        }
    }

    /**
     * إنشاء تذكيرات الأقساط للمستثمر
     */
    public function createPaymentReminders(Request $request, Investor $investor)
    {
        $request->validate([
            'days_before' => 'required|integer|min:1|max:30'
        ]);

        $upcomingInstallments = $investor->installments()
            ->where('status', 'pending')
            ->where('due_date', '>', now())
            ->get();

        $created = 0;
        foreach ($upcomingInstallments as $installment) {
            $notification = $this->notificationService->createPaymentReminderNotification(
                $investor, 
                $installment, 
                $request->days_before
            );
            
            if ($notification) {
                $created++;
            }
        }

        return response()->json([
            'message' => "تم إنشاء {$created} تذكير للأقساط",
            'created_count' => $created
        ]);
    }

    /**
     * معالجة الإشعارات المجدولة يدوياً
     */
    public function processScheduled()
    {
        $results = $this->notificationService->processScheduledNotifications();

        return response()->json([
            'message' => 'تم معالجة الإشعارات المجدولة',
            'results' => $results
        ]);
    }

    /**
     * عرض إشعارات المستثمر
     */
    public function investorNotifications(Investor $investor)
    {
        $notifications = $investor->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($notifications);
    }

    /**
     * إحصائيات الإشعارات
     */
    public function statistics()
    {
        $stats = [
            'total' => Notification::count(),
            'pending' => Notification::where('status', 'pending')->count(),
            'sent' => Notification::where('status', 'sent')->count(),
            'failed' => Notification::where('status', 'failed')->count(),
            'today_scheduled' => Notification::whereDate('scheduled_date', today())->count(),
            'by_channel' => [
                'email' => Notification::where('channel', 'email')->count(),
                'whatsapp' => Notification::where('channel', 'whatsapp')->count(),
                'sms' => Notification::where('channel', 'sms')->count(),
            ],
            'by_type' => [
                'payment_reminder' => Notification::where('type', 'payment_reminder')->count(),
                'late_payment' => Notification::where('type', 'late_payment')->count(),
                'license_renewal' => Notification::where('type', 'license_renewal')->count(),
                'custom' => Notification::where('type', 'custom')->count(),
            ]
        ];

        return response()->json($stats);
    }
}
