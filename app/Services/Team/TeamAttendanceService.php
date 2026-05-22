<?php

namespace App\Services\Team;

use App\Enums\PointRecordStatus;
use App\Models\User;
use App\Repositories\Contracts\PointRecordRepositoryInterface;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class TeamAttendanceService
{
    public function __construct(
        private readonly PointRecordRepositoryInterface $pointRecordRepository,
    ) {}

    public function todayGrouped(User $manager, ?CarbonInterface $date = null): array
    {
        $date = $date ?? now();
        $records = $this->pointRecordRepository->getForDepartmentsOnDate(
            $manager->managedDepartmentIds(),
            $date,
        );

        return [
            'starts' => $this->filterByStatus($records, PointRecordStatus::Start),
            'pauses' => $this->filterByStatus($records, PointRecordStatus::Pause),
            'ends' => $this->filterByStatus($records, PointRecordStatus::End),
        ];
    }

    public function onlineSnapshot(User $manager, ?CarbonInterface $date = null): array
    {
        $date = $date ?? now();
        $records = $this->pointRecordRepository->getForDepartmentsOnDate(
            $manager->managedDepartmentIds(),
            $date,
        );

        $online = [];
        $pauseCounts = [];
        $endedToday = [];

        foreach ($records as $record) {
            $key = $record->employee_name;

            if ($record->status === PointRecordStatus::Start) {
                $online[$key] = true;
            }

            if ($record->status === PointRecordStatus::Pause) {
                $pauseCounts[$key] = ($pauseCounts[$key] ?? 0) + 1;
            }

            if ($record->status === PointRecordStatus::End) {
                $endedToday[$key] = true;
            }
        }

        $onPause = [];

        foreach ($pauseCounts as $name => $count) {
            if ($count % 2 !== 0) {
                $onPause[$name] = true;
            }
        }

        foreach (array_keys($endedToday) as $name) {
            unset($online[$name], $onPause[$name]);
        }

        return [
            'online' => array_keys($online),
            'on_pause' => array_keys($onPause),
        ];
    }

    private function filterByStatus(Collection $records, PointRecordStatus $status): Collection
    {
        return $records->filter(fn ($record) => $record->status === $status)->values();
    }
}
