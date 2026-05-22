<?php

namespace App\DTOs\Report;

readonly class ReportFilterData
{
    /**
     * @param  array<int>  $departmentIds
     */
    public function __construct(
        public string $startDate,
        public string $endDate,
        public ?int $userId = null,
        public array $departmentIds = [],
    ) {}
}
