<?php

namespace App\Filament\Resources\InvestorResource\RelationManagers;

use App\Jobs\SendNotificationJob;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NotificationsRelationManager extends RelationManager
{
    protected static string $relationship = 'notifications';
    
    protected static ?string $title = 'إشعارات المستثمر';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('type')
                    ->label('نوع الإشعار')
                    ->required()
                    ->options([
                        'payment_reminder' => 'تذكير بالدفع',
                        'late_payment' => 'تأخير في الدفع', 
                        'license_renewal' => 'تجديد الرخصة',
                        'custom' => 'إشعار مخصص',
                    ]),
                Forms\Components\TextInput::make('title')
                    ->label('العنوان')
                    ->required()
                    ->maxLength(255),
                Forms\Components\RichEditor::make('message')
                    ->label('نص الرسالة')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\Select::make('channel')
                    ->label('قناة الإرسال')
                    ->required()
                    ->options([
                        'email' => 'البريد الإلكتروني',
                        'whatsapp' => 'واتساب',
                        'sms' => 'رسالة نصية',
                    ])
                    ->default('email'),
                Forms\Components\DateTimePicker::make('scheduled_date')
                    ->label('موعد الإرسال')
                    ->default(now())
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('العنوان')
                    ->searchable()
                    ->limit(40),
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
                Tables\Columns\TextColumn::make('channel')
                    ->label('القناة')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'email' => 'إيميل',
                        'whatsapp' => 'واتساب',
                        'sms' => 'رسالة نصية',
                    }),
                Tables\Columns\TextColumn::make('scheduled_date')
                    ->label('موعد الإرسال')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('sent_at')
                    ->label('تم الإرسال في')
                    ->dateTime('Y-m-d H:i')
                    ->placeholder('لم يرسل بعد'),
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
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('إرسال إشعار جديد')
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['status'] = 'pending';
                        return $data;
                    })
                    ->after(function ($record) {
                        // إرسال الإشعار تلقائياً إذا كان موعد الإرسال الآن أو قد مضى
                        if ($record->scheduled_date <= now()) {
                            SendNotificationJob::dispatch($record);
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('send_now')
                    ->label('إرسال الآن')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('success')
                    ->visible(fn ($record): bool => $record->status === 'pending')
                    ->action(function ($record) {
                        SendNotificationJob::dispatch($record);
                        FilamentNotification::make()
                            ->title('تم إرسال الإشعار')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\EditAction::make()
                    ->label('تعديل'),
                Tables\Actions\DeleteAction::make()
                    ->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('send_selected')
                        ->label('إرسال المحدد')
                        ->icon('heroicon-o-paper-airplane')
                        ->color('success')
                        ->action(function ($records) {
                            $sent = 0;
                            foreach ($records as $record) {
                                if ($record->status === 'pending') {
                                    SendNotificationJob::dispatch($record);
                                    $sent++;
                                }
                            }
                            FilamentNotification::make()
                                ->title("تم إرسال {$sent} إشعار")
                                ->success()
                                ->send();
                        }),
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('حذف المحدد'),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('لا توجد إشعارات لهذا المستثمر')
            ->emptyStateDescription('ابدأ بإرسال أول إشعار');
    }
}
