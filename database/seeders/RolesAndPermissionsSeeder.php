<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\IndustrialCity;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            // Investors
            'view_investors',
            'create_investors',
            'edit_investors',
            'delete_investors',
            
            // Licenses
            'view_licenses',
            'create_licenses',
            'edit_licenses',
            'delete_licenses',
            'renew_licenses',
            
            // Installments
            'view_installments',
            'create_installments',
            'edit_installments',
            'delete_installments',
            
            // Payments
            'view_payments',
            'create_payments',
            'edit_payments',
            'delete_payments',
            'print_receipts',
            
            // Notifications
            'view_notifications',
            'send_notifications',
            
            // Documents
            'view_documents',
            'upload_documents',
            'delete_documents',
            
            // Reports
            'view_reports',
            'export_reports',
            
            // Settings
            'manage_settings',
            'manage_users',
            'view_activity_log',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Roles and Assign Permissions
        
        // Admin Role - All Permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions(Permission::all());

        // Accountant Role
        $accountantRole = Role::firstOrCreate(['name' => 'accountant']);
        $accountantRole->syncPermissions([
            'view_investors',
            'edit_investors',
            'view_licenses',
            'edit_licenses',
            'view_installments',
            'create_installments',
            'edit_installments',
            'view_payments',
            'create_payments',
            'edit_payments',
            'print_receipts',
            'view_notifications',
            'send_notifications',
            'view_documents',
            'upload_documents',
            'view_reports',
            'export_reports',
        ]);

        // Viewer Role - Read Only
        $viewerRole = Role::firstOrCreate(['name' => 'viewer']);
        $viewerRole->syncPermissions([
            'view_investors',
            'view_licenses',
            'view_installments',
            'view_payments',
            'view_notifications',
            'view_documents',
            'view_reports',
        ]);

        // Industrial City Manager Role - Scoped Access
        $industrialCityManagerRole = Role::firstOrCreate(['name' => 'industrial_city_manager']);
        $industrialCityManagerRole->syncPermissions([
            'view_investors',
            'create_investors',
            'edit_investors',
            'view_licenses',
            'view_installments',
            'create_installments',
            'edit_installments',
            'view_payments',
            'view_notifications',
            'send_notifications',
            'view_documents',
            'upload_documents',
            'view_reports',
        ]);

        // Create or Update Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@modon-sy.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'phone' => '0999999999',
                'is_active' => true,
            ]
        );
        $admin->syncRoles('admin');

        // Create or Update Accountant User
        $accountant = User::updateOrCreate(
            ['email' => 'accountant@modon-sy.com'],
            [
                'name' => 'محاسب',
                'password' => Hash::make('password'),
                'phone' => '0988888888',
                'is_active' => true,
            ]
        );
        $accountant->syncRoles('accountant');

        // Create or Update Industrial City Managers
        $cities = IndustrialCity::all();
        $managerIndex = 1;
        foreach ($cities as $city) {
            $manager = User::updateOrCreate(
                ['email' => "manager{$managerIndex}@modon-sy.com"],
                [
                    'name' => 'مدير ' . $city->name,
                    'password' => Hash::make('password'),
                    'phone' => '0977' . str_pad($managerIndex, 6, '0', STR_PAD_LEFT),
                    'is_active' => true,
                ]
            );
            $manager->syncRoles($industrialCityManagerRole);
            $manager->industrialCities()->syncWithoutDetaching([$city->id]);
            $managerIndex++;
        }

        $this->command->info('✅ Roles and Permissions created successfully!');
        $this->command->info('🔑 Admin: admin@investment.sy / password');
        $this->command->info('🔑 Accountant: accountant@investment.sy / password');
        if ($cities->isNotEmpty()) {
            $this->command->info('👷‍♂️ Industrial City Managers: manager1@investment.sy ... (كلمة المرور: password)');
        }
    }
}
