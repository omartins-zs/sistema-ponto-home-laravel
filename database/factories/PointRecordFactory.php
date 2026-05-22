<?php

namespace Database\Factories;

use App\Enums\PointRecordStatus;
use App\Models\PointRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PointRecord>
 */
class PointRecordFactory extends Factory
{
    protected $model = PointRecord::class;

    public function definition(): array
    {
        $user = User::factory()->create();

        return [
            'user_id' => $user->id,
            'department_id' => $user->department_id,
            'employee_code' => $user->employee_code,
            'employee_name' => $user->name,
            'recorded_at' => now(),
            'status' => PointRecordStatus::Start,
        ];
    }
}
