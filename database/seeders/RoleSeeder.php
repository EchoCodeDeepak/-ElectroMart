<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissionGroups = config('permissions.groups', []);
        $permissionNames = collect($permissionGroups)
            ->flatMap(fn($items) => collect($items)->pluck('name'))
            ->unique()
            ->values()
            ->all();

        foreach ($permissionNames as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $customerRole = Role::firstOrCreate(['name' => 'customer']);
        $customerRole->givePermissionTo([
            'view products',
            'view orders',
        ]);

        $sellerRole = Role::firstOrCreate(['name' => 'seller']);
        $sellerRole->givePermissionTo([
            'view dashboard',
            'access seller dashboard',
            'manage own products',
            'view products',
            'create product',
            'edit product',
            'delete product',
            'view orders',
        ]);

        $userRole = Role::firstOrCreate(['name' => 'user']);
        $userRole->givePermissionTo([
            'view products',
        ]);

        $adminUser = \App\Models\User::firstOrCreate([
            'email' => 'admin@electro-mart.com',
        ], [
            'name' => 'Super Admin',
            'password' => bcrypt('password'),
        ]);

        $adminUser->assignRole('admin');
    }
}
