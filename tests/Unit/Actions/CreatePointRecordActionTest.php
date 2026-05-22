<?php

use App\Actions\Point\CreatePointRecordAction;
use App\Enums\PointRecordStatus;
use App\Exceptions\InvalidPointTransitionException;
use App\Models\Department;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $department = Department::factory()->create();
    $this->user = User::factory()->create(['department_id' => $department->id]);
    $this->user->assignRole('colaborador');
    $this->action = app(CreatePointRecordAction::class);
});

it('creates start record', function () {
    $record = $this->action->handle($this->user, PointRecordStatus::Start);

    expect($record->status)->toBe(PointRecordStatus::Start)
        ->and($record->user_id)->toBe($this->user->id);
});

it('prevents duplicate start', function () {
    $this->action->handle($this->user, PointRecordStatus::Start);

    $this->action->handle($this->user, PointRecordStatus::Start);
})->throws(InvalidPointTransitionException::class);
