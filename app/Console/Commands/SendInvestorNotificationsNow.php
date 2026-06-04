<?php

namespace App\Console\Commands;

use App\Models\Investor;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendInvestorNotificationsNow extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'notifications:send-now {investor : رقم المستثمر أو بريده الإلكتروني}';

    /**
     * The console command description.
     */
    protected $description = 'إرسال جميع الإشعارات المعلقة لمستثمر محدد فوراً';

    /**
     * Execute the console command.
     */
    public function handle(NotificationService $notificationService): int
    {
        $identifier = $this->argument('investor');

        $investor = Investor::query()
            ->when(is_numeric($identifier), function ($query) use ($identifier) {
                $query->where('id', $identifier);
            }, function ($query) use ($identifier) {
                $query->where('email', $identifier);
            })
            ->first();

        if (! $investor) {
            $this->error('لم يتم العثور على المستثمر المحدد. استخدم رقم التعريف أو البريد الإلكتروني.');
            return self::FAILURE;
        }

        $summary = $notificationService->forceSendPendingNotificationsForInvestor($investor);

        if ($summary['created_fallback_notification']) {
            $this->comment('ℹ️ لم يتم العثور على إشعارات معلقة، تم إنشاء تذكير بالقسط الأقرب وإرساله فوراً.');
        }

        $this->info("تمت معالجة {$summary['total']} إشعار/إشعارات للمستثمر {$investor->name}.");
        $this->line("✅ ناجحة: {$summary['success']}");
        $this->line("⚠️ فاشلة: {$summary['failure']}");

        if (! $summary['total']) {
            $this->warn('لم يتم العثور على أقساط مؤهلة لإرسال إشعارات بريدية.');
        }

        return self::SUCCESS;
    }
}
