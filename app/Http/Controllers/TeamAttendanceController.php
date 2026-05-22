<?php

namespace App\Http\Controllers;

use App\Services\Team\TeamAttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class TeamAttendanceController extends Controller
{
    public function __construct(
        private readonly TeamAttendanceService $teamAttendanceService,
    ) {}

    public function today(): View
    {
        $this->authorize('viewTeam', \App\Models\PointRecord::class);

        $grouped = $this->teamAttendanceService->todayGrouped(auth()->user());

        return view('team.today', $grouped);
    }

    public function online(): JsonResponse
    {
        $this->authorize('viewTeam', \App\Models\PointRecord::class);

        return response()->json(
            $this->teamAttendanceService->onlineSnapshot(auth()->user())
        );
    }
}
