<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['code' => 60101, 'name' => 'Administrativo', 'is_hr' => false],
            ['code' => 60102, 'name' => 'Comercial', 'is_hr' => false],
            ['code' => 60103, 'name' => 'Financeiro', 'is_hr' => false],
            ['code' => 60104, 'name' => 'TI', 'is_hr' => false],
            ['code' => 60105, 'name' => 'Operações', 'is_hr' => false],
            ['code' => 60106, 'name' => 'Logística', 'is_hr' => false],
            ['code' => 60107, 'name' => 'Marketing', 'is_hr' => false],
            ['code' => 60108, 'name' => 'Jurídico', 'is_hr' => false],
            ['code' => 60109, 'name' => 'Produção', 'is_hr' => false],
            ['code' => 60110, 'name' => 'Atendimento', 'is_hr' => false],
            ['code' => 60111, 'name' => 'Qualidade', 'is_hr' => false],
            ['code' => 60112, 'name' => 'Compras', 'is_hr' => false],
            ['code' => 60113, 'name' => 'Engenharia', 'is_hr' => false],
            ['code' => 60114, 'name' => 'Projetos', 'is_hr' => false],
            ['code' => 60202, 'name' => 'Recursos Humanos', 'is_hr' => true],
        ];

        foreach ($departments as $department) {
            Department::query()->updateOrCreate(
                ['code' => $department['code']],
                $department,
            );
        }
    }
}
