<?php

namespace Database\Seeders;

use App\Enums\PointRecordStatus;
use App\Models\PointRecord;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PointRecordSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::role('colaborador')->limit(10)->get();

        PointRecord::withoutEvents(function () use ($users): void {
        foreach ($users as $user) {
            for ($day = 14; $day >= 0; $day--) {
                if (random_int(1, 100) > 70) {
                    continue;
                }

                $date = now()->subDays($day)->setTime(8, random_int(0, 30));
                $this->createRecord($user, PointRecordStatus::Start, $date);

                if (random_int(0, 1) === 1) {
                    $pauseStart = $date->copy()->addHours(3);
                    $this->createRecord($user, PointRecordStatus::Pause, $pauseStart);
                    $this->createRecord($user, PointRecordStatus::Pause, $pauseStart->copy()->addMinutes(random_int(15, 60)));
                }

                $this->createRecord($user, PointRecordStatus::End, $date->copy()->setTime(17, random_int(0, 45)));
            }
        }

        });

        $colab = User::where('email', 'colab@ponto.test')->first();

        if ($colab) {
            PointRecord::withoutEvents(function () use ($colab): void {
                $today = now()->setTime(8, 5);
                $this->createRecord($colab, PointRecordStatus::Start, $today);
            });
        }
    }

    private function createRecord(User $user, PointRecordStatus $status, Carbon $recordedAt): void
    {
        PointRecord::query()->create([
            'user_id' => $user->id,
            'department_id' => $user->department_id,
            'employee_code' => $user->employee_code,
            'employee_name' => $user->name,
            'recorded_at' => $recordedAt,
            'status' => $status,
        ]);
    }
}
