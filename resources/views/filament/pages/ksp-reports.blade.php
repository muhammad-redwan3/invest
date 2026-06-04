<x-filament-panels::page>
    
    {{-- فلتر التاريخ --}}
    <div class="mb-6">
        <form wire:submit="generateReport">
            {{ $this->form }}
            
            <div class="mt-4">
                <x-filament::button type="submit" size="lg" icon="heroicon-o-arrow-path">
                    تحديث التقرير
                </x-filament::button>
            </div>
        </form>
    </div>

    {{-- المؤشرات الرئيسية الأربعة --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        
        {{-- إجمالي المستثمرين --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <div class="p-2 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                    <x-heroicon-o-user-group class="w-6 h-6 text-blue-600" />
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($reportData['investors']['total'] ?? 0) }}
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">إجمالي المستثمرين</p>
                </div>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="flex items-center gap-1 text-green-600">
                    <x-heroicon-s-arrow-trending-up class="w-3 h-3" />
                    +{{ $reportData['investors']['new_in_period'] ?? 0 }}
                </span>
                <span class="text-gray-500">مستثمر جديد</span>
            </div>
        </div>

        {{-- إجمالي الرخص --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <div class="p-2 bg-purple-50 dark:bg-purple-900/20 rounded-lg">
                    <x-heroicon-o-document-check class="w-6 h-6 text-purple-600" />
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($reportData['licenses']['total'] ?? 0) }}
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">إجمالي الرخص</p>
                </div>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="flex items-center gap-1 text-amber-600">
                    <x-heroicon-s-exclamation-triangle class="w-3 h-3" />
                    {{ $reportData['licenses']['expiring_soon'] ?? 0 }}
                </span>
                <span class="text-gray-500">تنتهي قريباً</span>
            </div>
        </div>

        {{-- نسبة التحصيل --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <div class="p-2 bg-green-50 dark:bg-green-900/20 rounded-lg">
                    <x-heroicon-o-chart-pie class="w-6 h-6 text-green-600" />
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($reportData['financial']['collection_rate'] ?? 0, 1) }}%
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">نسبة التحصيل</p>
                </div>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="text-gray-500">
                    {{ number_format($reportData['installments']['paid'] ?? 0) }} / {{ number_format($reportData['installments']['in_period'] ?? 0) }}
                </span>
                <span class="text-gray-500">قسط مدفوع</span>
            </div>
        </div>

        {{-- إجمالي الإيرادات --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <div class="p-2 bg-emerald-50 dark:bg-emerald-900/20 rounded-lg">
                    <x-heroicon-o-banknotes class="w-6 h-6 text-emerald-600" />
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($reportData['financial']['total_revenue'] ?? 0) }}
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">إجمالي الإيرادات</p>
                </div>
            </div>
            <div class="flex items-center gap-2 text-xs text-gray-500">
                صافي: {{ number_format($reportData['financial']['net_revenue'] ?? 0) }} ل.س
            </div>
        </div>

    </div>

    {{-- القسم الثاني: التفاصيل --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
        
        {{-- حالة المستثمرين --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-4 py-3 bg-gradient-to-r from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-900/10 border-b border-gray-200 dark:border-gray-700">
                <h3 class="font-semibold text-sm text-gray-900 dark:text-white flex items-center gap-2">
                    <x-heroicon-o-user-group class="w-4 h-4" />
                    حالة المستثمرين
                </h3>
            </div>
            <div class="p-4 space-y-2">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600 dark:text-gray-400">نشط</span>
                    <span class="text-sm font-bold text-green-600">{{ $reportData['investors']['active'] ?? 0 }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600 dark:text-gray-400">موقوف</span>
                    <span class="text-sm font-bold text-red-600">{{ $reportData['investors']['suspended'] ?? 0 }}</span>
                </div>
                <hr class="border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600 dark:text-gray-400">ملتزم</span>
                    <span class="text-sm font-bold text-green-600">{{ $reportData['investors']['committed'] ?? 0 }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600 dark:text-gray-400">ملتزم جزئياً</span>
                    <span class="text-sm font-bold text-amber-600">{{ $reportData['investors']['partially_committed'] ?? 0 }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600 dark:text-gray-400">غير ملتزم</span>
                    <span class="text-sm font-bold text-red-600">{{ $reportData['investors']['not_committed'] ?? 0 }}</span>
                </div>
            </div>
        </div>

        {{-- حالة الأقساط --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-4 py-3 bg-gradient-to-r from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-900/10 border-b border-gray-200 dark:border-gray-700">
                <h3 class="font-semibold text-sm text-gray-900 dark:text-white flex items-center gap-2">
                    <x-heroicon-o-clipboard-document-list class="w-4 h-4" />
                    حالة الأقساط
                </h3>
            </div>
            <div class="p-4 space-y-2">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600 dark:text-gray-400">مدفوعة</span>
                    <span class="text-sm font-bold text-green-600">{{ $reportData['installments']['paid'] ?? 0 }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600 dark:text-gray-400">معلقة</span>
                    <span class="text-sm font-bold text-amber-600">{{ $reportData['installments']['pending'] ?? 0 }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600 dark:text-gray-400">متأخرة</span>
                    <span class="text-sm font-bold text-red-600">{{ $reportData['installments']['overdue'] ?? 0 }}</span>
                </div>
                <hr class="border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center p-2 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                    <span class="text-xs font-medium text-gray-900 dark:text-white">نسبة الالتزام</span>
                    <span class="text-sm font-bold text-blue-600">{{ number_format($reportData['commitment']['overall_percentage'] ?? 0, 1) }}%</span>
                </div>
            </div>
        </div>

        {{-- التفاصيل المالية --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-4 py-3 bg-gradient-to-r from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-900/10 border-b border-gray-200 dark:border-gray-700">
                <h3 class="font-semibold text-sm text-gray-900 dark:text-white flex items-center gap-2">
                    <x-heroicon-o-currency-dollar class="w-4 h-4" />
                    التفاصيل المالية
                </h3>
            </div>
            <div class="p-4 space-y-2">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600 dark:text-gray-400">المتوقعة</span>
                    <span class="text-sm font-bold">{{ number_format($reportData['financial']['expected_revenue'] ?? 0) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600 dark:text-gray-400">المحصلة</span>
                    <span class="text-sm font-bold text-green-600">{{ number_format($reportData['financial']['total_revenue'] ?? 0) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600 dark:text-gray-400">الغرامات</span>
                    <span class="text-sm font-bold text-amber-600">+{{ number_format($reportData['financial']['late_fees_collected'] ?? 0) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600 dark:text-gray-400">الخصومات</span>
                    <span class="text-sm font-bold text-red-600">-{{ number_format($reportData['financial']['discounts_given'] ?? 0) }}</span>
                </div>
                <hr class="border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center p-2 bg-green-50 dark:bg-green-900/20 rounded-lg">
                    <span class="text-xs font-medium text-gray-900 dark:text-white">الصافي</span>
                    <span class="text-sm font-bold text-green-600">{{ number_format($reportData['financial']['net_revenue'] ?? 0) }}</span>
                </div>
            </div>
        </div>

    </div>

    {{-- جدول أعلى المستثمرين --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden mb-6">
        <div class="px-6 py-4 bg-gradient-to-r from-yellow-50 to-amber-50 dark:from-yellow-900/20 dark:to-amber-900/10 border-b border-gray-200 dark:border-gray-700">
            <h3 class="font-bold text-base text-gray-900 dark:text-white flex items-center gap-2">
                <x-heroicon-o-trophy class="w-5 h-5 text-yellow-600" />
                أعلى 10 مستثمرين
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-900">
                    <tr>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 dark:text-gray-400">#</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 dark:text-gray-400">اسم المستثمر</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 dark:text-gray-400">نوع المشروع</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 dark:text-gray-400">عدد المدفوعات</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 dark:text-gray-400">إجمالي المبلغ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 dark:text-gray-400">التقييم</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($reportData['top_investors'] ?? [] as $index => $investor)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                        <td class="px-4 py-3 whitespace-nowrap">
                            @if($index < 3)
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-bold
                                    {{ $index === 0 ? 'bg-yellow-100 text-yellow-700' : ($index === 1 ? 'bg-gray-200 text-gray-700' : 'bg-orange-100 text-orange-700') }}">
                                    {{ $index + 1 }}
                                </span>
                            @else
                                <span class="text-sm text-gray-600">{{ $index + 1 }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">{{ $investor->name }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-xs text-gray-600">{{ $investor->project_type }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-center">{{ $investor->payments_count }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-bold text-green-600">
                            {{ number_format($investor->payments_sum_amount ?? 0) }} ل.س
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                {{ $investor->commitment_rating === 'ملتزم' ? 'bg-green-100 text-green-700' : 
                                   ($investor->commitment_rating === 'ملتزم جزئياً' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                {{ $investor->commitment_rating ?? 'غير محدد' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">
                            لا توجد بيانات للفترة المحددة
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- القسم الأخير: تفاصيل إضافية --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
        
        {{-- توزيع المشاريع --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/10 border-b border-gray-200 dark:border-gray-700">
                <h3 class="font-bold text-base text-gray-900 dark:text-white flex items-center gap-2">
                    <x-heroicon-o-building-office-2 class="w-5 h-5 text-indigo-600" />
                    توزيع المشاريع حسب النوع
                </h3>
            </div>
            <div class="p-4">
                <div class="space-y-3">
                    @foreach($reportData['project_types'] ?? [] as $type)
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                        <span class="text-sm font-medium">{{ $type->project_type }}</span>
                        <span class="px-3 py-1 bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 rounded-full text-sm font-bold">
                            {{ $type->count }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- طرق الدفع --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-teal-50 to-cyan-50 dark:from-teal-900/20 dark:to-cyan-900/10 border-b border-gray-200 dark:border-gray-700">
                <h3 class="font-bold text-base text-gray-900 dark:text-white flex items-center gap-2">
                    <x-heroicon-o-credit-card class="w-5 h-5 text-teal-600" />
                    توزيع طرق الدفع
                </h3>
            </div>
            <div class="p-4">
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-green-50 dark:bg-green-900/20 rounded-lg">
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-banknotes class="w-5 h-5 text-green-600" />
                            <span class="text-sm font-medium">مدفوعات نقدية</span>
                        </div>
                        <span class="px-3 py-1 bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 rounded-full text-sm font-bold">
                            {{ $reportData['payments']['cash_payments'] ?? 0 }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-building-library class="w-5 h-5 text-blue-600" />
                            <span class="text-sm font-medium">تحويلات بنكية</span>
                        </div>
                        <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 rounded-full text-sm font-bold">
                            {{ $reportData['payments']['bank_payments'] ?? 0 }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-purple-50 dark:bg-purple-900/20 rounded-lg">
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-document-text class="w-5 h-5 text-purple-600" />
                            <span class="text-sm font-medium">شيكات</span>
                        </div>
                        <span class="px-3 py-1 bg-purple-100 dark:bg-purple-900 text-purple-700 dark:text-purple-300 rounded-full text-sm font-bold">
                            {{ $reportData['payments']['check_payments'] ?? 0 }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- المدفوعات الشهرية --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-rose-50 to-pink-50 dark:from-rose-900/20 dark:to-pink-900/10 border-b border-gray-200 dark:border-gray-700">
            <h3 class="font-bold text-base text-gray-900 dark:text-white flex items-center gap-2">
                <x-heroicon-o-chart-bar class="w-5 h-5 text-rose-600" />
                المدفوعات الشهرية
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-900">
                    <tr>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 dark:text-gray-400">الشهر</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 dark:text-gray-400">عدد المدفوعات</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 dark:text-gray-400">إجمالي المبلغ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($reportData['monthly_payments'] ?? [] as $month)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">{{ $month->month }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-center">{{ number_format($month->count) }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-bold text-green-600">
                            {{ number_format($month->total) }} ل.س
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-sm text-gray-500">
                            لا توجد مدفوعات للفترة المحددة
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-filament-panels::page>
