<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class SaasRoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['platform-super-admin', 'platform-support'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        foreach (['business-owner', 'business-admin', 'manager', 'cashier', 'inventory-staff'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        $tenantOwner = Role::findByName('business-owner');
        $tenantOwner->syncPermissions(Permission::all());

        $tenantAdmin = Role::findByName('business-admin');
        $tenantAdmin->syncPermissions(Permission::whereNotIn('name', [
            'users-delete', 'roles-delete', 'payment-settings-update', 'outlets-delete',
        ])->get());

        $manager = Role::findByName('manager');
        $manager->syncPermissions(Permission::whereIn('name', [
            'dashboard-access', 'transactions-access', 'pos-access', 'cashier-shifts-access',
            'cashier-shifts-open', 'cashier-shifts-close', 'products-access', 'stock-opnames-access',
            'stock-mutations-access', 'stock-transfers-access', 'reports-access', 'profits-access',
        ])->get());

        $cashier = Role::findByName('cashier');
        $cashier->syncPermissions(Permission::whereIn('name', [
            'dashboard-access', 'transactions-access', 'pos-access', 'cashier-shifts-access',
            'cashier-shifts-open', 'cashier-shifts-close', 'customers-access', 'customers-create',
        ])->get());

        $inventory = Role::findByName('inventory-staff');
        $inventory->syncPermissions(Permission::whereIn('name', [
            'products-access', 'stock-opnames-access', 'stock-opnames-create', 'stock-mutations-access',
            'stock-transfers-access', 'stock-transfers-create', 'stock-transfers-send', 'stock-transfers-receive',
            'purchase-orders-access', 'purchase-orders-create', 'goods-receivings-access', 'goods-receivings-create',
        ])->get());

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
