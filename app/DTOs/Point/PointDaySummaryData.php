<?php

namespace App\DTOs\Point;

readonly class PointDaySummaryData
{
    /**
     * @param  array<int, array{start: ?string, end: ?string}>  $pauses
     */
    public function __construct(
        public ?string $startAt,
        public ?string $endAt,
        public array $pauses,
        public string $workedTimeFormatted,
        public bool $canStart,
        public bool $canPause,
        public bool $canEnd,
    ) {}
}
