<?php

use App\Enums\PointRecordStatus;
use App\Models\Department;
use App\Models\PointRecord;
use App\Models\User;
use App\Services\Team\TeamAttendanceService;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->department = Department::factory()->create();
    $this->manager = User::factory()->create(['department_id' => $this->department->id]);
    $this->manager->assignRole('gestor');
    $this->manager->managedDepartments()->attach($this->department->id, ['is_active' => true]);
    $this->service = app(TeamAttendanceService::class);
});

it('detects online and on pause employees', function () {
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
        PointRecord::factory()->create([
            'user_id' => $employee->id,
            'department_id' => $this->department->id,
            'employee_code' => $employee->employee_code,
            'employee_name' => $employee->name,
            'recorded_at' => now()->setTime(12, 0),
            'status' => PointRecordStatus::Pause,
        ]);
    });

    $snapshot = $this->service->onlineSnapshot($this->manager);

    expect($snapshot['online'])->toContain($employee->name)
        ->and($snapshot['on_pause'])->toContain($employee->name);
});

it('removes employee after end status', function () {
    $employee = User::factory()->create(['department_id' => $this->department->id, 'name' => 'Encerrado Test']);

    PointRecord::withoutEvents(function () use ($employee) {
        foreach ([PointRecordStatus::Start, PointRecordStatus::End] as $index => $status) {
            PointRecord::factory()->create([
                'user_id' => $employee->id,
                'department_id' => $this->department->id,
                'employee_code' => $employee->employee_code,
                'employee_name' => $employee->name,
                'recorded_at' => now()->setTime(8 + $index * 8, 0),
                'status' => $status,
            ]);
        }
    });

    $snapshot = $this->service->onlineSnapshot($this->manager);

    expect($snapshot['online'])->not->toContain('Encerrado Test');
});
