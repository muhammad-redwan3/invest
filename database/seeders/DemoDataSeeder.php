<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Investor;
use App\Models\License;
use App\Models\Installment;
use App\Models\Payment;
use App\Models\IndustrialCity;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🔄 جاري إنشاء بيانات تجريبية...');

        $cities = IndustrialCity::all();

        if ($cities->isEmpty()) {
            $this->command->warn('⚠️ لا توجد مدن صناعية في قاعدة البيانات، يرجى تشغيل IndustrialCitySeeder أولاً.');
            return;
        }
        
        // إنشاء 10 مستثمرين
        $projectTypes = ['صناعي', 'حرفي', 'خدمي'];
        $projectStatuses = ['approved', 'under_construction', 'operational'];
        $licenseTypes = ['industrial', 'crafts', 'services'];
        $projectSizes = ['small', 'medium', 'large'];
        $paymentMethods = ['cash', 'bank_transfer', 'check'];
    $plotStatuses = ['reserved', 'allocated', 'under_construction', 'operational', 'suspended'];

        for ($i = 1; $i <= 10; $i++) {
            $city = $cities[($i - 1) % $cities->count()];
            $allocatedArea = rand(5000, 25000);

            $investor = Investor::create([
                'name' => 'مستثمر رقم ' . $i,
                'national_id' => '0' . str_pad($i, 10, '0', STR_PAD_LEFT),
                'phone' => '0999' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'email' => 'investor' . $i . '@example.sy',
                'address' => $city->address,
                'company_name' => 'شركة الاستثمار ' . $i,
                'project_type' => $projectTypes[array_rand($projectTypes)],
                'project_status' => $projectStatuses[array_rand($projectStatuses)],
                'total_investment_amount' => rand(5000000, 20000000),
                'installment_amount' => rand(100000, 500000),
                'total_installments' => 20,
                'contract_date' => Carbon::now()->subMonths(rand(6, 24)),
                'first_installment_date' => Carbon::now()->subMonths(rand(5, 20)),
                'payment_frequency' => 'monthly',
                'late_fee_percentage' => 2.00,
                'early_payment_discount' => 5.00,
                'is_active' => true,
                'industrial_city_id' => $city->id,
                'allocated_area' => $allocatedArea,
                'plot_number' => 'PLT-' . $city->code . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'plot_status' => $plotStatuses[array_rand($plotStatuses)],
            ]);
            
            // إنشاء رخصة للمستثمر
            $license = License::create([
                'investor_id' => $investor->id,
                'license_number' => 'LIC-' . date('Y') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'license_type' => $licenseTypes[array_rand($licenseTypes)],
                'duration_type' => 'renewable',
                'project_size' => $projectSizes[array_rand($projectSizes)],
                'issue_date' => Carbon::now()->subMonths(rand(6, 24)),
                'expiry_date' => Carbon::now()->addMonths(rand(3, 18)),
                'renewal_period_months' => 12,
                'status' => 'active',
                'requires_building_permit' => rand(0, 1),
                'requires_environmental_permit' => rand(0, 1),
                'requires_safety_permit' => rand(0, 1),
            ]);
            
            // إنشاء 20 قسط للمستثمر
            for ($j = 1; $j <= 20; $j++) {
                $dueDate = $investor->first_installment_date->copy()->addMonths($j - 1);
                $isPaid = $j <= rand(5, 15); // بعض الأقساط مدفوعة
                
                $installment = Installment::create([
                    'investor_id' => $investor->id,
                    'installment_number' => $j,
                    'amount' => $investor->installment_amount,
                    'due_date' => $dueDate,
                    'paid_date' => $isPaid ? $dueDate->copy()->addDays(rand(-5, 10)) : null,
                    'status' => $isPaid ? 'paid' : ($dueDate->isPast() ? 'overdue' : 'pending'),
                    'delay_days' => 0,
                    'late_fee' => 0,
                    'discount' => 0,
                    'paid_amount' => $isPaid ? $investor->installment_amount : 0,
                    'remaining_amount' => $isPaid ? 0 : $investor->installment_amount,
                    'is_on_time' => false,
                ]);
                
                // إذا كان القسط مدفوع، إنشاء سجل دفع
                if ($isPaid) {
                    $paymentDate = $installment->paid_date;
                    $isOnTime = $paymentDate->lte($dueDate);
                    
                    if ($isOnTime) {
                        // خصم للدفع المبكر
                        $discount = $investor->installment_amount * $investor->early_payment_discount / 100;
                        $installment->discount = $discount;
                        $installment->is_on_time = true;
                    } else {
                        // غرامة تأخير
                        $delayDays = $paymentDate->diffInDays($dueDate);
                        $installment->delay_days = $delayDays;
                        $lateFee = ($investor->installment_amount * $investor->late_fee_percentage / 100) * ceil($delayDays / 30);
                        $installment->late_fee = $lateFee;
                    }
                    
                    $installment->save();
                    
                    Payment::create([
                        'investor_id' => $investor->id,
                        'installment_id' => $installment->id,
                        'receipt_number' => 'RCP-' . date('Y') . '-' . str_pad(($i * 20 + $j), 6, '0', STR_PAD_LEFT),
                        'amount' => $investor->installment_amount - $installment->discount + $installment->late_fee,
                        'payment_date' => $paymentDate,
                        'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                        'received_by' => 1, // Admin
                    ]);
                }
            }
            
            // تحديث تصنيف المستثمر
            $investor->updateCommitmentRating();
        }

        // تحديث المساحات المتاحة/المشغولة في كل مدينة
        foreach ($cities as $city) {
            $city->updateOccupiedArea();
        }
        
        $this->command->info('✅ تم إنشاء البيانات التجريبية بنجاح!');
        $this->command->info('📊 10 مستثمرين');
        $this->command->info('📄 10 رخص');
        $this->command->info('💰 200 قسط');
    }
}
