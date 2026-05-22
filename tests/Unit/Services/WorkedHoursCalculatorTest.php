<?php

use App\Services\Point\WorkedHoursCalculator;
use Carbon\Carbon;

it('returns zero when no start time', function () {
    $calculator = new WorkedHoursCalculator;

    expect($calculator->calculate(null, [], null))->toBe('00:00');
});

it('calculates worked time without pauses', function () {
    $calculator = new WorkedHoursCalculator;
    $now = Carbon::parse('2026-05-20 17:00:00');

    $result = $calculator->calculate(
        '2026-05-20 08:00:00',
        [],
        '2026-05-20 17:00:00',
        $now,
    );

    expect($result)->toBe('09:00');
});

it('subtracts completed pauses from worked time', function () {
    $calculator = new WorkedHoursCalculator;
    $now = Carbon::parse('2026-05-20 18:00:00');

    $result = $calculator->calculate(
        '2026-05-20 08:00:00',
        [
            ['start' => '2026-05-20 12:00:00', 'end' => '2026-05-20 13:00:00'],
        ],
        '2026-05-20 18:00:00',
        $now,
    );

    expect($result)->toBe('09:00');
});

it('uses current time for open pause', function () {
    $calculator = new WorkedHoursCalculator;
    $now = Carbon::parse('2026-05-20 13:30:00');

    $result = $calculator->calculate(
        '2026-05-20 08:00:00',
        [
            ['start' => '2026-05-20 12:00:00', 'end' => null],
        ],
        null,
        $now,
    );

    expect($result)->toBe('04:00');
});
