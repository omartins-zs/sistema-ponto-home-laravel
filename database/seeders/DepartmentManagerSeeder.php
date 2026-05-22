<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;

class DepartmentManagerSeeder extends Seeder
{
    public function run(): void
    {
        $mapping = [
            'gestor1@ponto.test' => [60102],
            'gestor2@ponto.test' => [60104],
            'gestor@ponto.test' => [60105, 60109],
        ];

        foreach ($mapping as $email => $departmentCodes) {
            $manager = User::where('email', $email)->first();

            if (! $manager) {
                continue;
            }

            $departmentIds = Department::query()
                ->whereIn('code', $departmentCodes)
                ->pluck('id');

            $manager->managedDepartments()->sync(
                $departmentIds->mapWithKeys(fn ($id) => [$id => ['is_active' => true]])->all()
            );
        }
    }
}
