<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Investor;

class UpdateCommitmentRatings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'investment:update-ratings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'تحديث تصنيفات الالتزام للمستثمرين';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 جاري تحديث تصنيفات الالتزام...');
        
        $investors = Investor::with('installments')->get();
        $updated = 0;
        
        foreach ($investors as $investor) {
            $paidCount = $investor->installments()->where('status', 'paid')->count();
            $onTimeCount = $investor->installments()->where('is_on_time', true)->count();
            $lateCount = $investor->installments()->where('delay_days', '>', 0)->count();
            $totalDelayDays = $investor->installments()->sum('delay_days');
            
            if ($paidCount > 0) {
                // حساب نسبة الالتزام
                $commitmentPercentage = ($onTimeCount / $paidCount) * 100;
                
                // تحديد التصنيف
                $rating = match(true) {
                    $commitmentPercentage >= 95 => 'excellent',
                    $commitmentPercentage >= 80 => 'good',
                    $commitmentPercentage >= 60 => 'average',
                    $commitmentPercentage >= 40 => 'poor',
                    default => 'very_poor',
                };
                
                // حساب متوسط أيام التأخير
                $averageDelayDays = $paidCount > 0 ? round($totalDelayDays / $paidCount) : 0;
                
                // تحديث المستثمر
                $investor->update([
                    'commitment_percentage' => round($commitmentPercentage, 2),
                    'commitment_rating' => $rating,
                    'paid_installments_count' => $paidCount,
                    'late_installments_count' => $lateCount,
                    'average_delay_days' => $averageDelayDays,
                ]);
                
                $updated++;
            }
        }
        
        $this->info("✅ تم تحديث {$updated} مستثمر بنجاح!");
        
        return Command::SUCCESS;
    }
}
