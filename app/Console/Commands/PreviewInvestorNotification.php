<?php

namespace App\Console\Commands;

use App\Mail\InvestorNotificationMail;
use App\Models\Investor;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PreviewInvestorNotification extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'notifications:preview {investor : رقم المستثمر أو بريده الإلكتروني}';

    /**
     * The console command description.
     */
    protected $description = 'توليد ملف HTML لمعاينة الإيميل الذي سيُرسل لمستثمر محدد';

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

        $notification = $investor->notifications()
            ->where('status', 'pending')
            ->latest()
            ->first();

        if (! $notification) {
            $notification = $notificationService->createImmediateInstallmentReminderForInvestor($investor);
        }

        if (! $notification) {
            $this->warn('لا توجد أقساط مؤهلة لهذا المستثمر لإنشاء إشعار بريد إلكتروني.');
            return self::SUCCESS;
        }

        $mailable = new InvestorNotificationMail($notification);
        $html = $mailable->render();

        $previewPath = sprintf('mail-previews/notification-%d.html', $notification->id);
        $disk = Storage::disk('local');
        $disk->put($previewPath, $html);
        $absolutePath = $disk->path($previewPath);

        $this->info('✅ تم إنشاء ملف المعاينة بنجاح.');
        $this->line('📄 المسار: '.$absolutePath);
        $this->line('بإمكانك فتح الملف في المتصفح لمشاهدة شكل الإيميل.');

        return self::SUCCESS;
    }
}
