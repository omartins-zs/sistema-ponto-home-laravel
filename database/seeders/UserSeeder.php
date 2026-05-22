<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@ponto.test'],
            [
                'name' => 'Administrador Sistema',
                'employee_code' => '1000',
                'department_id' => Department::where('code', 60104)->value('id'),
                'password' => $password,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
        $admin->assignRole('admin');

        $gabriel = User::query()->updateOrCreate(
            ['email' => 'gabriel@ponto.test'],
            [
                'name' => 'Gabriel',
                'employee_code' => '1001',
                'department_id' => Department::where('code', 60104)->value('id'),
                'password' => $password,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
        $gabriel->assignRole('admin');

        $rh = User::query()->updateOrCreate(
            ['email' => 'rh@ponto.test'],
            [
                'name' => 'Analista RH',
                'employee_code' => '2000',
                'department_id' => Department::where('code', 60202)->value('id'),
                'password' => $password,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
        $rh->assignRole('rh');

        $managers = [
            ['email' => 'gestor1@ponto.test', 'name' => 'Gestor Comercial', 'code' => '3001', 'dept' => 60102],
            ['email' => 'gestor2@ponto.test', 'name' => 'Gestor TI', 'code' => '3002', 'dept' => 60104],
            ['email' => 'gestor@ponto.test', 'name' => 'Gestor Operações', 'code' => '3003', 'dept' => 60105],
        ];

        foreach ($managers as $managerData) {
            $manager = User::query()->updateOrCreate(
                ['email' => $managerData['email']],
                [
                    'name' => $managerData['name'],
                    'employee_code' => $managerData['code'],
                    'department_id' => Department::where('code', $managerData['dept'])->value('id'),
                    'password' => $password,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ],
            );
            $manager->assignRole('gestor');
        }

        User::factory()->count(20)->create()->each(function (User $user): void {
            $user->assignRole('colaborador');
        });

        $colab = User::query()->updateOrCreate(
            ['email' => 'colab@ponto.test'],
            [
                'name' => 'Colaborador Demo',
                'employee_code' => '4001',
                'department_id' => Department::where('code', 60105)->value('id'),
                'password' => $password,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
        $colab->assignRole('colaborador');
    }
}
