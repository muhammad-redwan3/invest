<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NotificationResource\Pages;
use App\Jobs\SendNotificationJob;
use App\Models\Notification;
use App\Models\Investor;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class NotificationResource extends Resource
{
    protected static ?string $model = Notification::class;

    protected static ?string $navigationIcon = 'heroicon-o-bell';
    
    protected static ?string $modelLabel = 'إشعار';
    
    protected static ?string $pluralModelLabel = 'الإشعارات';
    
    protected static ?string $navigationGroup = 'نظام الإشعارات';
    
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات الإشعار')
                    ->schema([
                        Forms\Components\Select::make('investor_id')
                            ->label('المستثمر')
                            ->required()
                            ->relationship('investor', 'name', fn (Builder $query) => static::applyInvestorScope($query))
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('type')
                            ->label('نوع الإشعار')
                            ->required()
                            ->options([
                                'payment_reminder' => 'تذكير بالدفع',
                                'late_payment' => 'تأخير في الدفع', 
                                'license_renewal' => 'تجديد الرخصة',
                                'custom' => 'إشعار مخصص',
                            ])
                            ->live(),
                        Forms\Components\Select::make('channel')
                            ->label('قناة الإرسال')
                            ->required()
                            ->options([
                                'email' => 'البريد الإلكتروني',
                                'whatsapp' => 'واتساب (قيد التطوير)',
                                'sms' => 'رسالة نصية (قيد التطوير)',
                            ])
                            ->default('email'),
                    ])->columns(3),

                Forms\Components\Section::make('محتوى الإشعار')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('العنوان')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\RichEditor::make('message')
                            ->label('نص الرسالة')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('الجدولة والربط')
                    ->schema([
                        Forms\Components\DateTimePicker::make('scheduled_date')
                            ->label('موعد الإرسال')
                            ->default(now())
                            ->required(),
                        Forms\Components\Select::make('related_installment_id')
                            ->label('القسط المرتبط')
                            ->relationship('relatedInstallment', 'installment_number', fn (Builder $query) => static::applyInstallmentScope($query))
                            ->visible(fn (Forms\Get $get): bool => in_array($get('type'), ['payment_reminder', 'late_payment']))
                            ->searchable(),
                        Forms\Components\Select::make('related_license_id')
                            ->label('الرخصة المرتبطة')
                            ->relationship('relatedLicense', 'license_number', fn (Builder $query) => static::applyLicenseScope($query))
                            ->visible(fn (Forms\Get $get): bool => $get('type') === 'license_renewal')
                            ->searchable(),
                        Forms\Components\TextInput::make('days_before')
                            ->label('عدد الأيام قبل التذكير')
                            ->numeric()
                            ->visible(fn (Forms\Get $get): bool => in_array($get('type'), ['payment_reminder', 'license_renewal']))
                            ->default(7),
                    ])->columns(2),

                Forms\Components\Section::make('الحالة')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('حالة الإشعار')
                            ->options([
                                'pending' => 'في الانتظار',
                                'sent' => 'تم الإرسال',
                                'failed' => 'فشل في الإرسال',
                                'read' => 'تم القراءة',
                            ])
                            ->default('pending')
                            ->disabled(fn (?Notification $record) => $record !== null),
                        Forms\Components\DateTimePicker::make('sent_at')
                            ->label('تاريخ الإرسال')
                            ->disabled(),
                        Forms\Components\Textarea::make('error_message')
                            ->label('رسالة الخطأ')
                            ->visible(fn (Forms\Get $get): bool => $get('status') === 'failed')
                            ->disabled()
                            ->rows(3),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('investor.name')
                    ->label('المستثمر')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('العنوان')
                    ->searchable()
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 50) {
                            return null;
                        }
                        return $state;
                    }),
                Tables\Columns\TextColumn::make('type')
                    ->label('النوع')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'payment_reminder' => 'info',
                        'late_payment' => 'danger',
                        'license_renewal' => 'warning',
                        'custom' => 'success',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'payment_reminder' => 'تذكير بالدفع',
                        'late_payment' => 'تأخير في الدفع',
                        'license_renewal' => 'تجديد الرخصة',
                        'custom' => 'إشعار مخصص',
                    }),
                Tables\Columns\TextColumn::make('channel')
                    ->label('قناة الإرسال')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'email' => 'إيميل',
                        'whatsapp' => 'واتساب',
                        'sms' => 'رسالة نصية',
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'sent' => 'success',
                        'failed' => 'danger',
                        'read' => 'info',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'في الانتظار',
                        'sent' => 'تم الإرسال',
                        'failed' => 'فشل',
                        'read' => 'تم القراءة',
                    }),
                Tables\Columns\TextColumn::make('scheduled_date')
                    ->label('موعد الإرسال')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('sent_at')
                    ->label('تم الإرسال في')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->placeholder('لم يرسل بعد'),
                Tables\Columns\TextColumn::make('days_before')
                    ->label('أيام التذكير')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('نوع الإشعار')
                    ->options([
                        'payment_reminder' => 'تذكير بالدفع',
                        'late_payment' => 'تأخير في الدفع',
                        'license_renewal' => 'تجديد الرخصة',
                        'custom' => 'إشعار مخصص',
                    ]),
                Tables\Filters\SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        'pending' => 'في الانتظار',
                        'sent' => 'تم الإرسال',
                        'failed' => 'فشل',
                        'read' => 'تم القراءة',
                    ]),
                Tables\Filters\SelectFilter::make('channel')
                    ->label('قناة الإرسال')
                    ->options([
                        'email' => 'البريد الإلكتروني',
                        'whatsapp' => 'واتساب',
                        'sms' => 'رسالة نصية',
                    ]),
                Tables\Filters\Filter::make('scheduled_today')
                    ->label('مجدولة لليوم')
                    ->query(fn (Builder $query): Builder => $query->whereDate('scheduled_date', today())),
                Tables\Filters\Filter::make('overdue')
                    ->label('متأخرة')
                    ->query(fn (Builder $query): Builder => 
                        $query->where('status', 'pending')
                              ->where('scheduled_date', '<', now())
                    ),
            ])
            ->actions([
                Tables\Actions\Action::make('send_now')
                    ->label('إرسال الآن')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('success')
                    ->visible(fn (Notification $record): bool => static::canSendNotification($record))
                    ->action(function (Notification $record) {
                        SendNotificationJob::dispatch($record);
                        FilamentNotification::make()
                            ->title('تم إرسال الإشعار')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('send_selected')
                        ->label('إرسال المحدد')
                        ->icon('heroicon-o-paper-airplane')
                        ->color('success')
                            ->visible(function () {
                                $user = Auth::user();

                                return $user instanceof User && $user->can('send_notifications');
                            })
                            ->action(function ($records) {
                            $sent = 0;
                            foreach ($records as $record) {
                                    if ($record->status === 'pending' && static::userCanAccessNotification(Auth::user(), $record)) {
                                    SendNotificationJob::dispatch($record);
                                    $sent++;
                                }
                            }
                            FilamentNotification::make()
                                ->title("تم إرسال {$sent} إشعار")
                                ->success()
                                ->send();
                        }),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('لا توجد إشعارات')
            ->emptyStateDescription('ابدأ بإنشاء أول إشعار')
            ->emptyStateIcon('heroicon-o-bell');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNotifications::route('/'),
            'create' => Pages\CreateNotification::route('/create'),
            'edit' => Pages\EditNotification::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return static::applyNotificationScope(
            parent::getEloquentQuery()
                ->withoutGlobalScopes([
                    SoftDeletingScope::class,
                ])
        );
    }

    public static function canCreate(): bool
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->can('send_notifications')) {
            return false;
        }

        if ($user->hasCityRestriction()) {
            return Investor::whereIn('industrial_city_id', $user->accessibleIndustrialCityIds())->exists();
        }

        return true;
    }

    public static function canEdit($record): bool
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->can('send_notifications')) {
            return false;
        }

        if ($user->hasCityRestriction()) {
            return static::userCanAccessNotification($user, $record);
        }

        return true;
    }

    public static function canDelete($record): bool
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->can('send_notifications')) {
            return false;
        }

        if ($user->hasCityRestriction()) {
            return static::userCanAccessNotification($user, $record);
        }

        return true;
    }

    public static function canViewAny(): bool
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->can('view_notifications')) {
            return false;
        }

        if ($user->hasCityRestriction()) {
            return Investor::whereIn('industrial_city_id', $user->accessibleIndustrialCityIds())->exists();
        }

        return true;
    }

    protected static function applyInvestorScope(Builder $query): Builder
    {
        $user = Auth::user();

        if ($user instanceof User && $user->hasCityRestriction()) {
            $query->whereIn(
                $query->getModel()->getTable() . '.industrial_city_id',
                $user->accessibleIndustrialCityIds()
            );
        }

        return $query;
    }

    protected static function applyInstallmentScope(Builder $query): Builder
    {
        $user = Auth::user();

        if ($user instanceof User && $user->hasCityRestriction()) {
            $query->whereHas('investor', function (Builder $builder) use ($user) {
                $builder->whereIn('industrial_city_id', $user->accessibleIndustrialCityIds());
            });
        }

        return $query;
    }

    protected static function applyLicenseScope(Builder $query): Builder
    {
        $user = Auth::user();

        if ($user instanceof User && $user->hasCityRestriction()) {
            $query->whereHas('investor', function (Builder $builder) use ($user) {
                $builder->whereIn('industrial_city_id', $user->accessibleIndustrialCityIds());
            });
        }

        return $query;
    }

    protected static function applyNotificationScope(Builder $query): Builder
    {
        $user = Auth::user();

        if ($user instanceof User && $user->hasCityRestriction()) {
            $query->whereHas('investor', function (Builder $builder) use ($user) {
                $builder->whereIn('industrial_city_id', $user->accessibleIndustrialCityIds());
            });
        }

        return $query;
    }

    protected static function canSendNotification(Notification $record): bool
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->can('send_notifications')) {
            return false;
        }

        if ($record->status !== 'pending') {
            return false;
        }

        if ($user->hasCityRestriction()) {
            return static::userCanAccessNotification($user, $record);
        }

        return true;
    }

    protected static function userCanAccessNotification(?User $user, Notification $record): bool
    {
        if (! $user instanceof User) {
            return false;
        }

        if (! $user->hasCityRestriction()) {
            return true;
        }

        $cityId = optional($record->investor)->industrial_city_id;

        return $cityId && in_array($cityId, $user->accessibleIndustrialCityIds());
    }
}
