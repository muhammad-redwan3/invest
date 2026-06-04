<x-filament-panels::page>
    <div class="space-y-6">
        <!-- إحصائيات عامة -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @php
                $statCards = [
                    ['icon' => 'heroicon-o-bell', 'label' => 'إجمالي الإشعارات', 'value' => number_format($totalNotifications), 'bg' => 'bg-primary-600'],
                    ['icon' => 'heroicon-o-clock', 'label' => 'في الانتظار', 'value' => number_format($pendingNotifications), 'bg' => 'bg-warning-600'],
                    ['icon' => 'heroicon-o-check-circle', 'label' => 'تم الإرسال', 'value' => number_format($sentNotifications), 'bg' => 'bg-success-600'],
                    ['icon' => 'heroicon-o-x-circle', 'label' => 'فشل الإرسال', 'value' => number_format($failedNotifications), 'bg' => 'bg-danger-600'],
                ];
            @endphp

            @foreach ($statCards as $card)
                <div class="rounded-xl bg-white dark:bg-gray-900 shadow p-5 border border-gray-200 dark:border-gray-800 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $card['label'] }}</span>
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full text-white {{ $card['bg'] }}">
                            <x-dynamic-component :component="$card['icon']" class="w-5 h-5" />
                        </span>
                    </div>
                    <span class="text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ $card['value'] }}</span>
                </div>
            @endforeach
        </div>

        <!-- إحصائيات حسب القناة -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="rounded-xl bg-white dark:bg-gray-900 shadow border border-gray-200 dark:border-gray-800">
                <div class="p-6 space-y-3">
                    <h3 class="text-lg font-semibold mb-4">الإرسال حسب القناة</h3>
                    <div class="space-y-3 divide-y divide-gray-200 dark:divide-gray-800">
                        <div class="flex items-center justify-between pt-1 pb-3">
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 bg-blue-500 rounded-full"></span>
                                <span class="text-sm text-gray-600 dark:text-gray-300">البريد الإلكتروني</span>
                            </div>
                            <span class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ number_format($emailNotifications) }}</span>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 bg-green-500 rounded-full"></span>
                                <span class="text-sm text-gray-600 dark:text-gray-300">واتساب</span>
                            </div>
                            <span class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ number_format($whatsappNotifications) }}</span>
                        </div>
                        <div class="flex items-center justify-between pt-3">
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 bg-purple-500 rounded-full"></span>
                                <span class="text-sm text-gray-600 dark:text-gray-300">الرسائل النصية</span>
                            </div>
                            <span class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ number_format($smsNotifications) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-xl bg-white dark:bg-gray-900 shadow border border-gray-200 dark:border-gray-800">
                <div class="p-6 space-y-3">
                    <h3 class="text-lg font-semibold mb-4">الإشعارات حسب النوع</h3>
                    <div class="space-y-3 divide-y divide-gray-200 dark:divide-gray-800">
                        <div class="flex items-center justify-between pt-1 pb-3">
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 bg-blue-500 rounded-full"></span>
                                <span class="text-sm text-gray-600 dark:text-gray-300">تذكير بالدفع</span>
                            </div>
                            <span class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ number_format($paymentReminders) }}</span>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 bg-red-500 rounded-full"></span>
                                <span class="text-sm text-gray-600 dark:text-gray-300">تأخير في الدفع</span>
                            </div>
                            <span class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ number_format($latePaymentNotifications) }}</span>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 bg-yellow-500 rounded-full"></span>
                                <span class="text-sm text-gray-600 dark:text-gray-300">تجديد الرخصة</span>
                            </div>
                            <span class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ number_format($licenseRenewalNotifications) }}</span>
                        </div>
                        <div class="flex items-center justify-between pt-3">
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 bg-gray-500 rounded-full"></span>
                                <span class="text-sm text-gray-600 dark:text-gray-300">إشعارات مخصصة</span>
                            </div>
                            <span class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ number_format($customNotifications) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- معلومات النظام -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @php
                $systemCards = [
                    ['icon' => 'heroicon-o-calendar', 'label' => 'مجدولة لليوم', 'value' => number_format($todayScheduled)],
                    ['icon' => 'heroicon-o-user-group', 'label' => 'المستثمرون النشطون', 'value' => number_format($activeInvestors) . '/' . number_format($totalInvestors)],
                    ['icon' => 'heroicon-o-building-office-2', 'label' => 'المدن الصناعية النشطة', 'value' => number_format($activeCities) . '/' . number_format($totalCities)],
                    ['icon' => 'heroicon-o-chart-bar', 'label' => 'معدل النجاح', 'value' => ($totalNotifications > 0 ? number_format(($sentNotifications / $totalNotifications) * 100, 1) : '0') . '%'],
                ];
            @endphp

            @foreach ($systemCards as $card)
                <div class="rounded-xl bg-white dark:bg-gray-900 shadow p-5 border border-gray-200 dark:border-gray-800 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $card['label'] }}</span>
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-800 text-primary-600">
                            <x-dynamic-component :component="$card['icon']" class="w-5 h-5" />
                        </span>
                    </div>
                    <span class="text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ $card['value'] }}</span>
                </div>
            @endforeach
        </div>

        @if($failedNotifications > 0)
        <!-- تنبيه للإشعارات الفاشلة -->
        <div class="rounded-xl border border-amber-400 bg-amber-50 dark:bg-amber-900/20 dark:border-amber-500 p-5">
            <div class="flex items-start gap-3">
                <x-heroicon-o-exclamation-triangle class="w-6 h-6 text-amber-500" />
                <div class="space-y-1">
                    <p class="font-semibold text-amber-700 dark:text-amber-200">تحذير: يوجد {{ number_format($failedNotifications) }} إشعار فاشل</p>
                    <p class="text-sm text-amber-600 dark:text-amber-100">يوجد إشعارات لم يتم إرسالها بنجاح. يرجى مراجعة قائمة الإشعارات للتحقق من الأخطاء.</p>
                </div>
            </div>
        </div>
        @endif

        @if($todayScheduled > 0)
        <!-- معلومات الإشعارات المجدولة لليوم -->
        <div class="rounded-xl border border-blue-400 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-500 p-5">
            <div class="flex items-start gap-3">
                <x-heroicon-o-information-circle class="w-6 h-6 text-blue-500" />
                <div class="space-y-1">
                    <p class="font-semibold text-blue-700 dark:text-blue-200">إشعارات مجدولة لليوم: {{ number_format($todayScheduled) }}</p>
                    <p class="text-sm text-blue-600 dark:text-blue-100">يوجد {{ number_format($todayScheduled) }} إشعار مجدول لإرساله اليوم. سيتم معالجتها تلقائياً حسب الجدولة المحددة.</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</x-filament-panels::page>
