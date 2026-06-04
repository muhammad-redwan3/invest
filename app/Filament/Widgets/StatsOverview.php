<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Investor;
use App\Models\Installment;
use App\Models\Payment;
use App\Models\License;
use Carbon\Carbon;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalInvestors = Investor::count();
        $activeInvestors = Investor::active()->count();
        
        $totalInstallments = Installment::count();
        $paidInstallments = Installment::paid()->count();
        $overdueInstallments = Installment::overdue()->count();
        $dueSoonInstallments = Installment::dueSoon(7)->count();
        
        $totalPaid = Payment::sum('amount');
        $thisMonthPaid = Payment::whereMonth('payment_date', Carbon::now()->month)
                               ->whereYear('payment_date', Carbon::now()->year)
                               ->sum('amount');
        
        $totalRemaining = Installment::where('status', '!=', 'paid')->sum('remaining_amount');
        
        $expiringSoonLicenses = License::expiringSoon(30)->count();
        
        $excellentInvestors = Investor::excellentRating()->count();
        $poorInvestors = Investor::poorRating()->count();
        
        return [
            Stat::make('إجمالي المستثمرين', $totalInvestors)
                ->description($activeInvestors . ' مستثمر نشط')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary')
                ->chart([7, 12, 15, 18, 22, 25, $totalInvestors]),
                
            Stat::make('الأقساط المتأخرة', $overdueInstallments)
                ->description($dueSoonInstallments . ' قسط مستحق قريباً')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
                
            Stat::make('المبالغ المحصلة', number_format($totalPaid, 0) . ' ل.س')
                ->description('هذا الشهر: ' . number_format($thisMonthPaid, 0) . ' ل.س')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success')
                ->chart([1000, 1500, 2000, 2500, 3000, $thisMonthPaid / 1000]),
                
            Stat::make('المبالغ المتبقية', number_format($totalRemaining, 0) . ' ل.س')
                ->description($paidInstallments . '/' . $totalInstallments . ' قسط مدفوع')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),
                
            Stat::make('الرخص القريبة من الانتهاء', $expiringSoonLicenses)
                ->description('خلال 30 يوم القادمة')
                ->descriptionIcon('heroicon-m-document-text')
                ->color($expiringSoonLicenses > 0 ? 'warning' : 'success'),
                
            Stat::make('المستثمرون الممتازون', $excellentInvestors)
                ->description($poorInvestors . ' مستثمر ضعيف')
                ->descriptionIcon('heroicon-m-star')
                ->color($poorInvestors > 0 ? 'warning' : 'success'),
        ];
    }
}
