<?php

namespace App\Actions\Point;

use App\Enums\PointRecordStatus;
use App\Events\PointRecordCreated;
use App\Exceptions\InvalidPointTransitionException;
use App\Models\PointRecord;
use App\Models\User;
use App\Repositories\Contracts\PointRecordRepositoryInterface;
use App\Services\Point\PointDaySummaryService;
use App\Services\Point\PointTransitionValidator;

class CreatePointRecordAction
{
    public function __construct(
        private readonly PointRecordRepositoryInterface $pointRecordRepository,
        private readonly PointDaySummaryService $pointDaySummaryService,
        private readonly PointTransitionValidator $pointTransitionValidator,
    ) {}

    /**
     * @throws InvalidPointTransitionException
     */
    public function handle(User $user, PointRecordStatus $status): PointRecord
    {
        $summary = $this->pointDaySummaryService->forUser($user);
        $this->pointTransitionValidator->validate($summary, $status);

        $record = $this->pointRecordRepository->create($user, $status, now());

        PointRecordCreated::dispatch($record);

        return $record;
    }
}
