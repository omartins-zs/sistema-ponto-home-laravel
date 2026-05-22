<?php

use App\DTOs\Report\ReportFilterData;
use App\Enums\PointRecordStatus;
use App\Models\Department;
use App\Models\PointRecord;
use App\Models\User;
use App\Services\Report\AttendanceReportService;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->department = Department::factory()->create();
    $this->user = User::factory()->create(['department_id' => $this->department->id]);
    $this->user->assignRole('colaborador');
    $this->service = app(AttendanceReportService::class);
});

it('restricts collaborator to own records', function () {
    $other = User::factory()->create(['department_id' => $this->department->id]);

    PointRecord::withoutEvents(function () {
        PointRecord::factory()->create([
            'user_id' => $this->user->id,
            'department_id' => $this->department->id,
            'employee_code' => $this->user->employee_code,
            'employee_name' => $this->user->name,
            'recorded_at' => now()->subDay()->setTime(8, 0),
            'status' => PointRecordStatus::Start,
        ]);
    });

    PointRecord::withoutEvents(function () use ($other) {
        PointRecord::factory()->create([
            'user_id' => $other->id,
            'department_id' => $this->department->id,
            'employee_code' => $other->employee_code,
            'employee_name' => $other->name,
            'recorded_at' => now()->subDay()->setTime(8, 0),
            'status' => PointRecordStatus::Start,
        ]);
    });

    $report = $this->service->build($this->user, new ReportFilterData(
        startDate: now()->subDays(2)->toDateString(),
        endDate: now()->toDateString(),
    ));

    $labels = collect($report)->flatMap(fn ($items) => array_keys($items))->all();

    expect($labels)->toContain('('.$this->user->employee_code.') '.$this->user->name)
        ->and($labels)->not->toContain('('.$other->employee_code.') '.$other->name);
});
