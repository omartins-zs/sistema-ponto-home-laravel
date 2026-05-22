<?php

namespace App\Repositories\Contracts;

use App\Enums\PointRecordStatus;
use App\Models\PointRecord;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

interface PointRecordRepositoryInterface
{
    public function create(User $user, PointRecordStatus $status, CarbonInterface $recordedAt): PointRecord;

    public function getForUserOnDate(User $user, CarbonInterface $date): Collection;

    public function getForDepartmentsOnDate(array $departmentIds, CarbonInterface $date): Collection;

    public function getFiltered(
        CarbonInterface $startDate,
        CarbonInterface $endDate,
        ?int $userId = null,
        array $departmentIds = [],
    ): Collection;
}
