<?php

namespace App\Services\Point;

use App\DTOs\Point\PointDaySummaryData;
use App\Enums\PointRecordStatus;
use App\Models\User;
use App\Repositories\Contracts\PointRecordRepositoryInterface;
use Carbon\CarbonInterface;

class PointDaySummaryService
{
    public function __construct(
        private readonly PointRecordRepositoryInterface $pointRecordRepository,
        private readonly WorkedHoursCalculator $workedHoursCalculator,
    ) {}

    public function forUser(User $user, ?CarbonInterface $date = null): PointDaySummaryData
    {
        $date = $date ?? now();
        $records = $this->pointRecordRepository->getForUserOnDate($user, $date);

        $startAt = null;
        $endAt = null;
        $pauses = [];
        $pauseIndex = -1;

        foreach ($records as $record) {
            $timestamp = $record->recorded_at->format('Y-m-d H:i:s');

            if ($record->status === PointRecordStatus::Start) {
                $startAt ??= $timestamp;
            }

            if ($record->status === PointRecordStatus::End) {
                $endAt = $timestamp;
            }

            if ($record->status === PointRecordStatus::Pause) {
                if (! isset($pauses[$pauseIndex]['start'])) {
                    $pauseIndex++;
                    $pauses[$pauseIndex] = ['start' => $timestamp, 'end' => null];
                } else {
                    $pauses[$pauseIndex]['end'] = $timestamp;
                }
            }
        }

        $workedTime = $this->workedHoursCalculator->calculate($startAt, $pauses, $endAt, $date);

        $isWorking = $startAt !== null && $endAt === null;

        return new PointDaySummaryData(
            startAt: $startAt,
            endAt: $endAt,
            pauses: $pauses,
            workedTimeFormatted: $workedTime,
            canStart: $startAt === null,
            canPause: $isWorking,
            canEnd: $isWorking,
        );
    }
}
