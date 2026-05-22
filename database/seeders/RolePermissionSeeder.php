<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'ponto.marcar',
            'ponto.equipe',
            'relatorio.proprio',
            'relatorio.filtrar',
            'relatorio.todos',
            'departamentos.todos',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        $roles = [
            'admin' => $permissions,
            'rh' => $permissions,
            'gestor' => [
                'ponto.marcar',
                'ponto.equipe',
                'relatorio.proprio',
                'relatorio.filtrar',
            ],
            'colaborador' => [
                'ponto.marcar',
                'relatorio.proprio',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::findOrCreate($roleName);
            $role->syncPermissions($rolePermissions);
        }
    }
}
