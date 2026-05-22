<?php

use App\Models\Department;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

it('allows collaborator to open report page', function () {
    $department = Department::factory()->create();
    $user = User::factory()->create(['department_id' => $department->id]);
    $user->assignRole('colaborador');

    $this->actingAs($user)
        ->get(route('reports.index'))
        ->assertOk();
});

it('allows manager to filter report', function () {
    $department = Department::factory()->create();
    $manager = User::factory()->create(['department_id' => $department->id]);
    $manager->assignRole('gestor');
    $manager->managedDepartments()->attach($department->id, ['is_active' => true]);

    $this->actingAs($manager)
        ->post(route('reports.index'), [
            'start_date' => now()->subDays(3)->toDateString(),
            'end_date' => now()->toDateString(),
            'department_ids' => [$department->id],
        ])
        ->assertOk();
});

it('allows rh to access report', function () {
    $hrDepartment = Department::factory()->create(['is_hr' => true]);
    $rh = User::factory()->create(['department_id' => $hrDepartment->id]);
    $rh->assignRole('rh');

    $this->actingAs($rh)
        ->get(route('reports.index'))
        ->assertOk();
});
