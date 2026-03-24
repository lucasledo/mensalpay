<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $permissions = [
            'users.view',
            'users.create',
            'users.update',
            'users.delete',

            'partners.view',
            'partners.create',
            'partners.update',
            'partners.delete',

            'settings.view',
            'settings.update',
            'settings.create',
            'settings.delete',

            'roles.view',
            'roles.create',
            'roles.update',
            'roles.delete',

            'charges.view',
            'charges.create',
            'charges.update',
            'charges.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $admin->givePermissionTo($permissions);

        $manager = Role::firstOrCreate(['name' => 'Manager']);
        $manager->givePermissionTo([
            'partners.view',
            'partners.create',
            'partners.update',
        ]);
    }
}
