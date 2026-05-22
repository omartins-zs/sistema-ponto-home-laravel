<?php

use App\Models\Department;
use App\Models\PointRecord;
use App\Enums\PointRecordStatus;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->department = Department::factory()->create();
    $this->manager = User::factory()->create(['department_id' => $this->department->id]);
    $this->manager->assignRole('gestor');
    $this->manager->managedDepartments()->attach($this->department->id, ['is_active' => true]);
});

it('shows team page for manager', function () {
    $this->actingAs($this->manager)
        ->get(route('team.today'))
        ->assertOk();
});

it('returns online snapshot json', function () {
    $employee = User::factory()->create(['department_id' => $this->department->id]);

    PointRecord::withoutEvents(function () use ($employee) {
        PointRecord::factory()->create([
            'user_id' => $employee->id,
            'department_id' => $this->department->id,
            'employee_code' => $employee->employee_code,
            'employee_name' => $employee->name,
            'recorded_at' => now()->setTime(8, 0),
            'status' => PointRecordStatus::Start,
        ]);
    });

    $this->actingAs($this->manager)
        ->getJson(route('team.online'))
        ->assertOk()
        ->assertJsonStructure(['online', 'on_pause']);
});

it('denies team access to collaborator', function () {
    $colab = User::factory()->create(['department_id' => $this->department->id]);
    $colab->assignRole('colaborador');

    $this->actingAs($colab)
        ->get(route('team.today'))
        ->assertForbidden();
});
