<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoleResource\Pages;
use App\Filament\Resources\RoleResource\RelationManagers;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Grid;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationLabel = 'الأدوار';

    protected static ?string $modelLabel = 'دور';

    protected static ?string $pluralModelLabel = 'الأدوار';

    protected static ?string $navigationGroup = 'إدارة الصلاحيات';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('معلومات الدور')
                    ->icon('heroicon-o-shield-check')
                    ->schema([
                        TextInput::make('name')
                            ->label('اسم الدور')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->placeholder('مثال: manager'),
                        
                         
                    ])
                    ->columns(2),

                Section::make('الصلاحيات')
                    ->icon('heroicon-o-key')
                    ->description('اختر الصلاحيات المناسبة لهذا الدور')
                    ->schema([
                        Tabs::make('permissions_tabs')
                            ->tabs([
                                // المستثمرين
                                Tabs\Tab::make('المستثمرين')
                                    ->icon('heroicon-o-user-group')
                                    ->schema([
                                        CheckboxList::make('permissions')
                                            ->label('')
                                            ->relationship('permissions', 'name')
                                            ->options(function () {
                                                return Permission::where('name', 'like', '%investors%')
                                                    ->pluck('name', 'id')
                                                    ->map(function ($name) {
                                                        return __('permissions.' . $name) ?? $name;
                                                    });
                                            })
                                            
                                            ->columns(2)
                                            ->gridDirection('row')
                                            ->bulkToggleable(),
                                    ]),

                                // الرخص
                                Tabs\Tab::make('الرخص')
                                    ->icon('heroicon-o-document-check')
                                    ->schema([
                                        CheckboxList::make('permissions')
                                            ->label('')
                                            ->relationship('permissions', 'name')
                                            ->options(function () {
                                                return Permission::where('name', 'like', '%licenses%')
                                                    ->pluck('name', 'id')
                                                    ->map(function ($name) {
                                                        return __('permissions.' . $name) ?? $name;
                                                    });
                                            })
                                            
                                            ->columns(2)
                                            ->gridDirection('row')
                                            ->bulkToggleable(),
                                    ]),

                                // الأقساط
                                Tabs\Tab::make('الأقساط')
                                    ->icon('heroicon-o-clipboard-document-list')
                                    ->schema([
                                        CheckboxList::make('permissions')
                                            ->label('')
                                            ->relationship('permissions', 'name')
                                            ->options(function () {
                                                return Permission::where('name', 'like', '%installments%')
                                                    ->pluck('name', 'id')
                                                    ->map(function ($name) {
                                                        return __('permissions.' . $name) ?? $name;
                                                    });
                                            })
                                             
                                            ->columns(2)
                                            ->gridDirection('row')
                                            ->bulkToggleable(),
                                    ]),

                                // المدفوعات
                                Tabs\Tab::make('المدفوعات')
                                    ->icon('heroicon-o-banknotes')
                                    ->schema([
                                        CheckboxList::make('permissions')
                                            ->label('')
                                            ->relationship('permissions', 'name')
                                            ->options(function () {
                                                return Permission::whereIn('name', [
                                                    'view_payments',
                                                    'create_payments',
                                                    'edit_payments',
                                                    'delete_payments',
                                                    'print_receipts'
                                                ])
                                                    ->pluck('name', 'id')
                                                    ->map(function ($name) {
                                                        return __('permissions.' . $name) ?? $name;
                                                    });
                                            })
                                            
                                            ->columns(2)
                                            ->gridDirection('row')
                                            ->bulkToggleable(),
                                    ]),

                                // الإشعارات والمستندات
                                Tabs\Tab::make('الإشعارات والمستندات')
                                    ->icon('heroicon-o-bell')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                Section::make('الإشعارات')
                                                    ->icon('heroicon-o-bell')
                                                    ->schema([
                                                        CheckboxList::make('permissions')
                                                            ->label('')
                                                            ->relationship('permissions', 'name')
                                                            ->options(function () {
                                                                return Permission::where('name', 'like', '%notifications%')
                                                                    ->pluck('name', 'id')
                                                                    ->map(function ($name) {
                                                                        return __('permissions.' . $name) ?? $name;
                                                                    });
                                                            })
                                                            ->columns(1)
                                                            ->bulkToggleable(),
                                                    ])
                                                    ->collapsible(),

                                                Section::make('المستندات')
                                                    ->icon('heroicon-o-document')
                                                    ->schema([
                                                        CheckboxList::make('permissions')
                                                            ->label('')
                                                            ->relationship('permissions', 'name')
                                                            ->options(function () {
                                                                return Permission::where('name', 'like', '%documents%')
                                                                    ->pluck('name', 'id')
                                                                    ->map(function ($name) {
                                                                        return __('permissions.' . $name) ?? $name;
                                                                    });
                                                            })
                                                            ->columns(1)
                                                            ->bulkToggleable(),
                                                    ])
                                                    ->collapsible(),
                                            ]),
                                    ]),

                                // التقارير والإدارة
                                Tabs\Tab::make('التقارير والإدارة')
                                    ->icon('heroicon-o-chart-bar')
                                    ->badge(function ($record) {
                                        if (!$record) return null;
                                        return $record->permissions()
                                            ->whereIn('name', [
                                                'view_reports',
                                                'export_reports',
                                                'manage_settings',
                                                'manage_users',
                                                'view_activity_log'
                                            ])
                                            ->count() ?: null;
                                    })
                                    ->badgeColor('success')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                Section::make('التقارير')
                                                    ->icon('heroicon-o-chart-bar')
                                                    ->schema([
                                                        CheckboxList::make('permissions')
                                                            ->label('')
                                                            ->relationship('permissions', 'name')
                                                            ->options(function () {
                                                                return Permission::where('name', 'like', '%reports%')
                                                                    ->pluck('name', 'id')
                                                                    ->map(function ($name) {
                                                                        return __('permissions.' . $name) ?? $name;
                                                                    });
                                                            })
                                                            ->columns(1)
                                                            ->bulkToggleable(),
                                                    ])
                                                    ->collapsible(),

                                                Section::make('الإدارة والإعدادات')
                                                    ->icon('heroicon-o-cog-6-tooth')
                                                    ->schema([
                                                        CheckboxList::make('permissions')
                                                            ->label('')
                                                            ->relationship('permissions', 'name')
                                                            ->options(function () {
                                                                return Permission::whereIn('name', [
                                                                    'manage_settings',
                                                                    'manage_users',
                                                                    'view_activity_log'
                                                                ])
                                                                    ->pluck('name', 'id')
                                                                    ->map(function ($name) {
                                                                        return __('permissions.' . $name) ?? $name;
                                                                    });
                                                            })
                                                            ->columns(1)
                                                            ->bulkToggleable(),
                                                    ])
                                                    ->collapsible(),
                                            ]),
                                    ]),
                            ])
                            ->contained(false)
                            ->persistTabInQueryString(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('اسم الدور')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('permissions_count')
                    ->label('عدد الصلاحيات')
                    ->counts('permissions')
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('users_count')
                    ->label('عدد المستخدمين')
                    ->counts('users')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('تعديل'),
                Tables\Actions\DeleteAction::make()
                    ->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('حذف المحدد'),
                ]),
            ])
            ->emptyStateHeading('لا توجد أدوار')
            ->emptyStateDescription('قم بإنشاء دور جديد للبدء')
            ->emptyStateIcon('heroicon-o-shield-check');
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
            'index' => Pages\ListRoles::route('/'),
            'create' => Pages\CreateRole::route('/create'),
            'edit' => Pages\EditRole::route('/{record}/edit'),
        ];
    }

    protected static function getPermissionDescription(string $permission): string
    {
        $descriptions = [
            'view_investors' => 'عرض قائمة المستثمرين',
            'create_investors' => 'إضافة مستثمر جديد',
            'edit_investors' => 'تعديل بيانات المستثمرين',
            'delete_investors' => 'حذف المستثمرين',
            'view_licenses' => 'عرض الرخص',
            'create_licenses' => 'إضافة رخصة جديدة',
            'edit_licenses' => 'تعديل الرخص',
            'delete_licenses' => 'حذف الرخص',
            'renew_licenses' => 'تجديد الرخص',
            'view_installments' => 'عرض الأقساط',
            'create_installments' => 'إضافة قسط جديد',
            'edit_installments' => 'تعديل الأقساط',
            'delete_installments' => 'حذف الأقساط',
            'view_payments' => 'عرض المدفوعات',
            'create_payments' => 'تسجيل دفعة جديدة',
            'edit_payments' => 'تعديل المدفوعات',
            'delete_payments' => 'حذف المدفوعات',
            'print_receipts' => 'طباعة الإيصالات',
            'view_notifications' => 'عرض الإشعارات',
            'send_notifications' => 'إرسال إشعارات',
            'view_documents' => 'عرض المستندات',
            'upload_documents' => 'رفع مستندات',
            'delete_documents' => 'حذف مستندات',
            'view_reports' => 'عرض التقارير',
            'export_reports' => 'تصدير التقارير',
            'manage_settings' => 'إدارة الإعدادات',
            'manage_users' => 'إدارة المستخدمين',
            'view_activity_log' => 'عرض سجل النشاطات',
        ];

        return $descriptions[$permission] ?? '';
    }

    public static function canAccess(): bool
    {
        return auth()->user()->can('manage_users');
    }
}
