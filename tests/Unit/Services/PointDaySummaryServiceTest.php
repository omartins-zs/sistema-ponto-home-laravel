<?php

use App\Enums\PointRecordStatus;
use App\Models\Department;
use App\Models\PointRecord;
use App\Models\User;
use App\Services\Point\PointDaySummaryService;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->department = Department::factory()->create();
    $this->user = User::factory()->create(['department_id' => $this->department->id]);
    $this->user->assignRole('colaborador');
    $this->service = app(PointDaySummaryService::class);
});

it('allows start when day is empty', function () {
    $summary = $this->service->forUser($this->user);

    expect($summary->canStart)->toBeTrue()
        ->and($summary->canPause)->toBeFalse()
        ->and($summary->canEnd)->toBeFalse();
});

it('tracks start pause and end sequence', function () {
    PointRecord::factory()->create([
        'user_id' => $this->user->id,
        'department_id' => $this->department->id,
        'employee_code' => $this->user->employee_code,
        'employee_name' => $this->user->name,
        'recorded_at' => now()->setTime(8, 0),
        'status' => PointRecordStatus::Start,
    ]);

    $summary = $this->service->forUser($this->user);

    expect($summary->canStart)->toBeFalse()
        ->and($summary->canPause)->toBeTrue()
        ->and($summary->canEnd)->toBeTrue();
});
