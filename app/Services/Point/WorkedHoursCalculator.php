<?php

namespace App\Services\Point;

use Carbon\CarbonInterface;

class WorkedHoursCalculator
{
    /**
     * @param  array<int, array{start: ?string, end: ?string}>  $pauses
     */
    public function calculate(
        ?string $startAt,
        array $pauses,
        ?string $endAt,
        ?CarbonInterface $now = null,
    ): string {
        if ($startAt === null) {
            return '00:00';
        }

        $now = $now ?? now();
        $endReference = $endAt ?? $now->format('Y-m-d H:i:s');

        $workedMinutes = $this->diffInMinutes($startAt, $endReference);
        $pauseMinutes = $this->sumPauseMinutes($pauses, $now);

        return $this->formatMinutes(max(0, $workedMinutes - $pauseMinutes));
    }

    /**
     * @param  array<int, array{start: ?string, end: ?string}>  $pauses
     */
    private function sumPauseMinutes(array $pauses, CarbonInterface $now): int
    {
        $total = 0;

        foreach ($pauses as $pause) {
            if (empty($pause['start'])) {
                continue;
            }

            $pauseEnd = $pause['end'] ?? $now->format('Y-m-d H:i:s');
            $total += $this->diffInMinutes($pause['start'], $pauseEnd);
        }

        return $total;
    }

    private function diffInMinutes(string $start, string $end): int
    {
        $startAt = \Carbon\Carbon::parse($start);
        $endAt = \Carbon\Carbon::parse($end);

        return (int) $startAt->diffInMinutes($endAt);
    }

    private function formatMinutes(int $minutes): string
    {
        if ($minutes < 1) {
            return '00:00';
        }

        $hours = intdiv($minutes, 60);
        $remaining = $minutes % 60;

        return sprintf('%02d:%02d', $hours, $remaining);
    }
}
