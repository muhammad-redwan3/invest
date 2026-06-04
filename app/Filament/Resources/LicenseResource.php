<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LicenseResource\Pages;
use App\Filament\Resources\LicenseResource\RelationManagers;
use App\Models\License;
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

class LicenseResource extends Resource
{
    protected static ?string $model = License::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    
    protected static ?string $navigationLabel = 'الرخص';
    
    protected static ?string $modelLabel = 'رخصة';
    
    protected static ?string $pluralModelLabel = 'الرخص';
    
    protected static ?string $navigationGroup = 'إدارة الاستثمار';
    
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات الرخصة الأساسية')
                    ->description('البيانات الأساسية للرخصة')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Forms\Components\Select::make('investor_id')
                            ->label('المستثمر')
                            ->relationship('investor', 'name', fn (Builder $query) => static::applyInvestorScope($query))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('license_number')
                            ->label('رقم الرخصة')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->columnSpan(1),
                        Forms\Components\Select::make('license_type')
                            ->label('نوع الرخصة')
                            ->options([
                                'industrial' => 'صناعية',
                                'crafts' => 'حرفية',
                                'services' => 'خدمات مساندة',
                                'storage' => 'تخزين',
                                'mixed' => 'مختلط',
                            ])
                            ->required()
                            ->native(false)
                            ->columnSpan(1),
                        Forms\Components\Select::make('duration_type')
                            ->label('نوع المدة')
                            ->options([
                                'temporary' => 'مؤقتة',
                                'permanent' => 'دائمة',
                                'renewable' => 'قابلة للتجديد',
                            ])
                            ->required()
                            ->native(false)
                            ->default('renewable')
                            ->columnSpan(1),
                        Forms\Components\Select::make('project_size')
                            ->label('حجم المشروع')
                            ->options([
                                'small' => 'صغير',
                                'medium' => 'متوسط',
                                'large' => 'كبير',
                            ])
                            ->native(false)
                            ->columnSpan(1),
                        Forms\Components\Select::make('status')
                            ->label('الحالة')
                            ->options([
                                'active' => 'سارية',
                                'expired' => 'منتهية',
                                'under_renewal' => 'قيد التجديد',
                                'suspended' => 'موقوفة',
                                'cancelled' => 'ملغاة',
                            ])
                            ->required()
                            ->native(false)
                            ->default('active')
                            ->columnSpan(1),
                    ])->columns(2),
                    
                Forms\Components\Section::make('التواريخ والتجديد')
                    ->description('تواريخ الإصدار والتجديد')
                    ->icon('heroicon-o-calendar')
                    ->schema([
                        Forms\Components\DatePicker::make('issue_date')
                            ->label('تاريخ الإصدار')
                            ->required()
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->columnSpan(1),
                        Forms\Components\DatePicker::make('expiry_date')
                            ->label('تاريخ الانتهاء')
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('renewal_period_months')
                            ->label('فترة التجديد (بالأشهر)')
                            ->numeric()
                            ->default(12)
                            ->suffix('شهر')
                            ->columnSpan(1),
                        Forms\Components\DatePicker::make('last_renewal_date')
                            ->label('تاريخ آخر تجديد')
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('renewal_count')
                            ->label('عدد مرات التجديد')
                            ->numeric()
                            ->default(0)
                            ->disabled()
                            ->dehydrated()
                            ->columnSpan(2),
                    ])->columns(2),
                    
                Forms\Components\Section::make('المتطلبات الإضافية')
                    ->description('الرخص والتصاريح المطلوبة')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->schema([
                        Forms\Components\Toggle::make('requires_building_permit')
                            ->label('يحتاج رخصة بناء')
                            ->default(false)
                            ->inline(false),
                        Forms\Components\Toggle::make('requires_environmental_permit')
                            ->label('يحتاج رخصة بيئية')
                            ->default(false)
                            ->inline(false),
                        Forms\Components\Toggle::make('requires_safety_permit')
                            ->label('يحتاج رخصة سلامة')
                            ->default(false)
                            ->inline(false),
                    ])->columns(3)->collapsible(),
                    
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
                Tables\Columns\TextColumn::make('license_number')
                    ->label('رقم الرخصة')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-o-hashtag'),
                Tables\Columns\TextColumn::make('license_type')
                    ->label('نوع الرخصة')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'industrial' => 'صناعية',
                        'crafts' => 'حرفية',
                        'services' => 'خدمات مساندة',
                        'storage' => 'تخزين',
                        'mixed' => 'مختلط',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'expired' => 'danger',
                        'under_renewal' => 'warning',
                        'suspended' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => '✅ سارية',
                        'expired' => '⛔ منتهية',
                        'under_renewal' => '🔄 قيد التجديد',
                        'suspended' => '⏸️ موقوفة',
                        'cancelled' => '❌ ملغاة',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('issue_date')
                    ->label('تاريخ الإصدار')
                    ->date('Y-m-d')
                    ->sortable()
                    ->icon('heroicon-o-calendar'),
                Tables\Columns\TextColumn::make('expiry_date')
                    ->label('تاريخ الانتهاء')
                    ->date('Y-m-d')
                    ->sortable()
                    ->icon('heroicon-o-calendar')
                    ->color(fn ($record) => $record->isExpiringSoon(30) ? 'warning' : ($record->isExpired() ? 'danger' : 'success')),
                Tables\Columns\TextColumn::make('renewal_count')
                    ->label('عدد التجديدات')
                    ->numeric()
                    ->sortable()
                    ->icon('heroicon-o-arrow-path'),
                Tables\Columns\IconColumn::make('requires_building_permit')
                    ->label('رخصة بناء')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('requires_environmental_permit')
                    ->label('رخصة بيئية')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('requires_safety_permit')
                    ->label('رخصة سلامة')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('license_type')
                    ->label('نوع الرخصة')
                    ->options([
                        'industrial' => 'صناعية',
                        'crafts' => 'حرفية',
                        'services' => 'خدمات مساندة',
                        'storage' => 'تخزين',
                        'mixed' => 'مختلط',
                    ]),
                Tables\Filters\SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        'active' => 'سارية',
                        'expired' => 'منتهية',
                        'under_renewal' => 'قيد التجديد',
                        'suspended' => 'موقوفة',
                        'cancelled' => 'ملغاة',
                    ]),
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
            ->emptyStateHeading('لا توجد رخص')
            ->emptyStateDescription('ابدأ بإضافة رخصة جديدة')
            ->emptyStateIcon('heroicon-o-document-text');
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
            'index' => Pages\ListLicenses::route('/'),
            'create' => Pages\CreateLicense::route('/create'),
            'edit' => Pages\EditLicense::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return static::applyLicenseScope(
            parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])
        );
    }

    public static function canCreate(): bool
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->can('create_licenses')) {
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

        if (! $user instanceof User || ! $user->can('edit_licenses')) {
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

        if (! $user instanceof User || ! $user->can('delete_licenses')) {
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

        if (! $user instanceof User || ! $user->can('view_licenses')) {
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
}
