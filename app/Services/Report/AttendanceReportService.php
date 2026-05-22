<?php

namespace App\Services\Report;

use App\DTOs\Report\ReportFilterData;
use App\Enums\PointRecordStatus;
use App\Models\User;
use App\Repositories\Contracts\PointRecordRepositoryInterface;
use Carbon\Carbon;

class AttendanceReportService
{
    public function __construct(
        private readonly PointRecordRepositoryInterface $pointRecordRepository,
    ) {}

    public function build(User $viewer, ReportFilterData $filter): array
    {
        $userId = $filter->userId;
        $departmentIds = $filter->departmentIds;

        if ($viewer->hasRole('colaborador') && ! $viewer->hasAnyRole(['gestor', 'rh', 'admin'])) {
            $userId = $viewer->id;
            $departmentIds = [];
        } elseif ($viewer->hasRole('gestor') && ! $viewer->isRh()) {
            $departmentIds = $departmentIds !== []
                ? array_values(array_intersect($departmentIds, $viewer->managedDepartmentIds()))
                : $viewer->managedDepartmentIds();
        }

        $records = $this->pointRecordRepository->getFiltered(
            Carbon::parse($filter->startDate),
            Carbon::parse($filter->endDate),
            $userId,
            $departmentIds,
        );

        $organized = [];

        foreach ($records as $record) {
            $date = $record->recorded_at->format('Y-m-d');
            $label = "({$record->employee_code}) {$record->employee_name}";

            if ($record->status === PointRecordStatus::Start) {
                $organized[$date][$label]['start'] = $record;
            }

            if ($record->status === PointRecordStatus::Pause) {
                $organized[$date][$label]['pauses'][] = $record;
            }

            if ($record->status === PointRecordStatus::End) {
                $organized[$date][$label]['end'] = $record;
            }
        }

        krsort($organized);

        return $organized;
    }

    public function availableCollaborators(User $viewer): array
    {
        $query = User::query()->where('is_active', true)->orderBy('name');

        if ($viewer->hasRole('gestor') && ! $viewer->isRh()) {
            $departmentIds = $viewer->managedDepartmentIds();

            if ($departmentIds === []) {
                return [];
            }

            $query->whereIn('department_id', $departmentIds);
        }

        if ($viewer->hasRole('colaborador') && ! $viewer->hasAnyRole(['gestor', 'rh', 'admin'])) {
            return [[
                'id' => $viewer->id,
                'name' => $viewer->name,
                'employee_code' => $viewer->employee_code,
            ]];
        }

        return $query->get(['id', 'name', 'employee_code'])->toArray();
    }

    public function availableDepartments(User $viewer): array
    {
        if ($viewer->isRh() || $viewer->hasRole('admin')) {
            return \App\Models\Department::query()->orderBy('name')->get(['id', 'code', 'name'])->toArray();
        }

        if ($viewer->hasRole('gestor')) {
            return $viewer->managedDepartments()
                ->select('departments.id', 'departments.code', 'departments.name')
                ->orderBy('departments.name')
                ->get()
                ->toArray();
        }

        return [];
    }
}
