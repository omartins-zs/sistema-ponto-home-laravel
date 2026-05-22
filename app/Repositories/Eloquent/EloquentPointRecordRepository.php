<?php

namespace App\Repositories\Eloquent;

use App\Enums\PointRecordStatus;
use App\Models\PointRecord;
use App\Models\User;
use App\Repositories\Contracts\PointRecordRepositoryInterface;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class EloquentPointRecordRepository implements PointRecordRepositoryInterface
{
    public function create(User $user, PointRecordStatus $status, CarbonInterface $recordedAt): PointRecord
    {
        return PointRecord::query()->create([
            'user_id' => $user->id,
            'department_id' => $user->department_id,
            'employee_code' => $user->employee_code,
            'employee_name' => $user->name,
            'recorded_at' => $recordedAt,
            'status' => $status,
        ]);
    }

    public function getForUserOnDate(User $user, CarbonInterface $date): Collection
    {
        return PointRecord::query()
            ->where('user_id', $user->id)
            ->whereDate('recorded_at', $date->toDateString())
            ->orderBy('recorded_at')
            ->get();
    }

    public function getForDepartmentsOnDate(array $departmentIds, CarbonInterface $date): Collection
    {
        if ($departmentIds === []) {
            return collect();
        }

        return PointRecord::query()
            ->whereIn('department_id', $departmentIds)
            ->whereDate('recorded_at', $date->toDateString())
            ->orderBy('recorded_at')
            ->get();
    }

    public function getFiltered(
        CarbonInterface $startDate,
        CarbonInterface $endDate,
        ?int $userId = null,
        array $departmentIds = [],
    ): Collection {
        $query = PointRecord::query()
            ->whereBetween('recorded_at', [
                $startDate->copy()->startOfDay(),
                $endDate->copy()->endOfDay(),
            ])
            ->orderBy('recorded_at');

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        if ($departmentIds !== []) {
            $query->whereIn('department_id', $departmentIds);
        }

        return $query->get();
    }
}
