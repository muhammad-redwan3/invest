<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InstallmentResource\Pages;
use App\Filament\Resources\InstallmentResource\RelationManagers;
use App\Models\Installment;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use App\Models\Investor;

class InstallmentResource extends Resource
{
    protected static ?string $model = Installment::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    
    protected static ?string $navigationLabel = 'الأقساط';
    
    protected static ?string $modelLabel = 'قسط';
    
    protected static ?string $pluralModelLabel = 'الأقساط';
    
    protected static ?string $navigationGroup = 'إدارة الاستثمار';
    
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات القسط')
                    ->description('البيانات الأساسية للقسط')
                    ->icon('heroicon-o-banknotes')
                    ->schema([
                        Forms\Components\Select::make('investor_id')
                            ->label('المستثمر')
                            ->relationship('investor', 'name', fn (Builder $query) => static::applyInvestorScope($query))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('installment_number')
                            ->label('رقم القسط')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(20)
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('amount')
                            ->label('المبلغ الأصلي')
                            ->required()
                            ->numeric()
                            ->prefix('ل.س')
                            ->columnSpan(1),
                        Forms\Components\Select::make('status')
                            ->label('الحالة')
                            ->options([
                                'pending' => 'قيد الانتظار',
                                'paid' => 'مدفوع',
                                'partially_paid' => 'مدفوع جزئياً',
                                'overdue' => 'متأخر',
                                'cancelled' => 'ملغى',
                            ])
                            ->required()
                            ->native(false)
                            ->default('pending')
                            ->columnSpan(1),
                    ])->columns(2),
                    
                Forms\Components\Section::make('التواريخ')
                    ->description('تاريخ الاستحقاق والدفع')
                    ->icon('heroicon-o-calendar')
                    ->schema([
                        Forms\Components\DatePicker::make('due_date')
                            ->label('تاريخ الاستحقاق')
                            ->required()
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->columnSpan(1),
                        Forms\Components\DatePicker::make('paid_date')
                            ->label('تاريخ الدفع الفعلي')
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('delay_days')
                            ->label('أيام التأخير')
                            ->numeric()
                            ->default(0)
                            ->disabled()
                            ->dehydrated()
                            ->suffix('يوم')
                            ->columnSpan(1),
                        Forms\Components\Toggle::make('is_on_time')
                            ->label('دُفع في الوقت المحدد')
                            ->disabled()
                            ->dehydrated()
                            ->columnSpan(1),
                    ])->columns(2),
                    
                Forms\Components\Section::make('المبالغ المالية')
                    ->description('الغرامات والخصومات والمبالغ')
                    ->icon('heroicon-o-currency-dollar')
                    ->schema([
                        Forms\Components\TextInput::make('late_fee')
                            ->label('غرامة التأخير')
                            ->numeric()
                            ->default(0.00)
                            ->prefix('ل.س')
                            ->disabled()
                            ->dehydrated()
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('discount')
                            ->label('الخصم')
                            ->numeric()
                            ->default(0.00)
                            ->prefix('ل.س')
                            ->disabled()
                            ->dehydrated()
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('paid_amount')
                            ->label('المبلغ المدفوع')
                            ->numeric()
                            ->default(0.00)
                            ->prefix('ل.س')
                            ->disabled()
                            ->dehydrated()
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('remaining_amount')
                            ->label('المبلغ المتبقي')
                            ->numeric()
                            ->default(0.00)
                            ->prefix('ل.س')
                            ->disabled()
                            ->dehydrated()
                            ->columnSpan(1),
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
                Tables\Columns\TextColumn::make('installment_number')
                    ->label('رقم القسط')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('amount')
                    ->label('المبلغ')
                    ->money('SYP')
                    ->sortable(),
                Tables\Columns\TextColumn::make('due_date')
                    ->label('تاريخ الاستحقاق')
                    ->date('Y-m-d')
                    ->sortable()
                    ->icon('heroicon-o-calendar'),
                Tables\Columns\TextColumn::make('paid_date')
                    ->label('تاريخ الدفع')
                    ->date('Y-m-d')
                    ->sortable()
                    ->icon('heroicon-o-check-circle')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'paid' => 'success',
                        'partially_paid' => 'info',
                        'overdue' => 'danger',
                        'cancelled' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => '⏳ قيد الانتظار',
                        'paid' => '✅ مدفوع',
                        'partially_paid' => '⚠️ مدفوع جزئياً',
                        'overdue' => '🚨 متأخر',
                        'cancelled' => '❌ ملغى',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('delay_days')
                    ->label('أيام التأخير')
                    ->numeric()
                    ->sortable()
                    ->suffix(' يوم')
                    ->color(fn (int $state): string => $state > 0 ? 'danger' : 'success')
                    ->icon(fn (int $state): string => $state > 0 ? 'heroicon-o-exclamation-triangle' : 'heroicon-o-check-circle'),
                Tables\Columns\TextColumn::make('late_fee')
                    ->label('غرامة التأخير')
                    ->money('SYP')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('discount')
                    ->label('الخصم')
                    ->money('SYP')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('paid_amount')
                    ->label('المبلغ المدفوع')
                    ->money('SYP')
                    ->sortable()
                    ->color('success'),
                Tables\Columns\TextColumn::make('remaining_amount')
                    ->label('المبلغ المتبقي')
                    ->money('SYP')
                    ->sortable()
                    ->color(fn (float $state): string => $state > 0 ? 'danger' : 'success'),
                Tables\Columns\IconColumn::make('is_on_time')
                    ->label('في الوقت')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        'pending' => 'قيد الانتظار',
                        'paid' => 'مدفوع',
                        'partially_paid' => 'مدفوع جزئياً',
                        'overdue' => 'متأخر',
                        'cancelled' => 'ملغى',
                    ]),
                Tables\Filters\TernaryFilter::make('is_on_time')
                    ->label('الدفع في الوقت المحدد')
                    ->placeholder('الكل')
                    ->trueLabel('في الوقت')
                    ->falseLabel('متأخر'),
                Tables\Filters\Filter::make('overdue')
                    ->label('الأقساط المتأخرة فقط')
                    ->query(fn (Builder $query): Builder => $query->where('status', 'overdue')),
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
            ->emptyStateHeading('لا توجد أقساط')
            ->emptyStateDescription('ابدأ بإضافة قسط جديد')
            ->emptyStateIcon('heroicon-o-banknotes');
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
            'index' => Pages\ListInstallments::route('/'),
            'create' => Pages\CreateInstallment::route('/create'),
            'edit' => Pages\EditInstallment::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return static::applyInstallmentScope(
            parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])
        );
    }

    public static function canCreate(): bool
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->can('create_installments')) {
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

        if (! $user instanceof User || ! $user->can('edit_installments')) {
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

        if (! $user instanceof User || ! $user->can('delete_installments')) {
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

        if (! $user instanceof User || ! $user->can('view_installments')) {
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

        if (! $user instanceof User) {
            return $query;
        }

        if ($user->hasCityRestriction()) {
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

        if (! $user instanceof User) {
            return $query;
        }

        if ($user->hasCityRestriction()) {
            $query->whereHas('investor', function (Builder $builder) use ($user) {
                $builder->whereIn('industrial_city_id', $user->accessibleIndustrialCityIds());
            });
        }

        return $query;
    }
}
