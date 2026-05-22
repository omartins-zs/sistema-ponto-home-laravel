<?php

use App\Models\PointRecord;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

it('runs database seeder successfully', function () {
    $this->seed(DatabaseSeeder::class);

    expect(User::count())->toBeGreaterThan(20)
        ->and(PointRecord::count())->toBeGreaterThan(0);
});
