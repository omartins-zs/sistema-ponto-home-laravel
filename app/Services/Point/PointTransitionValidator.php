<?php

namespace App\Services\Point;

use App\DTOs\Point\PointDaySummaryData;
use App\Enums\PointRecordStatus;
use App\Exceptions\InvalidPointTransitionException;

class PointTransitionValidator
{
    public function validate(PointDaySummaryData $summary, PointRecordStatus $status): void
    {
        $allowed = match ($status) {
            PointRecordStatus::Start => $summary->canStart,
            PointRecordStatus::Pause => $summary->canPause,
            PointRecordStatus::End => $summary->canEnd,
        };

        if (! $allowed) {
            throw new InvalidPointTransitionException(
                "Transição inválida para o status {$status->label()}."
            );
        }
    }
}
