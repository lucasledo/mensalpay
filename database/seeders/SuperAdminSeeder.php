<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::find(1);

        if (!$user) {
            $this->command->error('Usuário ID 1 não encontrado.');
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Garantir que todas permissions existem
        |--------------------------------------------------------------------------
        */

        $permissions = Permission::all();

        /*
        |--------------------------------------------------------------------------
        | Garantir role Super Admin
        |--------------------------------------------------------------------------
        */

        $superAdminRole = Role::firstOrCreate([
            'name' => 'Super Admin'
        ]);

        /*
        |--------------------------------------------------------------------------
        | Sync todas as permissions na role
        |--------------------------------------------------------------------------
        */

        $superAdminRole->syncPermissions($permissions);

        /*
        |--------------------------------------------------------------------------
        | Sync role no usuário
        |--------------------------------------------------------------------------
        */

        $user->syncRoles([$superAdminRole]);

        $this->command->info('Super Admin configurado com sucesso.');
    }
}