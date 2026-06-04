<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Filament\Resources\PaymentResource\RelationManagers;
use App\Models\Payment;
use App\Models\User;
use App\Models\Investor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    
    protected static ?string $navigationLabel = 'الدفعات';
    
    protected static ?string $modelLabel = 'دفعة';
    
    protected static ?string $pluralModelLabel = 'الدفعات';
    
    protected static ?string $navigationGroup = 'إدارة الاستثمار';
    
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات الدفع')
                    ->description('البيانات الأساسية للدفعة')
                    ->icon('heroicon-o-credit-card')
                    ->schema([
                        Forms\Components\Select::make('investor_id')
                            ->label('المستثمر')
                            ->relationship('investor', 'name', fn (Builder $query) => static::applyInvestorScope($query))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->reactive()
                            ->columnSpan(1),
                        Forms\Components\Select::make('installment_id')
                            ->label('القسط')
                            ->relationship('installment', 'installment_number', fn (Builder $query) => static::applyInstallmentScope($query))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('receipt_number')
                            ->label('رقم الإيصال')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->default(fn () => Payment::generateReceiptNumber())
                            ->maxLength(255)
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('amount')
                            ->label('المبلغ المدفوع')
                            ->required()
                            ->numeric()
                            ->prefix('ل.س')
                            ->columnSpan(1),
                        Forms\Components\DatePicker::make('payment_date')
                            ->label('تاريخ الدفع')
                            ->required()
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->default(now())
                            ->columnSpan(1),
                        Forms\Components\Select::make('payment_method')
                            ->label('طريقة الدفع')
                            ->options([
                                'cash' => 'نقدي',
                                'bank_transfer' => 'تحويل بنكي',
                                'check' => 'شيك',
                                'online' => 'دفع إلكتروني',
                                'other' => 'أخرى',
                            ])
                            ->required()
                            ->native(false)
                            ->default('cash')
                            ->columnSpan(1),
                    ])->columns(2),
                    
                Forms\Components\Section::make('تفاصيل المعاملة')
                    ->description('معلومات المعاملة البنكية')
                    ->icon('heroicon-o-building-library')
                    ->schema([
                        Forms\Components\TextInput::make('transaction_reference')
                            ->label('رقم المعاملة/الشيك')
                            ->maxLength(255)
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('bank_name')
                            ->label('اسم البنك')
                            ->maxLength(255)
                            ->columnSpan(1),
                        Forms\Components\Select::make('received_by')
                            ->label('استلمه الموظف')
                            ->relationship('receivedBy', 'name')
                            ->searchable()
                            ->preload()
                            ->default(Auth::id())
                            ->columnSpan(2),
                    ])->columns(2)->collapsible(),
                    
                Forms\Components\Section::make('ملاحظات')
                    ->icon('heroicon-o-chat-bubble-bottom-center-text')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('investor.name')
                    ->label('المستثمر')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-user'),
                Tables\Columns\TextColumn::make('installment.installment_number')
                    ->label('رقم القسط')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('receipt_number')
                    ->label('رقم الإيصال')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-o-document-text')
                    ->color('primary'),
                Tables\Columns\TextColumn::make('amount')
                    ->label('المبلغ')
                    ->money('SYP')
                    ->sortable()
                    ->weight('bold')
                    ->color('success'),
                Tables\Columns\TextColumn::make('payment_date')
                    ->label('تاريخ الدفع')
                    ->date('Y-m-d')
                    ->sortable()
                    ->icon('heroicon-o-calendar'),
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('طريقة الدفع')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'cash' => '💵 نقدي',
                        'bank_transfer' => '🏦 تحويل بنكي',
                        'check' => '📝 شيك',
                        'online' => '💳 دفع إلكتروني',
                        'other' => 'أخرى',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'cash' => 'success',
                        'bank_transfer' => 'info',
                        'check' => 'warning',
                        'online' => 'primary',
                        'other' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('transaction_reference')
                    ->label('رقم المعاملة')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('bank_name')
                    ->label('اسم البنك')
                    ->searchable()
                    ->icon('heroicon-o-building-library')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('receivedBy.name')
                    ->label('استلمه')
                    ->searchable()
                    ->icon('heroicon-o-user-circle')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('payment_method')
                    ->label('طريقة الدفع')
                    ->options([
                        'cash' => 'نقدي',
                        'bank_transfer' => 'تحويل بنكي',
                        'check' => 'شيك',
                        'online' => 'دفع إلكتروني',
                        'other' => 'أخرى',
                    ]),
                Tables\Filters\SelectFilter::make('received_by')
                    ->label('استلمه الموظف')
                    ->relationship('receivedBy', 'name'),
                Tables\Filters\Filter::make('payment_date')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('من تاريخ'),
                        Forms\Components\DatePicker::make('until')
                            ->label('إلى تاريخ'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('payment_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('payment_date', '<=', $date),
                            );
                    }),
                Tables\Filters\TrashedFilter::make()
                    ->label('المحذوفة'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('عرض'),
                Tables\Actions\EditAction::make()
                    ->label('تعديل'),
                Tables\Actions\DeleteAction::make()
                    ->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('حذف المحدد'),
                    Tables\Actions\ForceDeleteBulkAction::make()
                        ->label('حذف نهائي'),
                    Tables\Actions\RestoreBulkAction::make()
                        ->label('استعادة'),
                ]),
            ])
            ->emptyStateHeading('لا توجد دفعات')
            ->emptyStateDescription('ابدأ بإضافة دفعة جديدة')
            ->emptyStateIcon('heroicon-o-credit-card');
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
            'index' => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'edit' => Pages\EditPayment::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return static::applyPaymentScope(
            parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])
        );
    }

    public static function canCreate(): bool
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->can('create_payments')) {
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

        if (! $user instanceof User || ! $user->can('edit_payments')) {
            return false;
        }

        if ($user->hasCityRestriction()) {
            $recordCityId = optional($record->investor)->industrial_city_id;

            return $recordCityId && in_array($recordCityId, $user->accessibleIndustrialCityIds());
        }

        return true;
    }

    public static function canDelete($record): bool
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->can('delete_payments')) {
            return false;
        }

        if ($user->hasCityRestriction()) {
            $recordCityId = optional($record->investor)->industrial_city_id;

            return $recordCityId && in_array($recordCityId, $user->accessibleIndustrialCityIds());
        }

        return true;
    }

    public static function canViewAny(): bool
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->can('view_payments')) {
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

    protected static function applyPaymentScope(Builder $query): Builder
    {
        $user = Auth::user();

        if ($user instanceof User && $user->hasCityRestriction()) {
            $query->whereHas('investor', function (Builder $builder) use ($user) {
                $builder->whereIn('industrial_city_id', $user->accessibleIndustrialCityIds());
            });
        }

        return $query;
    }
}
