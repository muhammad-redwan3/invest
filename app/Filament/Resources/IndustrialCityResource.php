<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IndustrialCityResource\Pages;
use App\Models\IndustrialCity;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class IndustrialCityResource extends Resource
{
    protected static ?string $model = IndustrialCity::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    
    protected static ?string $modelLabel = 'مدينة صناعية';
    
    protected static ?string $pluralModelLabel = 'المدن الصناعية';
    
    protected static ?string $navigationGroup = 'إدارة الاستثمارات';
    
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات أساسية')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('اسم المدينة الصناعية')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('name_en')
                            ->label('الاسم بالإنجليزية')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('code')
                            ->label('رمز المدينة')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\Select::make('region')
                            ->label('المحافظة')
                            ->required()
                            ->options([
                                'دمشق' => 'دمشق',
                                'حلب' => 'حلب',
                                'حمص' => 'حمص',
                                'حماة' => 'حماة',
                                'اللاذقية' => 'اللاذقية',
                                'طرطوس' => 'طرطوس',
                                'دير الزور' => 'دير الزور',
                                'الحسكة' => 'الحسكة',
                                'الرقة' => 'الرقة',
                                'إدلب' => 'إدلب',
                                'درعا' => 'درعا',
                                'السويداء' => 'السويداء',
                                'القنيطرة' => 'القنيطرة',
                                'ريف دمشق' => 'ريف دمشق',
                            ]),
                        Forms\Components\TextInput::make('city')
                            ->label('المدينة')
                            ->required()
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('الموقع والعنوان')
                    ->schema([
                        Forms\Components\Textarea::make('address')
                            ->label('العنوان التفصيلي')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('postal_code')
                            ->label('الرمز البريدي')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('coordinates_lat')
                            ->label('خط العرض')
                            ->numeric()
                            ->step(0.00000001),
                        Forms\Components\TextInput::make('coordinates_lng')
                            ->label('خط الطول')
                            ->numeric()
                            ->step(0.00000001),
                    ])->columns(3),

                Forms\Components\Section::make('المساحات')
                    ->schema([
                        Forms\Components\TextInput::make('total_area')
                            ->label('المساحة الإجمالية (م²)')
                            ->required()
                            ->numeric()
                            ->suffix('م²')
                            ->default(0.00),
                        Forms\Components\TextInput::make('available_area')
                            ->label('المساحة المتاحة (م²)')
                            ->required()
                            ->numeric()
                            ->suffix('م²')
                            ->default(0.00),
                        Forms\Components\TextInput::make('occupied_area')
                            ->label('المساحة المشغولة (م²)')
                            ->required()
                            ->numeric()
                            ->suffix('م²')
                            ->default(0.00),
                    ])->columns(3),

                Forms\Components\Section::make('التفاصيل الإدارية')
                    ->schema([
                        Forms\Components\Select::make('infrastructure_status')
                            ->label('حالة البنية التحتية')
                            ->required()
                            ->options([
                                'complete' => 'مكتملة',
                                'partial' => 'جزئية',
                                'under_development' => 'قيد التطوير',
                                'planned' => 'مخططة',
                            ]),
                        Forms\Components\DatePicker::make('establishment_date')
                            ->label('تاريخ التأسيس'),
                        Forms\Components\Toggle::make('is_active')
                            ->label('نشطة')
                            ->default(true),
                    ])->columns(3),

                Forms\Components\Section::make('معلومات الاتصال')
                    ->schema([
                        Forms\Components\TextInput::make('contact_phone')
                            ->label('هاتف التواصل')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('contact_email')
                            ->label('البريد الإلكتروني')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('manager_name')
                            ->label('اسم المدير')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('website')
                            ->label('الموقع الإلكتروني')
                            ->url()
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('الخدمات والقطاعات')
                    ->schema([
                        Forms\Components\TagsInput::make('services_available')
                            ->label('الخدمات المتاحة')
                            ->placeholder('أدخل الخدمة واضغط Enter'),
                        Forms\Components\TagsInput::make('industrial_sectors')
                            ->label('القطاعات الصناعية المدعومة')
                            ->placeholder('أدخل القطاع واضغط Enter'),
                        Forms\Components\TagsInput::make('facilities')
                            ->label('المرافق والتسهيلات')
                            ->placeholder('أدخل المرفق واضغط Enter'),
                    ])->columns(1),

                Forms\Components\Section::make('الوصف')
                    ->schema([
                        Forms\Components\RichEditor::make('description')
                            ->label('وصف المدينة الصناعية')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('اسم المدينة الصناعية')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('code')
                    ->label('الرمز')
                    ->searchable()
                    ->badge(),
                Tables\Columns\TextColumn::make('region')
                    ->label('المحافظة')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('city')
                    ->label('المدينة')
                    ->searchable(),
                Tables\Columns\TextColumn::make('total_area')
                    ->label('المساحة الإجمالية')
                    ->numeric()
                    ->suffix(' م²')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => number_format($state)),
                Tables\Columns\TextColumn::make('available_area')
                    ->label('المساحة المتاحة')
                    ->numeric()
                    ->suffix(' م²')
                    ->color('success')
                    ->formatStateUsing(fn ($state) => number_format($state)),
                Tables\Columns\TextColumn::make('occupied_area')
                    ->label('المساحة المشغولة')
                    ->numeric()
                    ->suffix(' م²')
                    ->color('warning')
                    ->formatStateUsing(fn ($state) => number_format($state)),
                Tables\Columns\TextColumn::make('occupancy_percentage')
                    ->label('نسبة الإشغال')
                    ->state(function (IndustrialCity $record): string {
                        return $record->occupancy_percentage . '%';
                    })
                    ->badge()
                    ->color(fn ($state) => match (true) {
                        floatval(str_replace('%', '', $state)) < 50 => 'success',
                        floatval(str_replace('%', '', $state)) < 80 => 'warning',
                        default => 'danger'
                    }),
                Tables\Columns\TextColumn::make('infrastructure_status')
                    ->label('حالة البنية التحتية')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'complete' => 'success',
                        'partial' => 'warning',
                        'under_development' => 'info',
                        'planned' => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'complete' => 'مكتملة',
                        'partial' => 'جزئية',
                        'under_development' => 'قيد التطوير',
                        'planned' => 'مخططة',
                    }),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('الحالة')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                Tables\Columns\TextColumn::make('investors_count')
                    ->label('عدد المستثمرين')
                    ->counts('investors')
                    ->badge(),
                Tables\Columns\TextColumn::make('contact_phone')
                    ->label('هاتف التواصل')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('manager_name')
                    ->label('اسم المدير')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('establishment_date')
                    ->label('تاريخ التأسيس')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('region')
                    ->label('المحافظة')
                    ->options([
                        'دمشق' => 'دمشق',
                        'حلب' => 'حلب',
                        'حمص' => 'حمص',
                        'حماة' => 'حماة',
                        'اللاذقية' => 'اللاذقية',
                        'طرطوس' => 'طرطوس',
                    ]),
                Tables\Filters\SelectFilter::make('infrastructure_status')
                    ->label('حالة البنية التحتية')
                    ->options([
                        'complete' => 'مكتملة',
                        'partial' => 'جزئية',
                        'under_development' => 'قيد التطوير',
                        'planned' => 'مخططة',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('الحالة')
                    ->trueLabel('نشطة')
                    ->falseLabel('غير نشطة')
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('لا توجد مدن صناعية')
            ->emptyStateDescription('ابدأ بإضافة أول مدينة صناعية')
            ->emptyStateIcon('heroicon-o-building-office-2');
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
            'index' => Pages\ListIndustrialCities::route('/'),
            'create' => Pages\CreateIndustrialCity::route('/create'),
            'edit' => Pages\EditIndustrialCity::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return static::applyCityScope(
            parent::getEloquentQuery()
                ->withoutGlobalScopes([
                    SoftDeletingScope::class,
                ])
        );
    }

    public static function canCreate(): bool
    {
        $user = Auth::user();

        return $user instanceof User && $user->can('manage_settings');
    }

    public static function canEdit($record): bool
    {
        $user = Auth::user();

        return $user instanceof User && $user->can('manage_settings');
    }

    public static function canDelete($record): bool
    {
        $user = Auth::user();

        return $user instanceof User && $user->can('manage_settings');
    }

    public static function canViewAny(): bool
    {
        return Auth::user() instanceof User;
    }

    protected static function applyCityScope(Builder $query): Builder
    {
        $user = Auth::user();

        if ($user instanceof User && $user->hasCityRestriction()) {
            $query->whereIn($query->getModel()->getTable() . '.id', $user->accessibleIndustrialCityIds());
        }

        return $query;
    }
}
