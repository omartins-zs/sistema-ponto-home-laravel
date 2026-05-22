<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\PointRecordRepositoryInterface;
use App\Services\Point\PointDaySummaryService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly PointDaySummaryService $pointDaySummaryService,
        private readonly PointRecordRepositoryInterface $pointRecordRepository,
    ) {}

    public function index(): View
    {
        $user = auth()->user();
        $summary = $this->pointDaySummaryService->forUser($user);
        $history = $this->pointRecordRepository->getForUserOnDate($user, now());

        return view('point.dashboard', compact('summary', 'history'));
    }
}
