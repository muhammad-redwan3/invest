<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvestorResource\Pages;
use App\Filament\Resources\InvestorResource\RelationManagers;
use App\Models\Investor;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class InvestorResource extends Resource
{
    protected static ?string $model = Investor::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    
    protected static ?string $navigationLabel = 'المستثمرون';
    
    protected static ?string $modelLabel = 'مستثمر';
    
    protected static ?string $pluralModelLabel = 'المستثمرون';
    
    protected static ?string $navigationGroup = 'إدارة الاستثمار';
    
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        $user = Auth::user();

        $citySelect = Forms\Components\Select::make('industrial_city_id')
            ->label('المدينة الصناعية')
            ->relationship('industrialCity', 'name', fn (Builder $query) => static::applyIndustrialCityScope($query))
            ->searchable()
            ->preload()
            ->columnSpan(1);

        if (! $user instanceof User || ! $user->hasCityRestriction()) {
            $citySelect->createOptionForm([
                Forms\Components\TextInput::make('name')
                    ->label('اسم المدينة الصناعية')
                    ->required(),
                Forms\Components\TextInput::make('code')
                    ->label('رمز المدينة')
                    ->required(),
                Forms\Components\Select::make('region')
                    ->label('المحافظة')
                    ->required()
                    ->options([
                        'دمشق' => 'دمشق',
                        'حلب' => 'حلب',
                        'حمص' => 'حمص',
                        'طرطوس' => 'طرطوس',
                        'اللاذقية' => 'اللاذقية',
                    ]),
            ]);
        }

        return $form
            ->schema([
                Forms\Components\Section::make('المعلومات الأساسية')
                    ->description('معلومات المستثمر الشخصية والتجارية')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('اسم المستثمر')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('national_id')
                            ->label('الرقم الوطني')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('phone')
                            ->label('رقم الهاتف')
                            ->tel()
                            ->maxLength(255)
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('email')
                            ->label('البريد الإلكتروني')
                            ->email()
                            ->maxLength(255)
                            ->columnSpan(1),
                        Forms\Components\Textarea::make('address')
                            ->label('العنوان')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2),
                    
                Forms\Components\Section::make('المدينة الصناعية والموقع')
                    ->description('معلومات المدينة الصناعية والقطعة المخصصة')
                    ->icon('heroicon-o-map-pin')
                    ->schema([
                        $citySelect,
                        Forms\Components\TextInput::make('plot_number')
                            ->label('رقم القطعة')
                            ->maxLength(255)
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('allocated_area')
                            ->label('المساحة المخصصة (م²)')
                            ->numeric()
                            ->suffix('م²')
                            ->columnSpan(1),
                        Forms\Components\Select::make('plot_status')
                            ->label('حالة القطعة')
                            ->options([
                                'reserved' => 'محجوزة',
                                'allocated' => 'مخصصة',
                                'under_construction' => 'قيد الإنشاء',
                                'operational' => 'قيد التشغيل',
                                'suspended' => 'معلقة',
                            ])
                            ->native(false)
                            ->columnSpan(1),
                    ])->columns(2),

                Forms\Components\Section::make('معلومات المشروع')
                    ->description('تفاصيل المشروع الاستثماري')
                    ->icon('heroicon-o-building-office-2')
                    ->schema([
                        Forms\Components\TextInput::make('company_name')
                            ->label('اسم الشركة')
                            ->maxLength(255)
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('project_type')
                            ->label('نوع المشروع')
                            ->maxLength(255)
                            ->columnSpan(1),
                        Forms\Components\Select::make('project_status')
                            ->label('حالة المشروع')
                            ->options([
                                'pending' => 'قيد الدراسة',
                                'approved' => 'موافق عليه',
                                'under_construction' => 'قيد الإنشاء',
                                'operational' => 'قيد التشغيل',
                                'stopped' => 'متوقف',
                                'cancelled' => 'ملغى',
                            ])
                            ->required()
                            ->native(false)
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('total_investment_amount')
                            ->label('إجمالي قيمة الاستثمار')
                            ->numeric()
                            ->prefix('ل.س')
                            ->columnSpan(1),
                    ])->columns(2),
                    
                Forms\Components\Section::make('معلومات الأقساط')
                    ->description('تفاصيل الأقساط والدفع')
                    ->icon('heroicon-o-banknotes')
                    ->schema([
                        Forms\Components\TextInput::make('installment_amount')
                            ->label('قيمة القسط')
                            ->required()
                            ->numeric()
                            ->prefix('ل.س')
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('total_installments')
                            ->label('عدد الأقساط')
                            ->required()
                            ->numeric()
                            ->default(20)
                            ->columnSpan(1),
                        Forms\Components\DatePicker::make('contract_date')
                            ->label('تاريخ العقد')
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->columnSpan(1),
                        Forms\Components\DatePicker::make('first_installment_date')
                            ->label('تاريخ أول قسط')
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->columnSpan(1),
                        Forms\Components\Select::make('payment_frequency')
                            ->label('دورية الدفع')
                            ->options([
                                'monthly' => 'شهري',
                                'quarterly' => 'ربع سنوي',
                                'semi-annual' => 'نصف سنوي',
                                'annual' => 'سنوي',
                            ])
                            ->required()
                            ->native(false)
                            ->default('monthly')
                            ->columnSpan(2),
                    ])->columns(2),
                    
                Forms\Components\Section::make('الغرامات والحوافز')
                    ->description('نسب الغرامات والخصومات')
                    ->icon('heroicon-o-calculator')
                    ->schema([
                        Forms\Components\TextInput::make('late_fee_percentage')
                            ->label('نسبة غرامة التأخير (%)')
                            ->required()
                            ->numeric()
                            ->default(2.00)
                            ->suffix('%')
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('early_payment_discount')
                            ->label('نسبة خصم الدفع المبكر (%)')
                            ->required()
                            ->numeric()
                            ->default(0.00)
                            ->suffix('%')
                            ->columnSpan(1),
                    ])->columns(2)->collapsible(),
                    
                Forms\Components\Section::make('معلومات إضافية')
                    ->description('حالة المستثمر وملاحظات')
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('نشط')
                            ->default(true)
                            ->columnSpan(1),
                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2)->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('اسم المستثمر')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-user'),
                Tables\Columns\TextColumn::make('national_id')
                    ->label('الرقم الوطني')
                    ->searchable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('phone')
                    ->label('رقم الهاتف')
                    ->searchable()
                    ->icon('heroicon-o-phone'),
                Tables\Columns\TextColumn::make('email')
                    ->label('البريد الإلكتروني')
                    ->searchable()
                    ->icon('heroicon-o-envelope')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('industrialCity.name')
                    ->label('المدينة الصناعية')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-building-office-2')
                    ->placeholder('غير محدد'),
                Tables\Columns\TextColumn::make('plot_number')
                    ->label('رقم القطعة')
                    ->searchable()
                    ->badge()
                    ->placeholder('غير محدد')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('allocated_area')
                    ->label('المساحة المخصصة')
                    ->numeric()
                    ->suffix(' م²')
                    ->sortable()
                    ->placeholder('غير محدد')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state) : null)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('plot_status')
                    ->label('حالة القطعة')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'reserved' => 'info',
                        'allocated' => 'warning',
                        'under_construction' => 'primary',
                        'operational' => 'success',
                        'suspended' => 'danger',
                        default => 'gray'
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'reserved' => 'محجوزة',
                        'allocated' => 'مخصصة',
                        'under_construction' => 'قيد الإنشاء',
                        'operational' => 'قيد التشغيل',
                        'suspended' => 'معلقة',
                        default => $state,
                    })
                    ->placeholder('غير محدد')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('company_name')
                    ->label('اسم الشركة')
                    ->searchable()
                    ->icon('heroicon-o-building-office')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('project_type')
                    ->label('نوع المشروع')
                    ->searchable()
                    ->badge(),
                Tables\Columns\TextColumn::make('project_status')
                    ->label('حالة المشروع')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'approved' => 'info',
                        'under_construction' => 'warning',
                        'operational' => 'success',
                        'stopped' => 'danger',
                        'cancelled' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'قيد الدراسة',
                        'approved' => 'موافق عليه',
                        'under_construction' => 'قيد الإنشاء',
                        'operational' => 'قيد التشغيل',
                        'stopped' => 'متوقف',
                        'cancelled' => 'ملغى',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('installment_amount')
                    ->label('قيمة القسط')
                    ->money('SYP')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_installments')
                    ->label('عدد الأقساط')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('commitment_rating')
                    ->label('التصنيف')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'excellent' => 'success',
                        'good' => 'info',
                        'average' => 'warning',
                        'poor' => 'danger',
                        'very_poor' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'excellent' => '⭐ ممتاز',
                        'good' => '👍 جيد',
                        'average' => '😐 متوسط',
                        'poor' => '⚠️ ضعيف',
                        'very_poor' => '🚫 ضعيف جداً',
                        default => 'غير محدد',
                    }),
                Tables\Columns\TextColumn::make('commitment_percentage')
                    ->label('نسبة الالتزام')
                    ->numeric()
                    ->sortable()
                    ->suffix('%')
                    ->color(fn (float $state): string => match (true) {
                        $state >= 95 => 'success',
                        $state >= 80 => 'info',
                        $state >= 60 => 'warning',
                        default => 'danger',
                    }),
                Tables\Columns\TextColumn::make('paid_installments_count')
                    ->label('أقساط مدفوعة')
                    ->numeric()
                    ->sortable()
                    ->icon('heroicon-o-check-circle')
                    ->color('success'),
                Tables\Columns\TextColumn::make('late_installments_count')
                    ->label('أقساط متأخرة')
                    ->numeric()
                    ->sortable()
                    ->icon('heroicon-o-exclamation-triangle')
                    ->color('danger')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('نشط')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('industrial_city_id')
                    ->label('المدينة الصناعية')
                    ->relationship('industrialCity', 'name', fn (Builder $query) => static::applyIndustrialCityScope($query))
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('plot_status')
                    ->label('حالة القطعة')
                    ->options([
                        'reserved' => 'محجوزة',
                        'allocated' => 'مخصصة',
                        'under_construction' => 'قيد الإنشاء',
                        'operational' => 'قيد التشغيل',
                        'suspended' => 'معلقة',
                    ]),
                Tables\Filters\SelectFilter::make('project_status')
                    ->label('حالة المشروع')
                    ->options([
                        'pending' => 'قيد الدراسة',
                        'approved' => 'موافق عليه',
                        'under_construction' => 'قيد الإنشاء',
                        'operational' => 'قيد التشغيل',
                        'stopped' => 'متوقف',
                        'cancelled' => 'ملغى',
                    ]),
                Tables\Filters\SelectFilter::make('commitment_rating')
                    ->label('تصنيف الالتزام')
                    ->options([
                        'excellent' => 'ممتاز',
                        'good' => 'جيد',
                        'average' => 'متوسط',
                        'poor' => 'ضعيف',
                        'very_poor' => 'ضعيف جداً',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('نشط')
                    ->placeholder('الكل')
                    ->trueLabel('نشط')
                    ->falseLabel('غير نشط'),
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
            ->emptyStateHeading('لا يوجد مستثمرون')
            ->emptyStateDescription('ابدأ بإضافة مستثمر جديد')
            ->emptyStateIcon('heroicon-o-user-group');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\NotificationsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvestors::route('/'),
            'create' => Pages\CreateInvestor::route('/create'),
            'edit' => Pages\EditInvestor::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return static::applyInvestorScope(
            parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])
        );
    }

    public static function canCreate(): bool
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return false;
        }

        if ($user->hasCityRestriction()) {
            return ! empty($user->accessibleIndustrialCityIds());
        }

        return true;
    }

    public static function canEdit($record): bool
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return false;
        }

        if ($user->hasCityRestriction()) {
            return in_array($record->industrial_city_id, $user->accessibleIndustrialCityIds());
        }

        return true;
    }

    public static function canDelete($record): bool
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return false;
        }

        if ($user->hasCityRestriction()) {
            return in_array($record->industrial_city_id, $user->accessibleIndustrialCityIds());
        }

        return true;
    }

    public static function canViewAny(): bool
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return false;
        }

        if ($user->hasCityRestriction()) {
            return ! empty($user->accessibleIndustrialCityIds());
        }

        return true;
    }

    protected static function applyIndustrialCityScope(Builder $query): Builder
    {
        $user = Auth::user();

        if ($user instanceof User && $user->hasCityRestriction()) {
            $query->whereIn($query->getModel()->getTable() . '.id', $user->accessibleIndustrialCityIds());
        }

        return $query;
    }

    protected static function applyInvestorScope(Builder $query): Builder
    {
        $user = Auth::user();

        if ($user instanceof User && $user->hasCityRestriction()) {
            $query->whereIn($query->getModel()->getTable() . '.industrial_city_id', $user->accessibleIndustrialCityIds());
        }

        return $query;
    }
}
